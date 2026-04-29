@extends('layouts.admin')
@section('title', 'Rekap Kehadiran Harian')

@section('content')
<div class="mb-6">
    
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <h2 class="text-2xl font-bold text-gray-800">Rekap Kehadiran Harian</h2>
        
        <a href="{{ route('admin.rekap.bulanan') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2.5 rounded-xl transition-colors font-bold shadow-md flex items-center">
            <i class="fas fa-chart-bar mr-2"></i> Buka Rekap Bulanan
        </a>
    </div>

    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col md:flex-row md:items-center justify-between mb-6">
        <div class="flex items-center mb-4 md:mb-0">
            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-lg mr-3 shadow-inner">
                <i class="fas fa-calendar-alt"></i>
            </div>
            
            <div>
                <h3 class="font-bold text-gray-700">Filter Tanggal</h3>
                <p class="text-xs text-gray-500">Pilih tanggal untuk melihat riwayat</p>
            </div>
        </div>
        
        <form action="{{ route('admin.rekap') }}" method="GET" class="flex items-center space-x-3 w-full md:w-auto">
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="w-full md:w-auto border border-gray-300 rounded-xl p-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-[#1e4eb8] hover:bg-blue-800 text-white font-bold py-2.5 px-5 rounded-xl text-sm transition shadow-md flex items-center shrink-0">
                <i class="fas fa-search mr-2"></i> Tampilkan
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
        <div class="bg-[#1e4eb8] rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
            <div class="absolute -right-6 -top-6 text-white/10 text-8xl"><i class="fas fa-users"></i></div>
            <h4 class="text-sm font-medium mb-1 opacity-90 relative z-10">Total Hadir</h4>
            <div class="text-4xl font-extrabold relative z-10">{{ $totalHadir }} <span class="text-lg font-medium opacity-80">Orang</span></div>
        </div>

        <div class="bg-emerald-500 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
            <div class="absolute -right-4 -top-4 text-white/20 text-7xl"><i class="fas fa-check-circle"></i></div>
            <h4 class="text-sm font-medium mb-1 opacity-90 relative z-10">Tepat Waktu</h4>
            <div class="text-4xl font-extrabold relative z-10">{{ $tepatWaktu }} <span class="text-lg font-medium opacity-80">Orang</span></div>
        </div>

        <div class="bg-orange-500 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
            <div class="absolute -right-4 -top-4 text-white/20 text-7xl"><i class="fas fa-clock"></i></div>
            <h4 class="text-sm font-medium mb-1 opacity-90 relative z-10">Terlambat</h4>
            <div class="text-4xl font-extrabold relative z-10">{{ $terlambat }} <span class="text-lg font-medium opacity-80">Orang</span></div>
        </div>

        <div class="bg-red-500 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
            <div class="absolute -right-4 -top-4 text-white/20 text-7xl"><i class="fas fa-user-times"></i></div>
            <h4 class="text-sm font-medium mb-1 opacity-90 relative z-10">Izin / Alfa</h4>
            <div class="text-4xl font-extrabold relative z-10">{{ $rekap->whereIn('status', ['izin', 'alfa'])->count() }} <span class="text-lg font-medium opacity-80">Orang</span></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-[10px] text-gray-500 uppercase tracking-widest">
                        <th class="p-4 font-bold">Nama & Penempatan</th>
                        <th class="p-4 font-bold text-center w-1/4">Sesi 1: Pagi</th>
                        <th class="p-4 font-bold text-center w-1/4">Sesi 2: Siang</th>
                        <th class="p-4 font-bold text-center w-1/4">Sesi 3: Pulang</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($rekap as $item)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                        
                        <td class="p-4 align-top">
                            <div class="font-bold text-gray-900">{{ $item->user->name }}</div>
                            <div class="text-[10px] text-blue-600 font-semibold">{{ $item->user->penempatan ?? 'Umum' }}</div>
                        </td>

                        @if($item->status == 'izin')
                            <td colspan="3" class="p-4 text-center align-middle bg-blue-50/50">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-blue-100 text-blue-500 rounded-full flex items-center justify-center text-xl mb-2">
                                        <i class="fas fa-file-medical"></i>
                                    </div>
                                    <span class="text-blue-700 font-bold uppercase tracking-wider text-xs">Sedang Izin / Sakit</span>
                                    @if($item->alasan_terlambat)
                                        <span class="text-[10px] text-blue-500 font-medium mt-1">Keterangan: {{ $item->alasan_terlambat }}</span>
                                    @endif
                                </div>
                            </td>
                        @elseif($item->status == 'alfa')
                            <td colspan="3" class="p-4 text-center align-middle bg-red-50/50">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-red-100 text-red-500 rounded-full flex items-center justify-center text-xl mb-2">
                                        <i class="fas fa-times-circle"></i>
                                    </div>
                                    <span class="text-red-700 font-bold uppercase tracking-wider text-xs">Alfa / Tanpa Keterangan</span>
                                </div>
                            </td>
                        @else
                            <td class="p-4 text-center border-x border-gray-50 align-top">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-lg border border-gray-200 overflow-hidden mb-1 shadow-sm">
                                        <img src="{{ $item->foto_selfie }}" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/150?text=No+Photo'">
                                    </div>
                                    <span class="text-[10px] font-bold">{{ \Carbon\Carbon::parse($item->waktu_selfie)->format('H:i') }} WIB</span>
                                    
                                    @if(\Carbon\Carbon::parse($item->waktu_selfie)->format('H:i:s') > '08:00:59')
                                        <span class="text-[9px] text-red-500 font-bold mb-1">Terlambat</span>
                                        @if($item->alasan_terlambat)
                                            <div class="w-full mt-1 bg-red-50 border border-red-100 text-red-600 text-[9px] p-1.5 rounded-md leading-tight text-left">
                                                <span class="font-bold">Alasan:</span> "{{ $item->alasan_terlambat }}"
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-[9px] text-green-500 font-bold mt-1 bg-green-50 px-2 py-0.5 rounded">On-Time</span>
                                    @endif
                                </div>
                            </td>

                            <td class="p-4 text-center border-r border-gray-50 align-top">
                                @if($item->foto_siang)
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-lg border border-gray-200 overflow-hidden mb-1 shadow-sm">
                                        <img src="{{ $item->foto_siang }}" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/150?text=No+Photo'">
                                    </div>
                                    <span class="text-[10px] font-bold">{{ \Carbon\Carbon::parse($item->waktu_siang)->format('H:i') }} WIB</span>
                                    
                                    @if(\Carbon\Carbon::parse($item->waktu_siang)->format('H:i:s') > '13:15:59')
                                        <span class="text-[9px] text-red-500 font-bold mb-1">Terlambat</span>
                                        @if($item->alasan_siang)
                                            <div class="w-full mt-1 bg-red-50 border border-red-100 text-red-600 text-[9px] p-1.5 rounded-md leading-tight text-left">
                                                <span class="font-bold">Alasan:</span> "{{ $item->alasan_siang }}"
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-[9px] text-green-500 font-bold mt-1 bg-green-50 px-2 py-0.5 rounded">On-Time</span>
                                    @endif
                                </div>
                                @else
                                <div class="h-full flex items-center justify-center pt-6">
                                    <span class="text-[10px] text-gray-300 italic"><i class="fas fa-clock mr-1"></i>Belum Absen</span>
                                </div>
                                @endif
                            </td>

                            <td class="p-4 text-center align-top">
                                @if($item->foto_pulang)
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-lg border border-gray-200 overflow-hidden mb-1 shadow-sm">
                                        <img src="{{ $item->foto_pulang }}" class="w-full h-full object-cover" onerror="this.src='https://via.placeholder.com/150?text=No+Photo'">
                                    </div>
                                    <span class="text-[10px] font-bold">{{ \Carbon\Carbon::parse($item->waktu_pulang)->format('H:i') }} WIB</span>
                                    
                                    @if(\Carbon\Carbon::parse($item->waktu_pulang)->format('H:i:s') < '17:00:00')
                                        <span class="text-[9px] text-orange-500 font-bold mb-1">Pulang Cepat</span>
                                        @if($item->alasan_pulang_cepat)
                                            <div class="w-full mt-1 bg-orange-50 border border-orange-100 text-orange-600 text-[9px] p-1.5 rounded-md leading-tight text-left">
                                                <span class="font-bold">Alasan:</span> "{{ $item->alasan_pulang_cepat }}"
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-[9px] text-green-500 font-bold mt-1 bg-green-50 px-2 py-0.5 rounded">Selesai</span>
                                    @endif
                                </div>
                                @else
                                <div class="h-full flex items-center justify-center pt-6">
                                    <span class="text-[10px] text-gray-300 italic"><i class="fas fa-clock mr-1"></i>Belum Absen</span>
                                </div>
                                @endif
                            </td>
                        @endif
                    </tr>
                    @empty
                    <tr><td colspan="4" class="p-10 text-center text-gray-400 italic">Tidak ada data hari ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection