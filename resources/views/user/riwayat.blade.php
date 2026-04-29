@extends('layouts.app')

@section('content')
<div class="bg-[#1e4eb8] rounded-b-[2.5rem] pt-6 pb-12 px-6 relative z-10 md:mt-0 -mt-4 shadow-md md:rounded-3xl md:max-w-2xl md:mx-auto">
    <div class="flex items-center text-white mb-8">
        <a href="{{ route('user.beranda') }}" class="w-10 h-10 flex items-center justify-center hover:bg-white/10 rounded-full transition">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="flex-1 text-center text-xl font-bold mr-10 tracking-wide">Riwayat Absen</h1>
    </div>

    <div class="flex justify-around text-center px-4">
        <div>
            <p class="text-3xl font-extrabold text-emerald-400 mb-1">{{ $hadir }}</p>
            <p class="text-[11px] text-blue-100">Hadir</p>
        </div>
        <div>
            <p class="text-3xl font-extrabold text-blue-300 mb-1">{{ $izin }}</p>
            <p class="text-[11px] text-blue-100">Izin/Sakit</p>
        </div>
        <div>
            <p class="text-3xl font-extrabold text-red-400 mb-1">{{ $alfa }}</p>
            <p class="text-[11px] text-blue-100">Alfa</p>
        </div>
    </div>
</div>

