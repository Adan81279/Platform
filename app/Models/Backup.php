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
        'is_compressed'
    ];

    protected $casts = [
        'tables_list' => 'array',
        'backup_date' => 'datetime',
        'expires_at' => 'datetime',
        'is_compressed' => 'boolean',
        'size_mb' => 'float'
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
     * Verificar si el backup existe físicamente
     */
    public function fileExists(): bool
    {
        return Storage::disk('backups')->exists($this->filename);
    }

    /**
     * Obtener la ruta completa del archivo
     */
    public function getFullPath(): string
    {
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
        if ($this->fileExists()) {
            return Storage::disk('backups')->delete($this->filename);
        }
        return false;
    }
}