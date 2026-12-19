@extends('layouts.public')

@section('content')

<!-- HERO SECTION -->
<section class="relative bg-[#1565C0] overflow-hidden">

    <div class="absolute inset-y-0 right-0 w-full lg:w-3/5">
        <img src="{{ asset('images/kantor-lurah-1.png') }}" alt="Kantor Kelurahan Sungai Bangek" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-[#1565C0] via-[#1565C0]/90 to-transparent"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20 text-white">

        <div class="max-w-2xl">

            <!-- Icon + Judul -->
            <div class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center backdrop-blur-sm">
                    <svg class="w-8 h-8 text-white"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />

                    </svg>
                </div>

                <h1 class="text-4xl sm:text-5xl font-bold tracking-tight">
                    Cara Pengaduan
                </h1>

            </div>

            <!-- Deskripsi -->
            <p class="mt-5 text-blue-100 text-lg leading-relaxed">
                Sampaikan laporan dengan mudah,<br>
                jelas, dan transparan.
            </p>

        </div>

    </div>

    <!-- LENGKUNGAN BAWAH -->
    <div class="relative -mb-1">

        <svg viewBox="0 0 1440 45"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            class="w-full h-8 sm:h-11">

            <path
                d="M0 45H1440V5C1100 45 340 45 0 5V45Z"
                fill="#F3F8FE" />

        </svg>

    </div>

</section>


<!-- LANGKAH-LANGKAH PENGADUAN -->
<section class="bg-[#F3F8FE]">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <!-- JUDUL -->
        <div class="flex items-center justify-center gap-4 mb-10">

            <div class="h-[1.5px] bg-[#1565C0]/30 w-16 sm:w-36"></div>

            <h2 class="text-xl sm:text-2xl font-bold text-[#0D47A1] text-center whitespace-nowrap">
                Langkah-langkah Pengaduan
            </h2>

            <div class="h-[1.5px] bg-[#1565C0]/30 w-16 sm:w-36"></div>

        </div>


        @php

        $langkah = [

        [
        'no' => '1',
        'judul' => 'Daftar atau Masuk',
        'desc' => 'Buat akun warga agar laporan tersimpan.',
        'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />'
        ],

        [
        'no' => '2',
        'judul' => 'Isi Formulir Pengaduan',
        'desc' => 'Jelaskan masalah, lokasi kejadian, dan tambahkan foto jika ada.',
        'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />'
        ],

        [
        'no' => '3',
        'judul' => 'Kirim Pengaduan',
        'desc' => 'Periksa data lalu kirim laporan.',
        'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />'
        ],

        [
        'no' => '4',
        'judul' => 'Verifikasi Petugas',
        'desc' => 'Petugas memeriksa dan menindaklanjuti laporan.',
        'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />'
        ],

        [
        'no' => '5',
        'judul' => 'Pantau Status',
        'desc' => 'Lihat perkembangan laporan hingga selesai.',
        'icon' => '
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />'
        ]

        ];

        @endphp


        <!-- CARD 5 LANGKAH -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

            @foreach($langkah as $item)

            <div class="relative">

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-blue-100/80 w-full h-full min-h-[245px] flex flex-col items-center text-center relative hover:shadow-md transition">

                    <!-- NOMOR -->
                    <span class="w-7 h-7 rounded-full bg-[#1565C0] text-white text-xs font-bold flex items-center justify-center absolute top-4 left-4">
                        {{ $item['no'] }}
                    </span>


                    <!-- ICON -->
                    <div class="w-16 h-16 rounded-full bg-[#EBF3FE] text-[#1565C0] flex items-center justify-center mt-4 mb-4">

                        <svg class="w-7 h-7"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            viewBox="0 0 24 24">

                            {!! $item['icon'] !!}

                        </svg>

                    </div>


                    <!-- JUDUL -->
                    <h3 class="font-bold text-slate-800 text-sm mb-2">
                        {{ $item['judul'] }}
                    </h3>


                    <!-- DESKRIPSI -->
                    <p class="text-xs text-slate-500 leading-relaxed">
                        {{ $item['desc'] }}
                    </p>

                </div>


                <!-- PANAH -->
                @if($item['no'] != '5')

                <div class="hidden lg:flex absolute top-1/2 -right-3 -translate-y-1/2 z-10 text-blue-300">

                    <svg class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 5l7 7-7 7" />

                    </svg>

                </div>

                @endif

            </div>

            @endforeach

        </div>


        <!-- TIPS -->
        <div class="mt-10 bg-[#E8F1FD] border border-blue-200/70 rounded-2xl p-6 sm:px-8">

            <div class="flex flex-col lg:flex-row items-start lg:items-center gap-6">


                <!-- JUDUL TIPS -->
                <div class="flex items-center gap-4 lg:w-[250px] shrink-0">

                    <div class="w-12 h-12 rounded-full bg-[#1565C0] text-white flex items-center justify-center shadow-sm">

                        <svg class="w-6 h-6"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />

                        </svg>

                    </div>

                    <div class="font-bold text-[#0D47A1] text-base leading-snug">
                        Tips agar pengaduan<br>
                        cepat diproses
                    </div>

                </div>


                <!-- GARIS -->
                <div class="hidden lg:block h-10 w-[1px] bg-blue-200"></div>


                <!-- DAFTAR TIPS -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 w-full">


                    <!-- TIPS 1 -->
                    <div class="flex items-center gap-2.5">

                        <span class="w-5 h-5 rounded-full bg-[#1565C0] text-white flex items-center justify-center shrink-0 text-xs font-bold">
                            ✓
                        </span>

                        <span class="text-xs font-medium text-slate-700">
                            Gunakan deskripsi yang jelas
                        </span>

                    </div>


                    <!-- TIPS 2 -->
                    <div class="flex items-center gap-2.5">

                        <span class="w-5 h-5 rounded-full bg-[#1565C0] text-white flex items-center justify-center shrink-0 text-xs font-bold">
                            ✓
                        </span>

                        <span class="text-xs font-medium text-slate-700">
                            Cantumkan lokasi yang tepat
                        </span>

                    </div>


                    <!-- TIPS 3 -->
                    <div class="flex items-center gap-2.5">

                        <span class="w-5 h-5 rounded-full bg-[#1565C0] text-white flex items-center justify-center shrink-0 text-xs font-bold">
                            ✓
                        </span>

                        <span class="text-xs font-medium text-slate-700">
                            Lampirkan foto pendukung bila tersedia
                        </span>

                    </div>


                    <!-- TIPS 4 -->
                    <div class="flex items-center gap-2.5">

                        <span class="w-5 h-5 rounded-full bg-[#1565C0] text-white flex items-center justify-center shrink-0 text-xs font-bold">
                            ✓
                        </span>

                        <span class="text-xs font-medium text-slate-700">
                            Gunakan data yang benar
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection