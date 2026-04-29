@extends('layouts.admin')
@section('title', 'Scan QR ID Card User')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow-lg border border-gray-100 text-center">
    <h3 class="text-xl font-bold mb-4">Arahkan Kamera ke QR Code User</h3>
    
    <div id="reader" class="rounded-xl overflow-hidden border-2 border-dashed border-blue-300"></div>

    <div id="result" class="mt-6 p-4 hidden rounded-lg"></div>
</div>

<!-- Library Scanner Cukup Dipanggil Sekali Saja -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<!-- Script AJAX Pemroses QR Code -->
<script>
    function onScanSuccess(decodedText, decodedResult) {
        // 1. Pause kamera sebentar biar nggak nge-scan berkali-kali
        html5QrcodeScanner.pause();
        
        // 2. Siapkan data yang mau dikirim ke server
        let payload = {
            _token: '{{ csrf_token() }}',
            qr_code_data: decodedText
        };

        // 3. Kirim data ke Controller secara diam-diam (AJAX)
        fetch('{{ route("admin.scan.process") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // 1. Fitur Suara (Text-to-Speech)
                let suaraSukses = new SpeechSynthesisUtterance('Presensi berhasil. Selamat datang, ' + data.user_name);
                suaraSukses.lang = 'id-ID'; // Logat Bahasa Indonesia
                suaraSukses.rate = 0.9; // Kecepatan bicara (0.9 agak santai)
                window.speechSynthesis.speak(suaraSukses);

                // 2. Alert dimunculkan dengan jeda agar tidak memblokir suara
                setTimeout(() => {
                    alert("✅ BERHASIL: " + data.message);
                }, 500);

            } else {
                // Suara jika Gagal / Sudah pernah scan
                let suaraGagal = new SpeechSynthesisUtterance('Mohon maaf, presensi gagal.');
                suaraGagal.lang = 'id-ID';
                window.speechSynthesis.speak(suaraGagal);

                setTimeout(() => {
                    alert("❌ GAGAL: " + data.message);
                }, 500);
            }
            
            // Nyalakan kameranya lagi setelah 2 detik
            setTimeout(() => {
                html5QrcodeScanner.resume();
            }, 2000);
        })
        .catch(error => {
            console.error('Error:', error);
            alert("Terjadi kesalahan jaringan/server!");
            html5QrcodeScanner.resume();
        });
    }

    function onScanFailure(error) {
        // Abaikan error saat kamera belum nangkep QR
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", { fps: 10, qrbox: {width: 250, height: 250} }, false);
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
</script>
@endsection