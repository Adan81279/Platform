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
    
    public function __construct()
    {
        $this->connection = DB::connection()->getPdo();
        $this->databaseName = DB::connection()->getDatabaseName();
        $this->backupPath = storage_path('app/backups');
        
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
            // Si no hay backup completo, crear uno primero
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
     * Método principal para crear backups
     */
    private function createBackup(string $type, ?Carbon $sinceDate = null): array
    {
        try {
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
                'is_compressed' => true
            ]);
            
            // Generar nombre de archivo
            $timestamp = now()->format('Y-m-d_His');
            $filename = "backup_{$type}_{$timestamp}.sql";
            $backupRecord->filename = $filename;
            $backupRecord->path = $this->backupPath . '/' . $filename;
            $backupRecord->save();
            
            // Obtener todas las tablas
            $tables = $this->getTables();
            $backupRecord->tables_count = count($tables);
            $backupRecord->tables_list = $tables;
            $backupRecord->save();
            
            // Crear contenido del backup
            $backupContent = $this->generateBackupContent($tables, $sinceDate);
            
            // Guardar archivo
            $filePath = $this->backupPath . '/' . $filename;
            file_put_contents($filePath, $backupContent);
            
            // Comprimir si está habilitado
            if (config('backup.compress', true)) {
                $compressedPath = $this->compressFile($filePath);
                if ($compressedPath) {
                    // Eliminar el archivo sin comprimir
                    unlink($filePath);
                    $backupRecord->filename = basename($compressedPath);
                    $backupRecord->path = $compressedPath;
                }
            }
            
            // Actualizar información del backup
            $sizeMB = filesize($backupRecord->path) / 1024 / 1024;
            $backupRecord->size_mb = round($sizeMB, 2);
            $backupRecord->status = 'completed';
            
            // Establecer fecha de expiración según el tipo
            $retentionDays = $this->getRetentionDays($type);
            if ($retentionDays > 0) {
                $backupRecord->expires_at = now()->addDays($retentionDays);
            }
            
            $backupRecord->save();
            
            // Actualizar última fecha de backup
            $this->updateLastBackupDate($type);
            
            // Limpiar backups expirados
            $this->cleanupExpiredBackups();
            
            return [
                'success' => true,
                'message' => "Backup {$type} creado exitosamente",
                'backup' => $backupRecord
            ];
            
        } catch (Exception $e) {
            Log::error('Error creating backup: ' . $e->getMessage(), [
                'type' => $type,
                'error' => $e->getTraceAsString()
            ]);
            
            if (isset($backupRecord)) {
                $backupRecord->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage()
                ]);
            }
            
            return [
                'success' => false,
                'message' => "Error creating backup: " . $e->getMessage()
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
            
            // Excluir tablas de sistema si es necesario
            if (!in_array($tableName, ['migrations', 'failed_jobs', 'sessions'])) {
                $tables[] = $tableName;
            }
        }
        
        return $tables;
    }
    
    /**
     * Generar contenido del backup
     */
    private function generateBackupContent(array $tables, ?Carbon $sinceDate = null): string
    {
        $output = '';
        
        // Cabecera del backup
        $output .= "-- Backup generado el: " . now()->toDateTimeString() . "\n";
        $output .= "-- Tipo: " . ($sinceDate ? 'Diferencial/Incremental' : 'Completo') . "\n";
        $output .= "-- Base de datos: " . $this->databaseName . "\n";
        $output .= "-- ==========================================\n\n";
        
        // Desactivar checks
        $output .= "SET FOREIGN_KEY_CHECKS=0;\n";
        $output .= "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n";
        $output .= "SET AUTOCOMMIT=0;\n\n";
        
        // Procesar cada tabla
        foreach ($tables as $table) {
            // Crear estructura de la tabla
            $output .= "--\n-- Estructura de tabla: `{$table}`\n--\n";
            
            $createTable = DB::selectOne("SHOW CREATE TABLE `{$table}`");
            $output .= "DROP TABLE IF EXISTS `{$table}`;\n";
            $output .= $createTable->{'Create Table'} . ";\n\n";
            
            // Obtener datos de la tabla
            $query = DB::table($table);
            
            // Para backups diferenciales/incrementales, filtrar por fecha
            if ($sinceDate) {
                // Buscar columnas de timestamp para filtrar
                $columns = $this->getTableColumns($table);
                $dateColumns = array_filter($columns, function($column) {
                    return in_array($column, ['created_at', 'updated_at', 'fecha', 'fecha_creacion']);
                });
                
                if (!empty($dateColumns)) {
                    $query->where(function($q) use ($dateColumns, $sinceDate) {
                        foreach ($dateColumns as $column) {
                            $q->orWhere($column, '>=', $sinceDate);
                        }
                    });
                }
            }
            
            $data = $query->get();
            
            if ($data->count() > 0) {
                $output .= "--\n-- Volcado de datos para la tabla `{$table}`\n--\n";
                
                // Obtener nombres de columnas
                $firstRow = $data->first();
                $columns = array_keys((array)$firstRow);
                $columnList = '`' . implode('`, `', $columns) . '`';
                
                foreach ($data as $row) {
                    $values = [];
                    foreach ($columns as $column) {
                        $value = $row->$column;
                        
                        if ($value === null) {
                            $values[] = 'NULL';
                        } elseif (is_numeric($value)) {
                            $values[] = $value;
                        } else {
                            $values[] = "'" . addslashes($value) . "'";
                        }
                    }
                    
                    $output .= "INSERT INTO `{$table}` ({$columnList}) VALUES (" . implode(', ', $values) . ");\n";
                }
                $output .= "\n";
            }
        }
        
        // Reactivar checks
        $output .= "\nSET FOREIGN_KEY_CHECKS=1;\n";
        $output .= "COMMIT;\n";
        
        return $output;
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
        
        $fp = gzopen($compressedPath, 'w9');
        if ($fp) {
            $content = file_get_contents($filePath);
            gzwrite($fp, $content);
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
            // Verificar que el archivo existe
            if (!$backup->fileExists()) {
                throw new Exception("El archivo de backup no existe");
            }
            
            // Actualizar estado
            $backup->update(['status' => 'restoring']);
            
            // Leer contenido del archivo
            $content = $this->readBackupFile($backup);
            
            if (!$content) {
                throw new Exception("No se pudo leer el archivo de backup");
            }
            
            // Desactivar temporalmente las restricciones de clave foránea
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            
            // Ejecutar las consultas SQL
            $this->executeSqlQueries($content);
            
            // Reactivar las restricciones
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
            
            // Actualizar estado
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
     * Leer archivo de backup
     */
    private function readBackupFile(Backup $backup): string
    {
        $path = $backup->getFullPath();
        
        if (pathinfo($path, PATHINFO_EXTENSION) === 'gz') {
            // Descomprimir archivo .gz
            return gzdecode(file_get_contents($path));
        }
        
        return file_get_contents($path);
    }
    
    /**
     * Ejecutar consultas SQL
     */
    private function executeSqlQueries(string $sql): void
    {
        // Dividir el SQL en consultas individuales
        $queries = array_filter(
            explode(';', $sql),
            function($query) {
                return trim($query) !== '';
            }
        );
        
        foreach ($queries as $query) {
            if (trim($query) !== '') {
                try {
                    DB::statement($query);
                } catch (Exception $e) {
                    // Continuar con la siguiente consulta
                    Log::warning('Query failed during restore: ' . $e->getMessage());
                }
            }
        }
    }
}