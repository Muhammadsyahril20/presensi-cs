<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    use HasFactory;

    // Pastikan nama tabelnya sesuai jika kamu buat plural (presensis) atau tunggal
    protected $table = 'presensis'; 
    
    // Kolom apa saja yang boleh diisi
    protected $fillable = [
        'user_id', 'tanggal', 'waktu_selfie', 'foto_selfie', 'status', 'alasan_terlambat',
        'waktu_siang', 'foto_siang', 'status_siang', 'alasan_siang',
        'waktu_pulang', 'foto_pulang', 'status_pulang', 'alasan_pulang_cepat'
    ];

    // Relasi: 1 Data Presensi dimiliki oleh 1 User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}