<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Admin SIPMAS')
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f8fb;
            color: #243b53;
        }

        /* =========================================
           WRAPPER
        ========================================= */

        .admin-wrapper {
            min-height: 100vh;
            display: flex;
        }


        /* =========================================
           SIDEBAR
        ========================================= */

        .admin-sidebar {
            width: 255px;
            min-width: 255px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;

            background: #123f60;

            display: flex;
            flex-direction: column;

            color: white;

            z-index: 1000;
        }


        /* =========================================
           BRAND
        ========================================= */

        .sidebar-brand {
            padding: 28px 22px 22px;
        }

        .brand-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-logo {
            width: 38px;
            height: 38px;

            border-radius: 10px;

            background: #3da4dc;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 22px;
            font-weight: 800;

            color: white;
        }

        .sidebar-brand-title {
            font-size: 21px;
            font-weight: 800;
            line-height: 1.1;
        }

        .sidebar-subtitle {
            margin-top: 4px;

            font-size: 11px;

            color: #b9d5e8;
        }


        /* =========================================
           ADMIN PROFILE
        ========================================= */

        .admin-profile {
            margin: 4px 12px 20px;

            padding: 13px 12px;

            border-radius: 14px;

            background: rgba(255,255,255,0.08);

            display: flex;
            align-items: center;

            gap: 11px;
        }

        .admin-avatar {
            width: 42px;
            height: 42px;

            border-radius: 50%;

            background: #3e9bd0;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 14px;
            font-weight: 800;

            flex-shrink: 0;
        }

        .admin-profile-name {
            font-size: 14px;
            font-weight: 700;

            color: white;
        }

        .admin-role {
            display: inline-block;

            margin-top: 4px;

            padding: 2px 8px;

            border-radius: 20px;

            background: #58b8e8;

            color: white;

            font-size: 9px;
            font-weight: 800;
        }


        /* =========================================
           MENU
        ========================================= */

        .sidebar-menu {
            padding: 0 11px;
        }

        .sidebar-label {
            padding: 0 11px 10px;

            color: #9fc1d6;

            font-size: 11px;

            text-transform: uppercase;

            letter-spacing: .5px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;

            gap: 12px;

            width: 100%;

            padding: 12px 13px;

            margin-bottom: 5px;

            border-radius: 9px;

            color: #e3f0f7;

            text-decoration: none;

            font-size: 14px;
            font-weight: 500;

            transition: .2s;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,.08);

            color: white;
        }

        .sidebar-link.active {
            background: #3598d1;

            color: white;

            font-weight: 700;
        }

        .sidebar-icon {
            width: 22px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            font-size: 17px;
        }


        /* =========================================
           LOGOUT
        ========================================= */

        .sidebar-logout {
            margin-top: auto;

            padding: 15px 11px 20px;
        }

        .logout-form {
            width: 100%;
            margin: 0;
        }

        .logout-button {
            width: 100%;

            display: flex;
            align-items: center;

            gap: 12px;

            padding: 12px 13px;

            border: none;

            border-radius: 9px;

            background: transparent;

            color: #ffd6d6;

            font-family: inherit;

            font-size: 14px;

            font-weight: 500;

            cursor: pointer;

            text-align: left;

            transition: .2s;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.08);

            color: white;
        }

        .logout-icon {
            width: 22px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            font-size: 20px;
        }


        /* =========================================
           MAIN
        ========================================= */

        .admin-main {
            width: calc(100% - 255px);

            margin-left: 255px;

            min-height: 100vh;

            background: #f4f8fb;
        }


        /* =========================================
           TOPBAR
        ========================================= */

        .admin-topbar {
            height: 68px;

            background: white;

            border-bottom: 1px solid #e2e8ee;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 28px;
        }

        .breadcrumb {
            display: flex;

            align-items: center;

            gap: 8px;

            font-size: 13px;

            color: #8a98a8;
        }

        .breadcrumb strong {
            color: #263d52;
        }


        /* =========================================
           TOPBAR RIGHT
        ========================================= */

        .topbar-right {
            display: flex;

            align-items: center;

            gap: 18px;
        }

        .search-box {
            width: 165px;

            height: 40px;

            border: 1px solid #dbe2e8;

            border-radius: 10px;

            padding: 0 14px;

            outline: none;

            font-size: 13px;

            color: #34495e;
        }

        .search-box:focus {
            border-color: #3d98cd;
        }

        .notification {
            width: 36px;
            height: 36px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            color: #637789;

            cursor: pointer;
        }

        .notification:hover {
            background: #f1f5f8;
        }

        .topbar-profile {
            display: flex;

            align-items: center;

            gap: 10px;
        }

        .topbar-avatar {
            width: 40px;
            height: 40px;

            border-radius: 50%;

            background: #438fb9;

            color: white;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: 800;
        }

        .topbar-name {
            font-size: 14px;

            font-weight: 700;

            color: #263d52;
        }

        .topbar-role {
            margin-top: 2px;

            font-size: 11px;

            color: #8795a4;
        }


        /* =========================================
           CONTENT
        ========================================= */

        .admin-content {
            padding: 30px 32px;
        }

        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h1 {
            margin: 0;

            font-size: 30px;

            font-weight: 800;

            color: #204461;
        }

        .page-heading p {
            margin-top: 5px;

            margin-bottom: 0;

            color: #81909f;

            font-size: 14px;
        }


        /* =========================================
           CARD
        ========================================= */

        .admin-card {
            background: white;

            border: 1px solid #e0e7ed;

            border-radius: 12px;

            box-shadow: 0 2px 7px rgba(30,55,75,.03);
        }


        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 900px) {

            .admin-sidebar {
                width: 220px;
                min-width: 220px;
            }

            .admin-main {
                width: calc(100% - 220px);
                margin-left: 220px;
            }

            .topbar-name,
            .topbar-role {
                display: none;
            }

            .search-box {
                width: 130px;
            }
        }


        @media (max-width: 700px) {

            .admin-sidebar {
                width: 190px;
                min-width: 190px;
            }

            .admin-main {
                width: calc(100% - 190px);
                margin-left: 190px;
            }

            .admin-topbar {
                padding: 0 15px;
            }

            .admin-content {
                padding: 18px;
            }

            .search-box {
                display: none;
            }

            .page-heading h1 {
                font-size: 24px;
            }
        }

    </style>

    @stack('styles')

