@extends('layouts.app')

@section('content')
<div class="bg-white px-6 py-4 flex items-center shadow-sm relative z-20">
    <img src="{{ asset('images/pt-pelindo.png') }}" onerror="this.outerHTML='<i class=\'fas fa-ship text-2xl text-blue-700 mr-2\'></i><h1 class=\'text-blue-700 font-extrabold text-xl tracking-wider\'>PELINDO</h1>'" alt="Logo Pelindo" class="h-8 object-contain">
</div>

<div class="bg-[#1e4eb8] rounded-b-[2.5rem] px-6 pt-6 pb-20 relative text-white z-10 shadow-md">
    <div class="flex items-center">
        <div class="w-14 h-14 bg-white rounded-full overflow-hidden border-2 border-white shadow-lg flex items-center justify-center text-blue-700 text-2xl shrink-0">
            @if($user->foto_profil)
                <img src="{{ $user->foto_profil }}" class="w-full h-full object-cover" alt="Foto Profil">
            @else
                <i class="fas fa-user-tie"></i>
            @endif
        </div>
        <div class="ml-4">
            <p class="text-xs text-blue-200 mb-1">Selamat Datang,</p>
            <h2 class="text-lg font-bold leading-tight">{{ $user->name }}</h2>
            <p class="text-xs text-blue-100 mt-1">{{ $user->penempatan ?? 'Umum' }}</p>
        </div>
    </div>
</div>

<div class="px-6 md:px-8 w-full max-w-3xl mx-auto -mt-12 relative z-20">
    <div class="bg-white rounded-3xl shadow-lg py-5 px-2 md:px-6 flex justify-between items-center border border-gray-100 w-full">
        
        <div class="flex flex-col items-center w-1/3 border-r border-gray-100">
            <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center text-base mb-2 shadow-inner">
                <i class="fas fa-sign-in-alt"></i>
            </div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Pagi</p>
            <p class="font-extrabold text-gray-800 text-sm md:text-base">
                {{ $absenHariIni && $absenHariIni->waktu_selfie ? \Carbon\Carbon::parse($absenHariIni->waktu_selfie)->format('H:i') : '--:--' }} <span class="text-[9px] text-gray-400 font-normal">WIB</span>
            </p>
        </div>

        <div class="flex flex-col items-center w-1/3 border-r border-gray-100">
            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-base mb-2 shadow-inner">
                <i class="fas fa-coffee"></i>
            </div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Siang</p>
            <p class="font-extrabold text-gray-800 text-sm md:text-base">
                {{ $absenHariIni && $absenHariIni->waktu_siang ? \Carbon\Carbon::parse($absenHariIni->waktu_siang)->format('H:i') : '--:--' }} <span class="text-[9px] text-gray-400 font-normal">WIB</span>
            </p>
        </div>

        <div class="flex flex-col items-center w-1/3">
            <div class="w-10 h-10 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center text-base mb-2 shadow-inner">
                <i class="fas fa-sign-out-alt"></i>
            </div>
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Pulang</p>
            <p class="font-extrabold text-gray-800 text-sm md:text-base">
                {{ $absenHariIni && $absenHariIni->waktu_pulang ? \Carbon\Carbon::parse($absenHariIni->waktu_pulang)->format('H:i') : '--:--' }} <span class="text-[9px] text-gray-400 font-normal">WIB</span>
            </p>
        </div>

    </div>
</div>

<div class="grid grid-cols-3 gap-4 px-8 mt-8 mb-8 text-center">
    <a href="{{ route('user.riwayat') }}" class="group">
        <div class="w-14 h-14 mx-auto bg-blue-50 text-blue-500 group-hover:bg-blue-600 group-hover:text-white transition rounded-2xl flex items-center justify-center text-2xl shadow-sm mb-2">
            <i class="fas fa-history"></i>
        </div>
        <p class="text-xs font-semibold text-gray-800 group-hover:text-blue-600 transition">Riwayat</p>
    </a>

    <a href="{{ route('user.izin') }}" class="group">
        <div class="w-14 h-14 mx-auto bg-orange-50 text-orange-400 group-hover:bg-orange-500 group-hover:text-white transition rounded-2xl flex items-center justify-center text-2xl shadow-sm mb-2">
            <i class="fas fa-file-signature"></i>
        </div>
        <p class="text-xs font-semibold text-gray-800 group-hover:text-orange-500 transition">Buat Izin</p>
    </a>

    <a href="#" class="group">
        <div class="w-14 h-14 mx-auto bg-purple-50 text-purple-500 group-hover:bg-purple-600 group-hover:text-white transition rounded-2xl flex items-center justify-center text-2xl shadow-sm mb-2">
            <i class="fas fa-book"></i>
        </div>
        <p class="text-xs font-semibold text-gray-800 group-hover:text-purple-600 transition">Logbook</p>
    </a>
