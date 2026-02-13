<?php

namespace App\Console\Commands;

use App\Events\USBConnected;
use App\Services\USBManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MonitorUSBCommand extends Command
{
    protected $signature = 'usb:monitor 
                            {--daemon : Ejecutar como proceso continuo}
                            {--interval=10 : Intervalo de verificación en segundos}';

    protected $description = 'Monitorea la conexión de dispositivos USB y dispara eventos';

    public function handle(USBManager $usbManager)
    {
        $this->info('🚀 Iniciando monitor USB (modo sin PowerShell)...');
        
        $interval = (int)$this->option('interval');
        $previousDrives = collect();
        
        // Cargar estado anterior
        if (Cache::has('usb_connected_drives')) {
            $previousDrives = collect(Cache::get('usb_connected_drives'));
            $this->info('📦 Estado anterior cargado desde caché');
        }
        
        do {
            try {
                // Detectar USBs actuales
                $currentDrives = $usbManager->detectUSBDrives();
                
                // Encontrar nuevos USBs
                $newDrives = $currentDrives->filter(function ($drive) use ($previousDrives) {
                    return !$previousDrives->contains('letter', $drive['letter']);
                });
                
                // Disparar eventos para cada nuevo USB
                foreach ($newDrives as $drive) {
                    $this->info('🔌 USB conectado: ' . $drive['letter'] . ' - ' . ($drive['name'] ?: 'Sin nombre'));
                    Log::info('USB conectado detectado por monitor', $drive);
                    
                    // Disparar evento
                    try {
                        event(new USBConnected($drive));
                        $this->line('   └─ Evento disparado: USBConnected');
                    } catch (\Exception $e) {
                        $this->error('   └─ Error al disparar evento: ' . $e->getMessage());
                    }
                }
                
                // Encontrar USBs removidos
                $removedDrives = $previousDrives->filter(function ($drive) use ($currentDrives) {
                    return !$currentDrives->contains('letter', $drive['letter']);
                });
                
                foreach ($removedDrives as $drive) {
                    $this->info('🔌 USB desconectado: ' . $drive['letter']);
                    Log::info('USB desconectado detectado por monitor', $drive);
                }
                
                // Guardar estado actual
                Cache::put('usb_connected_drives', $currentDrives->toArray(), now()->addMinutes(60));
                $previousDrives = $currentDrives;
                
                if ($this->option('daemon')) {
                    $this->line('⏳ Esperando ' . $interval . ' segundos...');
                    sleep($interval);
                }
                
            } catch (\Exception $e) {
                $this->error('❌ Error: ' . $e->getMessage());
                Log::error('Error en MonitorUSBCommand: ' . $e->getMessage());
                
                if ($this->option('daemon')) {
                    $this->line('⏳ Reintentando en ' . $interval . ' segundos...');
                    sleep($interval);
                }
            }
            
        } while ($this->option('daemon'));
        
        $this->info('✅ Monitor USB finalizado');
        return Command::SUCCESS;
    }
}