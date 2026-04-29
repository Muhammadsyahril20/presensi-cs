@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow-lg text-center">
    <h3 class="text-xl font-bold mb-4">Ambil Selfie Presensi</h3>
    
    <div id="camera_preview" class="bg-gray-200 rounded-lg mb-4 h-64 flex items-center justify-center">
        <p class="text-gray-500">Kamera akan muncul di sini</p>
    </div>

    <form id="formPresensi" action="{{ route('user.selfie.submit') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="alasan_terlambat" id="alasan_input">
        <input type="file" name="foto_selfie" accept="image/*" capture="user" id="file_selfie" class="hidden" onchange="prosesPresensi()">
        
        <button type="button" onclick="cekWaktu()" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700">
            Ambil Foto & Kirim
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function cekWaktu() {
        const sekarang = new Date();
        const jam = sekarang.getHours();
        const menit = sekarang.getMinutes();

        // Cek jika sudah lewat jam 08:00
        if (jam > 8 || (jam === 8 && menit > 0)) {
            Swal.fire({
                title: 'Anda Terlambat!',
                text: "Mohon isi alasan keterlambatan Anda:",
                input: 'textarea',
                inputPlaceholder: 'Contoh: Macet di daerah Pelabuhan...',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Lanjutkan Selfie',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Alasan wajib diisi jika terlambat!'
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Simpan alasan ke input hidden
                    document.getElementById('alasan_input').value = result.value;
                    // Trigger input file kamera
                    document.getElementById('file_selfie').click();
                }
            });
        } else {
            // Jika tepat waktu, langsung buka kamera
            document.getElementById('file_selfie').click();
        }
    }

    function prosesPresensi() {
        // Form otomatis submit setelah foto diambil
        Swal.fire({
            title: 'Mengirim data...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
        document.getElementById('formPresensi').submit();
    }
</script>
@endsection