<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function submitSelfie(Request $request) 
{
    $request->validate([
        'foto_selfie' => 'required|image|max:2048',
    ]);

    $user = auth()->user();
    $hariIni = now()->format('Y-m-d');

    // Simpan foto ke folder public/uploads/selfie
    $imageName = time() . '_' . $user->id . '.jpg';
    $request->file('foto_selfie')->move(public_path('uploads/selfie'), $imageName);

    // Simpan data presensi
    Presensi::create([
        'user_id' => $user->id,
        'tanggal' => $hariIni,
        'waktu_selfie' => now()->format('H:i:s'),
        'foto_selfie' => $imageName,
        'alasan_terlambat' => $request->alasan_terlambat, // Diambil dari pop-up tadi
        'status' => 'pending_scan'
    ]);

    return redirect()->route('user.idcard')->with('success', 'Selfie berhasil! Sekarang tunjukkan QR ke Admin.');
}//
}
