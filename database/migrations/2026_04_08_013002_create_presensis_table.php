<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('presensis', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users');
    $table->date('tanggal');
    $table->time('waktu_selfie');
    $table->string('foto_selfie');
    $table->text('alasan_terlambat')->nullable(); // Disimpan di sini
    $table->enum('status', ['pending_scan', 'selesai'])->default('pending_scan');
    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presensis');
    }
};
