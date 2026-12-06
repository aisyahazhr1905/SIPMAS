<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Admin SIPMAS')
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f7fb;
            color: #243447;
        }

        body {
            overflow-x: hidden;
        }

        /* =========================================================
           WRAPPER
        ========================================================= */

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background: #f3f7fb;
        }

        /* =========================================================
           SIDEBAR
        ========================================================= */

        .admin-sidebar {
            width: 283px;
            min-width: 283px;
            min-height: 100vh;
            background: #123b5b;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 1000;
        }

        .sidebar-brand {
            height: 84px;
            padding: 20px 20px 16px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.10);
        }

        .sidebar-brand-top {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-logo {
            width: 40px;
            height: 40px;
            border-radius: 9px;
            background: #3c8bc9;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .sidebar-brand-name {
            font-size: 21px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: 0.2px;
        }

        .sidebar-subtitle {
            margin-top: 3px;
            margin-left: 52px;
            font-size: 11px;
            color: #b9d1e4;
            line-height: 1.2;
        }

        /* =========================================================
           ADMIN PROFILE
        ========================================================= */

        .sidebar-profile {
            margin: 16px 15px 10px 15px;
            padding: 13px 14px;
            background: #214f76;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .sidebar-avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: #3c8bc9;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 15px;
            flex-shrink: 0;
        }

        .sidebar-profile-text {
            min-width: 0;
        }

        .sidebar-profile-name {
            font-size: 15px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.2;
        }

        .sidebar-role {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 9px;
            border-radius: 10px;
            background: #3b91cf;
            color: #ffffff;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.3px;
        }

        /* =========================================================
           MENU
        ========================================================= */

        .sidebar-menu {
            flex: 1;
            padding: 7px 12px 20px 12px;
            overflow-y: auto;
        }

        .sidebar-section {
            padding: 10px 14px 8px 14px;
            color: #86a8c3;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-menu a {
            width: 100%;
            min-height: 47px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 14px;
            margin-bottom: 4px;

            color: #e4edf5;
            background: transparent;

            border-radius: 9px;
            text-decoration: none !important;

            font-size: 15px;
            font-weight: 500;

            transition:
                background 0.2s ease,
                color 0.2s ease;
        }

        .sidebar-menu a:hover {
            background: #1d4d73;
            color: #ffffff;
            text-decoration: none !important;
        }

        .sidebar-menu a.active {
            background: #3789c6;
            color: #ffffff;
            font-weight: 700;
            text-decoration: none !important;
        }

        .sidebar-icon {
            width: 20px;
            min-width: 20px;
            text-align: center;
            font-size: 16px;
            color: #dceaf5;
        }

        .sidebar-menu a.active .sidebar-icon {
            color: #ffffff;
        }

        .sidebar-menu a span:last-child {
            white-space: nowrap;
        }

        /* =========================================================
           SIDEBAR BOTTOM
        ========================================================= */

        .sidebar-bottom {
            border-top: 1px solid rgba(255,255,255,0.10);
            padding: 15px 12px 17px 12px;
        }

        .logout-button {
            width: 100%;
            border: 0;
            background: transparent;
            color: #ffb2a8;
            text-align: left;
            padding: 12px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 500;
        }

        .logout-button:hover {
            background: rgba(255,255,255,0.06);
            color: #ffffff;
        }

        /* =========================================================
           MAIN
        ========================================================= */

        .admin-main {
            margin-left: 283px;
            width: calc(100% - 283px);
            min-height: 100vh;
            background: #f3f7fb;
        }

        /* =========================================================
           TOPBAR
        ========================================================= */

        .admin-topbar {
            height: 74px;
            background: #ffffff;
            border-bottom: 1px solid #dce5ee;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 24px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #7a92a8;
            font-size: 14px;
        }

        .breadcrumb strong {
            color: #243447;
            font-weight: 700;
        }

        .breadcrumb-home {
            font-size: 16px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .search-box {
            width: 178px;
            height: 39px;
            border: 1px solid #d3dfeb;
            border-radius: 9px;
            background: #ffffff;
            padding: 0 13px;
            outline: none;
            font-size: 13px;
            color: #243447;
        }

        .search-box::placeholder {
            color: #94a7b8;
        }

        .search-box:focus {
            border-color: #3789c6;
        }

        .notification {
            width: 37px;
            height: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: #607a91;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #3789c6;
            color: #ffffff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: 800;
            font-size: 14px;
        }

        .topbar-user {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .topbar-name {
            font-size: 14px;
            font-weight: 800;
            color: #243447;
        }

        .topbar-role {
            font-size: 11px;
            color: #8095a9;
            margin-top: 2px;
        }

        /* =========================================================
           CONTENT
        ========================================================= */

        .admin-content {
            padding: 22px 24px 35px 24px;
            min-height: calc(100vh - 74px);
        }

        /* =========================================================
           ALERT
        ========================================================= */

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #e9f8ef;
            color: #167344;
            border: 1px solid #bde8cc;
        }

        .alert-error {
            background: #fff0f0;
            color: #a12828;
            border: 1px solid #f0c3c3;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1000px) {

            .admin-sidebar {
                width: 240px;
                min-width: 240px;
            }

            .admin-main {
                margin-left: 240px;
                width: calc(100% - 240px);
            }

            .search-box {
                width: 140px;
            }
        }

        @media (max-width: 800px) {

            .admin-sidebar {
                width: 220px;
                min-width: 220px;
            }

            .admin-main {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .admin-topbar {
                padding: 0 15px;
            }

            .breadcrumb {
                font-size: 12px;
            }

            .topbar-user {
                display: none;
            }

            .admin-content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="admin-wrapper">

    {{-- =========================================================
         SIDEBAR ADMIN
    ========================================================== --}}

    <aside class="admin-sidebar">

        {{-- BRAND --}}
        <div class="sidebar-brand">

            <div class="sidebar-brand-top">

                <div class="sidebar-logo">
                    S
                </div>

                <div class="sidebar-brand-name">
                    SIPMAS
                </div>

            </div>

            <div class="sidebar-subtitle">
                Kel. Sungai Bangek
            </div>

        </div>


        {{-- PROFILE --}}
        <div class="sidebar-profile">

            <div class="sidebar-avatar">
                AD
            </div>

            <div class="sidebar-profile-text">

                <div class="sidebar-profile-name">
                    Admin SIPMAS
                </div>

                <span class="sidebar-role">
                    ADMIN
                </span>

            </div>

        </div>


        {{-- MENU --}}
        <nav class="sidebar-menu">

            <div class="sidebar-section">
                MENU
            </div>


            {{-- KELOLA PENGGUNA --}}
            <a
                href="{{ route('admin.pengguna.index') }}"
                class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"
            >
                <span class="sidebar-icon">
                    ♧
                </span>

                <span>
                    Kelola Pengguna
                </span>
            </a>


            {{-- DATA MASTER --}}
            <a
                href="{{ route('admin.data-master.index') }}"
                class="{{
                    request()->routeIs('admin.data-master.*')
                    || request()->routeIs('admin.kategori.*')
                    || request()->routeIs('admin.rt_rw.*')
                    || request()->routeIs('admin.seksi.*')
                    ? 'active'
                    : ''
                }}"
            >
                <span class="sidebar-icon">
                    ▦
                </span>

                <span>
                    Data Master
                </span>
            </a>


            {{-- BACKUP --}}
            <a
                href="{{ route('admin.backup.index') }}"
                class="{{ request()->routeIs('admin.backup.*') ? 'active' : '' }}"
            >
                <span class="sidebar-icon">
                    ▣
                </span>

                <span>
                    Backup & Restore
                </span>
            </a>

            <a href="{{ route('admin.profil.index') }}"
            class="{{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                Profil
            </a>


            {{-- PROFIL --}}
            <a
                href="#"
                class=""
            >
                <span class="sidebar-icon">
                    ♙
                </span>

                <span>
                    Profil
                </span>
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
                    class="logout-button"
                >
                    <span style="margin-right: 10px;">
                        ↪
                    </span>

                    Keluar
                </button>

            </form>

        </div>

    </aside>


    {{-- =========================================================
         MAIN CONTENT
    ========================================================== --}}

    <div class="admin-main">

        {{-- TOPBAR --}}
        <header class="admin-topbar">

            <div class="breadcrumb">

                <span class="breadcrumb-home">
                    🏠
                </span>

                <span>
                    Admin
                </span>

                <span>
                    ›
                </span>

                <strong>
                    @yield('breadcrumb', 'Dashboard')
                </strong>

            </div>


            <div class="topbar-right">

                <input
                    type="text"
                    class="search-box"
                    placeholder="⌕  Cari..."
                >

                <div class="notification">
                    ♧
                </div>

                <div class="avatar">
                    AD
                </div>

                <div class="topbar-user">

                    <span class="topbar-name">
                        Admin SIPMAS
                    </span>

                    <span class="topbar-role">
                        Administrator
                    </span>

                </div>

            </div>

        </header>


        {{-- PAGE CONTENT --}}
        <main class="admin-content">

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


            @if($errors->any())

                <div class="alert alert-error">

                    <strong>
                        Terjadi kesalahan:
                    </strong>

                    <ul style="margin:8px 0 0 18px;">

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