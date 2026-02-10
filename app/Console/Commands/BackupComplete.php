<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BackupService;

class BackupComplete extends Command
{
    protected $signature = 'backup:complete';
    protected $description = 'Create a complete database backup';
    
    public function handle(BackupService $backupService)
    {
        $this->info('Starting complete backup...');
        
        $result = $backupService->createCompleteBackup();
        
        if ($result['success']) {
            $this->info('Complete backup created successfully!');
            $this->info('File: ' . $result['backup']->filename);
            $this->info('Size: ' . $result['backup']->formatted_size);
        } else {
            $this->error('Failed to create complete backup: ' . $result['message']);
        }
        
        return $result['success'] ? 0 : 1;
    }
}