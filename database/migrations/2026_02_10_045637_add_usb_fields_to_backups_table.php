<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('backups', function (Blueprint $table) {
            $table->enum('storage_device', ['local', 'usb'])->default('local')->after('is_compressed');
            $table->string('usb_drive_letter', 5)->nullable()->after('storage_device');
            $table->string('usb_drive_name')->nullable()->after('usb_drive_letter');
            $table->string('usb_serial_number')->nullable()->after('usb_drive_name');
            
            // Índices para búsquedas por dispositivo
            $table->index('storage_device');
            $table->index('usb_drive_letter');
        });
    }

    public function down(): void
    {
        Schema::table('backups', function (Blueprint $table) {
            $table->dropIndex(['storage_device']);
            $table->dropIndex(['usb_drive_letter']);
            $table->dropColumn([
                'storage_device',
                'usb_drive_letter',
                'usb_drive_name',
                'usb_serial_number'
            ]);
        });
    }
};