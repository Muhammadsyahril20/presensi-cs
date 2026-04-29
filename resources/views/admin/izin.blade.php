@extends('layouts.admin') 

@section('content')
<div class="px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Pengajuan Izin</h2>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 flex items-center shadow-sm">
            <i class="fas fa-check-circle mr-2 text-xl"></i> <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @elseif(session('info'))
        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded mb-6 flex items-center shadow-sm">
            <i class="fas fa-info-circle mr-2 text-xl"></i> <span class="font-semibold">{{ session('info') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-4 font-semibold">Nama Peserta</th>
                        <th class="px-6 py-4 font-semibold">Jenis Izin</th>
                        <th class="px-6 py-4 font-semibold">Tanggal</th>
                        <th class="px-6 py-4 font-semibold">Keterangan</th>
                        <th class="px-6 py-4 font-semibold">Bukti (Surat)</th>
                        <th class="px-6 py-4 font-semibold text-center">Status</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($izins as $izin)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-800">{{ $izin->user->name ?? 'User Dihapus' }}</div>
                                <div class="text-xs text-gray-500">{{ $izin->user->penempatan ?? 'Umum' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ ucwords(str_replace('_', ' ', $izin->jenis_izin)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <div class="font-semibold">{{ \Carbon\Carbon::parse($izin->tanggal_mulai)->format('d M Y') }}</div>
                                <div class="text-xs text-gray-400">s/d {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate" title="{{ $izin->keterangan }}">
                                {{ $izin->keterangan }}
                            </td>
                            <td class="px-6 py-4">
                                @if($izin->bukti_foto)
                                    <a href="{{ $izin->bukti_foto }}" target="_blank" class="flex items-center text-blue-500 hover:text-blue-700 text-sm font-semibold">
                                        <i class="fas fa-file-image mr-2"></i> Lihat File
                                    </a>
                                @else
                                    <span class="text-gray-400 text-xs italic">Tidak ada file</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($izin->status == 'pending')
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-clock mr-1"></i> Pending</span>
                                @elseif($izin->status == 'disetujui')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-check mr-1"></i> Disetujui</span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold"><i class="fas fa-times mr-1"></i> Ditolak</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($izin->status == 'pending')
                                    <div class="flex justify-center space-x-2">
                                        <form action="{{ route('admin.izin.proses', $izin->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="disetujui">
                                            <button type="submit" onclick="return confirm('Setujui izin ini? Ini akan otomatis mengisi absen user menjadi Izin.')" class="w-8 h-8 flex items-center justify-center bg-green-500 hover:bg-green-600 text-white rounded-lg shadow-sm transition tooltip" title="Setujui">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        
                                        <form action="{{ route('admin.izin.proses', $izin->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="action" value="ditolak">
                                            <button type="submit" onclick="return confirm('Yakin ingin menolak izin ini?')" class="w-8 h-8 flex items-center justify-center bg-red-500 hover:bg-red-600 text-white rounded-lg shadow-sm transition tooltip" title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <form action="{{ route('admin.izin.proses', $izin->id) }}" method="POST" class="flex justify-center">
                                        @csrf
                                        <input type="hidden" name="action" value="batalkan">
                                        <button type="submit" onclick="return confirm('Yakin ingin membatalkan keputusan ini? Riwayat izin di kalender user akan dihapus dan kembali jadi Pending.')" class="px-3 py-1.5 flex items-center justify-center bg-gray-500 hover:bg-gray-600 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                            <i class="fas fa-undo mr-1.5"></i> Batal
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <i class="fas fa-inbox text-4xl mb-3"></i>
                                    <p>Belum ada pengajuan izin masuk.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection