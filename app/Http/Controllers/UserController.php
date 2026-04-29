<?php

namespace App\Http\Controllers;

// === SEMUA IMPORT (USE) WAJIB DI SINI ===
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Presensi; 
use App\Models\Izin;
use Carbon\Carbon; 
use Cloudinary\Cloudinary; // <-- KITA PAKAI CORE ENGINE UTAMA CLOUDINARY
// ========================================

class UserController extends Controller
{
    // 1. Fungsi menampilkan ID Card & QR Code
    public function idCard()
    {
        $user = Auth::user();
        
        $dataQr = 'user_id:' . $user->id . '|email:' . $user->email;
        $qr_code = QrCode::size(200)->generate($dataQr);

        return view('user.idcard', compact('user', 'qr_code'));
    }

    // 2. Fungsi Halaman Menu Profil Utama
    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    // Halaman Form Edit Profil & Password
    public function editProfile()
    {
        $user = Auth::user();
        return view('user.edit-profile', compact('user'));
    }

    // Fungsi Proses Simpan Perubahan Profil
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
            'password_lama' => 'nullable|required_with:password_baru',
            'password_baru' => 'nullable|min:6|confirmed|required_with:password_lama',
        ]);

        $user->name = $request->name;

        // --- PROSES UPLOAD FOTO PROFIL KE CLOUDINARY (CORE ENGINE) ---
        if ($request->hasFile('foto_profil')) {
            // Panggil URL langsung dari .env untuk mem-bypass error config Laravel
            $cloudinaryUrl = env('CLOUDINARY_URL') ?: config('cloudinary.cloud_url');
            $cloudinary = new Cloudinary($cloudinaryUrl);
            
            // Upload ke Cloudinary
            $uploadResult = $cloudinary->uploadApi()->upload($request->file('foto_profil')->getRealPath(), [
                'folder' => 'pelindo_profil'
            ]);
            
            // Ambil URL Hijau (Secure HTTPS)
            $user->foto_profil = $uploadResult['secure_url'];
        }

        // --- PROSES UPDATE PASSWORD ---
        if ($request->filled('password_lama') || $request->filled('password_baru')) {
            if (!Hash::check($request->password_lama, $user->password)) {
                return back()->withErrors(['password_lama' => 'Password lama salah!']);
            }
            $user->password = Hash::make($request->password_baru);
        }

        $user->save();

        return redirect()->route('user.profile')->with('success', 'Profil berhasil diperbarui!');
    }

    // 3. Fungsi untuk submit foto Selfie kehadiran (CORE ENGINE)
    public function submitSelfie(Request $request)
    {
        $request->validate([
            'image_data' => 'required',
            'jenis_absen' => 'required', 
            'alasan_terlambat' => 'nullable|string'
        ]);

        $user = Auth::user();
        $hariIni = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $waktuSekarang = Carbon::now('Asia/Jakarta')->format('H:i:s');

        // --- PROSES UPLOAD FOTO SELFIE KE CLOUDINARY (CORE ENGINE) ---
        $cloudinaryUrl = env('CLOUDINARY_URL') ?: config('cloudinary.cloud_url');
        $cloudinary = new Cloudinary($cloudinaryUrl);

        // Upload Base64 JS ke Cloudinary
        $uploadResult = $cloudinary->uploadApi()->upload($request->image_data, [
            'folder' => 'pelindo_presensi'
        ]);
        
        $uploadedSelfieUrl = $uploadResult['secure_url'];

        $jenis = $request->jenis_absen;
        $alasan = $request->alasan_terlambat;

        // Simpan Link Cloudinary ($uploadedSelfieUrl) ke Database
        if ($jenis === 'pagi') {
            Presensi::create([
                'user_id' => $user->id, 
                'tanggal' => $hariIni,
                'waktu_selfie' => $waktuSekarang, 
                'foto_selfie' => $uploadedSelfieUrl, 
                'status' => 'pending_scan', 
                'alasan_terlambat' => $alasan
            ]);
        } elseif ($jenis === 'siang') {
            $presensi = Presensi::where('user_id', $user->id)->where('tanggal', $hariIni)->first();
            if ($presensi) {
                $presensi->update([
                    'waktu_siang' => $waktuSekarang, 
                    'foto_siang' => $uploadedSelfieUrl, 
                    'status_siang' => 'pending_scan', 
                    'alasan_siang' => $alasan
                ]);
            }
        } elseif ($jenis === 'pulang') {
            $presensi = Presensi::where('user_id', $user->id)->where('tanggal', $hariIni)->first();
            if ($presensi) {
                $presensi->update([
                    'waktu_pulang' => $waktuSekarang, 
                    'foto_pulang' => $uploadedSelfieUrl, 
                    'status_pulang' => 'pending_scan', 
                    'alasan_pulang_cepat' => $alasan
                ]);
            }
        }

        return redirect('/my-idcard')->with('success', 'Selfie ' . ucfirst($jenis) . ' berhasil! Tunjukkan QR ke Admin.');
    }

    // 4. Halaman Beranda User
    public function beranda()
    {
        $user = Auth::user();
        $hariIni = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        
        $absenHariIni = Presensi::where('user_id', $user->id)
                                ->where('tanggal', $hariIni)
                                ->first();

        return view('user.beranda', compact('user', 'absenHariIni'));
    }

    // 6. Halaman Riwayat Presensi
    // 6. Halaman Riwayat Presensi
   // 6. Halaman Riwayat Presensi
    public function riwayat(Request $request)
    {
        $user = Auth::user();
        Carbon::setLocale('id');
        
        $month = $request->query('month', Carbon::now('Asia/Jakarta')->month);
        $year = $request->query('year', Carbon::now('Asia/Jakarta')->year);
        
        $now = Carbon::createFromDate($year, $month, 1, 'Asia/Jakarta');
        $namaBulan = $now->translatedFormat('F Y'); 

        $presensiBulanIni = Presensi::where('user_id', $user->id)
            ->whereMonth('tanggal', $month)
            ->whereYear('tanggal', $year)
            ->get();

        $presensiByDate = $presensiBulanIni->keyBy(function($item) {
            return (int) Carbon::parse($item->tanggal)->format('j'); 
        });

        // Hitung Hadir & Izin
        $hadir = $presensiBulanIni->whereIn('status', ['pending_scan', 'selesai'])->count();
        $izin = $presensiBulanIni->where('status', 'izin')->count();
        
        // Hitung Alfa Cerdas (Hari kerja yang sudah lewat tapi tidak ada absen)
        $alfa = 0;
        $hariIniReal = Carbon::now('Asia/Jakarta')->startOfDay();
        
        for ($i = 1; $i <= $now->daysInMonth; $i++) {
            $tanggalLoop = Carbon::createFromDate($year, $month, $i, 'Asia/Jakarta')->startOfDay();
            
            // Jika tanggal sudah lewat, bukan Sabtu/Minggu, dan tidak ada di database presensi
            if ($tanggalLoop->lt($hariIniReal) && !$tanggalLoop->isWeekend() && !$presensiByDate->has($i)) {
                $alfa++;
            }
        }

        $daysInMonth = $now->daysInMonth; 
        $firstDayOfMonth = $now->copy()->startOfMonth()->dayOfWeek; 
        
        $prevMonth = $now->copy()->subMonth();
        $nextMonth = $now->copy()->addMonth();

        return view('user.riwayat', compact(
            'user', 'hadir', 'izin', 'alfa', 'namaBulan', 
            'daysInMonth', 'firstDayOfMonth', 'presensiByDate', 'now', 'prevMonth', 'nextMonth'
        ));
    }
    // 7. Halaman Form Buat Izin
    public function izin()
    {
        return view('user.izin');
    }

    // 8. Proses Submit Izin
   // 8. Proses Submit Izin (Menggunakan Core Engine Cloudinary)
    public function submitIzin(Request $request)
    {
        $request->validate([
            'jenis_izin' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'required|string',
            'bukti_foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $buktiUrl = null;
        if ($request->hasFile('bukti_foto')) {
            // Bypass Wrapper bawaan dan gunakan Core Engine Utamanya langsung
            $cloudinaryUrl = env('CLOUDINARY_URL') ?: config('cloudinary.cloud_url');
            
            // Inisiasi mesin Cloudinary
            $cloudinary = new \Cloudinary\Cloudinary($cloudinaryUrl);
            
            // Upload ke folder pelindo_izin
            $uploadResult = $cloudinary->uploadApi()->upload($request->file('bukti_foto')->getRealPath(), [
                'folder' => 'pelindo_izin'
            ]);
            
            // Ambil URL suksesnya
            $buktiUrl = $uploadResult['secure_url'];
        }

        \App\Models\Izin::create([
            'user_id' => Auth::id(),
            'jenis_izin' => $request->jenis_izin,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'keterangan' => $request->keterangan,
            'bukti_foto' => $buktiUrl,
            'status' => 'pending'
        ]);

        return redirect()->route('user.beranda')->with('success', 'Pengajuan izin berhasil dikirim! Menunggu persetujuan Admin.');
    }
    // 9. Halaman Riwayat Izin User
    public function riwayatIzin()
    {
        $user = Auth::user();
        // Ambil data izin milik user yang sedang login, urutkan dari yang terbaru
        $izins = \App\Models\Izin::where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        
        return view('user.riwayat-izin', compact('user', 'izins'));
    }

    // 10. Fitur Batalkan Izin oleh User
    public function batalkanIzin($id)
    {
        // Cari data izin milik user ini
        $izin = \App\Models\Izin::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        // Pastikan hanya bisa dibatalkan jika statusnya masih 'pending'
        if ($izin->status === 'pending') {
            $izin->delete(); // Hapus pengajuannya dari database
            return back()->with('success', 'Pengajuan izin berhasil dibatalkan dan dihapus.');
        }
        
        return back()->with('error', 'Izin yang sudah diproses Admin tidak dapat dibatalkan.');
    }
}