</head>


<body>

<div class="admin-wrapper">


    {{-- =====================================================
         SIDEBAR ADMIN
    ====================================================== --}}

    <aside class="admin-sidebar">


        {{-- BRAND --}}

        <div class="sidebar-brand">

            <div class="brand-row">

                <div class="sidebar-logo">
                    S
                </div>

                <div>

                    <div class="sidebar-brand-title">
                        SIPMAS
                    </div>

                    <div class="sidebar-subtitle">
                        Kel. Sungai Bangek
                    </div>

                </div>

            </div>

        </div>


        {{-- ADMIN PROFILE --}}

        <div class="admin-profile">

            <div class="admin-avatar">
                AD
            </div>

            <div>

                <div class="admin-profile-name">
                    {{ Auth::user()->nama_lengkap ?? 'Admin SIPMAS' }}
                </div>

                <span class="admin-role">
                    ADMIN
                </span>

            </div>

        </div>


        {{-- MENU --}}

        <nav class="sidebar-menu">

            <div class="sidebar-label">
                Menu
            </div>


            {{-- KELOLA PENGGUNA --}}

            <a
                href="{{ route('admin.pengguna.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"
            >

                <span class="sidebar-icon">
                    ♟
                </span>

                <span>
                    Kelola Pengguna
                </span>

            </a>


            {{-- DATA MASTER --}}

            <a
                href="{{ route('admin.data-master.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.data-master.*') || request()->routeIs('admin.kategori.*') || request()->routeIs('admin.rt_rw.*') || request()->routeIs('admin.seksi.*') ? 'active' : '' }}"
            >

                <span class="sidebar-icon">
                    ▤
                </span>

                <span>
                    Data Master
                </span>

            </a>


            {{-- BACKUP --}}

            <a
                href="{{ route('admin.backup.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.backup.*') ? 'active' : '' }}"
            >

                <span class="sidebar-icon">
                    ▣
                </span>

                <span>
                    Backup & Restore
                </span>

            </a>


            {{-- PROFIL --}}

            <a
                href="{{ route('admin.profil.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}"
            >

                <span class="sidebar-icon">
                    ♙
                </span>

                <span>
                    Profil
                </span>

            </a>

        </nav>


        {{-- =================================================
             LOGOUT
        ================================================== --}}

        <div class="sidebar-logout">

            <form
                action="{{ route('logout') }}"
                method="POST"
                class="logout-form"
            >

                @csrf

                <button
                    type="submit"
                    class="logout-button"
                >

                    <span class="logout-icon">
                        ↪
                    </span>

                    <span>
                        Keluar
                    </span>

                </button>

            </form>

        </div>


    </aside>



    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <main class="admin-main">


        {{-- TOPBAR --}}

        <header class="admin-topbar">


            {{-- BREADCRUMB --}}

            <div class="breadcrumb">

                <span>
                    Admin
                </span>

                <span>
                    /
                </span>

                <strong>
                    @yield('breadcrumb', 'Dashboard')
                </strong>

            </div>


            {{-- TOPBAR RIGHT --}}

            <div class="topbar-right">


                {{-- SEARCH --}}

                <input
                    type="text"
                    class="search-box"
                    placeholder="⌕ Cari..."
                >


                {{-- NOTIFICATION --}}

                <div class="notification">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="19"
                        height="19"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
                        />
                    </svg>

                </div>


                {{-- PROFILE --}}

                <div class="topbar-profile">

                    <div class="topbar-avatar">
                        AD
                    </div>

                    <div>

                        <div class="topbar-name">
                            {{ Auth::user()->nama_lengkap ?? 'Admin SIPMAS' }}
                        </div>

                        <div class="topbar-role">
                            Administrator
                        </div>

                    </div>

                </div>

            </div>

        </header>


        {{-- =================================================
             CONTENT
        ================================================== --}}

        <main class="admin-content">

            @yield('content')

        </main>


    </main>

</div>


@stack('scripts')

</body>

</html>