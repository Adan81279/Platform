<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BackupService;

class BackupDifferential extends Command
{
    protected $signature = 'backup:differential';
    protected $description = 'Create a differential database backup';
    
    public function handle(BackupService $backupService)
    {
        $this->info('Starting differential backup...');
        
        $result = $backupService->createDifferentialBackup();
        
        if ($result['success']) {
            $this->info('Differential backup created successfully!');
            $this->info('File: ' . $result['backup']->filename);
            $this->info('Size: ' . $result['backup']->formatted_size);
        } else {
            $this->error('Failed to create differential backup: ' . $result['message']);
        }
        
        return $result['success'] ? 0 : 1;
    }
}