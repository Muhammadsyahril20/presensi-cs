<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    use HasFactory;

    // Ini fungsinya agar semua kolom di tabel izins bisa diisi data dari form
    protected $guarded = [];

    // Ini fungsinya untuk menyambungkan tabel izins dengan tabel users
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}