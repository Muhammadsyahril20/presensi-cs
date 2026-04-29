@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<div class="min-h-screen bg-[#f8fafc] pb-10"> 
    
    <!-- Header Minimalis -->
    <div class="mb-10 pt-4">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Dashboard Overview</h1>
        <p class="text-sm text-gray-500 mt-1.5 font-medium">Pantau aktivitas presensi dan kelola data CS hari ini.</p>
    </div>

    <!-- Grid Statistik Cepat -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        
        <!-- Stat Card 1 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.04)] flex items-center justify-between group hover:shadow-[0_8px_25px_-5px_rgba(0,0,0,0.08)] transition-all duration-300">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Total Akun CS</p>
                <h2 class="text-4xl font-black text-gray-800">{{ $total_cs }}</h2>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-users"></i>
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.04)] flex items-center justify-between group hover:shadow-[0_8px_25px_-5px_rgba(0,0,0,0.08)] transition-all duration-300">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Status Sistem</p>
                <h2 class="text-2xl font-black text-emerald-500 mt-2">Online</h2>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.04)] flex items-center justify-between group hover:shadow-[0_8px_25px_-5px_rgba(0,0,0,0.08)] transition-all duration-300">
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Tanggal Hari Ini</p>
                <h2 class="text-xl font-black text-gray-800 mt-2">{{ \Carbon\Carbon::now('Asia/Jakarta')->format('d M Y') }}</h2>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-500 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-calendar-day"></i>
            </div>
        </div>

    </div>

    <!-- Akses Cepat Minimalis -->
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-lg font-bold text-gray-900 tracking-tight">Akses Cepat</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Menu 1 -->
        <a href="{{ route('admin.scan') }}" class="group bg-white rounded-3xl p-7 border border-gray-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.04)] hover:shadow-lg transition-all duration-300 flex flex-col items-start relative overflow-hidden hover:-translate-y-1">
            <!-- Background Icon (Watermark) -->
            <div class="absolute -right-6 -top-6 text-blue-50 opacity-40 group-hover:scale-150 group-hover:rotate-12 transition-transform duration-700">
                <i class="fas fa-qrcode text-9xl"></i>
            </div>
            
            <div class="w-12 h-12 rounded-xl bg-[#005bb5] text-white flex items-center justify-center text-xl mb-5 relative z-10 shadow-md">
                <i class="fas fa-camera"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 relative z-10 group-hover:text-[#005bb5] transition-colors">Scan QR Presensi</h3>
            <p class="text-xs text-gray-500 mt-2 relative z-10 leading-relaxed font-medium">Buka kamera utama untuk konfirmasi 3 Sesi absen CS secara instan.</p>
        </a>

        <!-- Menu 2 -->
        <a href="{{ route('admin.rekap') }}" class="group bg-white rounded-3xl p-7 border border-gray-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.04)] hover:shadow-lg transition-all duration-300 flex flex-col items-start relative overflow-hidden hover:-translate-y-1">
            <div class="absolute -right-6 -top-6 text-emerald-50 opacity-40 group-hover:scale-150 group-hover:rotate-12 transition-transform duration-700">
                <i class="fas fa-chart-pie text-9xl"></i>
            </div>
            
            <div class="w-12 h-12 rounded-xl bg-emerald-500 text-white flex items-center justify-center text-xl mb-5 relative z-10 shadow-md">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 relative z-10 group-hover:text-emerald-600 transition-colors">Rekap Kehadiran</h3>
            <p class="text-xs text-gray-500 mt-2 relative z-10 leading-relaxed font-medium">Pantau data Tepat Waktu, Terlambat, dan Pulang Cepat beserta alasannya.</p>
        </a>

        <!-- Menu 3 -->
        <a href="{{ route('admin.users') }}" class="group bg-white rounded-3xl p-7 border border-gray-100 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.04)] hover:shadow-lg transition-all duration-300 flex flex-col items-start relative overflow-hidden hover:-translate-y-1">
            <div class="absolute -right-6 -top-6 text-orange-50 opacity-40 group-hover:scale-150 group-hover:rotate-12 transition-transform duration-700">
                <i class="fas fa-user-shield text-9xl"></i>
            </div>
            
            <div class="w-12 h-12 rounded-xl bg-orange-500 text-white flex items-center justify-center text-xl mb-5 relative z-10 shadow-md">
                <i class="fas fa-users-cog"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 relative z-10 group-hover:text-orange-600 transition-colors">Kelola Data CS</h3>
            <p class="text-xs text-gray-500 mt-2 relative z-10 leading-relaxed font-medium">Tambah akun baru, atur penempatan, atau hapus data Customer Service.</p>
        </a>

    </div>
</div>
@endsection