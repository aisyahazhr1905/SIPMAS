```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Warga SIPMAS')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            font-family: Inter, Roboto, Arial, sans-serif;
            background: #f3f6fa;
            color: #1e2a38;
        }

        a {
            text-decoration: none;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        /* =========================================
           LAYOUT UTAMA
        ========================================== */

        .warga-wrapper {
            min-height: 100vh;
            display: flex;
            background: #f3f6fa;
        }

        /* =========================================
           SIDEBAR WARGA
        ========================================== */

        .warga-sidebar {
            width: 224px;
            min-width: 224px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;

            background: #0f2a44;
            color: #ffffff;

            display: flex;
            flex-direction: column;

            z-index: 1000;
        }

        /* =========================================
           BRAND
        ========================================== */

        .warga-brand {
            height: 72px;
            padding: 14px 16px;

            display: flex;
            align-items: center;
            gap: 10px;

            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .warga-logo {
            width: 38px;
            height: 38px;
            min-width: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;
        }

        .warga-logo img {
            width: 100%;
            height: 100%;

            object-fit: contain;
            display: block;
        }

        .warga-brand-text {
            min-width: 0;
        }

        .warga-brand-title {
            font-size: 15px;
            line-height: 18px;
            font-weight: 800;
            letter-spacing: 0.2px;
        }

        .warga-brand-subtitle {
            margin-top: 1px;
            color: #b9c8d8;
            font-size: 10px;
            line-height: 13px;
        }

        /* =========================================
           USER CARD
        ========================================== */

        .warga-user-card {
            margin: 10px 10px 8px;
            padding: 9px 9px;

            display: flex;
            align-items: center;
            gap: 8px;

            border-radius: 8px;
            background: rgba(255,255,255,0.07);
        }

        .warga-avatar-sidebar {
            width: 31px;
            height: 31px;
            min-width: 31px;

            border-radius: 50%;

            background: #3f86d6;
            color: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 11px;
            font-weight: 800;
        }

        .warga-user-info {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .warga-user-name {
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;

            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .warga-role {
            width: fit-content;
            margin-top: 2px;

            padding: 2px 7px;

            border-radius: 8px;

            background: #3f86d6;
            color: #ffffff;

            font-size: 8px;
            line-height: 10px;
            font-weight: 800;
        }

        /* =========================================
           MENU
        ========================================== */

        .warga-menu {
            padding: 0 10px;
            flex: 1;
        }

        .warga-menu-title {
            padding: 8px 9px 7px;

            color: #8fa6bd;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.7px;
        }

        .warga-menu-link {
            min-height: 39px;
            margin-bottom: 2px;
            padding: 0 10px;

            display: flex;
            align-items: center;
            gap: 10px;

            border-radius: 7px;

            color: #d4dfeb;

            font-size: 12px;
            font-weight: 600;

            transition: 0.15s ease;
        }

        .warga-menu-link:hover {
            background: rgba(63,134,214,0.18);
            color: #ffffff;
        }

        .warga-menu-link.active {
            background: #3f86d6;
            color: #ffffff;
            font-weight: 800;
        }

        .warga-menu-icon {
            width: 18px;
            min-width: 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 15px;
        }

        .warga-menu-text {
            flex: 1;
        }

        .warga-notification-badge {
            min-width: 18px;
            height: 18px;
            padding: 0 5px;

            border-radius: 10px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #e24b45;
            color: #ffffff;

            font-size: 9px;
            font-weight: 800;
        }

        /* =========================================
           SIDEBAR BOTTOM
        ========================================== */

        .warga-sidebar-bottom {
            padding: 12px 10px;

            border-top: 1px solid rgba(255,255,255,0.07);
        }

        .warga-logout-button {
            width: 100%;
            min-height: 38px;

            padding: 0 10px;

            display: flex;
            align-items: center;
            gap: 10px;

            border: none;
            border-radius: 7px;

            background: transparent;
            color: #d9a5a5;

            font-size: 12px;
            font-weight: 600;

            cursor: pointer;
            text-align: left;
        }

        .warga-logout-button:hover {
            background: rgba(226,75,69,0.12);
            color: #ffb2ae;
        }

        /* =========================================
           AREA KONTEN
        ========================================== */

        .warga-main {
            width: calc(100% - 224px);
            min-height: 100vh;
            margin-left: 224px;
        }

        /* =========================================
           NAVBAR
        ========================================== */

        .warga-navbar {
            height: 58px;
            padding: 0 20px;

            background: #ffffff;
            border-bottom: 1px solid #e1e7ee;

            display: flex;
            align-items: center;
            justify-content: space-between;

            position: sticky;
            top: 0;
            z-index: 900;
        }

        .warga-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;

            color: #7b8b9d;
            font-size: 12px;
        }

        .warga-breadcrumb-home {
            color: #7b8b9d;
            font-size: 14px;
        }

        .warga-breadcrumb strong {
            color: #26384b;
            font-weight: 800;
        }

        .warga-navbar-right {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        /* =========================================
           SEARCH
        ========================================== */

        .warga-search {
            width: 130px;
            height: 32px;

            padding: 0 11px;

            border: 1px solid #dfe6ee;
            border-radius: 7px;

            background: #f8fafc;
            color: #34485c;

            font-size: 11px;
            outline: none;
        }

        .warga-search::placeholder {
            color: #a0adbb;
        }

        .warga-search:focus {
            border-color: #8db8df;
            background: #ffffff;
        }

        /* =========================================
           NOTIFICATION NAVBAR
        ========================================== */

        .warga-navbar-notification {
            width: 30px;
            height: 30px;

            position: relative;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #5e7185;

            font-size: 17px;
        }

        .warga-navbar-notification-badge {
            position: absolute;
            top: 0;
            right: 0;

            min-width: 14px;
            height: 14px;

            padding: 0 3px;

            border-radius: 8px;

            background: #e24b45;
            color: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 7px;
            font-weight: 800;
        }

        /* =========================================
           NAVBAR PROFILE
        ========================================== */

        .warga-navbar-profile {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .warga-navbar-avatar {
            width: 31px;
            height: 31px;

            border-radius: 50%;

            background: #3f86d6;
            color: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 10px;
            font-weight: 800;
        }

        .warga-navbar-user {
            display: flex;
            flex-direction: column;
            line-height: 13px;
        }

        .warga-navbar-user-name {
            color: #26384b;
            font-size: 11px;
            font-weight: 800;
        }

        .warga-navbar-user-role {
            color: #8291a1;
            font-size: 9px;
        }

        /* =========================================
           CONTENT
        ========================================== */

        .warga-content {
            padding: 17px 18px 25px;
        }

        /* =========================================
           ALERT
        ========================================== */

        .warga-alert {
            margin-bottom: 14px;
            padding: 11px 14px;

            border-radius: 8px;

            font-size: 12px;
        }

        .warga-alert-success {
            background: #e8f7ef;
            border: 1px solid #bfe7cf;
            color: #24754a;
        }

        .warga-alert-error {
            background: #fdebea;
            border: 1px solid #f2c2bf;
            color: #a82e2a;
        }

        /* =========================================
           RESPONSIVE
        ========================================== */

        @media (max-width: 900px) {

            .warga-sidebar {
                width: 205px;
                min-width: 205px;
            }

            .warga-main {
                width: calc(100% - 205px);
                margin-left: 205px;
            }

            .warga-search {
                width: 110px;
            }

            .warga-navbar-user {
                display: none;
            }
        }

        @media (max-width: 700px) {

            .warga-sidebar {
                width: 72px;
                min-width: 72px;
            }

            .warga-main {
                width: calc(100% - 72px);
                margin-left: 72px;
            }

            .warga-brand {
                justify-content: center;
                padding: 12px;
            }

            .warga-logo {
                width: 40px;
                height: 40px;
                min-width: 40px;
            }

            .warga-brand-text,
            .warga-user-info,
            .warga-menu-title,
            .warga-menu-text {
                display: none;
            }

            .warga-user-card {
                justify-content: center;
                margin: 10px 7px;
            }

            .warga-menu {
                padding: 0 7px;
            }

            .warga-menu-link {
                justify-content: center;
                padding: 0;
            }

            .warga-notification-badge {
                position: absolute;
                margin-left: 20px;
                margin-top: -16px;
            }

            .warga-sidebar-bottom {
                padding: 10px 7px;
            }

            .warga-logout-button {
                justify-content: center;
                padding: 0;
            }

            .warga-navbar {
                padding: 0 12px;
            }

            .warga-breadcrumb {
                font-size: 11px;
            }

            .warga-search {
                display: none;
            }

            .warga-navbar-right {
                gap: 7px;
            }

            .warga-content {
                padding: 13px 12px 20px;
            }
        }
    </style>
</head>

<body>

@php
    $warga = Auth::user();

    $namaWarga = $warga->nama_lengkap ?? 'Warga SIPMAS';

    $namaBagian = explode(' ', trim($namaWarga));

    $initial = '';

    foreach ($namaBagian as $bagian) {
        if ($bagian !== '') {
            $initial .= strtoupper(substr($bagian, 0, 1));
        }

        if (strlen($initial) >= 2) {
            break;
        }
    }

    if ($initial === '') {
        $initial = 'W';
    }

    $jumlahNotifikasiLayout = $jumlahNotifikasi ?? 0;
@endphp


<div class="warga-wrapper">

    <!-- =========================================
         SIDEBAR WARGA
    ========================================== -->

    <aside class="warga-sidebar">

        <!-- BRAND -->
        <div class="warga-brand">

            <div class="warga-logo">
                <img
                    src="{{ asset('images/logo-sipmas.png') }}"
                    alt="Logo SIPMAS"
                >
            </div>

            <div class="warga-brand-text">

                <div class="warga-brand-title">
                    SIPMAS
                </div>

                <div class="warga-brand-subtitle">
                    Kel. Sungai Bangek
                </div>

            </div>

        </div>


        <!-- USER -->
        <div class="warga-user-card">

            <div class="warga-avatar-sidebar">
                {{ $initial }}
            </div>

            <div class="warga-user-info">

                <div class="warga-user-name">
                    {{ $namaWarga }}
                </div>

                <div class="warga-role">
                    WARGA
                </div>

            </div>

        </div>


        <!-- MENU -->
        <nav class="warga-menu">

            <div class="warga-menu-title">
                MENU
            </div>


            <!-- BERANDA -->
            <a
                href="{{ Route::has('warga.dashboard') ? route('warga.dashboard') : url('/warga/dashboard') }}"
                class="warga-menu-link {{ request()->routeIs('warga.dashboard') ? 'active' : '' }}"
            >
                <span class="warga-menu-icon">⌂</span>
                <span class="warga-menu-text">
                    Beranda
                </span>
            </a>


            <!-- AJUKAN PENGADUAN -->
            <a
                href="{{ Route::has('warga.pengaduan.create') ? route('warga.pengaduan.create') : '#' }}"
                class="warga-menu-link {{ request()->routeIs('warga.pengaduan.create') ? 'active' : '' }}"
            >
                <span class="warga-menu-icon">⊕</span>
                <span class="warga-menu-text">
                    Ajukan Pengaduan
                </span>
            </a>


            <!-- PENGADUAN SAYA -->
            <a
                href="{{ Route::has('warga.pengaduan.index') ? route('warga.pengaduan.index') : '#' }}"
                class="warga-menu-link {{ request()->routeIs('warga.pengaduan.index', 'warga.pengaduan.show') ? 'active' : '' }}"
            >
                <span class="warga-menu-icon">▣</span>
                <span class="warga-menu-text">
                    Pengaduan Saya
                </span>
            </a>


            <!-- NOTIFIKASI -->
            <a
                href="{{ Route::has('warga.notifikasi.index') ? route('warga.notifikasi.index') : '#' }}"
                class="warga-menu-link {{ request()->routeIs('warga.notifikasi.*') ? 'active' : '' }}"
            >

                <span class="warga-menu-icon">
                    ♧
                </span>

                <span class="warga-menu-text">
                    Notifikasi
                </span>

                @if($jumlahNotifikasiLayout > 0)

                    <span class="warga-notification-badge">
                        {{ $jumlahNotifikasiLayout > 99 ? '99+' : $jumlahNotifikasiLayout }}
                    </span>

                @endif

            </a>


            <!-- PROFIL -->
            <a
                href="{{ Route::has('warga.profil.index') ? route('warga.profil.index') : '#' }}"
                class="warga-menu-link {{ request()->routeIs('warga.profil.*') ? 'active' : '' }}"
            >

                <span class="warga-menu-icon">
                    ♙
                </span>

                <span class="warga-menu-text">
                    Profil
                </span>

            </a>

        </nav>


        <!-- KELUAR -->
        <div class="warga-sidebar-bottom">

            <form
                action="{{ Route::has('logout') ? route('logout') : '#' }}"
                method="POST"
            >

                @csrf

                <button
                    type="submit"
                    class="warga-logout-button"
                >

                    <span class="warga-menu-icon">
                        ↪
                    </span>

                    <span class="warga-menu-text">
                        Keluar
                    </span>

                </button>

            </form>

        </div>

    </aside>


    <!-- =========================================
         MAIN
    ========================================== -->

    <div class="warga-main">

        <!-- NAVBAR -->
        <header class="warga-navbar">

            <!-- BREADCRUMB -->
            <div class="warga-breadcrumb">

                <span class="warga-breadcrumb-home">
                    ⌂
                </span>

                <span>
                    /
                </span>

                <strong>
                    @yield('breadcrumb', 'Beranda')
                </strong>

            </div>


            <!-- RIGHT -->
            <div class="warga-navbar-right">

                <!-- SEARCH -->
                <input
                    type="text"
                    class="warga-search"
                    placeholder="Cari..."
                >


                <!-- NOTIFICATION -->
                <a
                    href="{{ Route::has('warga.notifikasi.index') ? route('warga.notifikasi.index') : '#' }}"
                    class="warga-navbar-notification"
                >

                    ♧

                    @if($jumlahNotifikasiLayout > 0)

                        <span class="warga-navbar-notification-badge">
                            {{ $jumlahNotifikasiLayout > 9 ? '9+' : $jumlahNotifikasiLayout }}
                        </span>

                    @endif

                </a>


                <!-- PROFILE -->
                <div class="warga-navbar-profile">

                    <div class="warga-navbar-avatar">
                        {{ $initial }}
                    </div>

                    <div class="warga-navbar-user">

                        <div class="warga-navbar-user-name">
                            {{ $namaWarga }}
                        </div>

                        <div class="warga-navbar-user-role">
                            Warga
                            @if(!empty($warga->id_rt_rw))
                                · RT/RW
                            @endif
                        </div>

                    </div>

                </div>

            </div>

        </header>


        <!-- CONTENT -->
        <main class="warga-content">

            @if(session('success'))

                <div class="warga-alert warga-alert-success">
                    {{ session('success') }}
                </div>

            @endif


            @if(session('error'))

                <div class="warga-alert warga-alert-error">
                    {{ session('error') }}
                </div>

            @endif


            @if($errors->any())

                <div class="warga-alert warga-alert-error">

                    <strong>
                        Terjadi kesalahan:
                    </strong>

                    <ul style="margin: 6px 0 0 18px;">

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            @yield('content')

        </main>

    </div>

</div>

</body>
</html>
```