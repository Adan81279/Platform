<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BackupService;

class BackupCleanup extends Command
{
    protected $signature = 'backup:cleanup';
    protected $description = 'Clean up expired backups';
    
    public function handle(BackupService $backupService)
    {
        $this->info('Cleaning up expired backups...');
        
        $deletedCount = $backupService->cleanupExpiredBackups();
        
        $this->info("Deleted {$deletedCount} expired backups.");
        
        return 0;
    }
}