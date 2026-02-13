<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\Console\Commands\MonitorUSBCommand::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // $schedule->command('inspire')->hourly();

        // Verificar USBs cada minuto
        $schedule->command('usb:monitor --daemon --interval=10')
            ->everyMinute()
            ->withoutOverlapping();

        // Backup completo - Domingo 02:00
        $schedule->command('backup:complete')
            ->weeklyOn(0, '02:00')
            ->description('Weekly complete backup');

        // Backup diferencial - Diario 23:00
        $schedule->command('backup:differential')
            ->dailyAt('23:00')
            ->description('Daily differential backup');

        // Backup incremental - Cada 6 horas
        $schedule->command('backup:incremental')
            ->cron('0 */6 * * *')
            ->description('Incremental backup every 6 hours');

        // Limpieza diaria de backups expirados
        $schedule->command('backup:cleanup')
            ->dailyAt('01:00')
            ->description('Clean up expired backups');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
