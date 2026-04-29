@extends('layouts.app')

@section('content')
<div class="px-6 py-5 flex items-center justify-between border-b border-gray-100 mb-8 sticky top-0 bg-white z-40">
    <a href="{{ route('user.beranda') }}" class="w-10 h-10 flex items-center justify-center text-gray-600 hover:text-blue-600 transition">
        <i class="fas fa-arrow-left text-lg"></i>
    </a>
    <h2 class="text-xl font-bold text-gray-900">Profil</h2>
    
    <!-- Tombol Edit di kanan atas arahkan ke form edit -->
    <a href="{{ route('user.profile.edit') }}" class="w-10 h-10 flex items-center justify-center text-blue-600 hover:bg-blue-50 rounded-full transition">
        <i class="fas fa-edit text-lg"></i>
    </a>
</div>

<!-- Alert Sukses Jika Habis Update -->
@if(session('success'))
<div class="px-6 mb-4">
    <div class="bg-green-100 text-green-700 p-3 rounded-xl text-sm font-semibold flex items-center justify-center">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
</div>
@endif

<div class="px-6 flex flex-col items-center">
    
    <!-- AREA FOTO PROFIL -->
    <div class="relative mb-6 group">
        <div class="w-32 h-32 bg-gray-100 rounded-full border-8 border-white shadow-2xl flex items-center justify-center text-blue-700 text-6xl overflow-hidden group-hover:scale-105 transition transform duration-300">
            <!-- Cek apakah user punya foto profil di database -->
            @if($user->foto_profil)
                <img src="{{ $user->foto_profil }}" class="w-full h-full object-cover" alt="Foto Profil">
            @else
                <i class="fas fa-user-tie"></i>
            @endif
        </div>
        
        <!-- Tombol Kamera arahkan ke form edit -->
        <a href="{{ route('user.profile.edit') }}" class="absolute bottom-0 right-0 bg-blue-600 text-white w-9 h-9 rounded-full flex items-center justify-center shadow-lg border-4 border-white hover:bg-blue-700 transition cursor-pointer">
            <i class="fas fa-camera text-sm"></i>
        </a>
    </div>

    <h3 class="text-2xl font-extrabold text-gray-900 tracking-tight text-center">{{ $user->name }}</h3>
    <p class="text-sm font-semibold text-blue-700 mt-1 mb-10 px-4 py-1 bg-blue-50 rounded-full">
        <i class="fas fa-building mr-1.5 text-xs opacity-70"></i>
        {{ $user->penempatan ?? 'Penempatan Umum' }}
    </p>

    <div class="w-full space-y-3 mb-12">
        
        <!-- ARAHKAN KE HALAMAN EDIT -->
        <a href="{{ route('user.profile.edit') }}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between hover:bg-blue-50/50 transition duration-300 group">
            <div class="flex items-center">
                <div class="w-11 h-11 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center text-lg mr-4 group-hover:bg-white transition">
                    <i class="fas fa-user-edit"></i>
                </div>
                <span class="font-semibold text-gray-800 text-sm">Ubah Profil</span>
            </div>
            <i class="fas fa-chevron-right text-gray-300 group-hover:text-blue-400 transition"></i>
        </a>

        <!-- ARAHKAN KE HALAMAN EDIT YANG SAMA -->
        <a href="{{ route('user.profile.edit') }}" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between hover:bg-blue-50/50 transition duration-300 group">
            <div class="flex items-center">
                <div class="w-11 h-11 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center text-lg mr-4 group-hover:bg-white transition">
                    <i class="fas fa-lock text-lg"></i>
                </div>
                <span class="font-semibold text-gray-800 text-sm">Ubah Kata Sandi</span>
            </div>
            <i class="fas fa-chevron-right text-gray-300 group-hover:text-blue-400 transition"></i>
        </a>

        <a href="#" class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between hover:bg-blue-50/50 transition duration-300 group">
            <div class="flex items-center">
                <div class="w-11 h-11 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center text-lg mr-4 group-hover:bg-white transition">
                    <i class="fas fa-file-contract"></i>
                </div>
                <span class="font-semibold text-gray-800 text-sm">Syarat dan Ketentuan</span>
            </div>
            <i class="fas fa-chevron-right text-gray-300 group-hover:text-blue-400 transition"></i>
        </a>

        <form action="{{ route('logout') }}" method="POST" id="logout-form">
            @csrf
            <button type="submit" class="w-full text-left bg-white p-5 rounded-2xl shadow-sm border border-red-50 flex items-center justify-between hover:bg-red-50 transition duration-300 group">
                <div class="flex items-center">
                    <div class="w-11 h-11 rounded-xl bg-red-50 text-red-500 flex items-center justify-center text-lg mr-4 group-hover:bg-red-100 transition">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <span class="font-semibold text-red-600 text-sm">Keluar dari Aplikasi</span>
                </div>
                <i class="fas fa-power-off text-red-200 group-hover:text-red-400 transition"></i>
            </button>
        </form>

    </div>
</div>
@endsection