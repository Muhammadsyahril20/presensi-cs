@extends('layouts.admin')
@section('title', 'Detail Kehadiran User')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center">
            <a href="{{ route('admin.rekap.bulanan', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="w-10 h-10 bg-white border border-gray-200 text-gray-600 rounded-full flex items-center justify-center text-lg hover:bg-gray-50 transition shadow-sm mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Detail Kehadiran: {{ $user->name }}</h2>
                <p class="text-sm text-gray-500">Periode: <span class="font-bold text-[#005bb5]">{{ $namaBulan }} {{ $tahun }}</span></p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 font-semibold shadow-sm">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100 text-[10px] text-gray-500 uppercase tracking-widest">
                        <th class="p-4 font-bold text-center">Tanggal</th>
                        <th class="p-4 font-bold text-center">Status</th>
                        <th class="p-4 font-bold text-center">Pagi</th>
                        <th class="p-4 font-bold text-center">Siang</th>
                        <th class="p-4 font-bold text-center">Pulang</th>
                        <th class="p-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-50">
                    @for($i = 1; $i <= $daysInMonth; $i++)
                        @php
                            $tanggalLoop = sprintf('%04d-%02d-%02d', $tahun, $bulan, $i);
                            $dataHariIni = $presensi[$tanggalLoop] ?? null;
                            $hariIniReal = \Carbon\Carbon::now('Asia/Jakarta')->startOfDay();
                            $tglCarbon = \Carbon\Carbon::parse($tanggalLoop);
                            $isWeekend = $tglCarbon->isWeekend();
                            
                            $status = 'Belum Absen';
                            $warnaStatus = 'bg-gray-100 text-gray-500';
                            
                            if($dataHariIni) {
                                if($dataHariIni->status == 'izin') { $status = 'Izin/Sakit'; $warnaStatus = 'bg-blue-100 text-blue-700'; }
                                elseif($dataHariIni->status == 'alfa') { $status = 'Alfa'; $warnaStatus = 'bg-red-100 text-red-700'; }
                                else { $status = 'Hadir'; $warnaStatus = 'bg-emerald-100 text-emerald-700'; }
                            } elseif($tglCarbon->lt($hariIniReal) && !$isWeekend) {
                                $status = 'Alfa'; $warnaStatus = 'bg-red-100 text-red-700';
                            } elseif($isWeekend) {
                                $status = 'Libur'; $warnaStatus = 'bg-gray-200 text-gray-600';
                            }
                        @endphp
                        
                        <tr class="hover:bg-gray-50/50 transition {{ $isWeekend ? 'bg-gray-50/30' : '' }}">
                            <td class="p-4 text-center align-middle font-semibold text-gray-700">
                                {{ date('d M Y', strtotime($tanggalLoop)) }}
                            </td>
                            
                            <td class="p-4 text-center align-middle">
                                <span class="px-3 py-1 text-xs font-bold rounded-md {{ $warnaStatus }}">{{ $status }}</span>
                            </td>

                            <td class="p-4 text-center align-middle text-xs">
                                {{ $dataHariIni && $dataHariIni->waktu_selfie ? date('H:i', strtotime($dataHariIni->waktu_selfie)) : '-' }}
                            </td>
                            <td class="p-4 text-center align-middle text-xs">
                                {{ $dataHariIni && $dataHariIni->waktu_siang ? date('H:i', strtotime($dataHariIni->waktu_siang)) : '-' }}
                            </td>
                            <td class="p-4 text-center align-middle text-xs">
                                {{ $dataHariIni && $dataHariIni->waktu_pulang ? date('H:i', strtotime($dataHariIni->waktu_pulang)) : '-' }}
                            </td>

                            <td class="p-4 text-center align-middle">
                                @if(!$isWeekend && $tglCarbon->lte($hariIniReal))
                                    <button onclick="bukaModalEdit('{{ $tanggalLoop }}', '{{ $dataHariIni ? $dataHariIni->status : ($status=='Alfa' ? 'alfa' : 'selesai') }}', '{{ $dataHariIni && $dataHariIni->waktu_selfie ? date('H:i', strtotime($dataHariIni->waktu_selfie)) : '' }}', '{{ $dataHariIni && $dataHariIni->waktu_siang ? date('H:i', strtotime($dataHariIni->waktu_siang)) : '' }}', '{{ $dataHariIni && $dataHariIni->waktu_pulang ? date('H:i', strtotime($dataHariIni->waktu_pulang)) : '' }}')" class="text-xs bg-orange-100 hover:bg-orange-200 text-orange-700 font-bold py-1.5 px-3 rounded-lg transition inline-flex items-center">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modal-edit" class="fixed inset-0 bg-black/60 z-[60] hidden flex items-center justify-center px-4 backdrop-blur-sm">
    <div class="bg-white p-6 rounded-3xl shadow-2xl w-full max-w-md transform transition-all">
        <h3 class="text-xl font-bold text-gray-800 mb-1 border-b pb-3"><i class="fas fa-edit text-orange-500 mr-2"></i> Edit Kehadiran Manual</h3>
        
        <form action="{{ route('admin.rekap.update') }}" method="POST" class="mt-4">
            @csrf
            <input type="hidden" name="user_id" value="{{ $user->id }}">
            <input type="hidden" name="tanggal" id="edit_tanggal">

            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-600 mb-1">Tanggal</label>
                <input type="text" id="tampil_tanggal" class="w-full bg-gray-100 border border-gray-200 rounded-lg p-2 text-sm font-semibold text-gray-700" readonly>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-600 mb-1">Status Kehadiran</label>
                <select name="status" id="edit_status" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                    <option value="selesai">Hadir Normal</option>
                    <option value="izin">Izin / Sakit</option>
                    <option value="alfa">Alfa (Tanpa Keterangan)</option>
                </select>
            </div>

            <div class="grid grid-cols-3 gap-3 mb-6" id="grup_jam">
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 mb-1">Jam Pagi</label>
                    <input type="time" name="waktu_selfie" id="edit_pagi" class="w-full border border-gray-300 rounded-md p-1.5 text-xs focus:ring-1 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 mb-1">Jam Siang</label>
                    <input type="time" name="waktu_siang" id="edit_siang" class="w-full border border-gray-300 rounded-md p-1.5 text-xs focus:ring-1 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 mb-1">Jam Pulang</label>
                    <input type="time" name="waktu_pulang" id="edit_pulang" class="w-full border border-gray-300 rounded-md p-1.5 text-xs focus:ring-1 focus:ring-blue-500">
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')" class="px-5 py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl text-sm hover:bg-gray-200 transition">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-bold rounded-xl text-sm hover:bg-blue-700 transition shadow-md">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function bukaModalEdit(tanggal, status, pagi, siang, pulang) {
        document.getElementById('edit_tanggal').value = tanggal;
        document.getElementById('tampil_tanggal').value = tanggal; // Tampilan user-friendly bisa disesuaikan formatnya
        
        // Sesuaikan pilihan dropdown
        let statValue = status === 'selesai' || status === 'pending_scan' ? 'selesai' : status;
        document.getElementById('edit_status').value = statValue;
        
        document.getElementById('edit_pagi').value = pagi;
        document.getElementById('edit_siang').value = siang;
        document.getElementById('edit_pulang').value = pulang;

        // Buka modal
        document.getElementById('modal-edit').classList.remove('hidden');
    }

    // Kalau status dirubah ke alfa/izin, sembunyikan kotak isian jam
    document.getElementById('edit_status').addEventListener('change', function() {
        if(this.value === 'izin' || this.value === 'alfa') {
            document.getElementById('grup_jam').style.opacity = '0.3';
            document.getElementById('grup_jam').style.pointerEvents = 'none';
        } else {
            document.getElementById('grup_jam').style.opacity = '1';
            document.getElementById('grup_jam').style.pointerEvents = 'auto';
        }
    });
</script>
@endsection