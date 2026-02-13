<?php

namespace App\Jobs;

use App\Models\Backup;
use App\Services\BackupService;
use App\Services\USBManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class BackupToUSBJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300; // 5 minutos
    public $tries = 3;     // 3 intentos
    public $backoff = [60, 120, 300]; // Espera entre intentos

    protected $driveLetter;
    protected $backupType;
    protected $backupId;

    /**
     * Create a new job instance.
     */
    public function __construct(string $driveLetter, string $backupType, ?int $backupId = null)
    {
        $this->driveLetter = $driveLetter;
        $this->backupType = $backupType;
        $this->backupId = $backupId;
    }

    /**
     * Execute the job.
     */
    public function handle(BackupService $backupService, USBManager $usbManager): void
    {
        Log::info('Iniciando BackupToUSBJob', [
            'drive' => $this->driveLetter,
            'type' => $this->backupType,
            'backup_id' => $this->backupId,
            'attempt' => $this->attempts()
        ]);

        try {
            // Verificar que el USB sigue conectado
            $driveInfo = $usbManager->getDriveInfo($this->driveLetter);
            
            if (!$driveInfo['is_writable']) {
                throw new \Exception("USB no disponible o no escribible: {$this->driveLetter}");
            }

            // Si se proporcionó un backup específico, sincronizarlo
            if ($this->backupId) {
                $backup = Backup::find($this->backupId);
                
                if (!$backup || !$backup->fileExists()) {
                    throw new \Exception("Backup no encontrado: {$this->backupId}");
                }

                $sourcePath = $backup->getFullPath();
                $filename = $backup->filename;
                
                $copied = $usbManager->copyToUSB($sourcePath, $this->driveLetter, $filename);
                
                if (!$copied) {
                    throw new \Exception("Error al copiar backup a USB");
                }

                // Crear registro del backup en USB
                $usbBackup = $backup->replicate();
                $usbBackup->storage_device = 'usb';
                $usbBackup->usb_drive_letter = $this->driveLetter;
                $usbBackup->usb_drive_name = $driveInfo['name'];
                $usbBackup->save();

                Log::info('Backup sincronizado exitosamente a USB', [
                    'drive' => $this->driveLetter,
                    'filename' => $filename
                ]);
                
            } else {
                // Crear backup nuevo directamente en USB
                $result = match($this->backupType) {
                    'complete' => $backupService->createCompleteBackupToUSB($this->driveLetter),
                    'differential' => $backupService->createDifferentialBackupToUSB($this->driveLetter),
                    'incremental' => $backupService->createIncrementalBackupToUSB($this->driveLetter),
                    default => throw new \Exception("Tipo de backup inválido: {$this->backupType}")
                };

                if (!$result['success']) {
                    throw new \Exception($result['message']);
                }

                Log::info('Backup creado exitosamente en USB', [
                    'drive' => $this->driveLetter,
                    'type' => $this->backupType,
                    'backup_id' => $result['backup']->id ?? null
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error en BackupToUSBJob', [
                'drive' => $this->driveLetter,
                'error' => $e->getMessage(),
                'attempt' => $this->attempts()
            ]);

            // Re-lanzar la excepción para que el job falle y se reintente
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('BackupToUSBJob falló después de todos los intentos', [
            'drive' => $this->driveLetter,
            'type' => $this->backupType,
            'error' => $exception->getMessage()
        ]);
    }
}