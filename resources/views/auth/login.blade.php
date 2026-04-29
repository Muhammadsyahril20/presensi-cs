<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Presensi CS Pelindo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Animasi subtle untuk background */
        .bg-pattern {
            background-color: #f3f4f6;
            background-image: radial-gradient(#d1d5db 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="bg-pattern h-screen flex items-center justify-center relative overflow-hidden px-4">

    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-blue-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>

    <div class="bg-white/90 backdrop-blur-md p-8 md:p-10 rounded-[2.5rem] shadow-2xl w-full max-w-md border border-white relative z-10">
        
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <img src="{{ asset('images/logo-pelindo.png') }}" onerror="this.outerHTML='<i class=\'fas fa-ship text-5xl text-[#004a98]\'></i>'" alt="Logo Pelindo" class="h-16 object-contain">
            </div>
            
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Selamat Datang</h1>
            <p class="text-gray-500 text-sm mt-1">Sistem Presensi Customer Service</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl mb-6 text-sm flex items-center shadow-sm">
                <i class="fas fa-exclamation-circle text-lg mr-3"></i>
                <span class="font-medium">Email atau Password salah!</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="mb-5 relative group">
                <label class="block text-gray-700 text-xs font-bold mb-2 ml-1 uppercase tracking-wide">Alamat Email</label>
                <div class="relative flex items-center">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#004a98] transition-colors">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email Anda"
                        class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-[#004a98] focus:ring-2 focus:ring-blue-100 transition-all duration-300">
                </div>
            </div>

            <div class="mb-8 relative group">
                <label class="block text-gray-700 text-xs font-bold mb-2 ml-1 uppercase tracking-wide">Password</label>
                <div class="relative flex items-center">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#004a98] transition-colors">
                        <i class="fas fa-lock"></i>
                    </div>
                    
                    <input type="password" id="password" name="password" required placeholder="Masukkan password Anda"
                        class="w-full pl-11 pr-12 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:border-[#004a98] focus:ring-2 focus:ring-blue-100 transition-all duration-300">
                    
                    <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-[#004a98] focus:outline-none transition-colors">
                        <i class="far fa-eye-slash text-lg" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-[#004a98] text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-900/30 hover:bg-blue-800 hover:shadow-blue-900/50 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center group">
                <span>Masuk ke Sistem</span>
                <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </button>
        </form>
        
        <p class="text-center text-[10px] text-gray-400 mt-8 font-medium uppercase tracking-wider">&copy; {{ date('Y') }} PT Pelabuhan Indonesia (Persero)</p>
    </div>

    <script>
        function togglePassword() {
            const pwdInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye', 'text-[#004a98]');
            } else {
                pwdInput.type = 'password';
                eyeIcon.classList.remove('fa-eye', 'text-[#004a98]');
                eyeIcon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>