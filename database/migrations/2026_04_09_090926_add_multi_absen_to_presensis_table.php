<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        Schema::table('presensis', function (Blueprint $table) {
            // Kolom untuk Absen Siang (Selesai Istirahat)
            $table->time('waktu_siang')->nullable();
            $table->string('foto_siang')->nullable();
            $table->string('status_siang')->nullable();
            $table->string('alasan_siang')->nullable();

            // Kolom untuk Absen Pulang
            $table->time('waktu_pulang')->nullable();
            $table->string('foto_pulang')->nullable();
            $table->string('status_pulang')->nullable();
            $table->string('alasan_pulang_cepat')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('presensis', function (Blueprint $table) {
            $table->dropColumn(['waktu_siang', 'foto_siang', 'status_siang', 'alasan_siang', 'waktu_pulang', 'foto_pulang', 'status_pulang', 'alasan_pulang_cepat']);
        });
    }

   
};
