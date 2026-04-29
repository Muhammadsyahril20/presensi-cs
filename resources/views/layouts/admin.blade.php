<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Pelindo</title>
    
    <!-- Google Fonts: Inter (Font paling wajib untuk desain minimalis modern) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>

    <!-- Tailwind Config untuk Font Custom -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#f8fafc] flex h-screen overflow-hidden text-gray-800 antialiased">
    
    <!-- SIDEBAR MINIMALIS (Putih Bersih) -->
    <aside class="w-64 bg-white border-r border-gray-100 flex flex-col transition-all duration-300">
        <!-- Brand Logo -->
        <div class="h-20 flex items-center px-8 border-b border-gray-100">
            <span class="font-black text-xl tracking-tighter text-gray-900">PELINDO<span class="text-blue-600">.</span></span>
        </div>
        
        <!-- Navigasi -->
        <nav class="flex-1 pt-6 px-4 space-y-1.5">
            <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors {{ request()->is('admin/dashboard') ? 'bg-gray-50 text-gray-900 font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }}">
                <i class="fas fa-chart-pie w-5 text-center {{ request()->is('admin/dashboard') ? 'text-gray-700' : 'text-gray-400' }}"></i> 
                Dashboard
            </a>
            
            <a href="/admin/users" class="flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors {{ request()->is('admin/users') ? 'bg-gray-50 text-gray-900 font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }}">
                <i class="fas fa-users w-5 text-center {{ request()->is('admin/users') ? 'text-gray-700' : 'text-gray-400' }}"></i> 
                Kelola User
            </a>
            
            <a href="/admin/scan" class="flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors {{ request()->is('admin/scan') ? 'bg-gray-50 text-gray-900 font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }}">
                <i class="fas fa-qrcode w-5 text-center {{ request()->is('admin/scan') ? 'text-gray-700' : 'text-gray-400' }}"></i> 
                Scan Presensi
            </a>
            
            <a href="/admin/rekap" class="flex items-center gap-3 px-4 py-3 text-sm rounded-xl transition-colors {{ request()->is('admin/rekap') ? 'bg-gray-50 text-gray-900 font-bold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium' }}">
                <i class="fas fa-calendar-check w-5 text-center {{ request()->is('admin/rekap') ? 'text-gray-700' : 'text-gray-400' }}"></i> 
                Rekap Data
            </a>
            <a href="{{ route('admin.izin') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 hover:text-blue-600 rounded-xl transition-colors mb-1">
    <i class="fas fa-envelope-open-text w-6 text-center mr-3"></i>
    <span class="font-medium">Kelola Izin</span>
</a>
        </nav>

        <!-- Profil Bawah Sidebar -->
        <div class="p-4 border-t border-gray-100">
            <div class="flex items-center gap-3 px-4 py-2">
                <div class="w-8 h-8 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-500 shrink-0">
                    <i class="fas fa-user-shield text-xs"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-700">Admin Utama</p>
                    <p class="text-[10px] text-gray-400">admin@pelindo.com</p>
                </div>
            </div>
        </div>
    </aside>
    

    <!-- MAIN KONTEN -->
    <div class="flex-1 flex flex-col overflow-y-auto">
        <!-- Header Transparan Halus -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-10 sticky top-0 z-10">
            <h2 class="text-xl font-bold text-gray-800 tracking-tight">@yield('title')</h2>
            
            <!-- Indikator Status -->
            <div class="flex items-center gap-2">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
                <span class="text-xs font-semibold text-gray-500">Sistem Online</span>
            </div>
        </header>
        
        <!-- Area Konten Utama -->
        <main class="p-10">
            @yield('content')
        </main>
    </div>
</body>
</html>