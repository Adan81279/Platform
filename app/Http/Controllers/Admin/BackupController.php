<?php

namespace App\Http\Controllers\Admin; // ¡CAMBIO IMPORTANTE!

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Services\BackupService;
use App\Services\USBManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    protected $backupService;
    protected $usbManager;

    public function __construct(BackupService $backupService, USBManager $usbManager) // ¡AÑADIR USBManager!
    {
        $this->middleware('auth');

        // Verificar que el usuario sea administrador (tipo_usuario = 1)
        $this->middleware(function ($request, $next) {
            if (Auth::user()->tipo_usuario != 1) {
                abort(403, 'No tienes permisos para acceder a esta sección');
            }
            return $next($request);
        });

        $this->backupService = $backupService;
        $this->usbManager = $usbManager; // ¡ASIGNAR!
    }

    /**
     * Mostrar listado de backups
     */
    public function index(Request $request)
    {
        $query = Backup::query();

        // Filtrar por tipo
        if ($request->has('type') && $request->type != 'all') {
            $query->where('type', $request->type);
        }

        // Filtrar por estado
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Ordenar
        $query->orderBy('backup_date', 'desc');

        $backups = $query->paginate(6);

        // Estadísticas
        $stats = [
            'total' => Backup::count(),
            'complete' => Backup::where('type', 'complete')->count(),
            'differential' => Backup::where('type', 'differential')->count(),
            'incremental' => Backup::where('type', 'incremental')->count(),
            'total_size_mb' => Backup::sum('size_mb'),
            'expired_count' => Backup::where('expires_at', '<', now())->count()
        ];

        return view('admin.backups.index', compact('backups', 'stats'));
    }

    /**
     * ============================================================
     * MÉTODOS NUEVOS PARA ESTADÍSTICAS (LOS QUE FALTABAN)
     * ============================================================
     */

    /**
     * Obtener estadísticas de backups (API para AJAX)
     */
    public function stats()
    {
        try {
            $stats = [
                'total' => Backup::count(),
                'complete' => Backup::where('type', 'complete')->count(),
                'differential' => Backup::where('type', 'differential')->count(),
                'incremental' => Backup::where('type', 'incremental')->count(),
                'total_size_mb' => round(Backup::sum('size_mb'), 2),
                'expired_count' => Backup::where('expires_at', '<', now())->count(),
                'disk_percent' => 0,
                'disk_free' => '0 GB',
                'disk_used' => '0 GB',
            ];

            // Obtener información del disco
            $backupPath = storage_path('app/backups');
            if (!is_dir($backupPath)) {
                mkdir($backupPath, 0755, true);
            }

            if (file_exists($backupPath)) {
                $diskFree = disk_free_space($backupPath);
                $diskTotal = disk_total_space($backupPath);
                $diskUsed = $diskTotal - $diskFree;

                $stats['disk_percent'] = $diskTotal > 0 ? round(($diskUsed / $diskTotal) * 100, 1) : 0;
                $stats['disk_free'] = $this->formatBytes($diskFree);
                $stats['disk_used'] = $this->formatBytes($diskUsed);
            }

            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en stats(): ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'stats' => [
                    'total' => 0,
                    'complete' => 0,
                    'differential' => 0,
                    'incremental' => 0,
                    'total_size_mb' => 0,
                    'expired_count' => 0,
                    'disk_percent' => 0,
                    'disk_free' => '0 GB',
                    'disk_used' => '0 GB',
                ]
            ]);
        }
    }

    /**
     * Obtener últimas ejecuciones (API para AJAX)
     */
    public function lastRuns()
    {
        try {
            $lastComplete = Backup::where('type', 'complete')
                ->where('status', 'completed')
                ->latest('backup_date')
                ->first();

            $lastDifferential = Backup::where('type', 'differential')
                ->where('status', 'completed')
                ->latest('backup_date')
                ->first();

            $lastIncremental = Backup::where('type', 'incremental')
                ->where('status', 'completed')
                ->latest('backup_date')
                ->first();

            // Última limpieza (buscamos backups eliminados o expirados)
            $lastCleanup = Backup::where('status', 'failed')
                ->orWhere('expires_at', '<', now())
                ->latest('updated_at')
                ->first();

            return response()->json([
                'success' => true,
                'last_complete' => $lastComplete ? $lastComplete->backup_date->timezone('America/Mexico_City')->format('d/m/Y H:i') : 'Nunca',
                'last_differential' => $lastDifferential ? $lastDifferential->backup_date->timezone('America/Mexico_City')->format('d/m/Y H:i') : 'Nunca',
                'last_incremental' => $lastIncremental ? $lastIncremental->backup_date->timezone('America/Mexico_City')->format('d/m/Y H:i') : 'Nunca',
                'last_cleanup' => $lastCleanup ? $lastCleanup->updated_at->timezone('America/Mexico_City')->format('d/m/Y H:i') : 'Nunca',
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en lastRuns(): ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'last_complete' => 'Nunca',
                'last_differential' => 'Nunca',
                'last_incremental' => 'Nunca',
                'last_cleanup' => 'Nunca',
            ]);
        }
    }

    /**
     * Formatear bytes a formato legible
     */
    private function formatBytes($bytes, $precision = 2)
    {
        if ($bytes <= 0) return '0 B';

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * ============================================================
     * MÉTODOS EXISTENTES (SIN CAMBIOS)
     * ============================================================
     */

    /**
     * Crear backup manualmente
     */
    public function create(Request $request)
    {
        try {
            $request->validate([
                'type' => 'required|in:complete,differential,incremental'
            ]);

            $type = $request->type;

            switch ($type) {
                case 'complete':
                    $result = $this->backupService->createCompleteBackup();
                    break;
                case 'differential':
                    $result = $this->backupService->createDifferentialBackup();
                    break;
                case 'incremental':
                    $result = $this->backupService->createIncrementalBackup();
                    break;
            }

            if ($result['success']) {
                // Obtener el backup recién creado
                $backup = Backup::latest('id')->first();

                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'backup' => [
                        'id' => $backup->id,
                        'filename' => $backup->filename,
                        'size' => $backup->formatted_size,
                        'size_mb' => $backup->size_mb,
                        'type' => $backup->type,
                        'formatted_type' => $backup->formatted_type,
                        'backup_date' => $backup->backup_date->timezone('America/Mexico_City')->format('d/m/Y H:i'),
                        'expires_at' => $backup->expires_at ? $backup->expires_at->timezone('America/Mexico_City')->format('d/m/Y H:i') : null,
                        'status' => $backup->status,
                        'tables_count' => $backup->tables_count,
                        'is_compressed' => $backup->is_compressed,
                        'is_expired' => $backup->isExpired(),
                        'file_exists' => $backup->fileExists(),
                        'storage_device' => $backup->storage_device
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 400);
            }
        } catch (\Exception $e) {
            \Log::error('Error al crear backup: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Descargar backup
     */
    public function download(Backup $backup)
    {
        if (!$backup->fileExists()) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'El archivo de backup no existe');
        }

        // Si es un backup en USB, se necesita una lógica diferente
        if ($backup->storage_device === 'usb') {
            $usbPath = $backup->usb_drive_letter . '\\backups\\' . $backup->filename;
            if (file_exists($usbPath)) {
                return response()->download($usbPath);
            } else {
                return redirect()->route('admin.backups.index')
                    ->with('error', 'El archivo no existe en el dispositivo USB');
            }
        }

        return Storage::disk('backups')->download($backup->filename);
    }

    /**
     * Restaurar backup
     */
    public function restore(Request $request, Backup $backup)
    {
        try {
            // Validar que se proporcione la contraseña
            $request->validate([
                'password' => 'required'
            ]);

            // Verificar la contraseña del usuario actual
            if (!\Hash::check($request->password, \Auth::user()->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Contraseña incorrecta. Por favor, verifica tu contraseña de administrador.'
                ], 403);
            }

            // Verificar que sea un backup completo para restauración
            if ($backup->type !== 'complete') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo se pueden restaurar backups completos. Para restaurar desde diferenciales o incrementales, primero restaure el último backup completo.'
                ], 400);
            }

            // Verificar que el archivo existe
            if (!$backup->fileExists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'El archivo de backup no existe en el sistema.'
                ], 404);
            }

            // Si es backup en USB, usar el método específico
            if ($backup->storage_device === 'usb') {
                $result = $this->backupService->restoreBackupFromUSB($backup);
            } else {
                $result = $this->backupService->restoreBackup($backup);
            }

            if ($result['success']) {
                // Registrar la acción en el log
                \Log::info('Backup restaurado', [
                    'backup_id' => $backup->id,
                    'filename' => $backup->filename,
                    'restored_by' => \Auth::user()->nombre,
                    'restored_at' => now()
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'backup' => [
                        'id' => $backup->id,
                        'filename' => $backup->filename,
                        'backup_date' => $backup->backup_date->timezone('America/Mexico_City')->format('d/m/Y H:i'),
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 500);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'La contraseña es requerida para confirmar la restauración.'
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error en restore controller: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al restaurar el backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar backup
     */
    public function destroy(Backup $backup)
    {
        try {
            $filename = $backup->filename;

            // Intentar eliminar el archivo físico
            $fileDeleted = $backup->deleteFile();

            // Eliminar el registro de la base de datos
            $backup->delete();

            if ($fileDeleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Backup eliminado correctamente',
                    'filename' => $filename
                ]);
            } else {
                return response()->json([
                    'success' => true,
                    'message' => 'Registro eliminado (el archivo físico no se encontró)',
                    'filename' => $filename,
                    'warning' => 'El archivo físico no existía o no se pudo eliminar'
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Error al eliminar backup: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar información detallada del backup
     */
    public function show(Backup $backup)
    {
        return response()->json([
            'success' => true,
            'backup' => [
                'id' => $backup->id,
                'filename' => $backup->filename,
                'type' => $backup->formatted_type,
                'size' => $backup->formatted_size,
                'database' => $backup->database_name,
                'tables_count' => $backup->tables_count,
                'tables_list' => $backup->tables_list,
                'backup_date' => $backup->backup_date->timezone('America/Mexico_City')->format('d/m/Y H:i:s'),
                'expires_at' => $backup->expires_at ? $backup->expires_at->timezone('America/Mexico_City')->format('d/m/Y H:i:s') : 'No expira',
                'status' => $backup->status,
                'is_expired' => $backup->isExpired(),
                'file_exists' => $backup->fileExists(),
                'storage_device' => $backup->storage_device,
                'usb_drive_letter' => $backup->usb_drive_letter,
                'usb_drive_name' => $backup->usb_drive_name,
                'created_at' => $backup->created_at->timezone('America/Mexico_City')->format('d/m/Y H:i:s')
            ]
        ]);
    }

    /**
     * Mostrar dispositivos USB disponibles
     */
    public function usbDevices()
    {
        try {
            $usbDrives = $this->usbManager->detectUSBDrives();

            return response()->json([
                'success' => true,
                'usb_drives' => $usbDrives,
                'count' => $usbDrives->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al detectar USB: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear backup en USB específico
     */
    public function createToUSB(Request $request)
    {
        $request->validate([
            'type' => 'required|in:complete,differential,incremental',
            'drive_letter' => 'required|regex:/^[A-Z]:$/'
        ]);

        $type = $request->type;
        $driveLetter = $request->drive_letter;

        // Verificar que el USB esté disponible
        $usbInfo = $this->usbManager->getDriveInfo($driveLetter);
        if (!$usbInfo['is_writable']) {
            return response()->json([
                'success' => false,
                'message' => 'El dispositivo USB no está disponible o no tiene permisos de escritura'
            ]);
        }

        switch ($type) {
            case 'complete':
                $result = $this->backupService->createCompleteBackupToUSB($driveLetter);
                break;
            case 'differential':
                $result = $this->backupService->createDifferentialBackupToUSB($driveLetter);
                break;
            case 'incremental':
                $result = $this->backupService->createIncrementalBackupToUSB($driveLetter);
                break;
            default:
                $result = ['success' => false, 'message' => 'Tipo de backup no válido'];
        }

        return response()->json($result);
    }

    /**
     * Sincronizar backup local a USB
     */
    public function syncToUSB(Request $request)
    {
        $request->validate([
            'backup_id' => 'required|exists:backups,id',
            'drive_letter' => 'required|regex:/^[A-Z]:$/'
        ]);

        $backup = Backup::find($request->backup_id);
        $driveLetter = $request->drive_letter;

        // Verificar que el backup exista localmente
        if (!$backup->fileExists()) {
            return response()->json([
                'success' => false,
                'message' => 'El archivo de backup local no existe'
            ]);
        }

        // Copiar a USB
        $filename = $backup->filename;
        $sourcePath = $backup->getFullPath();

        $copied = $this->usbManager->copyToUSB($sourcePath, $driveLetter, $filename);

        if ($copied) {
            // Crear registro del backup en USB
            $usbBackup = $backup->replicate();
            $usbBackup->storage_device = 'usb';
            $usbBackup->usb_drive_letter = $driveLetter;
            $usbBackup->usb_drive_name = $this->usbManager->getDriveInfo($driveLetter)['name'];
            $usbBackup->save();

            return response()->json([
                'success' => true,
                'message' => 'Backup sincronizado exitosamente al USB',
                'backup' => $usbBackup
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Error al copiar el backup al USB'
        ]);
    }

    /**
     * Importar backup desde USB
     */
    public function importFromUSB(Request $request)
    {
        $request->validate([
            'drive_letter' => 'required|regex:/^[A-Z]:$/',
            'filename' => 'required'
        ]);

        $driveLetter = $request->drive_letter;
        $filename = $request->filename;
        $usbPath = $driveLetter . '\\backups\\' . $filename;

        // Verificar que el archivo existe en USB
        if (!file_exists($usbPath)) {
            return response()->json([
                'success' => false,
                'message' => 'El archivo no existe en el dispositivo USB'
            ]);
        }

        // Copiar a almacenamiento local
        $localPath = storage_path('app/backups/' . $filename);
        if (!copy($usbPath, $localPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Error al copiar el archivo desde USB'
            ]);
        }

        // Crear registro en la base de datos
        $backup = Backup::create([
            'filename' => $filename,
            'path' => $localPath,
            'type' => $this->detectBackupType($filename),
            'size_mb' => round(filesize($localPath) / 1024 / 1024, 2),
            'database_name' => DB::connection()->getDatabaseName(),
            'tables_count' => 0,
            'backup_date' => now(),
            'status' => 'completed',
            'is_compressed' => pathinfo($filename, PATHINFO_EXTENSION) === 'gz',
            'storage_device' => 'local'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Backup importado exitosamente desde USB',
            'backup' => $backup
        ]);
    }

    /**
     * Listar archivos en USB
     */
    public function listUSBFiles(string $driveLetter)
    {
        try {
            $usbPath = $driveLetter . '\\backups\\';
            $files = [];

            if (!is_dir($usbPath)) {
                return response()->json([
                    'success' => true,
                    'files' => [],
                    'message' => 'No existe carpeta de backups en el USB'
                ]);
            }

            $directory = new \DirectoryIterator($usbPath);

            foreach ($directory as $file) {
                if (!$file->isDot() && $file->isFile()) {
                    $filename = $file->getFilename();
                    $isBackup = preg_match('/\.(sql|gz|zip)$/', $filename);

                    $files[] = [
                        'name' => $filename,
                        'size' => $file->getSize(),
                        'modified' => $file->getMTime(),
                        'is_backup' => $isBackup
                    ];
                }
            }

            // Ordenar por fecha (más reciente primero)
            usort($files, function ($a, $b) {
                return $b['modified'] <=> $a['modified'];
            });

            return response()->json([
                'success' => true,
                'files' => $files,
                'count' => count($files),
                'path' => $usbPath
            ]);
        } catch (\Exception $e) {
            \Log::error('Error listUSBFiles: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al leer archivos del USB: ' . $e->getMessage(),
                'files' => []
            ]);
        }
    }

    /**
     * Detectar tipo de backup por nombre de archivo
     */
    private function detectBackupType(string $filename): string
    {
        if (str_contains($filename, 'complete')) return 'complete';
        if (str_contains($filename, 'differential')) return 'differential';
        if (str_contains($filename, 'incremental')) return 'incremental';
        return 'complete'; // Por defecto
    }

    public function openFolder()
    {
        try {
            // Obtener la ruta de backups desde la configuración
            // Puedes ajustar esta ruta según donde guardes tus backups
            $backupPath = storage_path('app/backups');

            // Verificar si la carpeta existe, si no, crearla
            if (!file_exists($backupPath)) {
                mkdir($backupPath, 0755, true);
            }

            // Comando para abrir el explorador de archivos (Windows)
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                // Windows: usar explorer
                $command = sprintf('explorer "%s"', $backupPath);
                exec($command);
            } else {
                // Linux/Mac: usar xdg-open para abrir el gestor de archivos
                $command = sprintf('xdg-open "%s"', $backupPath);
                exec($command);
            }

            return response()->json([
                'success' => true,
                'message' => 'Carpeta de backups abierta en el explorador',
                'path' => $backupPath
            ]);
        } catch (\Exception $e) {
            Log::error('Error al abrir carpeta de backups: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error al abrir la carpeta: ' . $e->getMessage()
            ], 500);
        }
    }
    
}