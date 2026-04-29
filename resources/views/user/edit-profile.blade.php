@extends('layouts.app')

@section('content')
<!-- Header Biru -->
<div class="bg-[#004a98] px-4 py-4 flex items-center text-white sticky top-0 z-40 shadow-md">
    <!-- Tombol back kembali ke halaman menu profil -->
    <a href="{{ route('user.profile') }}" class="w-10 h-10 flex items-center justify-center hover:bg-white/10 rounded-full transition">
        <i class="fas fa-arrow-left text-lg"></i>
    </a>
    <h2 class="text-lg font-bold ml-2">Edit Profil & Password</h2>
</div>

<div class="bg-white min-h-screen pb-10">
    <!-- WAJIB TAMBAHKAN enctype UNTUK UPLOAD GAMBAR -->
    <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 m-4 rounded-xl text-sm font-semibold text-center">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Area Foto Profil Interaktif -->
        <div class="flex flex-col items-center pt-8 pb-4">
            <!-- Tambahkan onclick untuk memicu input file yang tersembunyi -->
            <div class="relative group cursor-pointer" onclick="document.getElementById('input-foto').click()">
                <div class="w-28 h-28 rounded-full border-2 border-[#004a98] p-1 flex items-center justify-center overflow-hidden bg-gray-50">
                    
                    @if($user->foto_profil)
                        <img id="preview-foto" src="{{ $user->foto_profil }}" class="w-full h-full rounded-full object-cover">
                        <i id="default-icon" class="fas fa-user-tie text-6xl text-gray-300 hidden"></i>
                    @else
                        <img id="preview-foto" src="" class="w-full h-full rounded-full object-cover hidden">
                        <i id="default-icon" class="fas fa-user-tie text-6xl text-gray-300"></i>
                    @endif

                </div>
                <button type="button" class="absolute bottom-0 right-0 bg-[#004a98] text-white w-9 h-9 rounded-full flex items-center justify-center shadow-md border-2 border-white hover:bg-blue-800 transition">
                    <i class="fas fa-camera text-sm"></i>
                </button>
            </div>
            <span class="text-xs text-gray-400 mt-3 font-medium">Klik untuk Ubah Foto</span>
            
            <!-- Input File Asli (Disembunyikan) -->
            <input type="file" name="foto_profil" id="input-foto" class="hidden" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(event)">
        </div>

        <!-- ... (Lanjutan SEGMEN INFORMASI AKUN TETAP SAMA SEPERTI SEBELUMNYA) ... -->
        <!-- SEGMEN: INFORMASI AKUN -->
        <div class="px-6 mt-4">
            <h3 class="text-[#004a98] font-bold text-base mb-1">Informasi Akun</h3>
            <hr class="border-gray-200 mb-5">

            <!-- Input Nama -->
            <div class="relative mb-5">
                <label class="absolute -top-2.5 left-4 bg-white px-1.5 text-[11px] text-gray-500 font-medium">Nama Lengkap</label>
                <div class="flex items-center border border-gray-400 rounded-xl px-4 py-3.5 focus-within:border-[#004a98] focus-within:ring-1 focus-within:ring-[#004a98] transition">
                    <i class="far fa-user text-gray-400 text-lg mr-3"></i>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-transparent outline-none text-gray-800 text-sm font-medium" required>
                </div>
            </div>

            <!-- Input Email (Readonly) -->
            <div class="relative mb-5">
                <label class="absolute -top-2.5 left-4 bg-[#f8fafc] px-1.5 text-[11px] text-gray-500 font-medium z-10">Email (Tidak bisa diubah)</label>
                <div class="flex items-center border border-gray-300 bg-[#f8fafc] rounded-xl px-4 py-3.5 relative">
                    <i class="far fa-envelope text-gray-400 text-lg mr-3"></i>
                    <input type="email" value="{{ $user->email }}" readonly class="w-full bg-transparent outline-none text-gray-500 text-sm font-medium cursor-not-allowed">
                </div>
            </div>
        </div>

        <!-- SEGMEN: KEAMANAN AKUN -->
        <div class="px-6 mt-8">
            <h3 class="text-[#004a98] font-bold text-base mb-1">Keamanan Akun (Opsional)</h3>
            <hr class="border-gray-200 mb-3">
            <p class="text-[11px] text-gray-400 italic mb-5 leading-relaxed">Kosongkan kolom di bawah ini jika tidak ingin mengubah password bawaan admin.</p>

            <!-- Input Password Lama -->
            <div class="relative mb-5">
                <div class="flex items-center border border-gray-400 rounded-xl px-4 py-3.5 focus-within:border-[#004a98] transition">
                    <i class="fas fa-key text-gray-400 text-lg mr-3 w-5 text-center"></i>
                    <input type="password" name="password_lama" id="pass-lama" placeholder="Password Lama" class="w-full bg-transparent outline-none text-gray-800 text-sm placeholder-gray-500">
                    <i class="far fa-eye-slash text-gray-400 text-lg ml-2 cursor-pointer toggle-password" data-target="pass-lama"></i>
                </div>
            </div>

            <!-- Input Password Baru -->
            <div class="relative mb-5">
                <div class="flex items-center border border-gray-400 rounded-xl px-4 py-3.5 focus-within:border-[#004a98] transition">
                    <i class="fas fa-lock text-gray-400 text-lg mr-3 w-5 text-center"></i>
                    <input type="password" name="password_baru" id="pass-baru" placeholder="Password Baru" class="w-full bg-transparent outline-none text-gray-800 text-sm placeholder-gray-500">
                    <i class="far fa-eye-slash text-gray-400 text-lg ml-2 cursor-pointer toggle-password" data-target="pass-baru"></i>
                </div>
            </div>

            <!-- Input Konfirmasi Password -->
            <div class="relative mb-8">
                <div class="flex items-center border border-gray-400 rounded-xl px-4 py-3.5 focus-within:border-[#004a98] transition">
                    <i class="fas fa-history text-gray-400 text-lg mr-3 w-5 text-center"></i>
                    <input type="password" name="password_baru_confirmation" id="pass-confirm" placeholder="Konfirmasi Password Baru" class="w-full bg-transparent outline-none text-gray-800 text-sm placeholder-gray-500">
                    <i class="far fa-eye-slash text-gray-400 text-lg ml-2 cursor-pointer toggle-password" data-target="pass-confirm"></i>
                </div>
            </div>

            <!-- Tombol Simpan -->
            <button type="submit" class="w-full bg-[#004a98] hover:bg-blue-800 text-white font-bold py-4 rounded-xl shadow-md transition duration-300 text-sm tracking-wide">
                SIMPAN PERUBAHAN
            </button>
        </div>
    </form>
</div>

<!-- Script Toggle Password -->
<script>
    document.querySelectorAll('.toggle-password').forEach(function(icon) {
        icon.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            
            if (input.type === 'password') {
                input.type = 'text';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye', 'text-[#004a98]');
            } else {
                input.type = 'password';
                this.classList.remove('fa-eye', 'text-[#004a98]');
                this.classList.add('fa-eye-slash');
            }
        });
    });
</script>
<!-- Script Preview Foto Profil -->
<script>
    function previewImage(event) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const preview = document.getElementById('preview-foto');
                const defaultIcon = document.getElementById('default-icon');
                
                preview.src = e.target.result;
                preview.classList.remove('hidden'); // Munculkan gambar
                if (defaultIcon) {
                    defaultIcon.classList.add('hidden'); // Sembunyikan ikon bawaan
                }
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection