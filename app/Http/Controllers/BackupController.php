<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    protected $backupService;

    public function __construct(BackupService $backupService)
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

        $backups = $query->paginate(20);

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
     * Crear backup manualmente
     */
    public function create(Request $request)
    {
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
            return redirect()->route('admin.backups.index')
                ->with('success', $result['message']);
        } else {
            return redirect()->route('admin.backups.index')
                ->with('error', $result['message']);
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

        return Storage::disk('backups')->download($backup->filename);
    }

    /**
     * Restaurar backup
     */
    public function restore(Backup $backup)
    {
        // Verificar que sea un backup completo para restauración
        if ($backup->type !== 'complete') {
            return redirect()->route('admin.backups.index')
                ->with('warning', 'Solo se pueden restaurar backups completos. Para restaurar desde diferenciales o incrementales, primero restaure el último backup completo.');
        }

        $result = $this->backupService->restoreBackup($backup);

        if ($result['success']) {
            return redirect()->route('admin.backups.index')
                ->with('success', $result['message']);
        } else {
            return redirect()->route('admin.backups.index')
                ->with('error', $result['message']);
        }
    }

    /**
     * Eliminar backup
     */
    public function destroy(Backup $backup)
    {
        try {
            if ($backup->deleteFile()) {
                $backup->delete();
                return redirect()->route('admin.backups.index')
                    ->with('success', 'Backup eliminado correctamente');
            } else {
                return redirect()->route('admin.backups.index')
                    ->with('error', 'No se pudo eliminar el archivo de backup');
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.backups.index')
                ->with('error', 'Error al eliminar backup: ' . $e->getMessage());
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
                'backup_date' => $backup->backup_date->format('d/m/Y H:i:s'),
                'expires_at' => $backup->expires_at ? $backup->expires_at->format('d/m/Y H:i:s') : 'No expira',
                'status' => $backup->status,
                'is_expired' => $backup->isExpired(),
                'file_exists' => $backup->fileExists(),
                'created_at' => $backup->created_at->format('d/m/Y H:i:s')
            ]
        ]);
    }

    /**
     * Obtener estadísticas en tiempo real
     */
    public function stats()
    {
        $diskUsage = $this->getDiskUsage();

        return response()->json([
            'success' => true,
            'stats' => [
                'disk_total' => round($diskUsage['total'] / 1024 / 1024, 2) . ' MB',
                'disk_used' => round($diskUsage['used'] / 1024 / 1024, 2) . ' MB',
                'disk_free' => round($diskUsage['free'] / 1024 / 1024, 2) . ' MB',
                'disk_percent' => $diskUsage['percent'],
                'backup_count' => Backup::count(),
                'last_backup' => Backup::latest('backup_date')->value('backup_date'),
                'next_scheduled' => $this->getNextScheduledBackup()
            ]
        ]);
    }

    /**
     * Calcular uso de disco
     */
    private function getDiskUsage(): array
    {
        $path = storage_path('app/backups');
        $total = disk_total_space($path);
        $free = disk_free_space($path);
        $used = $total - $free;

        return [
            'total' => $total,
            'used' => $used,
            'free' => $free,
            'percent' => $total > 0 ? round(($used / $total) * 100, 2) : 0
        ];
    }

    /**
     * Obtener próxima backup programado
     */
    private function getNextScheduledBackup(): string
    {
        // Lógica para calcular próximo backup basado en la configuración
        // Esta es una implementación simplificada
        return 'Próximo incremental: ' . now()->addHours(6)->format('H:i');
    }
}
