<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'SIPMAS')
    </title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f6fa;
            color: #243b53;
        }

        body {
            overflow-x: hidden;
        }

        /* ================================
           LAYOUT UTAMA
        ================================= */

        .petugas-layout {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ================================
           SIDEBAR
        ================================= */

        .petugas-sidebar {
            width: 224px;
            min-width: 224px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #123b59;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        /* LOGO */

        .petugas-brand {
            height: 112px;
            padding: 20px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .petugas-brand-logo {
            width: 44px;
            height: 44px;
            border-radius: 9px;
            background: #378bd5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            font-weight: 700;
            color: white;
        }

        .petugas-brand-text {
            line-height: 1.25;
        }

        .petugas-brand-title {
            font-size: 16px;
            font-weight: 700;
        }

        .petugas-brand-subtitle {
            font-size: 10px;
            color: #d6e5f1;
            margin-top: 3px;
        }

        /* PROFILE */

        .petugas-profile {
            margin: 12px;
            padding: 11px;
            border-radius: 9px;
            background: #205477;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .petugas-avatar {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 50%;
            background: #3b91dc;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 14px;
            font-weight: 700;
        }

        .petugas-profile-name {
            font-size: 13px;
            font-weight: 700;
            color: white;
            white-space: nowrap;
        }

        .petugas-role {
            display: inline-block;
            margin-top: 3px;
            padding: 2px 8px;
            background: #378bd5;
            border-radius: 10px;
            color: white;
            font-size: 8px;
            font-weight: 700;
        }

        /* MENU */

        .petugas-menu-title {
            padding: 7px 20px 6px;
            font-size: 9px;
            color: #8fb2ca;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .petugas-menu {
            padding: 0 10px;
        }

        .petugas-menu a {
            height: 39px;
            margin: 2px 0;
            padding: 0 11px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: #dbe8f2;
            font-size: 12px;
            font-weight: 500;
            transition: .2s;
        }

        .petugas-menu a:hover {
            background: rgba(255,255,255,.08);
        }

        .petugas-menu a.active {
            background: #3787c5;
            color: white;
            font-weight: 700;
            box-shadow: inset 3px 0 0 #8bd0ff;
        }

        .petugas-menu-icon {
            width: 18px;
            min-width: 18px;
            text-align: center;
            font-size: 14px;
        }

        /* LOGOUT */

        .petugas-logout {
            margin-top: auto;
            padding: 10px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .petugas-logout a {
            height: 36px;
            padding: 0 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ff9c9c;
            text-decoration: none;
            font-size: 12px;
            border-radius: 7px;
        }

        .petugas-logout a:hover {
            background: rgba(255,255,255,.07);
        }

        /* ================================
           MAIN
        ================================= */

        .petugas-main {
            margin-left: 224px;
            width: calc(100% - 224px);
            min-height: 100vh;
            background: #f3f6fa;
        }

        /* ================================
           TOPBAR
        ================================= */

        .petugas-topbar {
            height: 62px;
            background: white;
            border-bottom: 1px solid #e2e8ef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .petugas-breadcrumb {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #8a9caf;
            font-size: 11px;
        }

        .petugas-breadcrumb strong {
            color: #2e4053;
        }

        .petugas-topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .petugas-search {
            width: 138px;
            height: 34px;
            border: 1px solid #d9e2eb;
            border-radius: 7px;
            background: #f9fbfd;
            padding: 0 11px;
            outline: none;
            color: #536b82;
            font-size: 11px;
        }

        .petugas-search::placeholder {
            color: #9badbe;
        }

        .petugas-notif-top {
            color: #6d8297;
            font-size: 17px;
        }

        .petugas-user {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .petugas-user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #378bd5;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 13px;
            font-weight: 700;
        }

        .petugas-user-name {
            font-size: 13px;
            font-weight: 700;
            color: #173954;
        }

        .petugas-user-role {
            margin-top: 2px;
            font-size: 10px;
            color: #8ca0b3;
        }

        /* ================================
           CONTENT
        ================================= */

        .petugas-content {
            padding: 27px 20px;
            min-height: calc(100vh - 62px);
        }

        .petugas-page-heading {
            margin-bottom: 20px;
        }

        .petugas-page-heading h1 {
            font-size: 25px;
            color: #1d3852;
            font-weight: 700;
        }

        .petugas-page-heading p {
            margin-top: 6px;
            color: #7790a6;
            font-size: 12px;
        }

        /* ================================
           RESPONSIVE
        ================================= */

        @media (max-width: 900px) {

            .petugas-sidebar {
                width: 200px;
                min-width: 200px;
            }

            .petugas-main {
                margin-left: 200px;
                width: calc(100% - 200px);
            }

            .petugas-topbar {
                padding: 0 18px;
            }

            .petugas-search {
                width: 120px;
            }
        }

        @media (max-width: 700px) {

            .petugas-sidebar {
                width: 185px;
                min-width: 185px;
            }

            .petugas-main {
                margin-left: 185px;
                width: calc(100% - 185px);
            }

            .petugas-profile-name,
            .petugas-brand-subtitle {
                display: none;
            }

            .petugas-topbar {
                padding: 0 12px;
            }

            .petugas-user-name,
            .petugas-user-role {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="petugas-layout">

    <!-- =========================
         SIDEBAR
    ========================== -->

    <aside class="petugas-sidebar">

        <div class="petugas-brand">

            <div class="petugas-brand-logo">
                S
            </div>

            <div class="petugas-brand-text">

                <div class="petugas-brand-title">
                    SIPMAS
                </div>

                <div class="petugas-brand-subtitle">
                    Kel. Sungai Bangek
                </div>

            </div>

        </div>


        <div class="petugas-profile">

            <div class="petugas-avatar">
                @php
                    $namaUser = auth()->user()->nama_lengkap ?? 'Petugas';
                    $inisial = strtoupper(substr($namaUser, 0, 2));
                @endphp

                {{ $inisial }}
            </div>

            <div>

                <div class="petugas-profile-name">
                    {{ $namaUser }}
                </div>

                <span class="petugas-role">
                    PETUGAS
                </span>

            </div>

        </div>


        <div class="petugas-menu-title">
            Menu
        </div>


        <nav class="petugas-menu">

            <a
                href="{{ route('petugas.dashboard') }}"
                class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}"
            >
                <span class="petugas-menu-icon">⌂</span>
                <span>Dashboard</span>
            </a>


            <a
                href="{{ route('petugas.pengaduan.index') }}"
                class="{{ request()->routeIs('petugas.pengaduan.index') || request()->routeIs('petugas.pengaduan.show') ? 'active' : '' }}"
            >
                <span class="petugas-menu-icon">▱</span>
                <span>Pengaduan Masuk</span>
            </a>


            <a
                href="{{ route('petugas.pengaduan.create') }}"
                class="{{ request()->routeIs('petugas.pengaduan.create') ? 'active' : '' }}"
            >
                <span class="petugas-menu-icon">✎</span>
                <span>Input Pengaduan</span>
            </a>


            <a
                href="{{ route('petugas.pengaduan.arsip') }}"
                class="{{ request()->routeIs('petugas.pengaduan.arsip') ? 'active' : '' }}"
            >
                <span class="petugas-menu-icon">▤</span>
                <span>Arsip Pengaduan</span>
            </a>


            <a
                href="{{ route('petugas.pengaduan.laporan') }}"
                class="{{ request()->routeIs('petugas.pengaduan.laporan') ? 'active' : '' }}"
            >
                <span class="petugas-menu-icon">⇩</span>
                <span>Laporan</span>
            </a>


            <a
                href="{{ route('petugas.notifikasi.index') }}"
                class="{{ request()->routeIs('petugas.notifikasi.*') ? 'active' : '' }}"
            >
                <span class="petugas-menu-icon">♧</span>
                <span>Notifikasi</span>

                @if(isset($jumlahNotifikasi) && $jumlahNotifikasi > 0)

                    <span
                        style="
                            margin-left:auto;
                            min-width:16px;
                            height:16px;
                            padding:0 4px;
                            border-radius:10px;
                            background:#ef5c58;
                            color:white;
                            font-size:8px;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                        "
                    >
                        {{ $jumlahNotifikasi }}
                    </span>

                @endif

            </a>

        </nav>


        <div class="petugas-logout">

            <a
                href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            >
                <span>⇥</span>
                <span>Keluar</span>
            </a>

            <form
                id="logout-form"
                action="{{ route('logout') }}"
                method="POST"
                style="display:none;"
            >
                @csrf
            </form>

        </div>

    </aside>


    <!-- =========================
         MAIN
    ========================== -->

    <main class="petugas-main">

        <header class="petugas-topbar">

            <div class="petugas-breadcrumb">

                <span>⌂</span>
                <span>›</span>

                @yield('breadcrumb')

            </div>


            <div class="petugas-topbar-right">

                <input
                    type="text"
                    class="petugas-search"
                    placeholder="⌕  Cari..."
                >

                <div class="petugas-notif-top">
                    ♧
                </div>


                <div class="petugas-user">

                    <div class="petugas-user-avatar">

                        {{ $inisial }}

                    </div>


                    <div>

                        <div class="petugas-user-name">
                            {{ $namaUser }}
                        </div>

                        <div class="petugas-user-role">
                            Petugas Kelurahan
                        </div>

                    </div>

                </div>

            </div>

        </header>


        <section class="petugas-content">

            @yield('content')

        </section>

    </main>

</div>


@stack('scripts')

</body>
</html>