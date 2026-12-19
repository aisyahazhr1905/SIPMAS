<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Dashboard Petugas - SIPMAS')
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
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f6fa;
            color: #243447;
        }

        /* =====================================================
           LAYOUT UTAMA
        ===================================================== */

        .petugas-layout {
            width: 100%;
            min-height: 100vh;
            display: flex;
            background: #f3f6fa;
        }


        /* =====================================================
           SIDEBAR
        ===================================================== */

        .petugas-sidebar {
            position: fixed;
            top: 0;
            left: 0;

            width: 220px;
            height: 100vh;

            display: flex;
            flex-direction: column;

            padding: 18px 12px;

            background: #12304d;

            color: #ffffff;

            z-index: 1000;

            overflow-y: auto;
        }


        /* =====================================================
           BRAND
        ===================================================== */

        .petugas-brand {
            display: flex;
            align-items: center;

            gap: 10px;

            padding: 4px 7px 20px;
        }

        .petugas-brand-logo {
            width: 34px;
            height: 34px;

            border-radius: 7px;

            background: #3989d7;

            color: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 18px;
            font-weight: 700;

            flex-shrink: 0;
        }

        .petugas-brand-title {
            font-size: 17px;
            font-weight: 700;

            line-height: 1.1;
        }

        .petugas-brand-subtitle {
            margin-top: 3px;

            color: #a9bfd2;

            font-size: 10px;
        }


        /* =====================================================
           PROFILE
        ===================================================== */

        .petugas-profile {
            display: flex;
            align-items: center;

            gap: 10px;

            padding: 10px 9px;

            margin-bottom: 18px;

            border-radius: 10px;

            background: rgba(255, 255, 255, 0.08);
        }

        .petugas-profile-avatar {
            width: 38px;
            height: 38px;

            border-radius: 50%;

            background: #3989d7;

            color: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 13px;
            font-weight: 700;

            flex-shrink: 0;
        }

        .petugas-profile-name {
            max-width: 130px;

            overflow: hidden;

            white-space: nowrap;

            text-overflow: ellipsis;

            font-size: 12px;
            font-weight: 700;
        }

        .petugas-profile-role {
            display: inline-block;

            margin-top: 3px;

            padding: 2px 7px;

            border-radius: 4px;

            background: #3989d7;

            color: #ffffff;

            font-size: 8px;
            font-weight: 700;

            letter-spacing: .5px;
        }


        /* =====================================================
           MENU TITLE
        ===================================================== */

        .petugas-menu-title {
            padding: 0 10px;

            margin-bottom: 7px;

            color: #819bb1;

            font-size: 10px;

            letter-spacing: 1px;
        }


        /* =====================================================
           MENU
        ===================================================== */

        .petugas-menu {
            display: flex;
            flex-direction: column;

            gap: 3px;
        }

        .petugas-menu a {
            min-height: 38px;

            display: flex;
            align-items: center;

            gap: 11px;

            padding: 0 10px;

            border-radius: 8px;

            color: #c7d5e2;

            text-decoration: none;

            font-size: 13px;

            transition: .2s ease;
        }

        .petugas-menu a:hover {
            background: rgba(255, 255, 255, .08);

            color: #ffffff;
        }

        .petugas-menu a.active {
            background: #3779b5;

            color: #ffffff;

            font-weight: 700;

            box-shadow: inset 3px 0 0 #8fc4ee;
        }

        .petugas-menu-icon {
            width: 20px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            font-size: 17px;

            flex-shrink: 0;
        }


        /* =====================================================
           BADGE NOTIFIKASI
        ===================================================== */

        .petugas-notification-badge {
            min-width: 18px;
            height: 18px;

            padding: 0 5px;

            margin-left: auto;

            border-radius: 20px;

            background: #ef5b55;

            color: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 9px;
            font-weight: 700;
        }


        /* =====================================================
           LOGOUT
        ===================================================== */

        .petugas-logout {
            margin-top: auto;

            padding-top: 15px;

            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .petugas-logout form {
            width: 100%;
        }

        .petugas-logout button {
            width: 100%;

            min-height: 38px;

            border: none;

            background: transparent;

            color: #e4b2ae;

            display: flex;
            align-items: center;

            padding: 0 10px;

            border-radius: 8px;

            font-size: 13px;

            cursor: pointer;

            text-align: left;

            transition: .2s ease;
        }

        .petugas-logout button:hover {
            background: rgba(255, 255, 255, .08);

            color: #ffffff;
        }


        /* =====================================================
           MAIN
        ===================================================== */

        .petugas-main {
            width: calc(100% - 220px);

            min-height: 100vh;

            margin-left: 220px;

            display: flex;
            flex-direction: column;

            background: #f3f6fa;
        }


        /* =====================================================
           TOPBAR
        ===================================================== */

        .petugas-topbar {
            width: 100%;

            height: 64px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 28px;

            background: #ffffff;

            border-bottom: 1px solid #e0e7ee;
        }


        /* =====================================================
           BREADCRUMB
        ===================================================== */

        .petugas-breadcrumb {
            display: flex;
            align-items: center;

            gap: 8px;

            color: #8395a7;

            font-size: 13px;
        }

        .petugas-breadcrumb span:first-child {
            color: #73879a;

            font-size: 16px;
        }

        .petugas-breadcrumb strong {
            color: #263b50;

            font-weight: 700;
        }


        /* =====================================================
           TOPBAR RIGHT
        ===================================================== */

        .petugas-topbar-right {
            display: flex;
            align-items: center;

            gap: 18px;
        }


        /* =====================================================
           SEARCH
        ===================================================== */

        .petugas-search {
            width: 135px;
            height: 30px;

            display: flex;
            align-items: center;

            gap: 7px;

            padding: 0 10px;

            border: 1px solid #d5dfe8;

            border-radius: 7px;

            background: #f8fafc;
        }

        .petugas-search span {
            color: #7d91a5;

            font-size: 16px;
        }

        .petugas-search input {
            width: 100%;

            border: none;
            outline: none;

            background: transparent;

            color: #42576b;

            font-size: 11px;
        }

        .petugas-search input::placeholder {
            color: #8da0b2;
        }


        /* =====================================================
           NOTIFICATION TOPBAR
        ===================================================== */

        .petugas-topbar-notification {
            position: relative;

            width: 28px;
            height: 30px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #536b80;

            text-decoration: none;

            font-size: 19px;
        }

        .petugas-topbar-notification-badge {
            position: absolute;

            top: 1px;
            right: -2px;

            min-width: 14px;
            height: 14px;

            padding: 0 4px;

            border-radius: 20px;

            background: #ef5b55;

            color: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 8px;
            font-weight: 700;
        }


        /* =====================================================
           TOPBAR USER
        ===================================================== */

        .petugas-topbar-user {
            display: flex;
            align-items: center;

            gap: 9px;
        }

        .petugas-topbar-avatar {
            width: 32px;
            height: 32px;

            border-radius: 50%;

            background: #3989d7;

            color: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 11px;
            font-weight: 700;
        }

        .petugas-topbar-name {
            color: #26384a;

            font-size: 12px;
            font-weight: 700;
        }

        .petugas-topbar-role {
            margin-top: 2px;

            color: #8395a7;

            font-size: 10px;
        }


        /* =====================================================
           CONTENT
        ===================================================== */

        .petugas-content {
            width: 100%;

            flex: 1;

            padding: 24px 20px 35px;

            overflow-x: hidden;
        }


        /* =====================================================
           DEFAULT PAGE HEADING
        ===================================================== */

        .petugas-content .page-heading {
            margin-bottom: 22px;
        }

        .petugas-content .page-heading h1 {
            margin: 0;

            color: #24384d;

            font-size: 28px;

            font-weight: 700;
        }

        .petugas-content .page-heading p {
            margin-top: 5px;

            color: #7e91a4;

            font-size: 13px;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 1000px) {

            .petugas-sidebar {
                width: 210px;
            }

            .petugas-main {
                width: calc(100% - 210px);

                margin-left: 210px;
            }

            .petugas-search {
                width: 110px;
            }

        }


        @media (max-width: 750px) {

            .petugas-sidebar {
                position: relative;

                width: 100%;
                height: auto;

                min-height: auto;
            }

            .petugas-layout {
                display: block;
            }

            .petugas-main {
                width: 100%;

                margin-left: 0;
            }

            .petugas-topbar {
                padding: 0 18px;
            }

            .petugas-content {
                padding: 20px 16px 30px;
            }

        }


        @media (max-width: 600px) {

            .petugas-topbar {
                min-height: 64px;

                height: auto;

                padding: 12px 15px;
            }

            .petugas-search {
                display: none;
            }

            .petugas-topbar-name,
            .petugas-topbar-role {
                display: none;
            }

            .petugas-topbar-right {
                gap: 10px;
            }

        }

    </style>

    @stack('styles')

</head>


<body>

<div class="petugas-layout">


    <!-- =====================================================
         SIDEBAR PETUGAS
    ====================================================== -->

    <aside class="petugas-sidebar">


        <!-- BRAND -->

        <div class="petugas-brand">

            <div class="petugas-brand-logo">
                <img
                    src="{{ asset('images/logo-sipmas.png') }}"
                    alt="Logo SIPMAS"
                    style="width: 100%; height: 100%; object-fit: contain; padding: 4px;"
                >
            </div>

            <div>

                <div class="petugas-brand-title">
                    SIPMAS
                </div>

                <div class="petugas-brand-subtitle">
                    Kel. Sungai Bangek
                </div>

            </div>

        </div>


        <!-- PROFILE -->

        @php

            $namaUser =
                auth()->user()->nama_lengkap
                ?? 'Petugas SIPMAS';

            $inisial = collect(
                preg_split('/\s+/', trim($namaUser))
            )
            ->filter()
            ->map(function ($kata) {
                return strtoupper(
                    substr($kata, 0, 1)
                );
            })
            ->take(2)
            ->implode('');

        @endphp


        <div class="petugas-profile">

            <div class="petugas-profile-avatar">
                {{ $inisial ?: 'PS' }}
            </div>

            <div>

                <div class="petugas-profile-name">
                    {{ $namaUser }}
                </div>

                <span class="petugas-profile-role">
                    PETUGAS
                </span>

            </div>

        </div>


        <!-- MENU TITLE -->

        <div class="petugas-menu-title">
            MENU
        </div>


        <!-- MENU -->

        <nav class="petugas-menu">


            <!-- DASHBOARD -->

            <a
                href="{{ route('petugas.dashboard') }}"
                class="{{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}"
            >

                <span class="petugas-menu-icon">
                    ⌂
                </span>

                <span>
                    Dashboard
                </span>

            </a>


            <!-- PENGADUAN MASUK -->

            <a
                href="{{ route('petugas.pengaduan.index') }}"
                class="{{ request()->routeIs(
                    'petugas.pengaduan.index',
                    'petugas.pengaduan.show',
                    'petugas.pengaduan.form-verifikasi',
                    'petugas.pengaduan.verifikasi',
                    'petugas.pengaduan.form-teruskan',
                    'petugas.pengaduan.teruskan',
                    'petugas.pengaduan.form-perbarui',
                    'petugas.pengaduan.perbarui'
                ) ? 'active' : '' }}"
            >

                <span class="petugas-menu-icon">
                    ▱
                </span>

                <span>
                    Pengaduan Masuk
                </span>

            </a>


            <!-- INPUT PENGADUAN -->

            <a
                href="{{ route('petugas.pengaduan.create') }}"
                class="{{ request()->routeIs(
                    'petugas.pengaduan.create',
                    'petugas.pengaduan.store'
                ) ? 'active' : '' }}"
            >

                <span class="petugas-menu-icon">
                    ✎
                </span>

                <span>
                    Input Pengaduan
                </span>

            </a>


            <!-- ARSIP -->

            <a
                href="{{ route('petugas.pengaduan.arsip') }}"
                class="{{ request()->routeIs(
                    'petugas.pengaduan.arsip'
                ) ? 'active' : '' }}"
            >

                <span class="petugas-menu-icon">
                    ▤
                </span>

                <span>
                    Arsip Pengaduan
                </span>

            </a>


            <!-- LAPORAN -->

            <a
                href="{{ route('petugas.pengaduan.laporan') }}"
                class="{{ request()->routeIs(
                    'petugas.pengaduan.laporan'
                ) ? 'active' : '' }}"
            >

                <span class="petugas-menu-icon">
                    ⇩
                </span>

                <span>
                    Laporan
                </span>

            </a>


            <!-- NOTIFIKASI -->

            <a
                href="{{ route('petugas.notifikasi.index') }}"
                class="{{ request()->routeIs(
                    'petugas.notifikasi.*'
                ) ? 'active' : '' }}"
            >

                <span class="petugas-menu-icon">
                    ♧
                </span>

                <span>
                    Notifikasi
                </span>


                @if(isset($jumlahNotifikasi) && $jumlahNotifikasi > 0)

                    <span class="petugas-notification-badge">

                        {{
                            $jumlahNotifikasi > 99
                                ? '99+'
                                : $jumlahNotifikasi
                        }}

                    </span>

                @endif

            </a>


        </nav>


        <!-- LOGOUT -->

        <div class="petugas-logout">

            <form
                method="POST"
                action="{{ route('logout') }}"
            >

                @csrf

                <button type="submit">

                    <span style="margin-right: 10px;">
                        ⇥
                    </span>

                    Keluar

                </button>

            </form>

        </div>


    </aside>


    <!-- =====================================================
         MAIN CONTENT
    ====================================================== -->

    <main class="petugas-main">


        <!-- TOPBAR -->

        <header class="petugas-topbar">


            <div class="petugas-breadcrumb">

                <span>
                    ⌂
                </span>

                <span>
                    ›
                </span>

                @yield('breadcrumb')

            </div>


            <div class="petugas-topbar-right">


                <!-- SEARCH -->

                <div class="petugas-search">

                    <span>
                        ⌕
                    </span>

                    <input
                        type="text"
                        placeholder="Cari..."
                    >

                </div>


                <!-- NOTIFICATION -->

                <a
                    href="{{ route('petugas.notifikasi.index') }}"
                    class="petugas-topbar-notification"
                >

                    ♧

                    @if(isset($jumlahNotifikasi) && $jumlahNotifikasi > 0)

                        <span class="petugas-topbar-notification-badge">

                            {{
                                $jumlahNotifikasi > 9
                                    ? '9+'
                                    : $jumlahNotifikasi
                            }}

                        </span>

                    @endif

                </a>


                <!-- USER -->

                <div class="petugas-topbar-user">

                    <div class="petugas-topbar-avatar">
                        {{ $inisial ?: 'PS' }}
                    </div>

                    <div>

                        <div class="petugas-topbar-name">
                            {{ $namaUser }}
                        </div>

                        <div class="petugas-topbar-role">
                            Petugas Kelurahan
                        </div>

                    </div>

                </div>


            </div>


        </header>


        <!-- CONTENT -->

        <section class="petugas-content">

            @yield('content')

        </section>


    </main>


</div>


@stack('scripts')

</body>

</html>