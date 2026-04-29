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
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom penempatan setelah kolom email
            // nullable() artinya boleh kosong (berjaga-jaga untuk akun admin yang mungkin ga butuh penempatan)
            $table->string('penempatan')->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghapus kolom penempatan jika migration di-rollback
            $table->dropColumn('penempatan');
        });
    }
};