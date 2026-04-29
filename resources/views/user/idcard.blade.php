@extends('layouts.app')

@section('content')
<style>
    .flip-card { 
        background-color: transparent; 
        perspective: 1000px; 
        -webkit-perspective: 1000px; /* Khusus Safari/iOS */
        cursor: pointer; 
    }
    .flip-card-inner { 
        position: relative; 
        width: 100%; 
        height: 100%; 
        transition: transform 0.8s; 
        transform-style: preserve-3d; 
        -webkit-transform-style: preserve-3d; /* Khusus Safari/iOS */
    }
    .flip-card.flipped .flip-card-inner { 
        transform: rotateY(180deg); 
        -webkit-transform: rotateY(180deg); /* Khusus Safari/iOS */
    }
    .flip-card-front, .flip-card-back { 
        position: absolute; 
        width: 100%; 
        height: 100%; 
        -webkit-backface-visibility: hidden; /* Mencegah tembus pandang di iPhone */
        backface-visibility: hidden; 
        border-radius: 1rem; 
        overflow: hidden; 
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        background-color: #ffffff;
        -webkit-transform: translateZ(0); /* FIX Bug render Safari */
        transform: translateZ(0);
    }
    .flip-card-back { 
        transform: rotateY(180deg); 
        -webkit-transform: rotateY(180deg); /* Khusus Safari/iOS */
    }
</style>

<div class="md:hidden px-5 py-4 flex items-center justify-between bg-white sticky top-0 z-40 shadow-sm mb-4">
    <div class="flex items-center">
        <img src="{{ asset('images/pt-pelindo.png') }}" onerror="this.outerHTML='<i class=\'fas fa-layer-group text-blue-700 text-2xl mr-2\'></i><h1 class=\'text-blue-800 font-extrabold text-xl tracking-tighter\'>PELINDO</h1>'" alt="Logo Pelindo" class="h-6 object-contain">
    </div>
    <a href="/profile" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 hover:bg-gray-200">
        <i class="fas fa-user text-sm"></i>
    </a>
</div>

