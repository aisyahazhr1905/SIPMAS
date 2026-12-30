<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Pimpinan SIPMAS')
    </title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f7fb;
            color: #243447;
        }

        a {
            text-decoration: none;
        }

        button,
        input,
        select {
            font-family: inherit;
        }


        /* =====================================================
           WRAPPER
        ===================================================== */

        .pimpinan-wrapper {
            min-height: 100vh;
            display: flex;
            background: #f3f7fb;
        }


        /* =====================================================
           SIDEBAR
        ===================================================== */

        .pimpinan-sidebar {
            width: 224px;
            min-width: 224px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #123552;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }


        /* =====================================================
           BRAND
        ===================================================== */

        .sidebar-brand {
            padding: 20px 20px 17px;
            border-bottom: 1px solid rgba(255,255,255,0.10);
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        /* LOGO SIPMAS */
        .brand-logo {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 9px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .brand-name {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .brand-subtitle {
            margin-left: 49px;
            margin-top: -2px;
            color: #a9bfd3;
            font-size: 11px;
        }


        /* =====================================================
           PROFILE
        ===================================================== */

        .sidebar-profile {
            margin: 18px 15px 16px;
            padding: 14px 13px;
            background: #214b70;
            border-radius: 11px;
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .profile-avatar {
            width: 43px;
            height: 43px;
            min-width: 43px;
            border-radius: 50%;
            background: #3d8bd8;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }

        .profile-name {
            font-size: 14px;
            font-weight: 800;
            color: white;
        }

        .profile-role {
            display: inline-block;
            margin-top: 5px;
            padding: 3px 10px;
            border-radius: 12px;
            background: #3d8bd8;
            color: white;
            font-size: 9px;
            font-weight: 800;
        }


        /* =====================================================
           MENU
        ===================================================== */

        .sidebar-menu {
            padding: 0 15px;
        }

        .sidebar-title {
            margin: 2px 14px 10px;
            color: #86a6c0;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .menu-link {
            width: 100%;
            min-height: 46px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 11px 14px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: #c9d8e5;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s ease;
        }

        .menu-link:hover {
            background: #1e4b71;
            color: white;
        }

        .menu-link.active {
            background: #367db9;
            color: white;
            font-weight: 800;
            box-shadow: inset 4px 0 0 #8bc5f5;
        }

        .menu-icon {
            width: 20px;
            min-width: 20px;
            text-align: center;
            font-size: 17px;
        }


        /* =====================================================
           SIDEBAR BOTTOM
        ===================================================== */

        .sidebar-bottom {
            margin-top: auto;
            padding: 17px 20px 20px;
            border-top: 1px solid rgba(255,255,255,0.10);
        }

        .logout-button {
            width: 100%;
            border: none;
            background: transparent;
            color: #ffb2a9;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            cursor: pointer;
            text-align: left;
            padding: 3px 5px;
        }

        .logout-button:hover {
            color: #ffffff;
        }


        /* =====================================================
           MAIN
        ===================================================== */

        .pimpinan-main {
            width: calc(100% - 224px);
            margin-left: 224px;
            min-height: 100vh;
        }


        /* =====================================================
           TOPBAR
        ===================================================== */

        .pimpinan-topbar {
            height: 68px;
            width: 100%;
            background: #ffffff;
            border-bottom: 1px solid #dce5ee;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #71859a;
            font-size: 14px;
        }

        .breadcrumb strong {
            color: #243447;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .search-box {
            width: 178px;
            height: 38px;
            border: 1px solid #cbd9e7;
            border-radius: 9px;
            padding: 0 13px;
            outline: none;
            font-size: 13px;
            color: #243447;
        }

        .search-box:focus {
            border-color: #3d8bd8;
        }

        .notification-link {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #62788e;
            font-size: 20px;
            position: relative;
        }

        .notification-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 17px;
            height: 17px;
            border-radius: 50%;
            background: #e94b3c;
            color: white;
            font-size: 9px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .top-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #3d8bd8;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }

        .top-user {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .top-user strong {
            color: #243447;
            font-size: 14px;
        }

        .top-user span {
            color: #8092a5;
            font-size: 11px;
        }


        /* =====================================================
           CONTENT
        ===================================================== */

        .pimpinan-content {
            min-height: calc(100vh - 68px);
            padding: 26px 30px 40px;
            background: #f3f7fb;
        }


        /* =====================================================
           ALERT
        ===================================================== */

        .alert {
            padding: 12px 15px;
            border-radius: 9px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        .alert-success {
            background: #dff3e8;
            color: #187849;
        }

        .alert-error {
            background: #fde4e2;
            color: #b52d24;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 1000px) {

            .pimpinan-sidebar {
                width: 210px;
                min-width: 210px;
            }

            .pimpinan-main {
                width: calc(100% - 210px);
                margin-left: 210px;
            }

            .pimpinan-content {
                padding: 22px;
            }

            .top-user {
                display: none;
            }

        }


        @media (max-width: 700px) {

            .pimpinan-sidebar {
                width: 190px;
                min-width: 190px;
            }

            .pimpinan-main {
                width: calc(100% - 190px);
                margin-left: 190px;
            }

            .pimpinan-topbar {
                padding: 0 15px;
            }

            .search-box {
                width: 130px;
            }

            .pimpinan-content {
                padding: 18px;
            }

        }

    </style>

</head>


<body>

<div class="pimpinan-wrapper">


    {{-- =====================================================
         SIDEBAR
    ====================================================== --}}

    <aside class="pimpinan-sidebar">

        <div class="sidebar-brand">

            <div class="brand-row">

                {{-- LOGO SIPMAS --}}
                <div class="brand-logo">
                    <img
                        src="{{ asset('images/logo-sipmas.png') }}"
                        alt="Logo SIPMAS"
                    >
                </div>

                <div class="brand-name">
                    SIPMAS
                </div>

            </div>

            <div class="brand-subtitle">
                Kel. Sungai Bangek
            </div>

        </div>


        {{-- PROFILE --}}

        <div class="sidebar-profile">

            <div class="profile-avatar">
                LS
            </div>

            <div>

                <div class="profile-name">
                    Bapak/Ibu Lurah
                </div>

                <span class="profile-role">
                    PIMPINAN
                </span>

            </div>

        </div>


        {{-- MENU --}}

        <nav class="sidebar-menu">

            <div class="sidebar-title">
                MENU
            </div>


            {{-- DASHBOARD --}}

            <a href="{{ route('pimpinan.dashboard') }}"
               class="menu-link {{ request()->routeIs('pimpinan.dashboard') ? 'active' : '' }}">

                <span class="menu-icon">
                    ⌂
                </span>

                <span>
                    Dashboard
                </span>

            </a>


            {{-- LAPORAN --}}

            <a href="{{ route('pimpinan.laporan') }}"
               class="menu-link {{ request()->routeIs('pimpinan.laporan') ? 'active' : '' }}">

                <span class="menu-icon">
                    ⇩
                </span>

                <span>
                    Laporan
                </span>

            </a>


            {{-- NOTIFIKASI --}}

            <a href="{{ route('pimpinan.notifikasi') }}"
               class="menu-link {{ request()->routeIs('pimpinan.notifikasi') ? 'active' : '' }}">

                <span class="menu-icon">
                    ♧
                </span>

                <span>
                    Notifikasi
                </span>

            </a>


            {{-- PROFIL --}}

            <a href="{{ route('pimpinan.profil') }}"
               class="menu-link {{ request()->routeIs('pimpinan.profil') ? 'active' : '' }}">

                <span class="menu-icon">
                    ♙
                </span>

                <span>
                    Profil
                </span>

            </a>

        </nav>


        {{-- KELUAR --}}

        <div class="sidebar-bottom">

            <form action="{{ route('logout') }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="logout-button">

                    <span>
                        ⇥
                    </span>

                    Keluar

                </button>

            </form>

        </div>

    </aside>


    {{-- =====================================================
         MAIN
    ====================================================== --}}

    <div class="pimpinan-main">


        {{-- TOPBAR --}}

        <header class="pimpinan-topbar">

            <div class="breadcrumb">

                <span>
                    🏠
                </span>

                <span>
                    Dashboard
                </span>

                <span>
                    ›
                </span>

                <strong>
                    @yield('breadcrumb', 'Dashboard Pimpinan')
                </strong>

            </div>


            <div class="topbar-right">

                <input
                    type="text"
                    class="search-box"
                    placeholder="⌕  Cari..."
                >


                <a href="{{ route('pimpinan.notifikasi') }}"
                   class="notification-link">

                    ♧

                    <span class="notification-badge">
                        3
                    </span>

                </a>


                <div class="top-avatar">
                    LS
                </div>


                <div class="top-user">

                    <strong>
                        Bapak/Ibu Lurah
                    </strong>

                    <span>
                        Pimpinan Kelurahan
                    </span>

                </div>

            </div>

        </header>


        {{-- CONTENT --}}

        <main class="pimpinan-content">

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif


            @if(session('error'))

                <div class="alert alert-error">
                    {{ session('error') }}
                </div>

            @endif


            @yield('content')

        </main>

    </div>

</div>

</body>

</html>