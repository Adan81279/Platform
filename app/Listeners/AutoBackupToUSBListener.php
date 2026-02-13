<?php

namespace App\Listeners;

use App\Events\USBConnected;
use App\Jobs\BackupToUSBJob;
use App\Services\BackupService;
use App\Services\USBManager;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class AutoBackupToUSBListener implements ShouldQueue
{
    protected $backupService;
    protected $usbManager;

    /**
     * Create the event listener.
     */
    public function __construct(BackupService $backupService, USBManager $usbManager)
    {
        $this->backupService = $backupService;
        $this->usbManager = $usbManager;
    }

    /**
     * Handle the event.
     */
    public function handle(USBConnected $event): void
    {
        $usbDrive = $event->usbDrive;
        $driveLetter = $usbDrive['letter'];
        
        Log::info('AutoBackupListener ejecutándose para USB: ' . $driveLetter);
        
        // Verificar si el auto-backup está habilitado globalmente
        if (!config('backup.usb.auto_backup_enabled', true)) {
            Log::info('Auto-backup deshabilitado globalmente');
            return;
        }
        
        // Verificar si este USB específico tiene auto-backup
        $shouldAutoBackup = false;
        $backupType = config('backup.usb.auto_backup_type', 'incremental');
        
        // Buscar en dispositivos conocidos
        foreach (config('backup.usb.known_devices', []) as $device) {
            if ($device['drive_letter'] === $driveLetter) {
                $shouldAutoBackup = $device['auto_backup'] ?? false;
                $backupType = $device['backup_type'] ?? $backupType;
                break;
            }
        }
        
        // Si no está en la lista de conocidos, usar configuración por defecto
        if (!$shouldAutoBackup) {
            $shouldAutoBackup = config('backup.usb.auto_backup_for_all', true);
        }
        
        if (!$shouldAutoBackup) {
            Log::info('Auto-backup deshabilitado para USB: ' . $driveLetter);
            return;
        }
        
        // Verificar espacio disponible
        $driveInfo = $this->usbManager->getDriveInfo($driveLetter);
        if ($driveInfo['free_space'] < config('backup.usb.min_free_space', 100 * 1024 * 1024)) {
            Log::warning('No hay suficiente espacio en USB para auto-backup', [
                'drive' => $driveLetter,
                'free_space' => $driveInfo['free_space']
            ]);
            return;
        }
        
        // Disparar job de backup
        BackupToUSBJob::dispatch($driveLetter, $backupType)
            ->onQueue('backups')
            ->delay(now()->addSeconds(5)); // Esperar 5 segundos para asegurar montaje completo
        
        Log::info('Auto-backup programado para USB: ' . $driveLetter, [
            'type' => $backupType
        ]);
    }
}