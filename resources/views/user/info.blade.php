@extends('layouts.app')

@section('title', 'Informasi Perusahaan')

@section('content')
<div class="bg-white rounded-xl shadow-md p-8 border border-gray-100">
    <h2 class="text-2xl font-bold text-blue-900 mb-4">Seputar Kebijakan Presensi</h2>
    <p class="text-gray-600 mb-4">
        Selamat datang di sistem presensi digital. Mohon diperhatikan beberapa hal berikut:
    </p>
    <ul class="list-disc list-inside text-gray-600 space-y-2">
        <li>Pastikan Anda melakukan presensi menggunakan QR Code pada ID Card digital ini langsung ke Admin yang bertugas.</li>
        <li>Bagi pengguna baru, sangat disarankan untuk segera mengganti password default (123456) di menu Profil demi keamanan akun Anda.</li>
        <li>Hubungi pihak IT atau Admin jika terdapat ketidaksesuaian data penempatan kerja Anda.</li>
    </ul>
</div>
@endsection