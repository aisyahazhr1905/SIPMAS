@extends('layouts.public')

@section('content')
<!-- HERO SECTION -->
<section class="w-full relative bg-gradient-to-r from-[#1565C0] via-[#1976D2] to-[#1565C0]/85 overflow-hidden">
    <!-- Foto Background Kanan -->
    <div class="absolute inset-y-0 right-0 w-full lg:w-3/5">
        <img src="{{ asset('images/hero-tim.jpg') }}" alt="Tim Kelurahan Sungai Bangek" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-[#1565C0] via-[#1565C0]/85 to-transparent"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-20 lg:pt-16 lg:pb-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Teks Kiri -->
            <div class="lg:col-span-7 text-white space-y-5">
                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold leading-tight">
                    Bersama Kita Wujudkan Pelayanan yang Lebih Baik,
                    <span class="italic font-semibold text-blue-100 block mt-1">Aspirasi Warga, Langkah untuk Perubahan</span>
                </h1>
                <p class="text-blue-100 text-base sm:text-lg max-w-xl">
                    Laporkan pengaduan, sampaikan aspirasi, dan wujudkan kelurahan yang responsif.
                </p>

                <!-- Tombol Aksi -->
                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ auth()->check() ? route('warga.dashboard') : route('login') }}" class="inline-flex items-center gap-2.5 px-6 py-3 bg-[#1E88E5] hover:bg-[#1976D2] text-white font-semibold rounded-lg shadow-md border border-blue-400/30 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Ajukan Pengaduan
                    </a>
                    <a href="#lacak" class="inline-flex items-center gap-2.5 px-6 py-3 bg-white hover:bg-blue-50 text-[#1565C0] font-semibold rounded-lg shadow-md transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Lacak Pengaduan
                    </a>
                </div>
            </div>

            <!-- Card Lacak Status Pengaduan (Kanan) -->
            <div id="lacak" class="lg:col-span-5 lg:mt-16">
                <div class="bg-white rounded-2xl shadow-xl p-6 border border-slate-100">
                    <h2 class="text-lg font-bold text-slate-800">Lacak Status Pengaduan</h2>
                    <label class="block text-xs font-semibold text-slate-500 mt-2 mb-1.5">Nomor Tiket</label>
                    
                    <form action="{{ route('home') }}#lacak" method="GET" class="flex gap-2">
                        <input type="text" name="tiket" value="{{ $tiketDicari ?? 'PGD-261014-021' }}" placeholder="Contoh: PGD-261014-021" 
                               class="w-full px-3.5 py-2 text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-[#1565C0]">
                        <button type="submit" class="px-5 py-2 bg-[#1565C0] hover:bg-[#0D47A1] text-white text-sm font-semibold rounded-lg transition">
                            Cari
                        </button>
                    </form>

                    @if(isset($tiketDicari) && !$hasilLacak)
                        <p class="text-xs text-rose-500 font-medium mt-3">Nomor tiket "{{ $tiketDicari }}" tidak ditemukan.</p>
                    @endif

                    @php
                        $status = $hasilLacak
                            ? strtolower(trim($hasilLacak->status))
                            : null;

                        // Diajukan = laporan baru diterima sistem
                        $cDiterima = in_array($status, [
                            'diajukan',
                            'diterima',
                            'menunggu',
                            'diverifikasi',
                            'diproses',
                            'selesai'
                        ])
                            ? 'bg-emerald-500'
                            : 'bg-slate-300';

                        // Diverifikasi
                        $cDiverifikasi = in_array($status, [
                            'diverifikasi',
                            'diproses',
                            'selesai'
                        ])
                            ? 'bg-emerald-500'
                            : 'bg-slate-300';

                        // Diproses
                        $cDiproses = in_array($status, [
                            'diproses',
                            'selesai'
                        ])
                            ? ($status === 'diproses'
                                ? 'bg-amber-400'
                                : 'bg-emerald-500')
                            : 'bg-slate-300';

                        // Selesai
                        $cSelesai = $status === 'selesai'
                            ? 'bg-emerald-500'
                            : 'bg-slate-300';
                    @endphp

                    <!-- Stepper Status -->
                    <div class="grid grid-cols-4 gap-2 mt-5 text-center">
                        <div class="flex flex-col items-center">
                            <span class="w-3.5 h-3.5 rounded-full {{ $cDiterima }} mb-1.5"></span>
                            <span class="text-[11px] font-medium text-slate-600">Diterima</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <span class="w-3.5 h-3.5 rounded-full {{ $cDiverifikasi }} mb-1.5"></span>
                            <span class="text-[11px] font-medium text-slate-600">Diverifikasi</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <span class="w-3.5 h-3.5 rounded-full {{ $cDiproses }} mb-1.5"></span>
                            <span class="text-[11px] font-medium text-slate-600">Diproses</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <span class="w-3.5 h-3.5 rounded-full {{ $cSelesai }} mb-1.5"></span>
                            <span class="text-[11px] font-medium {{ $status === 'selesai' ? 'text-slate-600' : 'text-slate-400' }}">Selesai</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lengkungan Bawah Hero -->
    <div class="absolute bottom-0 left-0 right-0 pointer-events-none">
        <svg viewBox="0 0 1440 48" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-8 sm:h-12">
            <path d="M0 48H1440V0C1150 42 350 42 0 0V48Z" fill="#F3F8FE"/>
        </svg>
    </div>
</section>

<!-- STATISTIK CARDS -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-4 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Pengaduan -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center gap-5 relative overflow-hidden">
            <div class="w-1.5 h-12 bg-[#1565C0] rounded-r-full absolute left-0"></div>
            <div class="w-12 h-12 rounded-xl bg-[#1565C0] text-white flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-800">{{ $totalPengaduan ?? '1.248' }}</div>
                <div class="text-xs font-medium text-slate-500">Total Pengaduan</div>
            </div>
        </div>

        <!-- Pengaduan Selesai -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center gap-5 relative overflow-hidden">
            <div class="w-1.5 h-12 bg-emerald-500 rounded-r-full absolute left-0"></div>
            <div class="w-12 h-12 rounded-xl bg-[#1565C0] text-white flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-800">{{ $pengaduanSelesai ?? '1.102' }}</div>
                <div class="text-xs font-medium text-slate-500">Pengaduan Selesai</div>
            </div>
        </div>

        <!-- Rata-rata Penanganan -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center gap-5 relative overflow-hidden">
            <div class="w-1.5 h-12 bg-amber-400 rounded-r-full absolute left-0"></div>
            <div class="w-12 h-12 rounded-xl bg-amber-400 text-white flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-800">2.4 hari</div>
                <div class="text-xs font-medium text-slate-500">Rata-rata Penanganan</div>
            </div>
        </div>
    </div>
</section>

<!-- CARA KERJA SECTION -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex items-center justify-center gap-4 mb-8">
        <div class="h-[1px] bg-slate-300 w-24 sm:w-40"></div>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-800">Cara Kerja</h2>
        <div class="h-[1px] bg-slate-300 w-24 sm:w-40"></div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Step 1 -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100 flex items-center justify-between">
            <div>
                <span class="w-7 h-7 rounded-full bg-[#1565C0] text-white text-xs font-bold inline-flex items-center justify-center mb-3">1</span>
                <h3 class="font-bold text-slate-800 text-base">Daftar / Login</h3>
                <p class="text-xs text-slate-500 mt-0.5">Buat akun warga</p>
            </div>
            <div class="text-[#1976D2]">
                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M15 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm-9-2V7H4v3H1v2h3v3h2v-3h3v-2H6zm9 4c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100 flex items-center justify-between">
            <div>
                <span class="w-7 h-7 rounded-full bg-[#1565C0] text-white text-xs font-bold inline-flex items-center justify-center mb-3">2</span>
                <h3 class="font-bold text-slate-800 text-base">Isi Pengaduan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Uraian, lokasi, foto</p>
            </div>
            <div class="text-[#1976D2]">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100 flex items-center justify-between">
            <div>
                <span class="w-7 h-7 rounded-full bg-[#1565C0] text-white text-xs font-bold inline-flex items-center justify-center mb-3">3</span>
                <h3 class="font-bold text-slate-800 text-base">Diverifikasi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Petugas menindaklanjuti</p>
            </div>
            <div class="text-[#1976D2]">
                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
            </div>
        </div>

        <!-- Step 4 -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-100 flex items-center justify-between">
            <div>
                <span class="w-7 h-7 rounded-full bg-[#1565C0] text-white text-xs font-bold inline-flex items-center justify-center mb-3">4</span>
                <h3 class="font-bold text-slate-800 text-base">Pantau & Tanggapan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Status real-time</p>
            </div>
            <div class="text-[#1976D2]">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
        </div>
    </div>
</section>
@endsection