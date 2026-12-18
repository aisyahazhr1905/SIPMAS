<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beri Penilaian - SIPMAS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f7fa;
            color: #243447;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button,
        input,
        textarea {
            font-family: inherit;
        }

        /* =====================================================
           LAYOUT
        ===================================================== */

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* =====================================================
           SIDEBAR
        ===================================================== */

        .sidebar {
            width: 240px;
            min-width: 240px;
            background: #103b5c;
            color: #fff;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 50;
            display: flex;
            flex-direction: column;
        }

        /* LOGO */

        .brand {
            height: 78px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .warga-logo {
            width: 42px;
            height: 42px;
            min-width: 42px;
            max-width: 42px;

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;
            border-radius: 8px;
            background: #ffffff;
        }

        .warga-logo img {
            width: 36px;
            height: 36px;
            max-width: 36px;
            max-height: 36px;

            object-fit: contain;
            display: block;
        }

        .brand-text {
            line-height: 1.15;
        }

        .brand-name {
            font-size: 16px;
            font-weight: 700;
            letter-spacing: .2px;
        }

        .brand-subtitle {
            font-size: 9px;
            color: #b9cddd;
            margin-top: 4px;
        }

        /* USER CARD */

        .user-card {
            margin: 8px 14px 18px;
            padding: 12px 10px;

            display: flex;
            align-items: center;
            gap: 10px;

            border-radius: 10px;
            background: rgba(255,255,255,.06);
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            min-width: 38px;

            border-radius: 50%;
            background: #2f80c9;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 12px;
            font-weight: 700;
            color: #fff;
        }

        .user-info {
            min-width: 0;
        }

        .user-name {
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            margin-top: 3px;
            font-size: 9px;
            color: #b9cddd;
            text-transform: uppercase;
        }

        /* MENU */

        .menu-title {
            padding: 0 20px 8px;

            font-size: 9px;
            font-weight: 700;
            color: #87a6bd;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .menu {
            padding: 0 10px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 11px;

            padding: 11px 12px;
            margin-bottom: 4px;

            border-radius: 8px;

            font-size: 11px;
            color: #d5e3ed;

            transition: .2s;
        }

        .menu-item:hover {
            background: rgba(255,255,255,.08);
        }

        .menu-item.active {
            background: #2375b9;
            color: #fff;
        }

        .menu-icon {
            width: 18px;
            min-width: 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 13px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 14px 14px 18px;
        }

        .logout-btn {
            width: 100%;
            border: 0;
            background: transparent;
            color: #d5e3ed;

            display: flex;
            align-items: center;
            gap: 10px;

            padding: 10px 8px;

            cursor: pointer;
            font-size: 11px;
            text-align: left;
        }

        .logout-btn:hover {
            color: #fff;
        }

        /* =====================================================
           MAIN
        ===================================================== */

        .main {
            margin-left: 240px;
            width: calc(100% - 240px);
            min-height: 100vh;
        }

        /* NAVBAR */

        .navbar {
            height: 70px;
            background: #fff;

            border-bottom: 1px solid #e6ebef;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 24px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;

            font-size: 10px;
            color: #8998a5;
        }

        .breadcrumb .current {
            color: #29445b;
            font-weight: 600;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .search {
            width: 155px;
            height: 32px;

            border: 1px solid #dfe5e9;
            border-radius: 6px;

            padding: 0 12px;

            outline: none;
            font-size: 10px;
            color: #405363;
        }

        .search::placeholder {
            color: #a1adb7;
        }

        .notification-icon {
            position: relative;
            font-size: 15px;
            color: #60798b;
        }

        .notification-badge {
            position: absolute;
            top: -6px;
            right: -7px;

            width: 13px;
            height: 13px;

            border-radius: 50%;
            background: #df5261;
            color: #fff;

            font-size: 7px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-avatar {
            width: 32px;
            height: 32px;

            border-radius: 50%;
            background: #2f80c9;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #fff;
            font-size: 10px;
            font-weight: 700;
        }

        .navbar-user-info {
            line-height: 1.15;
        }

        .navbar-user-name {
            font-size: 10px;
            font-weight: 700;
        }

        .navbar-user-role {
            font-size: 8px;
            color: #82909a;
            margin-top: 2px;
        }

        /* =====================================================
           CONTENT / DETAIL PENGADUAN
        ===================================================== */

        .content {
            padding: 24px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
        }

        .page-heading h1 {
            font-size: 24px;
            color: #193b56;
            margin-bottom: 5px;
        }

        .page-heading p {
            font-size: 11px;
            color: #84919b;
        }

        .back-link {
            font-size: 10px;
            color: #357eb8;
            font-weight: 600;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr);
            gap: 18px;
        }

        .card {
            background: #fff;
            border: 1px solid #e4e9ed;
            border-radius: 10px;
            padding: 20px;
        }

        .ticket-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .ticket {
            font-size: 11px;
            font-weight: 700;
            color: #2d70a4;
        }

        .status {
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 8px;
            font-weight: 700;
            color: #14735a;
            background: #e4f6ef;
        }

        .detail-title {
            font-size: 19px;
            color: #243d50;
            margin-bottom: 8px;
        }

        .detail-category {
            font-size: 9px;
            color: #8997a0;
            margin-bottom: 18px;
        }

        .detail-line {
            border-top: 1px solid #edf0f2;
            padding-top: 15px;
            margin-top: 15px;
        }

        .detail-label {
            font-size: 9px;
            font-weight: 700;
            color: #6c7d89;
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 11px;
            color: #364c5d;
            line-height: 1.6;
        }

        /* RIWAYAT */

        .history-title {
            font-size: 13px;
            font-weight: 700;
            color: #29445b;
            margin-bottom: 18px;
        }

        .history {
            position: relative;
            padding-left: 20px;
        }

        .history::before {
            content: "";
            position: absolute;
            left: 4px;
            top: 4px;
            bottom: 4px;

            width: 1px;
            background: #d7e0e6;
        }

        .history-item {
            position: relative;
            margin-bottom: 18px;
        }

        .history-item:last-child {
            margin-bottom: 0;
        }

        .history-dot {
            position: absolute;
            left: -20px;
            top: 2px;

            width: 9px;
            height: 9px;

            border-radius: 50%;
            background: #287cb8;
            border: 2px solid #fff;
            box-shadow: 0 0 0 1px #287cb8;
        }

        .history-status {
            font-size: 9px;
            font-weight: 700;
            color: #29445b;
        }

        .history-date {
            margin-top: 3px;
            font-size: 8px;
            color: #8997a0;
        }

        /* =====================================================
           MODAL OVERLAY
        ===================================================== */

        .modal-overlay {
            position: fixed;
            inset: 0;

            background: rgba(26, 53, 73, .58);

            display: flex;
            align-items: center;
            justify-content: center;

            z-index: 100;
            padding: 20px;
        }

        /* =====================================================
           MODAL
        ===================================================== */

        .rating-modal {
            width: 100%;
            max-width: 465px;

            background: #fff;
            border-radius: 15px;

            padding: 26px 28px 22px;

            box-shadow: 0 18px 55px rgba(0,0,0,.20);

            animation: modalShow .2s ease-out;
        }

        @keyframes modalShow {
            from {
                opacity: 0;
                transform: translateY(10px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-title {
            font-size: 20px;
            font-weight: 700;
            color: #263d4f;
            margin-bottom: 6px;
        }

        .modal-ticket {
            font-size: 9px;
            color: #7c8993;
            margin-bottom: 20px;

            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .question {
            font-size: 11px;
            font-weight: 700;
            color: #263d4f;
            margin-bottom: 10px;
        }

        .required {
            color: #df5362;
        }

        /* RATING */

        .rating-wrapper {
            margin-bottom: 22px;
        }

        .stars {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .star {
            width: 29px;
            height: 29px;

            border: none;
            background: transparent;

            padding: 0;
            margin: 0;

            cursor: pointer;

            color: #d8e0e4;

            font-size: 30px;
            line-height: 29px;

            transition: transform .15s, color .15s;
        }

        .star:hover {
            transform: scale(1.08);
        }

        .star.active {
            color: #f2bd45;
        }

        .rating-label {
            margin-top: 7px;

            font-size: 8px;
            color: #8997a0;
        }

        /* COMMENT */

        .comment-label {
            display: block;

            font-size: 10px;
            font-weight: 700;
            color: #334b5e;

            margin-bottom: 7px;
        }

        .comment-input {
            width: 100%;
            min-height: 88px;

            resize: vertical;

            border: 1px solid #d8e0e5;
            border-radius: 8px;

            padding: 10px 11px;

            outline: none;

            font-size: 10px;
            line-height: 1.5;

            color: #334b5e;

            transition: border-color .2s, box-shadow .2s;
        }

        .comment-input:focus {
            border-color: #4a94ca;
            box-shadow: 0 0 0 3px rgba(74,148,202,.10);
        }

        .comment-input::placeholder {
            color: #a0abb3;
        }

        .counter {
            text-align: right;
            font-size: 8px;
            color: #8d99a1;
            margin-top: 4px;
        }

        /* BUTTON */

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;

            margin-top: 16px;
        }

        .btn {
            height: 34px;

            border: none;
            border-radius: 7px;

            padding: 0 16px;

            font-size: 9px;
            font-weight: 700;

            cursor: pointer;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;

            transition: .2s;
        }

        .btn-cancel {
            background: #f0f3f5;
            color: #71808b;
        }

        .btn-cancel:hover {
            background: #e5eaed;
        }

        .btn-submit {
            background: #3286c8;
            color: #fff;
        }

        .btn-submit:hover {
            background: #2778b7;
        }

        .btn-submit:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 900px) {

            .sidebar {
                width: 205px;
                min-width: 205px;
            }

            .main {
                margin-left: 205px;
                width: calc(100% - 205px);
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {

            .sidebar {
                position: relative;
                width: 100%;
                min-width: 100%;
                min-height: auto;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .app {
                display: block;
            }

            .sidebar-bottom {
                margin-top: 10px;
            }

            .navbar {
                padding: 0 14px;
            }

            .navbar-right {
                gap: 8px;
            }

            .navbar-user-info {
                display: none;
            }

            .search {
                width: 100px;
            }

            .content {
                padding: 15px;
            }

            .rating-modal {
                max-width: 100%;
                padding: 22px 20px 18px;
            }
        }
    </style>
</head>

<body>

<div class="app">

    {{-- =====================================================
         SIDEBAR WARGA
    ====================================================== --}}
    <aside class="sidebar">

        {{-- LOGO SIPMAS --}}
        <div class="brand">

            <div class="warga-logo">
                <img
                    src="{{ asset('images/logo-sipmas.png') }}"
                    alt="Logo SIPMAS"
                >
            </div>

            <div class="brand-text">
                <div class="brand-name">
                    SIPMAS
                </div>

                <div class="brand-subtitle">
                    Kel. Sungai Bangek
                </div>
            </div>

        </div>


        {{-- USER --}}
        @php
            $user = auth()->user();

            $namaUser = $user->nama_lengkap
                ?? $user->name
                ?? 'Warga';

            $inisial = collect(
                preg_split('/\s+/', trim($namaUser))
            )
            ->filter()
            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
            ->take(2)
            ->implode('');
        @endphp

        <div class="user-card">

            <div class="user-avatar">
                {{ $inisial ?: 'WR' }}
            </div>

            <div class="user-info">

                <div class="user-name">
                    {{ $namaUser }}
                </div>

                <div class="user-role">
                    Warga
                </div>

            </div>

        </div>


        {{-- MENU --}}
        <div class="menu-title">
            Menu
        </div>

        <nav class="menu">

            {{-- Beranda --}}
            <a
                href="{{ route('warga.dashboard') }}"
                class="menu-item"
            >
                <span class="menu-icon">⌂</span>
                <span>Beranda</span>
            </a>


            {{-- Ajukan Pengaduan --}}
            <a
                href="{{ route('warga.pengaduan.create') }}"
                class="menu-item"
            >
                <span class="menu-icon">✎</span>
                <span>Ajukan Pengaduan</span>
            </a>


            {{-- Pengaduan Saya --}}
            <a
                href="{{ route('warga.pengaduan.index') }}"
                class="menu-item active"
            >
                <span class="menu-icon">▣</span>
                <span>Pengaduan Saya</span>
            </a>


            {{-- Notifikasi --}}
            <a
                href="{{ route('warga.notifikasi.index') }}"
                class="menu-item"
            >
                <span class="menu-icon">♧</span>
                <span>Notifikasi</span>
            </a>


            {{-- Profil --}}
            <a
                href="{{ route('warga.profil.index') }}"
                class="menu-item"
            >
                <span class="menu-icon">♙</span>
                <span>Profil</span>
            </a>

        </nav>


        {{-- LOGOUT --}}
        <div class="sidebar-bottom">

            <form
                action="{{ route('logout') }}"
                method="POST"
            >
                @csrf

                <button
                    type="submit"
                    class="logout-btn"
                >
                    <span>↪</span>
                    <span>Keluar</span>
                </button>

            </form>

        </div>

    </aside>


    {{-- =====================================================
         MAIN
    ====================================================== --}}
    <main class="main">

        {{-- NAVBAR --}}
        <header class="navbar">

            <div class="breadcrumb">

                <span>⌂</span>

                <span>/</span>

                <span>Pengaduan Saya</span>

                <span>/</span>

                <span class="current">
                    Detail Pengaduan
                </span>

            </div>


            <div class="navbar-right">

                <input
                    type="text"
                    class="search"
                    placeholder="Cari..."
                >


                <div class="notification-icon">

                    ♧

                    @php
                        $unreadCount = \Illuminate\Support\Facades\DB::table('notifikasi')
                            ->where('id_penerima', auth()->user()->id_pengguna)
                            ->where('status_baca', 'belum_dibaca')
                            ->count();
                    @endphp

                    @if($unreadCount > 0)
                        <span class="notification-badge">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif

                </div>


                <div class="navbar-user">

                    <div class="navbar-avatar">
                        {{ $inisial ?: 'WR' }}
                    </div>

                    <div class="navbar-user-info">

                        <div class="navbar-user-name">
                            {{ $namaUser }}
                        </div>

                        <div class="navbar-user-role">
                            Warga
                        </div>

                    </div>

                </div>

            </div>

        </header>


        {{-- =================================================
             DETAIL PENGADUAN DI BACKGROUND
        ================================================== --}}
        <section class="content">

            <div class="page-heading">

                <div>

                    <h1>
                        Detail Pengaduan
                    </h1>

                    <p>
                        Informasi lengkap dan linimasa tindak lanjut.
                    </p>

                </div>

                <a
                    href="{{ route('warga.pengaduan.show', $pengaduan->id_pengaduan) }}"
                    class="back-link"
                >
                    ← Kembali
                </a>

            </div>


            <div class="detail-grid">

                {{-- DETAIL --}}
                <div class="card">

                    <div class="ticket-row">

                        <span class="ticket">
                            {{ $pengaduan->no_tiket }}
                        </span>

                        <span class="status">
                            {{ ucfirst($pengaduan->status) }}
                        </span>

                    </div>


                    <div class="detail-title">
                        {{ $pengaduan->judul }}
                    </div>


                    <div class="detail-category">

                        Kategori:
                        {{ optional($pengaduan->kategori)->nama_kategori ?? '-' }}

                    </div>


                    <div class="detail-line">

                        <div class="detail-label">
                            Uraian Pengaduan
                        </div>

                        <div class="detail-value">
                            {{ $pengaduan->uraian }}
                        </div>

                    </div>


                    <div class="detail-line">

                        <div class="detail-label">
                            Lokasi Kejadian
                        </div>

                        <div class="detail-value">
                            {{ $pengaduan->lokasi_kejadian }}
                        </div>

                    </div>


                    <div class="detail-line">

                        <div class="detail-label">
                            Tanggal Pengaduan
                        </div>

                        <div class="detail-value">

                            @if($pengaduan->tgl_pengaduan)
                                {{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('d M Y, H:i') }}
                            @else
                                -
                            @endif

                        </div>

                    </div>

                </div>


                {{-- RIWAYAT --}}
                <div class="card">

                    <div class="history-title">
                        Riwayat penanganan
                    </div>

                    <div class="history">

                        @forelse($pengaduan->riwayatStatus as $riwayat)

                            <div class="history-item">

                                <span class="history-dot"></span>

                                <div class="history-status">
                                    {{ ucfirst($riwayat->status) }}
                                </div>

                                <div class="history-date">

                                    @if($riwayat->tgl_perubahan)
                                        {{ \Carbon\Carbon::parse($riwayat->tgl_perubahan)->format('d M Y, H:i') }}
                                    @endif

                                    @if($riwayat->petugas)
                                        · {{ $riwayat->petugas->nama_lengkap }}
                                    @endif

                                </div>

                            </div>

                        @empty

                            <div class="history-date">
                                Belum ada riwayat penanganan.
                            </div>

                        @endforelse

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>


{{-- =========================================================
     MODAL BERI PENILAIAN
========================================================= --}}
<div class="modal-overlay">

    <div class="rating-modal">

        <div class="modal-title">
            Beri Penilaian
        </div>


        <div class="modal-ticket">

            {{ $pengaduan->no_tiket }}
            -

            {{ $pengaduan->judul }}

        </div>


        <form
            action="{{ route('warga.penilaian.store', $pengaduan->id_pengaduan) }}"
            method="POST"
            id="ratingForm"
        >

            @csrf


            {{-- PERTANYAAN --}}
            <div class="question">

                Seberapa puas Anda dengan penanganan ini?

                <span class="required">
                    *
                </span>

            </div>


            {{-- RATING --}}
            <div class="rating-wrapper">

                <div
                    class="stars"
                    id="stars"
                >

                    @for($i = 1; $i <= 5; $i++)

                        <button
                            type="button"
                            class="star"
                            data-rating="{{ $i }}"
                            aria-label="Rating {{ $i }}"
                        >
                            ★
                        </button>

                    @endfor

                </div>


                <div
                    class="rating-label"
                    id="ratingLabel"
                >
                    Silakan pilih rating
                </div>

            </div>


            {{-- KOMENTAR --}}
            <label
                for="komentar"
                class="comment-label"
            >
                Komentar (opsional)
            </label>


            <textarea
                name="komentar"
                id="komentar"
                class="comment-input"
                maxlength="1000"
                placeholder="Tuliskan komentar Anda..."
            >{{ old('komentar') }}</textarea>


            <div class="counter">
                <span id="counter">0</span>/1000
            </div>


            {{-- HIDDEN RATING --}}
            <input
                type="hidden"
                name="rating"
                id="rating"
                value="{{ old('rating') }}"
            >


            {{-- BUTTON --}}
            <div class="modal-actions">

                <a
                    href="{{ route('warga.pengaduan.show', $pengaduan->id_pengaduan) }}"
                    class="btn btn-cancel"
                >
                    Batal
                </a>


                <button
                    type="submit"
                    class="btn btn-submit"
                    id="submitButton"
                    disabled
                >
                    ▶
                    Kirim Penilaian
                </button>

            </div>

        </form>

    </div>

</div>


<script>

    document.addEventListener('DOMContentLoaded', function () {

        const stars = document.querySelectorAll('.star');

        const ratingInput = document.getElementById('rating');

        const ratingLabel = document.getElementById('ratingLabel');

        const submitButton = document.getElementById('submitButton');

        const komentar = document.getElementById('komentar');

        const counter = document.getElementById('counter');


        const ratingTexts = {
            1: 'Tidak puas',
            2: 'Kurang puas',
            3: 'Cukup puas',
            4: 'Puas',
            5: 'Sangat puas'
        };


        let currentRating = Number(ratingInput.value) || 0;


        function updateStars(rating) {

            stars.forEach(function (star) {

                const value = Number(
                    star.dataset.rating
                );

                if (value <= rating) {

                    star.classList.add('active');

                } else {

                    star.classList.remove('active');

                }

            });


            if (rating > 0) {

                ratingLabel.textContent =
                    ratingTexts[rating];

                submitButton.disabled = false;

            } else {

                ratingLabel.textContent =
                    'Silakan pilih rating';

                submitButton.disabled = true;

            }

        }


        stars.forEach(function (star) {

            star.addEventListener('click', function () {

                currentRating =
                    Number(this.dataset.rating);

                ratingInput.value =
                    currentRating;

                updateStars(currentRating);

            });

        });


        komentar.addEventListener('input', function () {

            counter.textContent =
                this.value.length;

        });


        // Jika ada old input setelah validasi
        if (currentRating > 0) {

            updateStars(currentRating);

        }


        counter.textContent =
            komentar.value.length;

    });

</script>

</body>
</html>