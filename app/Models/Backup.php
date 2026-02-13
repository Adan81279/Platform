<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Backup extends Model
{
    protected $fillable = [
        'filename',
        'path',
        'type',
        'size_mb',
        'database_name',
        'tables_count',
        'tables_list',
        'backup_date',
        'expires_at',
        'status',
        'error_message',
        'is_compressed',
        'storage_device',       // 'local' o 'usb'
        'usb_drive_letter',     // Ej: 'D:', 'E:', etc.
        'usb_drive_name',       // Nombre del dispositivo USB
        'usb_serial_number',    // Serial único del USB
    ];

    protected $casts = [
        'tables_list' => 'array',
        'backup_date' => 'datetime',
        'expires_at' => 'datetime',
        'is_compressed' => 'boolean',
        'size_mb' => 'float',
        'storage_device' => 'string',
    ];

    /**
     * Scope para filtrar por tipo de backup
     */
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope para backups válidos (no expirados)
     */
    public function scopeValid($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }

    /**
     * Scope para backups completados exitosamente
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope para backups en USB
     */
    public function scopeOnUsb($query)
    {
        return $query->where('storage_device', 'usb');
    }

    /**
     * Scope para backups locales
     */
    public function scopeOnLocal($query)
    {
        return $query->where('storage_device', 'local');
    }

    /**
     * Verificar si el backup existe físicamente
     */
    public function fileExists(): bool
    {
        if ($this->storage_device === 'usb' && $this->usb_drive_letter) {
            $usbPath = $this->usb_drive_letter . '\\backups\\' . $this->filename;
            return file_exists($usbPath);
        }
        
        return Storage::disk('backups')->exists($this->filename);
    }

    /**
     * Obtener la ruta completa del archivo
     */
    public function getFullPath(): string
    {
        if ($this->storage_device === 'usb' && $this->usb_drive_letter) {
            // Para Windows: D:\backups\filename.sql.gz
            return $this->usb_drive_letter . '\\backups\\' . $this->filename;
        }
        
        // Por defecto, usar almacenamiento local
        return Storage::disk('backups')->path($this->filename);
    }

    /**
     * Obtener tamaño formateado
     */
    public function getFormattedSizeAttribute(): string
    {
        if ($this->size_mb < 1) {
            return round($this->size_mb * 1024, 2) . ' KB';
        }
        return round($this->size_mb, 2) . ' MB';
    }

    /**
     * Obtener tipo formateado
     */
    public function getFormattedTypeAttribute(): string
    {
        $types = [
            'complete' => 'Completo',
            'differential' => 'Diferencial',
            'incremental' => 'Incremental'
        ];
        return $types[$this->type] ?? $this->type;
    }

    /**
     * Verificar si el backup ha expirado
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Eliminar el archivo físico
     */
    public function deleteFile(): bool
    {
        if ($this->storage_device === 'usb' && $this->usb_drive_letter) {
            $usbPath = $this->usb_drive_letter . '\\backups\\' . $this->filename;
            if (file_exists($usbPath)) {
                return unlink($usbPath);
            }
            return false;
        }
        
        return Storage::disk('backups')->delete($this->filename);
    }
}