<div class="px-5 md:px-0 grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
    
    <div class="flex flex-col items-center lg:items-start w-full">
        <h2 class="hidden lg:block text-3xl font-extrabold text-gray-900 mb-6 tracking-tight">Kartu Digital Peserta</h2>
        
        <div class="flip-card w-full max-w-[420px] h-[250px] mb-4" id="myIdCard">
            <div class="flip-card-inner">
                
                <div class="flip-card-front border border-gray-200 bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/bg-card.jpeg') }}'); background-color: #ffffff;">
                    
                    <div class="relative z-10 w-full h-full flex flex-col">
                        <div class="pt-10 px-5">
                            <h2 class="text-center text-[#005bb5] font-bold text-lg mb-4 tracking-wide">KARTU PESERTA MAGANG</h2>
                        </div>

                        <div class="flex px-5 space-x-5 mb-2">
                            <div class="w-[90px] h-[120px] bg-gray-200 rounded-md border border-gray-300 flex items-center justify-center overflow-hidden shrink-0 bg-white shadow-sm">
                                @if($user->foto_profil)
                                    <img src="{{ $user->foto_profil }}" class="w-full h-full object-cover" alt="Foto Profil">
                                @else
                                    <i class="fas fa-user text-5xl text-gray-400"></i>
                                @endif
                            </div>
                            <div class="flex-1 flex flex-col justify-center text-[#005bb5] font-bold text-xs space-y-3">
                                <div class="grid grid-cols-[90px_10px_1fr]">
                                    <span>Nama</span><span>:</span><span class="text-gray-900">{{ $user->name }}</span>
                                </div>
                                <div class="grid grid-cols-[90px_10px_1fr]">
                                    <span>Penempatan</span><span>:</span><span class="text-gray-900">{{ $user->penempatan ?? 'Umum' }}</span>
                                </div>
                                <div class="grid grid-cols-[90px_10px_1fr]">
                                    <span>Asal</span><span>:</span><span class="text-gray-900 whitespace-nowrap">{{ $user->asal ?? 'Politeknik Negeri Bengkalis' }}</span>
                                </div>
                                <div class="grid grid-cols-[90px_10px_1fr]">
                                    <span>Periode</span><span>:</span><span class="text-gray-900">{{ $user->periode ?? '02 Maret s/d 20 Juni 2026' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute bottom-0 w-full h-[24px] bg-[#004a98]"></div>
                    </div>
                </div>

                <div class="flip-card-back border border-gray-200 bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/bg-card.png') }}'); background-color: #ffffff;">
                    <div class="relative z-10 w-full h-full flex flex-col justify-center px-4 sm:px-8">
                        <div class="-mt-3"> 
                            <h3 class="text-sm sm:text-base font-extrabold text-[#005bb5] mb-2 sm:mb-4 text-center tracking-wide">ATURAN PRESENSI CS</h3>
                            <ol class="list-decimal list-outside ml-4 sm:ml-5 text-[10px] sm:text-xs leading-snug sm:leading-relaxed text-gray-800 font-medium space-y-1.5 sm:space-y-2 pr-1 sm:pr-2">
                                <li>Pagi batas maksimal pukul <span class="text-red-500 font-bold">08:00 WIB</span>.</li>
                                <li>Siang (Isoma) batas pukul <span class="text-red-500 font-bold">13:15 WIB</span>.</li>
                                <li>Pulang diperbolehkan mulai <span class="text-red-500 font-bold">17:00 WIB</span>.</li>
                                <li>Wajib isi alasan jika terlambat / pulang cepat.</li>
                                <li>Verifikasi wajib menggunakan GPS dan Selfie.</li>
                            </ol>
                        </div>
                        <div class="absolute bottom-0 left-0 w-full h-[24px] bg-[#004a98]"></div>
                    </div>
                </div>

            </div>
        </div>
        <p class="text-xs text-gray-500 mb-6 italic"><i class="fas fa-hand-pointer mr-1"></i> Klik kartu untuk melihat Aturan Presensi</p>
    </div>

    <div class="flex flex-col items-center lg:items-start w-full">
        <div class="bg-white p-6 md:p-8 rounded-3xl shadow-xl w-full max-w-[420px] border border-gray-100">
            <h4 class="font-bold text-gray-800 mb-2 text-center text-lg flex items-center justify-center">
                <i class="fas fa-camera text-[#005bb5] text-2xl mr-3"></i> Verifikasi Wajah
            </h4>
            <p class="text-xs md:text-sm text-gray-500 text-center mb-6">Aktifkan kamera untuk membuktikan kehadiran Anda hari ini.</p>

            <div class="w-full flex justify-center mb-6">
                <div class="relative w-[220px] h-[220px] md:w-[260px] md:h-[260px] bg-slate-50 rounded-2xl overflow-hidden border-2 border-dashed border-gray-300 flex items-center justify-center">
                    <video id="webcam" autoplay playsinline class="hidden w-full h-full object-cover transform scale-x-[-1]"></video>
                    <img id="hasil-foto" class="hidden w-full h-full object-cover transform scale-x-[-1]" />
                    <div id="kamera-placeholder" class="text-gray-400 flex flex-col items-center">
                        <i class="fas fa-user-circle text-6xl mb-3"></i>
                        <span class="text-sm font-semibold">Kamera Belum Aktif</span>
                    </div>
                </div>
            </div>
            @php
                $hariIni = \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d');
                $absenHariIni = \App\Models\Presensi::where('user_id', Auth::id())->where('tanggal', $hariIni)->first();

                $jenisAbsen = 'pagi';
                $teksAbsen = 'Absen Pagi (Batas 08:00)';
                
                if($absenHariIni) {
                    if(!$absenHariIni->waktu_siang) {
                        $jenisAbsen = 'siang';
                        $teksAbsen = 'Absen Siang (Batas 13:15)';
                    } elseif(!$absenHariIni->waktu_pulang) {
                        $jenisAbsen = 'pulang';
                        $teksAbsen = 'Absen Pulang (Target 17:00)';
                    } else {
                        $jenisAbsen = 'selesai';
                        $teksAbsen = 'Presensi Hari Ini Selesai';
                    }
                }
            @endphp
            
            <h4 class="font-bold text-gray-800 mb-2 text-center text-lg flex items-center justify-center">
                <i class="fas fa-camera text-[#005bb5] text-2xl mr-3"></i> {{ $teksAbsen }}
            </h4>
            <form action="{{ route('user.selfie.submit') }}" method="POST" id="form-selfie">
                @csrf
                <input type="hidden" name="image_data" id="image_data" required>
                <input type="hidden" name="jenis_absen" value="{{ $jenisAbsen }}">
                
                <input type="hidden" name="alasan_terlambat" id="input_alasan_terlambat">
                <input type="hidden" name="alasan_siang" id="input_alasan_siang">
                <input type="hidden" name="alasan_pulang_cepat" id="input_alasan_pulang_cepat">

                <button type="button" id="btn-buka-kamera" class="w-full bg-gray-800 hover:bg-gray-900 text-white font-bold py-3.5 rounded-xl shadow-md text-sm transition duration-300 flex items-center justify-center mb-3">
                    <i class="fas fa-video mr-2"></i> Aktifkan Kamera Web
                </button>

                <button type="button" id="btn-jepret" class="hidden w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3.5 rounded-xl shadow-md text-sm transition duration-300 flex items-center justify-center mb-3">
                    <i class="fas fa-camera mr-2"></i> Ambil Foto!
                </button>

                <button type="submit" id="btn-submit" class="hidden w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl shadow-lg text-sm transition duration-300 flex items-center justify-center">
                    <i class="fas fa-check-circle mr-2 text-lg"></i> Verifikasi & Simpan Hadir
                </button>
            </form>
        </div>

        @if(session('success'))
            <div class="bg-green-50 text-green-700 p-4 rounded-xl mt-6 text-sm font-semibold flex items-center shadow-sm w-full max-w-[420px]">
                <i class="fas fa-check-circle text-2xl mr-3"></i> {{ session('success') }}
            </div>
        @elseif(session('info'))
            <div class="bg-blue-50 text-blue-700 p-4 rounded-xl mt-6 text-sm font-semibold flex items-center shadow-sm w-full max-w-[420px]">
                <i class="fas fa-info-circle text-2xl mr-3"></i> {{ session('info') }}
            </div>
        @endif
    </div>
</div>

<div id="modal-terlambat" class="fixed inset-0 bg-black/60 z-[60] hidden flex items-center justify-center px-4 backdrop-blur-sm">
    <div class="bg-white p-6 rounded-3xl shadow-2xl w-full max-w-sm transform transition-all">
        <div class="w-14 h-14 bg-red-100 text-red-500 rounded-full flex items-center justify-center text-2xl mx-auto mb-4 shadow-inner">
            <i class="fas fa-clock"></i>
        </div>
        <h3 id="modal-judul" class="text-xl font-bold text-center text-gray-800 mb-2">Anda Terlambat!</h3>
        <p id="modal-pesan" class="text-xs text-center text-gray-500 mb-5">Waktu presensi telah melewati pukul 08:00 WIB. Silakan isi alasan keterlambatan Anda sebelum melakukan Selfie.</p>
        
        <textarea id="textarea-alasan" rows="3" class="w-full border border-gray-200 rounded-2xl p-4 text-sm focus:ring-2 focus:ring-red-500 focus:border-transparent resize-none mb-5 bg-gray-50" placeholder="Ketik alasan (contoh: Ban bocor, Macet, Hujan)"></textarea>
        
        <div class="flex space-x-3">
            <button type="button" onclick="document.getElementById('modal-terlambat').classList.add('hidden')" class="w-1/2 py-3 bg-gray-100 text-gray-600 font-bold rounded-xl text-sm hover:bg-gray-200 transition">Batal</button>
            <button type="button" id="btn-simpan-alasan" class="w-1/2 py-3 bg-red-600 text-white font-bold rounded-xl text-sm hover:bg-red-700 transition shadow-md">Lanjut Selfie</button>
        </div>
    </div>
</div>

<canvas id="canvas" class="hidden"></canvas>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('myIdCard').addEventListener('click', function() {
            this.classList.toggle('flipped');
        });
    });

    const webcam = document.getElementById('webcam');
    const canvas = document.getElementById('canvas');
    const hasilFoto = document.getElementById('hasil-foto');
    const kameraPlaceholder = document.getElementById('kamera-placeholder');
    const imageDataInput = document.getElementById('image_data');
    
    const btnBukaKamera = document.getElementById('btn-buka-kamera');
    const btnJepret = document.getElementById('btn-jepret');
    const btnSubmit = document.getElementById('btn-submit');
    const modalTerlambat = document.getElementById('modal-terlambat');

    let targetInputAlasan = ''; // Menyimpan target input alasan (pagi/siang/sore)

    async function startCamera() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } });
            webcam.srcObject = stream;
            kameraPlaceholder.classList.add('hidden');
            webcam.classList.remove('hidden');
            btnBukaKamera.classList.add('hidden');
            btnJepret.classList.remove('hidden');
        } catch (err) {
            alert("Gagal mengakses kamera! Pastikan Anda memberi izin kamera pada browser.");
        }
    }

    // ==========================================
    // PENGATURAN LOKASI KANTOR 
    // ==========================================
    const KANTOR_LAT = 1.677422660053294;   // Titik yang kamu kasih
    const KANTOR_LNG = 101.45499537189012;  // Titik yang kamu kasih
    const MAKSIMAL_JARAK = 30;              // Batas maksimal jarak (50 meter)

    // Rumus Haversine untuk hitung jarak
    function hitungJarakAkurat(lat1, lon1, lat2, lon2) {
        const R = 6371e3; // Radius bumi dalam meter
        const p1 = lat1 * Math.PI/180; 
        const p2 = lat2 * Math.PI/180;
        const deltaP = (lat2-lat1) * Math.PI/180;
        const deltaLon = (lon2-lon1) * Math.PI/180;

        const a = Math.sin(deltaP/2) * Math.sin(deltaP/2) +
                  Math.cos(p1) * Math.cos(p2) *
                  Math.sin(deltaLon/2) * Math.sin(deltaLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));

        return R * c; 
    }

    // Ketika Tombol Buka Kamera Diklik
    btnBukaKamera.addEventListener('click', () => {
        // Cek dukungan GPS
        if (!navigator.geolocation) {
            alert('Maaf, browser HP Anda tidak mendukung fitur lokasi GPS!');
            return;
        }

        const teksAsli = btnBukaKamera.innerHTML;
        btnBukaKamera.innerHTML = '<i class="fas fa-spinner fa-spin text-2xl mr-2"></i> Mencari Lokasi...';
        btnBukaKamera.disabled = true;

        navigator.geolocation.getCurrentPosition(
            (position) => {
                const userLat = position.coords.latitude;
                const userLng = position.coords.longitude;

                // Hitung Jarak
                const jarak = hitungJarakAkurat(KANTOR_LAT, KANTOR_LNG, userLat, userLng);
                const jarakBulat = Math.round(jarak);

                btnBukaKamera.innerHTML = teksAsli;
                btnBukaKamera.disabled = false;

                // Tolak jika di luar radius
                if (jarakBulat > MAKSIMAL_JARAK) {
                    alert(`❌ AKSES DITOLAK: Anda berada di luar area kantor!\n\nJarak Anda: ${jarakBulat} meter dari titik absen.\nMaksimal jarak: ${MAKSIMAL_JARAK} meter.`);
                    return; 
                }

                // ==========================================
                // JIKA LOKASI AMAN (DI DALAM RADIUS)
                // Lanjutkan Pengecekan Waktu
                // ==========================================
                const now = new Date();
                const hours = now.getHours();
                const minutes = now.getMinutes();
                const jenis = '{{ $jenisAbsen }}'; 

                if (jenis === 'selesai') {
                    alert('Hebat! Anda sudah menyelesaikan 3 sesi presensi hari ini!');
                    return;
                }

                let butuhAlasan = false;
                let judulModal = '';
                let pesanModal = '';

                if (jenis === 'pagi') {
                    if (hours > 8 || (hours === 8 && minutes > 0)) {
                        butuhAlasan = true;
                        judulModal = 'Terlambat Pagi!';
                        pesanModal = 'Waktu telah melewati 08:00 WIB. Silakan isi alasan terlambat.';
                        targetInputAlasan = 'input_alasan_terlambat';
                    }
                } 
                else if (jenis === 'siang') {
                    if (hours < 12) {
                        alert('Belum waktunya Absen Siang (Mulai pukul 12:00 WIB).');
                        return;
                    }
                    if (hours > 13 || (hours === 13 && minutes > 15)) {
                        butuhAlasan = true;
                        judulModal = 'Terlambat Siang!';
                        pesanModal = 'Waktu telah melewati 13:15 WIB. Silakan isi alasan terlambat masuk.';
                        targetInputAlasan = 'input_alasan_siang';
                    }
                } 
                else if (jenis === 'pulang') {
                    if (hours < 17) {
                        butuhAlasan = true;
                        judulModal = 'Pulang Lebih Cepat?';
                        pesanModal = 'Waktu belum menunjukkan 17:00 WIB. Silakan isi alasan pulang cepat.';
                        targetInputAlasan = 'input_alasan_pulang_cepat';
                    }
                }

                if (butuhAlasan) {
                    document.getElementById('modal-judul').innerText = judulModal;
                    document.getElementById('modal-pesan').innerText = pesanModal;
                    document.getElementById('modal-terlambat').classList.remove('hidden');
                } else {
                    startCamera(); 
                }
            },
            (error) => {
                btnBukaKamera.innerHTML = teksAsli;
                btnBukaKamera.disabled = false;
                alert('❌ GAGAL: Mohon nyalakan GPS dan izinkan browser mengakses lokasi!');
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 } 
        );
    });

    document.getElementById('btn-simpan-alasan').addEventListener('click', () => {
        const textAlasan = document.getElementById('textarea-alasan').value;
        if(textAlasan.trim() === '') {
            alert('Alasan tidak boleh kosong!');
            return;
        }
        
        // Simpan ke input hidden yang tepat (pagi/siang/pulang)
        if (targetInputAlasan !== '') {
            document.getElementById(targetInputAlasan).value = textAlasan;
        }

        document.getElementById('modal-terlambat').classList.add('hidden');
        startCamera();
    });

    btnJepret.addEventListener('click', () => {
        canvas.width = webcam.videoWidth;
        canvas.height = webcam.videoHeight;
        const context = canvas.getContext('2d');
        context.translate(canvas.width, 0);
        context.scale(-1, 1);
        context.drawImage(webcam, 0, 0, canvas.width, canvas.height);
        
        const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
        hasilFoto.src = dataUrl;
        imageDataInput.value = dataUrl;
        
        webcam.srcObject.getTracks().forEach(track => track.stop());
        
        webcam.classList.add('hidden');
        hasilFoto.classList.remove('hidden');
        btnJepret.classList.add('hidden');
        btnSubmit.classList.remove('hidden');
    });
</script>
@endsection