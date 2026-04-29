@extends('layouts.admin')
@section('title', 'Rekap Kehadiran Bulanan')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Rekap Kehadiran Bulanan</h2>

    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col md:flex-row md:items-center justify-between mb-6">
        <div class="flex items-center mb-4 md:mb-0">
            <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center text-lg mr-3 shadow-inner">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div>
                <h3 class="font-bold text-gray-700">Filter Bulan</h3>
                <p class="text-xs text-gray-500">Pilih bulan untuk merekap absensi</p>
            </div>
        </div>
        
        <form action="{{ route('admin.rekap.bulanan') }}" method="GET" class="flex items-center space-x-3 w-full md:w-auto">
            <select name="bulan" class="border border-gray-300 rounded-xl p-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white">
                @for($i = 1; $i <= 12; $i++)
                    @php $m = str_pad($i, 2, '0', STR_PAD_LEFT); @endphp
                    <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            
            <select name="tahun" class="border border-gray-300 rounded-xl p-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white">
                @php $currentYear = date('Y'); @endphp
                @for($y = $currentYear - 1; $y <= $currentYear + 1; $y++)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>

            <button type="submit" class="bg-[#1e4eb8] hover:bg-blue-800 text-white font-bold py-2.5 px-5 rounded-xl text-sm transition shadow-md flex items-center shrink-0">
                <i class="fas fa-search mr-2"></i> Tampilkan
            </button>

            <a href="{{ route('admin.rekap.excel', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-5 rounded-xl text-sm transition shadow-md flex items-center shrink-0">
                <i class="fas fa-file-excel mr-2"></i> Cetak Excel
            </a>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-[10px] text-gray-500 uppercase tracking-widest">
                        <th class="p-4 font-bold">Nama & Penempatan</th>
                        <th class="p-4 font-bold text-center">Total Hadir</th>
                        <th class="p-4 font-bold text-center">Total Izin/Sakit</th>
                        <th class="p-4 font-bold text-center">Total Alfa</th>
                        <th class="p-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-50">
                    @forelse($rekapBulanan as $item)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="p-4 align-middle">
                            <div class="font-bold text-gray-900">{{ $item['user']->name }}</div>
                            <div class="text-[10px] text-blue-600 font-semibold">{{ $item['user']->penempatan ?? 'Customer Service' }}</div>
                        </td>

                        <td class="p-4 text-center align-middle">
                            <span class="bg-emerald-50 text-emerald-600 px-3 py-1.5 rounded-lg font-bold text-sm">
                                {{ $item['hadir'] }} <span class="text-[10px] font-normal text-emerald-500">Hari</span>
                            </span>
                        </td>

                        <td class="p-4 text-center align-middle">
                            <span class="bg-blue-50 text-blue-600 px-3 py-1.5 rounded-lg font-bold text-sm">
                                {{ $item['izin'] }} <span class="text-[10px] font-normal text-blue-500">Hari</span>
                            </span>
                        </td>

                        <td class="p-4 text-center align-middle">
                            <span class="bg-red-50 text-red-600 px-3 py-1.5 rounded-lg font-bold text-sm">
                                {{ $item['alfa'] }} <span class="text-[10px] font-normal text-red-500">Hari</span>
                            </span>
                        </td>

                        <td class="p-4 text-center align-middle">
                            <a href="{{ route('admin.rekap.detail', ['id' => $item['user']->id, 'bulan' => $bulan, 'tahun' => $tahun]) }}" class="text-xs bg-blue-100 hover:bg-blue-200 text-blue-700 font-bold py-2 px-4 rounded-lg transition inline-flex items-center">
                                <i class="fas fa-list-alt mr-2"></i> Detail & Edit
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-10 text-center text-gray-400 italic">Tidak ada data user.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection