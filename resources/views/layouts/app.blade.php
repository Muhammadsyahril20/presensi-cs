<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Sistem Presensi | PT Pelindo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900 overflow-x-hidden">

    <!-- NAVBAR DESKTOP (Hanya Tampil di Laptop/PC) -->
    <nav class="hidden md:flex bg-white shadow-sm border-b border-gray-100 px-8 py-4 justify-between items-center sticky top-0 z-50">
        <div class="flex items-center">
            <i class="fas fa-layer-group text-blue-700 text-3xl mr-3"></i>
            <h1 class="text-blue-800 font-extrabold text-2xl tracking-tighter">PELINDO</h1>
        </div>
        <div class="flex space-x-8 items-center text-sm">
            <a href="{{ route('user.beranda') }}" class="{{ request()->routeIs('user.beranda') ? 'text-blue-600 font-bold border-b-2 border-blue-600 pb-1' : 'text-gray-500 hover:text-blue-600 font-semibold transition' }}">Beranda</a>
            <a href="{{ route('user.idcard') }}" class="{{ request()->routeIs('user.idcard') ? 'text-blue-600 font-bold border-b-2 border-blue-600 pb-1' : 'text-gray-500 hover:text-blue-600 font-semibold transition' }}">ID Card Digital</a>
            <a href="/profile" class="text-gray-500 hover:text-blue-600 font-semibold transition">Profil</a>
            
            <div class="ml-4 pl-4 border-l border-gray-200 flex items-center">
                <div class="w-8 h-8 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mr-2">
                    <i class="fas fa-user"></i>
                </div>
                <span class="font-bold text-gray-700">{{ Auth::user()->name ?? 'User' }}</span>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="w-full max-w-7xl mx-auto min-h-screen pb-24 md:pb-12 md:pt-8 px-0 md:px-8">
        @yield('content')
    </main>

    <!-- NAVBAR MOBILE (Hanya Tampil di HP) -->
    <div class="md:hidden fixed bottom-0 w-full bg-white border-t border-gray-100 flex justify-around py-3 text-gray-400 z-50 shadow-[0_-5px_20px_rgba(0,0,0,0.03)] rounded-t-2xl">
        <a href="{{ route('user.beranda') }}" class="flex flex-col items-center {{ request()->routeIs('user.beranda') ? 'text-blue-700' : 'hover:text-blue-600' }}">
            <i class="fas fa-home text-xl mb-1"></i>
            <span class="text-[10px] font-bold">Beranda</span>
        </a>
        <a href="{{ route('user.idcard') }}" class="-mt-6 relative">
            <div class="w-14 h-14 bg-blue-700 rounded-full flex items-center justify-center text-white shadow-lg border-4 border-white transform transition hover:scale-105">
                <i class="fas fa-id-card text-xl"></i>
            </div>
        </a>
        <a href="/profile" class="flex flex-col items-center {{ request()->routeIs('user.profile') ? 'text-blue-700' : 'hover:text-blue-600' }}">
            <i class="fas fa-user-circle text-xl mb-1"></i>
            <span class="text-[10px] font-bold">Profil</span>
        </a>
    </div>

</body>
</html>