</div>

<div class="mt-4">
    <h3 class="font-bold text-gray-800 px-6 mb-3 text-sm">Profil Perusahaan</h3>
    <div class="flex overflow-x-auto no-scrollbar px-6 gap-4 pb-4">
        <div onclick="openModal('modal-visi')" class="min-w-[240px] h-32 bg-blue-900 rounded-2xl relative overflow-hidden shadow-sm shrink-0 flex items-end p-4 cursor-pointer hover:opacity-90 transition">
            <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?q=80&w=600&auto=format&fit=crop');"></div>
            <p class="text-white font-bold relative z-10 text-sm">Visi & Misi Pelindo</p>
        </div>
        <div onclick="openModal('modal-akhlak')" class="min-w-[240px] h-32 bg-indigo-900 rounded-2xl relative overflow-hidden shadow-sm shrink-0 flex items-end p-4 cursor-pointer hover:opacity-90 transition">
            <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=600&auto=format&fit=crop');"></div>
            <p class="text-white font-bold relative z-10 text-sm">Core Values: AKHLAK</p>
        </div>
    </div>
</div>

<div class="px-6 mt-4 pb-6">
    <h3 class="font-bold text-gray-800 mb-3 text-sm">Panduan Kerja</h3>
    
    <div onclick="openModal('modal-absensi')" class="bg-white p-4 rounded-2xl shadow-sm flex items-center mb-3 border border-gray-50 cursor-pointer hover:bg-gray-50 transition">
        <div class="w-12 h-12 bg-gray-200 rounded-xl mr-4 overflow-hidden shrink-0">
            <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?w=100&auto=format&fit=crop" class="w-full h-full object-cover">
        </div>
        <div class="flex-1">
            <h4 class="text-sm font-bold text-gray-800">Tata Tertib Absensi</h4>
            <p class="text-[10px] text-blue-500 mt-1">Aturan Utama</p>
        </div>
        <i class="fas fa-chevron-right text-gray-300 text-sm"></i>
    </div>
    
    <div onclick="openModal('modal-seragam')" class="bg-white p-4 rounded-2xl shadow-sm flex items-center border border-gray-50 cursor-pointer hover:bg-gray-50 transition">
        <div class="w-12 h-12 bg-gray-200 rounded-xl mr-4 overflow-hidden shrink-0">
            <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?w=100&auto=format&fit=crop" class="w-full h-full object-cover">
        </div>
        <div class="flex-1">
            <h4 class="text-sm font-bold text-gray-800">Aturan Seragam & Pakaian</h4>
            <p class="text-[10px] text-blue-500 mt-1">Kedisiplinan</p>
        </div>
        <i class="fas fa-chevron-right text-gray-300 text-sm"></i>
    </div>
</div>

<div id="modal-visi" class="fixed inset-0 bg-black/60 z-[60] hidden flex items-center justify-center px-4 backdrop-blur-sm transition-opacity">
    <div class="bg-white p-6 rounded-3xl shadow-2xl w-full max-w-sm">
        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xl mb-4">
            <i class="fas fa-ship"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-800 mb-3">Visi & Misi Pelindo</h3>
        <div class="text-xs text-gray-600 space-y-3 mb-6 leading-relaxed">
            <p><strong class="text-blue-700">Visi:</strong><br>Menjadi pemimpin ekosistem maritim kelas dunia.</p>
            <p><strong class="text-blue-700">Misi:</strong><br>Mewujudkan jaringan ekosistem maritim nasional melalui peningkatan konektivitas jaringan dan integrasi pelayanan guna mendukung pertumbuhan ekonomi Indonesia.</p>
        </div>
        <button onclick="closeModal('modal-visi')" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-sm transition shadow-md">Mengerti</button>
    </div>
