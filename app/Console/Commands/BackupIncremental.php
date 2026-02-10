<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BackupService;

class BackupIncremental extends Command
{
    protected $signature = 'backup:incremental';
    protected $description = 'Create an incremental database backup';
    
    public function handle(BackupService $backupService)
    {
        $this->info('Starting incremental backup...');
        
        $result = $backupService->createIncrementalBackup();
        
        if ($result['success']) {
            $this->info('Incremental backup created successfully!');
            $this->info('File: ' . $result['backup']->filename);
            $this->info('Size: ' . $result['backup']->formatted_size);
        } else {
            $this->error('Failed to create incremental backup: ' . $result['message']);
        }
        
        return $result['success'] ? 0 : 1;
    }
}