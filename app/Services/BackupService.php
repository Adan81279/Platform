<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Exception;
use PDO;

class BackupService
{
    private $connection;
    private $databaseName;
    private $backupPath;
    private $usbManager;
    
    public function __construct()
    {
        $this->connection = DB::connection()->getPdo();
        $this->databaseName = DB::connection()->getDatabaseName();
        $this->backupPath = storage_path('app/backups');
        $this->usbManager = new USBManager();
        
        // Asegurar que el directorio existe
        if (!is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }
    
    /**
     * Crear backup completo
     */
    public function createCompleteBackup(): array
    {
        return $this->createBackup('complete', null);
    }
    
    /**
     * Crear backup diferencial
     */
    public function createDifferentialBackup(): array
    {
        $lastComplete = Backup::where('type', 'complete')
            ->where('status', 'completed')
            ->latest('backup_date')
            ->first();
            
        if (!$lastComplete) {
            return $this->createCompleteBackup();
        }
        
        return $this->createBackup('differential', $lastComplete->backup_date);
    }
    
    /**
     * Crear backup incremental
     */
    public function createIncrementalBackup(): array
    {
        $lastBackup = Backup::whereIn('type', ['complete', 'differential', 'incremental'])
            ->where('status', 'completed')
            ->latest('backup_date')
            ->first();
            
        return $this->createBackup('incremental', $lastBackup ? $lastBackup->backup_date : null);
    }
    
    /**
     * =========================================================================
     * MÉTODO PRINCIPAL - VERSIÓN CON MYSQLDUMP (NO MATA MYSQL)
     * =========================================================================
     */
    private function createBackup(string $type, ?Carbon $sinceDate = null, ?string $usbDrive = null): array
    {
        try {
            // Determinar dispositivo de almacenamiento
            $storageDevice = $usbDrive ? 'usb' : 'local';
            $usbDriveLetter = $usbDrive;
            
            // Obtener información del USB si aplica
            $usbInfo = null;
            if ($usbDrive) {
                $usbInfo = $this->usbManager->getDriveInfo($usbDrive);
                if (!$usbInfo['is_writable']) {
                    throw new \Exception('El dispositivo USB no tiene permisos de escritura');
                }
            }
            
            // Crear registro en la base de datos
            $backupRecord = Backup::create([
                'filename' => '',
                'path' => '',
                'type' => $type,
                'size_mb' => 0,
                'database_name' => $this->databaseName,
                'tables_count' => 0,
                'tables_list' => [],
                'backup_date' => now(),
                'status' => 'pending',
                'is_compressed' => true,
                'storage_device' => $storageDevice,
                'usb_drive_letter' => $usbDriveLetter,
                'usb_drive_name' => $usbInfo['name'] ?? null,
                'usb_serial_number' => $usbInfo['serial_number'] ?? null
            ]);
            
            // Generar nombre de archivo
            $timestamp = now()->format('Y-m-d_His');
            $filename = "backup_{$type}_{$timestamp}.sql";
            $backupRecord->filename = $filename;
            $backupRecord->save();
            
            // =================================================================
            // USAR MYSQLDUMP EN VEZ DE GENERAR SQL CON PHP
            // =================================================================
            $tempFilePath = $this->backupPath . '/' . $filename;
            
            // Obtener credenciales de la base de datos
            $dbHost = env('DB_HOST', '127.0.0.1');
            $dbPort = env('DB_PORT', '3306');
            $dbName = env('DB_DATABASE');
            $dbUser = env('DB_USERNAME');
            $dbPass = env('DB_PASSWORD');
            
            // ESCAPAR CONTRASEÑA para Windows (problemas con caracteres especiales)
            $dbPass = str_replace('"', '\"', $dbPass);
            
            // Construir comando mysqldump OPTIMIZADO
            $command = sprintf(
                '"C:\\xampp\\mysql\\bin\\mysqldump.exe" ' .
                '--host=%s ' .
                '--port=%s ' .
                '--user=%s ' .
                '--password="%s" ' .
                '--single-transaction ' .     // No bloquea las tablas
                '--routines ' .               // Incluye procedimientos almacenados
                '--triggers ' .              // Incluye triggers
                '--events ' .                // Incluye eventos
                '--quick ' .                 // No buffer en memoria
                '--opt ' .                  // Optimizaciones
                '--max_allowed_packet=1024M ' . // Paquetes grandes
                '--net_buffer_length=16384 ' .   // Buffer de red
                '--default-character-set=utf8mb4 ' .
                '%s > "%s" 2>&1',
                $dbHost,
                $dbPort,
                $dbUser,
                $dbPass,
                $dbName,
                $tempFilePath
            );
            
            // Si es backup diferencial/incremental, intentar filtrar
            if ($sinceDate) {
                Log::info('⚠️ Backup diferencial/incremental con mysqldump requiere configuración manual. Creando completo temporalmente.');
                // Por ahora, hacer backup completo
            }
            
            Log::info('🚀 Ejecutando mysqldump...', ['command' => str_replace($dbPass, '******', $command)]);
            
            // Ejecutar mysqldump
            $output = shell_exec($command);
            
            // Verificar si el archivo se creó y tiene contenido
            if (!file_exists($tempFilePath) || filesize($tempFilePath) == 0) {
                // Intentar sin password entre comillas
                $command = sprintf(
                    '"C:\\xampp\\mysql\\bin\\mysqldump.exe" --host=%s --port=%s --user=%s --password=%s --single-transaction --routines --triggers --events --quick --opt %s > "%s" 2>&1',
                    $dbHost, $dbPort, $dbUser, $dbPass, $dbName, $tempFilePath
                );
                $output = shell_exec($command);
                
                if (!file_exists($tempFilePath) || filesize($tempFilePath) == 0) {
                    throw new \Exception('Error al crear backup con mysqldump. Verifica las credenciales.');
                }
            }
            
            $finalFilePath = $tempFilePath;
            
            // Obtener listado de tablas para el registro
            $tables = $this->getTables();
            $backupRecord->tables_count = count($tables);
            $backupRecord->tables_list = $tables;
            $backupRecord->save();
            
            // Comprimir si está habilitado
            if (config('backup.compress', true)) {
                $compressedPath = $this->compressFile($tempFilePath);
                if ($compressedPath) {
                    unlink($tempFilePath);
                    $finalFilePath = $compressedPath;
                    $backupRecord->filename = basename($compressedPath);
                    $backupRecord->save();
                }
            }
            
            // =================================================================
            // MANEJO DE DESTINO (LOCAL O USB)
            // =================================================================
            if ($storageDevice === 'usb' && $usbDriveLetter) {
                // Verificar espacio en USB
                $fileSize = filesize($finalFilePath);
                if (!$this->usbManager->hasEnoughSpace($usbDriveLetter, $fileSize)) {
                    throw new \Exception('No hay suficiente espacio en el USB');
                }
                
                // Copiar a USB
                $copied = $this->usbManager->copyToUSB(
                    $finalFilePath, 
                    $usbDriveLetter, 
                    $backupRecord->filename
                );
                
                if (!$copied) {
                    throw new \Exception('No se pudo copiar el backup al dispositivo USB');
                }
                
                // Eliminar archivo temporal local
                if (file_exists($finalFilePath)) {
                    unlink($finalFilePath);
                }
                
                $backupRecord->path = $usbDriveLetter . '\\backups\\' . $backupRecord->filename;
                
            } else {
                $backupRecord->path = $finalFilePath;
            }
            
            // =================================================================
            // ACTUALIZAR REGISTRO
            // =================================================================
            $sizeBytes = $this->getFileSize($backupRecord);
            $sizeMB = $sizeBytes / 1024 / 1024;
            $backupRecord->size_mb = round($sizeMB, 2);
            $backupRecord->status = 'completed';
            
            $retentionDays = $this->getRetentionDays($type);
            if ($retentionDays > 0) {
                $backupRecord->expires_at = now()->addDays($retentionDays);
            }
            
            $backupRecord->save();
            
            // Actualizar última fecha de backup
            $this->updateLastBackupDate($type);
            
            // Limpiar backups expirados (solo locales)
            if ($storageDevice === 'local') {
                $this->cleanupExpiredBackups();
            }
            
            Log::info('✅ Backup creado exitosamente', [
                'type' => $type,
                'size' => $backupRecord->size_mb . ' MB',
                'destination' => $storageDevice . ($usbDrive ? " ({$usbDrive})" : '')
            ]);
            
            return [
                'success' => true,
                'message' => "Backup {$type} creado exitosamente" . 
                            ($usbDrive ? " en dispositivo USB {$usbDrive}" : ""),
                'backup' => $backupRecord
            ];
            
        } catch (Exception $e) {
            Log::error('❌ Error creating backup: ' . $e->getMessage(), [
                'type' => $type,
                'trace' => $e->getTraceAsString()
            ]);
            
            if (isset($backupRecord)) {
                $backupRecord->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage()
                ]);
            }
            
            return [
                'success' => false,
                'message' => "Error: " . $e->getMessage()
            ];
        }
    }
    
    /**
     * Obtener listado de tablas
     */
    private function getTables(): array
    {
        $tables = [];
        $result = DB::select('SHOW TABLES');
        
        foreach ($result as $row) {
            $tableName = $row->{'Tables_in_' . $this->databaseName};
            if (!in_array($tableName, ['migrations', 'failed_jobs', 'sessions'])) {
                $tables[] = $tableName;
            }
        }
        
        return $tables;
    }
    
    /**
     * Generar contenido del backup (SOLO PARA COMPATIBILIDAD)
     */
    private function generateBackupContent(array $tables, ?Carbon $sinceDate = null): string
    {
        // Este método ya no se usa, se mantiene por compatibilidad
        return "-- Backup generado con mysqldump";
    }
    
    /**
     * Obtener columnas de una tabla
     */
    private function getTableColumns(string $table): array
    {
        $columns = [];
        $result = DB::select("DESCRIBE `{$table}`");
        
        foreach ($result as $column) {
            $columns[] = $column->Field;
        }
        
        return $columns;
    }
    
    /**
     * Comprimir archivo
     */
    private function compressFile(string $filePath): ?string
    {
        if (!extension_loaded('zlib')) {
            return null;
        }
        
        $compressedPath = $filePath . '.gz';
        
        // Usar gzopen para archivos grandes
        $fp = gzopen($compressedPath, 'w9');
        if ($fp) {
            $handle = fopen($filePath, 'rb');
            while (!feof($handle)) {
                $chunk = fread($handle, 8192);
                gzwrite($fp, $chunk);
            }
            fclose($handle);
            gzclose($fp);
            return $compressedPath;
        }
        
        return null;
    }
    
    /**
     * Obtener días de retención según tipo
     */
    private function getRetentionDays(string $type): int
    {
        $settings = [
            'complete' => 'backup_complete_retention_days',
            'differential' => 'backup_differential_retention_days',
            'incremental' => 'backup_incremental_retention_days'
        ];
        
        $key = $settings[$type] ?? 'backup_complete_retention_days';
        $value = DB::table('backup_settings')
            ->where('key', $key)
            ->value('value');
            
        return (int) ($value ?? 30);
    }
    
    /**
     * Actualizar última fecha de backup
     */
    private function updateLastBackupDate(string $type): void
    {
        $keyMap = [
            'complete' => 'last_complete_backup',
            'differential' => 'last_differential_backup',
            'incremental' => 'last_incremental_backup'
        ];
        
        if (isset($keyMap[$type])) {
            DB::table('backup_settings')
                ->where('key', $keyMap[$type])
                ->update(['value' => now()->toDateTimeString()]);
        }
    }
    
    /**
     * Limpiar backups expirados
     */
    public function cleanupExpiredBackups(): int
    {
        $expiredBackups = Backup::where('expires_at', '<', now())
            ->whereNotNull('expires_at')
            ->get();
            
        $deletedCount = 0;
        
        foreach ($expiredBackups as $backup) {
            if ($backup->deleteFile()) {
                $backup->delete();
                $deletedCount++;
            }
        }
        
        return $deletedCount;
    }
    
    /**
     * Restaurar backup desde archivo
     */
    public function restoreBackup(Backup $backup): array
    {
        try {
            if (!$backup->fileExists()) {
                throw new Exception("El archivo de backup no existe");
            }
            
            $backup->update(['status' => 'restoring']);
            
            // Usar mysqlimport para restaurar
            $path = $backup->getFullPath();
            
            // Descomprimir si es necesario
            if (pathinfo($path, PATHINFO_EXTENSION) === 'gz') {
                $content = gzdecode(file_get_contents($path));
                $tempPath = storage_path('app/temp/' . $backup->filename . '.sql');
                file_put_contents($tempPath, $content);
                $path = $tempPath;
            }
            
            // Obtener credenciales
            $dbHost = env('DB_HOST', '127.0.0.1');
            $dbPort = env('DB_PORT', '3306');
            $dbName = env('DB_DATABASE');
            $dbUser = env('DB_USERNAME');
            $dbPass = env('DB_PASSWORD');
            
            // Comando mysql para restaurar
            $command = sprintf(
                '"C:\\xampp\\mysql\\bin\\mysql.exe" --host=%s --port=%s --user=%s --password=%s %s < "%s" 2>&1',
                $dbHost, $dbPort, $dbUser, $dbPass, $dbName, $path
            );
            
            shell_exec($command);
            
            // Limpiar archivo temporal
            if (isset($tempPath) && file_exists($tempPath)) {
                unlink($tempPath);
            }
            
            $backup->update(['status' => 'completed']);
            
            return [
                'success' => true,
                'message' => 'Backup restaurado exitosamente'
            ];
            
        } catch (Exception $e) {
            Log::error('Error restoring backup: ' . $e->getMessage());
            
            $backup->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Error al restaurar backup: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Leer archivo de backup (DEPRECATED)
     */
    private function readBackupFile(Backup $backup): string
    {
        $path = $backup->getFullPath();
        
        if (pathinfo($path, PATHINFO_EXTENSION) === 'gz') {
            return gzdecode(file_get_contents($path));
        }
        
        return file_get_contents($path);
    }
    
    /**
     * Ejecutar consultas SQL (DEPRECATED)
     */
    private function executeSqlQueries(string $sql): void
    {
        // Este método ya no se usa, se mantiene por compatibilidad
    }

    /**
     * Métodos específicos para USB
     */
    public function createCompleteBackupToUSB(string $driveLetter): array
    {
        return $this->createBackup('complete', null, $driveLetter);
    }
    
    public function createDifferentialBackupToUSB(string $driveLetter): array
    {
        $lastComplete = Backup::where('type', 'complete')
            ->where('status', 'completed')
            ->latest('backup_date')
            ->first();
            
        if (!$lastComplete) {
            return $this->createCompleteBackupToUSB($driveLetter);
        }
        
        return $this->createBackup('differential', $lastComplete->backup_date, $driveLetter);
    }
    
    public function createIncrementalBackupToUSB(string $driveLetter): array
    {
        $lastBackup = Backup::whereIn('type', ['complete', 'differential', 'incremental'])
            ->where('status', 'completed')
            ->latest('backup_date')
            ->first();
            
        return $this->createBackup('incremental', $lastBackup ? $lastBackup->backup_date : null, $driveLetter);
    }
    
    /**
     * Obtener tamaño de archivo según dispositivo
     */
    private function getFileSize(Backup $backup): int
    {
        if ($backup->storage_device === 'usb' && $backup->usb_drive_letter) {
            $usbPath = $backup->usb_drive_letter . '\\backups\\' . $backup->filename;
            return file_exists($usbPath) ? filesize($usbPath) : 0;
        }
        
        return Storage::disk('backups')->exists($backup->filename) 
            ? Storage::disk('backups')->size($backup->filename) 
            : 0;
    }
    
    /**
     * Restaurar desde USB
     */
    public function restoreBackupFromUSB(Backup $backup): array
    {
        if ($backup->storage_device !== 'usb') {
            throw new \Exception('Este backup no está almacenado en USB');
        }
        
        $usbPath = $backup->usb_drive_letter . '\\backups\\' . $backup->filename;
        
        if (!file_exists($usbPath)) {
            throw new \Exception('El archivo no existe en el dispositivo USB');
        }
        
        $tempPath = storage_path('app/temp/' . $backup->filename);
        if (!is_dir(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0755, true);
        }
        
        if (!copy($usbPath, $tempPath)) {
            throw new \Exception('No se pudo copiar el archivo desde USB');
        }
        
        try {
            return $this->restoreFromFile($backup, $tempPath);
        } finally {
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }

    /**
     * Método auxiliar para restaurar desde archivo
     */
    private function restoreFromFile(Backup $backup, string $filePath): array
    {
        try {
            $backup->update(['status' => 'restoring']);
            
            // Usar mysqlimport para restaurar
            $path = $filePath;
            
            if (pathinfo($path, PATHINFO_EXTENSION) === 'gz') {
                $content = gzdecode(file_get_contents($path));
                $tempPath = storage_path('app/temp/' . $backup->filename . '.sql');
                file_put_contents($tempPath, $content);
                $path = $tempPath;
            }
            
            $dbHost = env('DB_HOST', '127.0.0.1');
            $dbPort = env('DB_PORT', '3306');
            $dbName = env('DB_DATABASE');
            $dbUser = env('DB_USERNAME');
            $dbPass = env('DB_PASSWORD');
            
            $command = sprintf(
                '"C:\\xampp\\mysql\\bin\\mysql.exe" --host=%s --port=%s --user=%s --password=%s %s < "%s" 2>&1',
                $dbHost, $dbPort, $dbUser, $dbPass, $dbName, $path
            );
            
            shell_exec($command);
            
            if (isset($tempPath) && file_exists($tempPath)) {
                unlink($tempPath);
            }
            
            $backup->update(['status' => 'completed']);
            
            return [
                'success' => true,
                'message' => 'Backup restaurado exitosamente desde USB'
            ];
            
        } catch (Exception $e) {
            Log::error('Error restoring backup from USB: ' . $e->getMessage());
            
            $backup->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Error al restaurar backup desde USB: ' . $e->getMessage()
            ];
        }
    }
}