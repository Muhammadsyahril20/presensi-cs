@extends('layouts.app')

@section('content')
<div class="bg-[#1e4eb8] rounded-b-[2.5rem] pt-6 pb-16 px-6 relative z-10 md:mt-0 -mt-4 shadow-md md:rounded-3xl md:max-w-2xl md:mx-auto">
    <div class="flex items-center text-white mb-4">
        <a href="{{ route('user.izin') }}" class="w-10 h-10 flex items-center justify-center hover:bg-white/10 rounded-full transition">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="flex-1 text-center text-xl font-bold mr-10 tracking-wide">Status Izin Saya</h1>
    </div>
</div>

<div class="px-5 -mt-8 relative z-20 md:max-w-2xl md:mx-auto mb-10">
    
    @if(session('success'))
        <div class="bg-green-50 text-green-700 p-4 rounded-xl mb-4 text-sm font-semibold flex items-center shadow-sm border border-green-100">
            <i class="fas fa-check-circle text-xl mr-3"></i> {{ session('success') }}
        </div>
    @elseif(session('error'))
        <div class="bg-red-50 text-red-700 p-4 rounded-xl mb-4 text-sm font-semibold flex items-center shadow-sm border border-red-100">
            <i class="fas fa-exclamation-circle text-xl mr-3"></i> {{ session('error') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse($izins as $izin)
            <div class="bg-white rounded-3xl shadow-sm p-5 border border-gray-100 relative overflow-hidden">
                <div class="absolute left-0 top-0 bottom-0 w-1.5 
                    {{ $izin->status == 'pending' ? 'bg-yellow-400' : ($izin->status == 'disetujui' ? 'bg-emerald-500' : 'bg-red-500') }}">
                </div>

                <div class="flex justify-between items-start mb-3 pl-2">
                    <div>
                        <h3 class="font-bold text-gray-800 text-sm mb-0.5">{{ ucwords(str_replace('_', ' ', $izin->jenis_izin)) }}</h3>
                        <p class="text-[10px] text-gray-400 font-medium">Diajukan: {{ \Carbon\Carbon::parse($izin->created_at)->format('d M Y, H:i') }}</p>
                    </div>
                    
                    @if($izin->status == 'pending')
                        <span class="bg-yellow-50 text-yellow-600 px-3 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase border border-yellow-100"><i class="fas fa-clock mr-1"></i> Pending</span>
                    @elseif($izin->status == 'disetujui')
                        <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase border border-emerald-100"><i class="fas fa-check mr-1"></i> Disetujui</span>
                    @else
                        <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-[10px] font-bold tracking-wider uppercase border border-red-100"><i class="fas fa-times mr-1"></i> Ditolak</span>
                    @endif
                </div>

                <div class="bg-gray-50 p-3 rounded-xl ml-2 mb-4 border border-gray-100">
                    <div class="flex items-center text-xs text-gray-600 mb-2 font-medium">
                        <i class="far fa-calendar-alt w-5 text-blue-500 text-center"></i>
                        <span>{{ \Carbon\Carbon::parse($izin->tanggal_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($izin->tanggal_selesai)->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-start text-xs text-gray-600 font-medium">
                        <i class="far fa-comment-alt w-5 text-blue-500 text-center mt-0.5"></i>
                        <span class="flex-1 leading-relaxed">{{ $izin->keterangan }}</span>
                    </div>
                </div>

                @if($izin->status == 'pending')
                    <div class="flex justify-end ml-2 mt-2">
                        <form action="{{ route('user.izin.batalkan', $izin->id) }}" method="POST">
                            @csrf
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin membatalkan pengajuan izin ini?')" class="text-xs text-red-500 hover:text-red-700 font-bold px-4 py-2 bg-red-50 hover:bg-red-100 rounded-lg transition duration-300 border border-red-100">
                                <i class="fas fa-trash-alt mr-1"></i> Batalkan Pengajuan
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-3xl shadow-sm p-10 border border-gray-100 text-center">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mx-auto mb-4">
                    <i class="fas fa-file-invoice text-3xl"></i>
                </div>
                <h3 class="font-bold text-gray-700 text-sm mb-1">Belum Ada Pengajuan</h3>
                <p class="text-xs text-gray-400">Anda belum pernah mengajukan izin atau sakit.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection