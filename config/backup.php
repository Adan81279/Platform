<?php

return [

    // Configuración de Backups 
    
    'compress' => env('BACKUP_COMPRESS', true),
    
    'retention' => [
        'complete' => env('BACKUP_COMPLETE_RETENTION', 30),
        'differential' => env('BACKUP_DIFFERENTIAL_RETENTION', 15),
        'incremental' => env('BACKUP_INCREMENTAL_RETENTION', 7),
    ],
    
    // Configuración USB 

    
    'usb' => [
        // Auto-backup al conectar USB
        'auto_backup_enabled' => env('USB_AUTO_BACKUP_ENABLED', true),
        'auto_backup_type' => env('USB_AUTO_BACKUP_TYPE', 'incremental'),
        
        // Detección
        'monitor_interval' => env('USB_MONITOR_INTERVAL', 10), // segundos
        
        // Carpetas
        'backup_folder' => 'backups',
        'temp_folder' => 'temp',
        
        // Límites
        'max_file_size' => env('USB_MAX_FILE_SIZE', 4 * 1024 * 1024 * 1024), // 4GB
        'min_free_space' => env('USB_MIN_FREE_SPACE', 100 * 1024 * 1024), // 100MB
        
        // Verificación
        'verify_checksum' => env('USB_VERIFY_CHECKSUM', true),
        
        // USB específicos con configuración especial
        'known_devices' => [
            'IDSG81' => [
                'drive_letter' => 'D:',
                'auto_backup' => true,
                'backup_type' => 'complete',
                'max_backups' => 10,
            ]
        ],
    ],
];