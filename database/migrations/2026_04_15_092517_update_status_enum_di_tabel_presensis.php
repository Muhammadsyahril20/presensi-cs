<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Memaksa database untuk menerima kata 'izin' di kolom status
        DB::statement("ALTER TABLE presensis MODIFY COLUMN status ENUM('pending_scan', 'selesai', 'izin', 'alfa') DEFAULT 'pending_scan'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE presensis MODIFY COLUMN status ENUM('pending_scan', 'selesai') DEFAULT 'pending_scan'");
    }
};