</div>

<div id="modal-akhlak" class="fixed inset-0 bg-black/60 z-[60] hidden flex items-center justify-center px-4 backdrop-blur-sm transition-opacity">
    <div class="bg-white p-6 rounded-3xl shadow-2xl w-full max-w-sm">
        <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xl mb-4">
            <i class="fas fa-gem"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-800 mb-3">Core Values: AKHLAK</h3>
        <ul class="text-xs text-gray-600 space-y-2 mb-6 list-disc pl-4">
            <li><strong class="text-indigo-600">Amanah:</strong> Memegang teguh kepercayaan.</li>
            <li><strong class="text-indigo-600">Kompeten:</strong> Terus belajar & kapabilitas.</li>
            <li><strong class="text-indigo-600">Harmonis:</strong> Saling peduli & menghargai.</li>
            <li><strong class="text-indigo-600">Loyal:</strong> Berdedikasi tinggi.</li>
            <li><strong class="text-indigo-600">Adaptif:</strong> Terus berinovasi.</li>
            <li><strong class="text-indigo-600">Kolaboratif:</strong> Membangun kerja sama sinergis.</li>
        </ul>
        <button onclick="closeModal('modal-akhlak')" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-sm transition shadow-md">Mengerti</button>
    </div>
</div>

<div id="modal-absensi" class="fixed inset-0 bg-black/60 z-[60] hidden flex items-center justify-center px-4 backdrop-blur-sm transition-opacity">
    <div class="bg-white p-6 rounded-3xl shadow-2xl w-full max-w-sm">
        <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-xl mb-4">
            <i class="fas fa-clipboard-check"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-800 mb-3">Tata Tertib Absensi</h3>
        <ol class="text-xs text-gray-600 space-y-2 mb-6 list-decimal pl-4 leading-relaxed">
            <li>Wajib melakukan presensi <strong class="text-emerald-600">3x sehari</strong> (Pagi, Siang, Pulang).</li>
            <li>Presensi Pagi maksimal pukul <strong class="text-emerald-600">08:00 WIB</strong>.</li>
            <li>Presensi Siang (selesai istirahat) maksimal pukul <strong class="text-emerald-600">13:15 WIB</strong>.</li>
            <li>Presensi Pulang ditargetkan mulai pukul <strong class="text-emerald-600">17:00 WIB</strong>.</li>
            <li>Dilarang keras memanipulasi lokasi atau menitipkan QR code absen kepada orang lain.</li>
            <li>Keterlambatan wajib diisi alasannya secara jujur.</li>
        </ol>
        <button onclick="closeModal('modal-absensi')" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition shadow-md">Saya Paham Aturannya</button>
    </div>
</div>

<div id="modal-seragam" class="fixed inset-0 bg-black/60 z-[60] hidden flex items-center justify-center px-4 backdrop-blur-sm transition-opacity">
    <div class="bg-white p-6 rounded-3xl shadow-2xl w-full max-w-sm">
        <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center text-xl mb-4">
            <i class="fas fa-tshirt"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-800 mb-3">Aturan Seragam & Pakaian</h3>
        <ul class="text-xs text-gray-600 space-y-3 mb-6 leading-relaxed">
            <li><strong class="text-orange-600 block">Senin & Selasa:</strong> Kemeja Putih bawahan Hitam / Seragam khusus Instansi.</li>
            <li><strong class="text-orange-600 block">Rabu & Kamis:</strong> Pakaian Batik rapi dan sopan.</li>
            <li><strong class="text-orange-600 block">Jumat:</strong> Pakaian Olahraga (saat senam) atau Pakaian Bebas Rapi (smart casual).</li>
            <li><strong class="text-orange-600 block">Aturan Tambahan:</strong> Wajib menggunakan sepatu tertutup, rambut disisir rapi, dan ID Card wajib dikalungkan selama berada di lingkungan Pelindo.</li>
        </ul>
        <button onclick="closeModal('modal-seragam')" class="w-full py-3 bg-orange-600 hover:bg-orange-700 text-white font-bold rounded-xl text-sm transition shadow-md">Saya Paham Aturannya</button>
    </div>
</div>

<script>
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }
</script>
@endsection