<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SipMas - Kelurahan Sungai Bangek, Kota Padang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F3F8FE] text-slate-800 flex flex-col min-h-screen overflow-x-hidden">

    <!-- NAVBAR -->
    <header class="w-full bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/logo-sipmas.png') }}" onerror="this.style.display='none'" alt="Logo SipMas" class="w-10 h-10 object-contain">
                <div>
                    <span class="text-2xl font-bold text-[#1565C0] tracking-tight block leading-none">SipMas</span>
                    @if(Request::is('cara-pengaduan'))
                        <span class="text-[11px] text-[#1565C0] font-medium block leading-tight mt-0.5">Kelurahan Sungai Bangek<br>Kota Padang</span>
                    @endif
                </div>
            </a>

            <!-- Menu Tengah -->
            <nav class="hidden md:flex items-center gap-8 h-full">
                <a href="{{ url('/') }}" 
                   class="h-full flex items-center px-1 text-sm font-semibold border-b-[3px] transition-colors {{ Request::is('/') ? 'border-[#1565C0] text-[#1565C0]' : 'border-transparent text-slate-600 hover:text-[#1565C0]' }}">
                    Beranda
                </a>
                <a href="{{ url('/cara-pengaduan') }}" 
                   class="h-full flex items-center px-1 text-sm font-semibold border-b-[3px] transition-colors {{ Request::is('cara-pengaduan') ? 'border-[#1565C0] text-[#1565C0]' : 'border-transparent text-slate-600 hover:text-[#1565C0]' }}">
                    Cara Pengaduan
                </a>
                <a href="{{ url('/kontak') }}" 
                   class="h-full flex items-center px-1 text-sm font-semibold border-b-[3px] transition-colors {{ Request::is('kontak') ? 'border-[#1565C0] text-[#1565C0]' : 'border-transparent text-slate-600 hover:text-[#1565C0]' }}">
                    Kontak
                </a>
            </nav>

            <!-- Tombol Masuk & Daftar -->
            <div class="flex items-center gap-3 shrink-0">
                @auth
                    @php
                        $dashboardRoute = match(auth()->user()->role) {
                            'admin' => route('admin.dashboard'),
                            'petugas' => route('petugas.dashboard'),
                            default => route('warga.dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashboardRoute }}" class="px-5 py-2 text-sm font-semibold text-white bg-[#1565C0] rounded-lg hover:bg-[#0D47A1] shadow-sm transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2 text-sm font-semibold text-[#1565C0] bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                        Masuk
                    </a>
                    <a href="{{ Route::has('register') ? route('register') : route('login') }}" class="px-5 py-2 text-sm font-semibold text-white bg-[#1565C0] rounded-lg hover:bg-[#0D47A1] shadow-sm transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="w-full flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="w-full bg-[#0D47A1] text-white py-3.5 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs sm:text-sm font-normal text-blue-100">
            &copy; 2026 Kelurahan Sungai Bangek, Kota Padang &nbsp;|&nbsp; Jam layanan: Senin–Jumat 08.00–16.00
        </div>
    </footer>

</body>
</html>