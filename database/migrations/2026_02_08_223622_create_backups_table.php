<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backups', function (Blueprint $table) {
            $table->id();
            $table->string('filename'); // Nombre del archivo
            $table->string('path'); // Ruta completa
            $table->enum('type', ['complete', 'differential', 'incremental']);
            $table->decimal('size_mb', 8, 2); // Tamaño en MB
            $table->string('database_name');
            $table->integer('tables_count'); // Número de tablas respaldadas
            $table->json('tables_list')->nullable(); // Lista de tablas
            $table->timestamp('backup_date')->useCurrent();
            $table->timestamp('expires_at')->nullable(); // Fecha de expiración
            $table->enum('status', ['pending', 'completed', 'failed', 'restoring'])->default('pending');
            $table->text('error_message')->nullable();
            $table->boolean('is_compressed')->default(true);
            $table->timestamps();
            
            // Índices para optimización
            $table->index('type');
            $table->index('backup_date');
            $table->index('expires_at');
            $table->index('status');
        });
        
        // Tabla para configuraciones de backup
        Schema::create('backup_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_settings');
        Schema::dropIfExists('backups');
    }
};