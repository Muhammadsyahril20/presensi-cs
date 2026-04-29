<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('presensis', function (Blueprint $table) {
            // Mengubah kolom menjadi Boleh Kosong (Nullable)
            $table->time('waktu_selfie')->nullable()->change();
            $table->string('foto_selfie')->nullable()->change();
            
            $table->time('waktu_siang')->nullable()->change();
            $table->string('foto_siang')->nullable()->change();
            
            $table->time('waktu_pulang')->nullable()->change();
            $table->string('foto_pulang')->nullable()->change();
        });
    }
};