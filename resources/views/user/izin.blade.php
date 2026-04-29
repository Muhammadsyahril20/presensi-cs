@extends('layouts.app')

@section('content')
<div class="bg-[#1e4eb8] rounded-b-[2.5rem] pt-6 pb-16 px-6 relative z-10 md:mt-0 -mt-4 shadow-md md:rounded-3xl md:max-w-2xl md:mx-auto">
    <div class="flex items-center text-white mb-4">
        <a href="{{ route('user.beranda') }}" class="w-10 h-10 flex items-center justify-center hover:bg-white/10 rounded-full transition">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="flex-1 text-center text-xl font-bold mr-10 tracking-wide">Pengajuan Izin</h1>
    </div>
    <p class="text-center text-blue-100 text-xs px-4 leading-relaxed">Silakan lengkapi formulir di bawah ini untuk mengajukan Izin atau Sakit.</p>
</div>

<div class="px-5 -mt-8 relative z-20 md:max-w-2xl md:mx-auto mb-10">
    <div class="bg-white rounded-3xl shadow-xl p-6 border border-gray-50">
        
        @if ($errors->any())
            <div class="bg-red-50 text-red-600 p-4 rounded-2xl mb-6 text-xs list-disc pl-5 border border-red-100">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </div>
        @endif

        <form action="{{ route('user.izin.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Jenis Izin <span class="text-red-500">*</span></label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <select name="jenis_izin" required class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-[#004a98] focus:ring-2 focus:ring-blue-100 transition appearance-none text-gray-700">
                        <option value="" disabled selected>-- Pilih Jenis Izin --</option>
                        <option value="sakit">Sakit</option>
                        <option value="izin_kampus">Izin Akademik / Kampus</option>
                        <option value="izin_pribadi">Izin Keperluan Pribadi</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Mulai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_mulai" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-[#004a98] focus:ring-2 focus:ring-blue-100 transition text-gray-700">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Sampai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_selesai" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-[#004a98] focus:ring-2 focus:ring-blue-100 transition text-gray-700">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Keterangan / Alasan <span class="text-red-500">*</span></label>
                <textarea name="keterangan" rows="3" required placeholder="Jelaskan alasan izin Anda secara singkat..." class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-[#004a98] focus:ring-2 focus:ring-blue-100 transition text-gray-700 resize-none"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Bukti Pendukung <span class="text-gray-400 font-normal lowercase">(Opsional)</span></label>
                <div class="relative flex items-center w-full">
                    <input type="file" name="bukti_foto" id="bukti_foto" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="previewFileName(this)">
                    <div class="w-full px-4 py-3 bg-gray-50 border border-dashed border-gray-300 rounded-xl text-sm text-gray-500 flex items-center justify-center relative group">
                        <i class="fas fa-image mr-2 text-blue-500 group-hover:scale-110 transition"></i>
                        <span id="file-name-text">Upload Surat Sakit / Dokumen</span>
                    </div>
                </div>
                <p class="text-[10px] text-gray-400 mt-1.5 italic">* Format .jpg, .png, .jpeg (Maks. 2MB)</p>
            </div>

            <button type="submit" class="w-full mt-4 bg-orange-500 text-white font-bold py-4 rounded-xl shadow-lg shadow-orange-500/30 hover:bg-orange-600 hover:shadow-orange-600/50 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center group">
                <i class="fas fa-paper-plane mr-2 group-hover:animate-bounce"></i> Kirim Pengajuan
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-gray-100">
            <a href="{{ route('user.riwayat-izin') }}" class="w-full bg-blue-50 hover:bg-blue-100 text-blue-600 font-bold py-3.5 rounded-xl border border-blue-100 text-sm transition duration-300 flex items-center justify-center">
                <i class="fas fa-list-ul mr-2"></i> Lihat Riwayat Pengajuan Saya
            </a>
        </div>
        
    </div>
</div>

<script>
    // Script kecil untuk mengubah teks saat file dipilih
    function previewFileName(input) {
        const textElement = document.getElementById('file-name-text');
        if (input.files && input.files[0]) {  
            textElement.innerText = input.files[0].name;
            textElement.classList.add('text-blue-600', 'font-semibold');
        } else {
            textElement.innerText = 'Upload Surat Sakit / Dokumen';
            textElement.classList.remove('text-blue-600', 'font-semibold');
        }
    }
</script>
@endsection 