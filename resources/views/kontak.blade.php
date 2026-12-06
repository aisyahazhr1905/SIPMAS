@extends('layouts.public')

@section('content')
<!-- HERO BANNER KONTAK -->
<section class="relative bg-[#1565C0] overflow-hidden">
    <!-- Foto Gedung Kelurahan Kanan -->
    <div class="absolute inset-y-0 right-0 w-full lg:w-3/5">
        <img src="{{ asset('images/kantor-lurah-2.jpg') }}" alt="Kantor Kelurahan Sungai Bangek" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-[#1565C0] via-[#1565C0]/90 to-transparent"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 text-white">
        <div class="max-w-xl space-y-3">
            <h1 class="text-3xl sm:text-5xl font-bold tracking-tight">Hubungi Kami</h1>
            <p class="text-blue-100 text-base sm:text-lg leading-relaxed">
                Kami siap membantu dan menerima pertanyaan<br>serta masukan dari warga.
            </p>
        </div>
    </div>

    <!-- Lengkungan Bawah -->
    <div class="relative -mb-1">
        <svg viewBox="0 0 1440 40" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-6 sm:h-10">
            <path d="M0 40H1440V10C1050 40 390 40 0 10V40Z" fill="#F3F8FE"/>
        </svg>
    </div>
</section>

<!-- INFORMASI KONTAK -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Judul dengan Aksen Garis Atas -->
    <div class="mb-7">
        <div class="w-10 h-1 bg-[#1565C0] rounded-full mb-2"></div>
        <h2 class="text-2xl font-bold text-[#0D47A1]">Informasi Kontak</h2>
    </div>

    <!-- 4 Kartu Informasi -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Alamat Kantor -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-start gap-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-full bg-[#1565C0] text-white flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-[#0D47A1] text-base">Alamat Kantor</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                    Kelurahan Sungai Bangek,<br>Kota Padang
                </p>
            </div>
        </div>

        <!-- Jam Pelayanan -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-start gap-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-full bg-[#1565C0] text-white flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-[#0D47A1] text-base">Jam Pelayanan</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                    Senin–Jumat,<br>08.00–16.00 WIB
                </p>
            </div>
        </div>

        <!-- Telepon -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-start gap-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-full bg-[#1565C0] text-white flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-[#0D47A1] text-base">Telepon</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                    Hubungi kantor kelurahan pada jam pelayanan
                </p>
            </div>
        </div>

        <!-- Email -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-start gap-4 hover:shadow-md transition">
            <div class="w-12 h-12 rounded-full bg-[#1565C0] text-white flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-[#0D47A1] text-base">Email</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                    Sampaikan pertanyaan melalui email resmi kelurahan
                </p>
            </div>
        </div>
    </div>

    <!-- Catatan Bawah -->
    <div class="mt-10 pt-4">
        <div class="w-7 h-1 bg-[#1565C0] rounded-full mb-3"></div>
        <p class="text-xs sm:text-sm text-[#1565C0]">
            Untuk pengaduan layanan, gunakan menu 
            <a href="{{ url('/cara-pengaduan') }}" class="font-bold hover:underline">Cara Pengaduan.</a>
        </p>
    </div>
</section>
@endsection