<div class="px-5 -mt-8 relative z-20 md:max-w-2xl md:mx-auto">
    <div class="bg-white rounded-3xl shadow-lg p-5 border border-gray-50">
        
        <div class="flex justify-between items-center mb-6 px-2">
            <a href="?month={{ $prevMonth->month }}&year={{ $prevMonth->year }}" class="w-8 h-8 flex items-center justify-center bg-gray-50 rounded-full text-blue-600 hover:bg-blue-100 transition">
                <i class="fas fa-chevron-left text-sm"></i>
            </a>
            
            <h2 class="text-gray-800 font-bold text-lg">{{ $namaBulan }}</h2>
            
            <a href="?month={{ $nextMonth->month }}&year={{ $nextMonth->year }}" class="w-8 h-8 flex items-center justify-center bg-gray-50 rounded-full text-blue-600 hover:bg-blue-100 transition">
                <i class="fas fa-chevron-right text-sm"></i>
            </a>
        </div>

        <div class="grid grid-cols-7 text-center text-[11px] font-bold text-gray-400 mb-4">
            <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
        </div>

        <div class="grid grid-cols-7 text-center text-sm font-semibold gap-y-5 text-gray-700">
            @for ($i = 0; $i < $firstDayOfMonth; $i++)
                <div class="text-transparent">0</div>
            @endfor

            @for ($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $tanggalLoop = \Carbon\Carbon::createFromDate($now->year, $now->month, $day, 'Asia/Jakarta')->startOfDay();
                    $hariIniReal = \Carbon\Carbon::now('Asia/Jakarta')->startOfDay();
                    
                    $isRealToday = $tanggalLoop->equalTo($hariIniReal);
                    $isPastWeekday = $tanggalLoop->lt($hariIniReal) && !$tanggalLoop->isWeekend();
                    
                    $presensi = $presensiByDate->get($day);
                    $hasSelesai = $presensi && $presensi->status === 'selesai';
                    $hasPending = $presensi && $presensi->status === 'pending_scan';
                    $hasIzin = $presensi && $presensi->status === 'izin'; 
                    $isAlfa = !$presensi && $isPastWeekday; 
                @endphp
                
                <div onclick="lihatDetail({{ $day }})" id="hari-{{ $day }}" class="hari-kalender relative flex justify-center items-center h-8 w-8 mx-auto rounded-full cursor-pointer hover:bg-gray-100 transition {{ $isRealToday ? 'ring-2 ring-blue-500 bg-blue-50' : '' }}">
                    <span class="relative z-10">{{ $day }}</span>

                    @if($hasSelesai)
                        <span class="absolute -bottom-2 w-1.5 h-1.5 bg-emerald-500 rounded-full z-10" title="Hadir"></span>
                    @elseif($hasPending)
                        <span class="absolute -bottom-2 w-1.5 h-1.5 bg-yellow-400 rounded-full z-10" title="Menunggu Scan"></span>
                    @elseif($hasIzin) 
                        <span class="absolute -bottom-2 w-1.5 h-1.5 bg-blue-500 rounded-full z-10 shadow-sm" title="Izin/Sakit"></span>
                    @elseif($isAlfa) 
                        <span class="absolute -bottom-2 w-1.5 h-1.5 bg-red-500 rounded-full z-10 shadow-sm" title="Alfa (Tanpa Keterangan)"></span>
                    @endif
                </div>
            @endfor
        </div>
    </div>
</div>

<div class="px-6 mt-8 mb-10 md:max-w-2xl md:mx-auto space-y-4">
    <h3 id="judul-detail" class="font-bold text-gray-800 text-sm">Detail Sesi - Pilih Tanggal</h3>
    
    <div id="container-sesi" class="space-y-4">
        </div>
</div>
<script>
    // Menyimpan data absen sebulan dari Laravel ke variabel Javascript
    const dataAbsenSebulan = @json($presensiByDate);
    const tahunBulanIni = "{{ $now->format('Y-m') }}";
    const namaBulanStr = "{{ $now->translatedFormat('M Y') }}";

    function formatJam(waktu) {
        if (!waktu) return null;
        return waktu.substring(0, 5); 
    }

    // Fungsi Render Detail saat tanggal diklik
    function lihatDetail(hari) {
        // 1. Ubah styling kalender (Hapus highlight)
        document.querySelectorAll('.hari-kalender').forEach(el => {
            el.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50', 'bg-blue-600', 'text-white');
        });
        
        const elemenHari = document.getElementById('hari-' + hari);
        if(elemenHari) {
            elemenHari.classList.add('bg-blue-600', 'text-white');
        }

        // 2. Ubah Judul Detail
        const tanggalPenuh = `${hari < 10 ? '0'+hari : hari} ${namaBulanStr}`;
        document.getElementById('judul-detail').innerText = `Detail Sesi - ${tanggalPenuh}`;

        // 3. Logika untuk Cek Status Hari (Alfa / Weekend / Izin / Hadir)
        const dateString = `${tahunBulanIni}-${String(hari).padStart(2, '0')}T00:00:00+07:00`;
        const dateClicked = new Date(dateString);
        
        const today = new Date();
        today.setHours(0,0,0,0);
        
        const isPast = dateClicked < today;
        const isWeekend = dateClicked.getDay() === 0 || dateClicked.getDay() === 6; // 0=Minggu, 6=Sabtu
        const dataHariIni = dataAbsenSebulan[hari];

        // JIKA WEEKEND (SABTU/MINGGU) & TIDAK ADA DATA ABSEN
        if (!dataHariIni && isWeekend && isPast) {
            document.getElementById('container-sesi').innerHTML = `
                <div class="bg-gray-50 p-5 rounded-2xl border border-gray-200 flex items-center shadow-sm animate-fade-in">
                    <div class="w-12 h-12 bg-gray-300 text-gray-600 rounded-full flex items-center justify-center text-xl mr-4 shrink-0">
                        <i class="fas fa-bed"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-700 text-sm mb-1">Akhir Pekan / Hari Libur</h4>
                        <p class="text-xs text-gray-500 font-medium">Tidak ada jadwal presensi di hari ini.</p>
                    </div>
                </div>
            `;
            return;
        }

        // JIKA ALFA (TIDAK ADA DATA, HARI KERJA, SUDAH LEWAT)
        if (!dataHariIni && isPast && !isWeekend) {
            document.getElementById('container-sesi').innerHTML = `
                <div class="bg-red-50 p-5 rounded-2xl border border-red-100 flex items-center shadow-sm animate-fade-in">
                    <div class="w-12 h-12 bg-red-500 text-white rounded-full flex items-center justify-center text-xl mr-4 shrink-0">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-red-800 text-sm mb-1">Status: Alfa</h4>
                        <p class="text-xs text-red-600 font-medium">Anda tidak melakukan presensi (Tanpa Keterangan).</p>
                    </div>
                </div>
            `;
            return;
        }

        // JIKA IZIN/SAKIT
        if (dataHariIni && dataHariIni.status === 'izin') {
            let alasan = dataHariIni.alasan_terlambat || 'Telah disetujui oleh Admin';
            document.getElementById('container-sesi').innerHTML = `
                <div class="bg-blue-50 p-5 rounded-2xl border border-blue-100 flex items-center shadow-sm animate-fade-in">
                    <div class="w-12 h-12 bg-blue-500 text-white rounded-full flex items-center justify-center text-xl mr-4 shrink-0">
                        <i class="fas fa-file-medical"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-blue-800 text-sm mb-1">Status: Izin / Sakit</h4>
                        <p class="text-xs text-blue-600 font-medium">${alasan}</p>
                    </div>
                </div>
            `;
            return;
        }

        // JIKA HADIR (RENDER NORMAL: Pagi, Siang, Pulang)
        const sesi = [
            { nama: 'Pagi (Masuk)', waktu: dataHariIni?.waktu_selfie, batas: '08:00:59', tipe: 'late' },
            { nama: 'Siang (Istirahat)', waktu: dataHariIni?.waktu_siang, batas: '13:15:59', tipe: 'late' },
            { nama: 'Sore (Pulang)', waktu: dataHariIni?.waktu_pulang, batas: '17:00:00', tipe: 'early' }
        ];

        let htmlSesi = '';
        sesi.forEach(s => {
            if (s.waktu) {
                let isWarning = s.tipe === 'late' ? s.waktu > s.batas : s.waktu < s.batas;
                let statusTeks = isWarning ? (s.tipe === 'late' ? 'Terlambat' : 'Pulang Cepat') : 'Tepat Waktu';
                let warnaBg = isWarning ? 'bg-orange-100 text-orange-500' : 'bg-emerald-100 text-emerald-500';
                let warnaIkon = isWarning ? 'fa-exclamation-circle' : 'fa-check-circle';
                let warnaTeks = isWarning ? 'text-orange-600' : 'text-emerald-600';

                htmlSesi += `
                <div class="bg-white p-4 rounded-2xl border border-gray-100 flex items-center justify-between shadow-sm animate-fade-in mb-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 ${warnaBg} rounded-full flex items-center justify-center text-xl mr-3 shrink-0">
                            <i class="fas ${warnaIkon}"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 text-xs">${s.nama}</h4>
                            <p class="text-[10px] ${warnaTeks} font-bold">${statusTeks}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-black text-gray-800">${formatJam(s.waktu)}</span>
                        <span class="text-[9px] block text-gray-400">WIB</span>
                    </div>
                </div>`;
            } else {
                htmlSesi += `
                <div class="bg-white p-4 rounded-2xl border border-gray-100 flex items-center justify-between shadow-sm opacity-60 mb-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-100 text-gray-300 rounded-full flex items-center justify-center text-xl mr-3 shrink-0">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-400 text-xs">${s.nama}</h4>
                            <p class="text-[10px] text-gray-400 italic">Belum Absen</p>
                        </div>
                    </div>
                </div>`;
            }
        });

        document.getElementById('container-sesi').innerHTML = htmlSesi;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const currentRealDay = {{ \Carbon\Carbon::now('Asia/Jakarta')->day }};
        const displayedMonth = {{ $now->month }};
        const currentRealMonth = {{ \Carbon\Carbon::now('Asia/Jakarta')->month }};
        
        if (displayedMonth === currentRealMonth) {
            lihatDetail(currentRealDay);
        } else {
            lihatDetail(1);
        }
    });
</script>

<style>
    .animate-fade-in {
        animation: fadeIn 0.3s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection