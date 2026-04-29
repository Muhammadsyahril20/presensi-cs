<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Presensi;
use Carbon\Carbon;
use App\Models\Izin;
use Carbon\CarbonPeriod;

class AdminController extends Controller
{
    public function index()
    {
        // Menghitung total CS (selain admin) untuk ditampilkan di dashboard
        $total_cs = User::where('email', '!=', 'admin@pelindo.com')->count();
        
        return view('admin.dashboard', compact('total_cs'));
    }

    // 1. Fungsi untuk nampilin halaman Kelola User
    public function users()
    {
        // Ambil semua data user selain admin
        $users = User::where('email', '!=', 'admin@pelindo.com')->get();
        return view('admin.users.index', compact('users'));
    }

    // 2. Fungsi untuk nampilin halaman Kamera Scanner QR
    public function scanQR()
    {
        return view('admin.scan');
    }

    // 3. Fungsi untuk nampilin Rekap Presensi hari ini
    // 3. Fungsi untuk nampilin Rekap Presensi (Dengan Filter Tanggal)
  // 3. Fungsi untuk nampilin Rekap Presensi (Dengan Filter & Statistik Dinamis)
    // 1. Fungsi Rekap Harian (Hitungan Sudah Diperbaiki)
    public function rekap(Request $request)
    {
        $tanggal = $request->tanggal ?? \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $rekap = \App\Models\Presensi::with('user')->where('tanggal', $tanggal)->get();

        // FILTER: Hanya hitung yang statusnya 'pending_scan' atau 'selesai' sebagai Hadir
        $dataHadir = $rekap->whereIn('status', ['pending_scan', 'selesai']);
        
        $totalHadir = $dataHadir->count();
        
        // Hitung Terlambat hanya dari anak yang Hadir
        $terlambat = $dataHadir->filter(function($item) {
            return $item->waktu_selfie && \Carbon\Carbon::parse($item->waktu_selfie)->format('H:i:s') > '08:00:59';
        })->count();
        
        $tepatWaktu = $totalHadir - $terlambat;

        return view('admin.rekap', compact('rekap', 'tanggal', 'totalHadir', 'tepatWaktu', 'terlambat'));
    }

    // 2. Fungsi Rekap Bulanan Baru
    public function rekapBulanan(Request $request)
    {
        $bulan = $request->bulan ?? \Carbon\Carbon::now('Asia/Jakarta')->format('m');
        $tahun = $request->tahun ?? \Carbon\Carbon::now('Asia/Jakarta')->format('Y');

        // Ambil semua user (Misal: User dengan ID selain 1 karena ID 1 biasanya Admin Utama)
        $users = \App\Models\User::where('id', '!=', 1)->get(); 
        
        $rekapBulanan = [];
        $hariIniReal = \Carbon\Carbon::now('Asia/Jakarta')->startOfDay();
        $daysInMonth = \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->daysInMonth;

        foreach($users as $user) {
            $presensiUser = \App\Models\Presensi::where('user_id', $user->id)
                                ->whereMonth('tanggal', $bulan)
                                ->whereYear('tanggal', $tahun)
                                ->get();
            
            $hadir = $presensiUser->whereIn('status', ['pending_scan', 'selesai'])->count();
            $izin = $presensiUser->where('status', 'izin')->count();
            
            // Hitung Alfa (Cerdas)
            $alfa = 0;
            $presensiByDate = $presensiUser->keyBy(function($item) {
                return (int) \Carbon\Carbon::parse($item->tanggal)->format('j');
            });

            for ($i = 1; $i <= $daysInMonth; $i++) {
                $tanggalLoop = \Carbon\Carbon::createFromDate($tahun, $bulan, $i, 'Asia/Jakarta')->startOfDay();
                // Jika sudah lewat, bukan weekend, dan tidak ada data absen
                if ($tanggalLoop->lt($hariIniReal) && !$tanggalLoop->isWeekend() && !$presensiByDate->has($i)) {
                    $alfa++;
                }
            }
            // Tambah dengan data alfa dari database jika ada
            $alfa += $presensiUser->where('status', 'alfa')->count();

            $rekapBulanan[] = [
                'user' => $user,
                'hadir' => $hadir,
                'izin' => $izin,
                'alfa' => $alfa
            ];
        }

        return view('admin.rekap-bulanan', compact('rekapBulanan', 'bulan', 'tahun'));
    }

    // Fungsi untuk memproses form tambah user dari Admin
    public function storeUser(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'penempatan' => 'required|string|max:255',
        ]);

        // 2. Simpan ke Database
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'penempatan' => $request->penempatan,
            'password' => bcrypt('123456'), // Password default
        ]);

        // 3. Kembali dengan pesan sukses
        return redirect()->route('admin.users')->with('success', 'Akun CS berhasil dibuat!');
    }

    // Fungsi Utama: Proses Scan QR dari AJAX
    public function processScanQR(Request $request)
    {
        $qrData = $request->qr_code_data;
        preg_match('/user_id:(\d+)/', $qrData, $matches);
        
        if (empty($matches[1])) return response()->json(['status' => 'error', 'message' => 'Format QR tidak valid!']);
        
        $userId = $matches[1];
        $hariIni = \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $presensi = \App\Models\Presensi::where('user_id', $userId)->where('tanggal', $hariIni)->first();
                        
        if (!$presensi) return response()->json(['status' => 'error', 'message' => 'User belum Selfie Absen Pagi!']);

        // CEK SECARA BERURUTAN MANA YANG PENDING
        $sesi = '';
        if ($presensi->status === 'pending_scan') {
            $presensi->update(['status' => 'selesai']);
            $sesi = 'Pagi';
        } elseif ($presensi->status_siang === 'pending_scan') {
            $presensi->update(['status_siang' => 'selesai']);
            $sesi = 'Siang (Selesai Istirahat)';
        } elseif ($presensi->status_pulang === 'pending_scan') {
            $presensi->update(['status_pulang' => 'selesai']);
            $sesi = 'Pulang';
        } else {
            return response()->json(['status' => 'error', 'message' => 'Semua sesi presensi hari ini sudah dikonfirmasi!']);
        }
        
        return response()->json([
            'status' => 'success',
            'message' => 'Presensi ' . $sesi . ' atas nama ' . $presensi->user->name . ' dikonfirmasi.',
            'user_name' => $presensi->user->name 
        ]);
    }
    // Menampilkan halaman daftar Izin di Admin
    public function daftarIzin()
    {
        // Ambil semua data izin beserta nama usernya, urutkan dari yang terbaru
        $izins = Izin::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.izin', compact('izins'));
    }

    // Proses Setujui / Tolak Izin
    // Proses Setujui / Tolak / Batalkan Izin
    public function prosesIzin(Request $request, $id)
    {
        $izin = Izin::findOrFail($id);
        $action = $request->action; // Bisa berisi: 'disetujui', 'ditolak', atau 'batalkan'

        // JIKA ADMIN MEMBATALKAN KEPUTUSAN
        if ($action === 'batalkan') {
            // 1. Kembalikan status ke pending
            $izin->update(['status' => 'pending']);
            
            // 2. Cabut/Hapus status "Izin" dari tabel Presensi di rentang tanggal tersebut
            $period = \Carbon\CarbonPeriod::create($izin->tanggal_mulai, $izin->tanggal_selesai);
            foreach ($period as $date) {
                $tanggalStr = $date->format('Y-m-d');
                
                \App\Models\Presensi::where('user_id', $izin->user_id)
                        ->where('tanggal', $tanggalStr)
                        ->where('status', 'izin')
                        ->delete(); // Menghapus riwayat izin dari kalender
            }

            return back()->with('info', 'Keputusan berhasil dibatalkan. Status kembali ke Pending.');
        }

        // JIKA ADMIN MENYETUJUI ATAU MENOLAK
        $izin->update(['status' => $action]);

        // Jika disetujui, otomatis isi ke kalender/tabel presensi sebagai 'izin'
        if ($action === 'disetujui') {
            $period = \Carbon\CarbonPeriod::create($izin->tanggal_mulai, $izin->tanggal_selesai);
            
            foreach ($period as $date) {
                $tanggalStr = $date->format('Y-m-d');
                
                \App\Models\Presensi::updateOrCreate(
                    ['user_id' => $izin->user_id, 'tanggal' => $tanggalStr],
                    [
                        'status' => 'izin', 
                        'alasan_terlambat' => 'Status Izin/Sakit: ' . ucwords(str_replace('_', ' ', $izin->jenis_izin))
                    ]
                );
            }
        }

        return back()->with('success', 'Status pengajuan izin berhasil diperbarui!');
    }
    // 3. Fungsi Cetak Excel (Fix Carbon Type Error)
    public function exportExcel(Request $request)
    {
        // Paksa ubah (cast) data dari URL menjadi Integer (angka mutlak) agar Carbon tidak error
        $bulan = (int) ($request->bulan ?? \Carbon\Carbon::now('Asia/Jakarta')->format('m'));
        $tahun = (int) ($request->tahun ?? \Carbon\Carbon::now('Asia/Jakarta')->format('Y'));

        $users = \App\Models\User::where('id', '!=', 1)->get(); 
        $rekapBulanan = [];
        $hariIniReal = \Carbon\Carbon::now('Asia/Jakarta')->startOfDay();
        $daysInMonth = \Carbon\Carbon::createFromDate($tahun, $bulan, 1)->daysInMonth;

        // Proses menghitung data sama persis seperti rekap bulanan biasa
        foreach($users as $user) {
            $presensiUser = \App\Models\Presensi::where('user_id', $user->id)
                                ->whereMonth('tanggal', $bulan)
                                ->whereYear('tanggal', $tahun)
                                ->get();
            
            $hadir = $presensiUser->whereIn('status', ['pending_scan', 'selesai'])->count();
            $izin = $presensiUser->where('status', 'izin')->count();
            
            $alfa = 0;
            $presensiByDate = $presensiUser->keyBy(function($item) {
                return (int) \Carbon\Carbon::parse($item->tanggal)->format('j');
            });

            for ($i = 1; $i <= $daysInMonth; $i++) {
                $tanggalLoop = \Carbon\Carbon::createFromDate($tahun, $bulan, $i, 'Asia/Jakarta')->startOfDay();
                if ($tanggalLoop->lt($hariIniReal) && !$tanggalLoop->isWeekend() && !$presensiByDate->has($i)) {
                    $alfa++;
                }
            }
            $alfa += $presensiUser->where('status', 'alfa')->count();

            $rekapBulanan[] = [
                'user' => $user,
                'hadir' => $hadir,
                'izin' => $izin,
                'alfa' => $alfa
            ];
        }

        // Panggil nama bulan menggunakan integer
        $namaBulan = \Carbon\Carbon::create()->month($bulan)->translatedFormat('F');

        // Kembalikan ke View khusus Excel
        return view('admin.rekap-excel', compact('rekapBulanan', 'namaBulan', 'tahun'));
    }
    // Fungsi Menampilkan Detail 1 User dalam 1 Bulan
    public function detailBulanan($id, Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        $user = \App\Models\User::findOrFail($id);

        // Ambil semua presensi user di bulan itu dan jadikan tanggal sebagai Key-nya
        $presensi = \App\Models\Presensi::where('user_id', $id)
                        ->whereMonth('tanggal', $bulan)
                        ->whereYear('tanggal', $tahun)
                        ->get()
                        ->keyBy('tanggal');

        $namaBulan = \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F');
        $daysInMonth = \Carbon\Carbon::createFromDate((int)$tahun, (int)$bulan, 1)->daysInMonth;

        return view('admin.rekap-detail', compact('user', 'presensi', 'bulan', 'tahun', 'namaBulan', 'daysInMonth'));
    }

    // Fungsi Update / Edit Manual oleh Admin
    public function updateKehadiran(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'tanggal' => 'required|date',
            'status' => 'required'
        ]);

        // Cari data presensi atau buat baru jika hari itu dia tadinya tidak absen sama sekali (Alfa)
        $presensi = \App\Models\Presensi::firstOrNew([
            'user_id' => $request->user_id,
            'tanggal' => $request->tanggal,
        ]);

        $presensi->status = $request->status;
        
        // Update jam jika diisi oleh admin, jika tidak biarkan seperti aslinya
        if($request->waktu_selfie) $presensi->waktu_selfie = $request->tanggal . ' ' . $request->waktu_selfie . ':00';
        if($request->waktu_siang) $presensi->waktu_siang = $request->tanggal . ' ' . $request->waktu_siang . ':00';
        if($request->waktu_pulang) $presensi->waktu_pulang = $request->tanggal . ' ' . $request->waktu_pulang . ':00';

        // Jika status dirubah jadi izin/alfa, bersihkan jamnya
        if(in_array($request->status, ['izin', 'alfa'])) {
            $presensi->waktu_selfie = null;
            $presensi->waktu_siang = null;
            $presensi->waktu_pulang = null;
        }

        $presensi->save();

        return back()->with('success', 'Data presensi tanggal ' . date('d M Y', strtotime($request->tanggal)) . ' berhasil diupdate!');
    }
}