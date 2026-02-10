<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BackupSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'backup_complete_schedule',
                'value' => '0 2 * * 0', // Domingo 02:00
                'description' => 'Programación backup completo (cron)'
            ],
            [
                'key' => 'backup_differential_schedule',
                'value' => '0 23 * * *', // Diario 23:00
                'description' => 'Programación backup diferencial'
            ],
            [
                'key' => 'backup_incremental_schedule',
                'value' => '0 */6 * * *', // Cada 6 horas
                'description' => 'Programación backup incremental'
            ],
            [
                'key' => 'backup_complete_retention_days',
                'value' => '30',
                'description' => 'Días de retención backup completo'
            ],
            [
                'key' => 'backup_differential_retention_days',
                'value' => '15',
                'description' => 'Días de retención backup diferencial'
            ],
            [
                'key' => 'backup_incremental_retention_days',
                'value' => '7',
                'description' => 'Días de retención backup incremental'
            ],
            [
                'key' => 'backup_max_file_size_mb',
                'value' => '100',
                'description' => 'Tamaño máximo por archivo (MB)'
            ],
            [
                'key' => 'backup_compress_files',
                'value' => 'true',
                'description' => 'Comprimir archivos de backup'
            ],
            [
                'key' => 'backup_enabled',
                'value' => 'true',
                'description' => 'Habilitar sistema de backups'
            ],
            [
                'key' => 'last_complete_backup',
                'value' => null,
                'description' => 'Fecha del último backup completo'
            ],
            [
                'key' => 'last_differential_backup',
                'value' => null,
                'description' => 'Fecha del último backup diferencial'
            ],
            [
                'key' => 'last_incremental_backup',
                'value' => null,
                'description' => 'Fecha del último backup incremental'
            ]
        ];

        foreach ($settings as $setting) {
            DB::table('backup_settings')->updateOrInsert(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}