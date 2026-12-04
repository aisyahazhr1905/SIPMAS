<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Pengguna & Hak Akses - SIPMAS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #eef4f8;
            color: #243447;
        }

        /* =========================
           LAYOUT
        ========================= */
        .app {
            min-height: 100vh;
            display: flex;
        }

        /* =========================
           SIDEBAR
        ========================= */
        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: #10324b;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            display: flex;
            flex-direction: column;
        }

        .logo-area {
            height: 82px;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            width: 32px;
            height: 32px;
            border-radius: 7px;
            background: #398bd0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 17px;
        }

        .logo-text {
            line-height: 1.2;
        }

        .logo-text strong {
            display: block;
            font-size: 16px;
            letter-spacing: 1px;
        }

        .logo-text span {
            display: block;
            font-size: 10px;
            color: #b7cad8;
            margin-top: 3px;
        }

        /* =========================
           ADMIN PROFILE
        ========================= */
        .admin-profile {
            margin: 0 12px 18px;
            padding: 12px 10px;
            background: #173d59;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #398bd0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 13px;
        }

        .admin-info {
            line-height: 1.25;
        }

        .admin-info strong {
            display: block;
            font-size: 13px;
        }

        .admin-badge {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 7px;
            border-radius: 8px;
            background: #398bd0;
            font-size: 9px;
            font-weight: bold;
        }

        /* =========================
           MENU
        ========================= */
        .menu-title {
            padding: 0 22px 8px;
            color: #8da9ba;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu {
            padding: 0 10px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            margin-bottom: 5px;
            color: #d7e4ec;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            transition: 0.2s;
        }

        .menu a:hover {
            background: #194766;
        }

        .menu a.active {
            background: #347caf;
            color: white;
            font-weight: bold;
        }

        .menu-icon {
            width: 18px;
            text-align: center;
            font-size: 17px;
        }

        /* =========================
           SIDEBAR BOTTOM
        ========================= */
        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 12px 10px;
        }

        .logout {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            color: #f3b5ad;
            text-decoration: none;
            font-size: 13px;
            border-radius: 8px;
        }

        .logout:hover {
            background: rgba(255,255,255,0.05);
        }

        /* =========================
           MAIN
        ========================= */
        .main {
            margin-left: 220px;
            width: calc(100% - 220px);
            min-height: 100vh;
        }

        /* =========================
           TOPBAR
        ========================= */
        .topbar {
            height: 58px;
            background: white;
            border-bottom: 1px solid #dfe7ec;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 22px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #8a959e;
            font-size: 13px;
        }

        .breadcrumb .home {
            font-size: 18px;
            color: #75848f;
        }

        .breadcrumb .current {
            color: #263746;
            font-weight: bold;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .top-search {
            width: 137px;
            height: 31px;
            border: 1px solid #d7dfe4;
            border-radius: 8px;
            padding: 0 10px;
            outline: none;
            font-size: 12px;
            background: #f8fafb;
        }

        .notification {
            font-size: 19px;
            color: #63727d;
        }

        .top-admin {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .top-admin-avatar {
            width: 31px;
            height: 31px;
            border-radius: 50%;
            background: #398bd0;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
        }

        .top-admin-info strong {
            display: block;
            font-size: 12px;
            color: #273644;
        }

        .top-admin-info span {
            display: block;
            font-size: 10px;
            color: #89949d;
            margin-top: 2px;
        }

        /* =========================
           CONTENT
        ========================= */
        .content {
            padding: 10px 20px 40px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .page-title h1 {
            font-size: 25px;
            color: #243447;
            margin-bottom: 3px;
        }

        .page-title p {
            color: #8a969f;
            font-size: 12px;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 15px;
            background: #28618d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
        }

        .btn-add:hover {
            background: #214f74;
        }

        /* =========================
           FILTER
        ========================= */
        .filter-box {
            background: white;
            border: 1px solid #dce4e9;
            border-radius: 8px;
            padding: 7px;
            display: flex;
            gap: 8px;
            margin-bottom: 10px;
        }

        .search-box {
            flex: 1;
            position: relative;
        }

        .search-box span {
            position: absolute;
            left: 11px;
            top: 8px;
            color: #8c99a3;
            font-size: 15px;
        }

        .search-box input,
        .role-filter {
            height: 32px;
            border: 1px solid #d4dde3;
            border-radius: 7px;
            background: white;
            outline: none;
            font-size: 12px;
            color: #52616d;
        }

        .search-box input {
            width: 100%;
            padding: 0 12px 0 32px;
        }

        .role-filter {
            width: 145px;
            padding: 0 9px;
        }

        /* =========================
           TABLE
        ========================= */
        .table-card {
            background: white;
            border: 1px solid #dce4e9;
            border-radius: 9px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f5f8fa;
        }

        th {
            text-align: left;
            padding: 9px 10px;
            color: #73818c;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid #dfe6eb;
        }

        td {
            padding: 8px 10px;
            border-bottom: 1px solid #edf1f3;
            font-size: 12px;
            color: #394954;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fafcfd;
        }

        .name {
            font-weight: 500;
            color: #334452;
        }

        .email {
            color: #526574;
        }

        /* =========================
           ROLE BADGE
        ========================= */
        .badge {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-warga {
            background: #e8eef3;
            color: #456b88;
        }

        .badge-petugas {
            background: #e4edf8;
            color: #24639a;
        }

        .badge-lurah {
            background: #fff0c9;
            color: #a67a19;
        }

        .badge-admin {
            background: #eadff7;
            color: #7545a5;
        }

        .badge-default {
            background: #e8eef3;
            color: #5d6b75;
        }

        /* =========================
           STATUS BADGE
        ========================= */
        .status {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }

        .status-aktif {
            background: #dff3e8;
            color: #238153;
        }

        .status-nonaktif {
            background: #e8ecef;
            color: #78838b;
        }

        /* =========================
           ACTION BUTTON
        ========================= */
        .actions {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 27px;
            padding: 0 10px;
            border-radius: 6px;
            border: 1px solid #d7e0e5;
            background: white;
            color: #35607e;
            text-decoration: none;
            font-size: 10px;
            font-weight: bold;
            cursor: pointer;
        }

        .action-btn:hover {
            background: #f0f5f8;
        }

        .action-btn.reset {
            background: #edf2f7;
            border-color: #edf2f7;
        }

        .action-btn.disable {
            background: #eaf0f5;
            border-color: #eaf0f5;
        }

        .action-btn.activate {
            background: #24945e;
            border-color: #24945e;
            color: white;
        }

        /* =========================
           FOOTER / PAGINATION
        ========================= */
        .table-footer {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 7px;
            padding: 10px 5px 0;
            color: #7c8992;
            font-size: 11px;
        }

        .page-btn {
            width: 28px;
            height: 28px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: 1px solid #d7dfe4;
            background: white;
            color: #6c7983;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
        }

        .page-btn.active {
            background: #28618d;
            border-color: #28618d;
            color: white;
        }

        /* =========================
           EMPTY
        ========================= */
        .empty {
            text-align: center;
            padding: 35px;
            color: #8a969f;
            font-size: 13px;
        }

        /* =========================
           RESPONSIVE
        ========================= */
        @media (max-width: 900px) {

            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                width: calc(100% - 190px);
            }

            .top-search {
                display: none;
            }

            .content {
                padding: 15px;
                overflow-x: auto;
            }

            .table-card {
                min-width: 850px;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <!-- =========================
         SIDEBAR
    ========================== -->
    <aside class="sidebar">

        <!-- LOGO -->
        <div class="logo-area">
            <div class="logo-icon">S</div>

            <div class="logo-text">
                <strong>SIPMAS</strong>
                <span>Kel. Sungai Bangek</span>
            </div>
        </div>

        <!-- ADMIN -->
        <div class="admin-profile">

            <div class="admin-avatar">
                AD
            </div>

            <div class="admin-info">
                <strong>Admin SIPMAS</strong>
                <span class="admin-badge">ADMIN</span>
            </div>

        </div>

        <!-- MENU -->
        <div class="menu-title">
            MENU
        </div>

        <nav class="menu">

            <a href="{{ route('admin.pengguna.index') }}" class="active">
                <span class="menu-icon">♧</span>
                <span>Kelola Pengguna</span>
            </a>

            <a href="#">
                <span class="menu-icon">☷</span>
                <span>Data Master</span>
            </a>

            <a href="#">
                <span class="menu-icon">▤</span>
                <span>Backup & Restore</span>
            </a>

            <a href="#">
                <span class="menu-icon">♙</span>
                <span>Profil</span>
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="sidebar-bottom">

            <a href="{{ route('login') }}" class="logout">
                <span>⇥</span>
                <span>Keluar</span>
            </a>

        </div>

    </aside>


    <!-- =========================
         MAIN
    ========================== -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="breadcrumb">

                <span class="home">⌂</span>

                <span>›</span>

                <span>Kelola Pengguna</span>

                <span>›</span>

                <span class="current">
                    Kelola Pengguna & Hak Akses
                </span>

            </div>

            <div class="top-right">

                <input
                    type="text"
                    class="top-search"
                    placeholder="⌕  Cari..."
                >

                <span class="notification">♧</span>

                <div class="top-admin">

                    <div class="top-admin-avatar">
                        AD
                    </div>

                    <div class="top-admin-info">
                        <strong>Admin SIPMAS</strong>
                        <span>Administrator</span>
                    </div>

                </div>

            </div>

        </header>


        <!-- CONTENT -->
        <section class="content">

            <!-- TITLE -->
            <div class="page-heading">

                <div class="page-title">

                    <h1>
                        Kelola Pengguna & Hak Akses
                    </h1>

                    <p>
                        Tambah, ubah, nonaktifkan akun, dan atur peran.
                    </p>

                </div>

                <a
                    href="{{ route('admin.pengguna.create') }}"
                    class="btn-add"
                >
                    ⊕ Tambah Pengguna
                </a>

            </div>


            <!-- FILTER -->
            <form method="GET" action="{{ route('admin.pengguna.index') }}">

                <div class="filter-box">

                    <div class="search-box">

                        <span>⌕</span>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama atau email..."
                        >

                    </div>

                    <select
                        name="role"
                        class="role-filter"
                        onchange="this.form.submit()"
                    >

                        <option value="">
                            Semua peran
                        </option>

                        <option
                            value="warga"
                            {{ request('role') == 'warga' ? 'selected' : '' }}
                        >
                            Warga
                        </option>

                        <option
                            value="petugas"
                            {{ request('role') == 'petugas' ? 'selected' : '' }}
                        >
                            Petugas
                        </option>

                        <option
                            value="lurah"
                            {{ request('role') == 'lurah' ? 'selected' : '' }}
                        >
                            Lurah
                        </option>

                        <option
                            value="admin"
                            {{ request('role') == 'admin' ? 'selected' : '' }}
                        >
                            Admin
                        </option>

                    </select>

                </div>

            </form>


            <!-- TABLE -->
            <div class="table-card">

                <table>

                    <thead>

                        <tr>
                            <th>NAMA</th>
                            <th>EMAIL</th>
                            <th>PERAN</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($pengguna as $item)

                        <tr>

                            <!-- NAMA -->
                            <td>
                                <span class="name">
                                    {{ $item->nama_lengkap }}
                                </span>
                            </td>


                            <!-- EMAIL -->
                            <td>
                                <span class="email">
                                    {{ $item->email }}
                                </span>
                            </td>


                            <!-- ROLE -->
                            <td>

                                @php
                                    $role = strtolower($item->role ?? '');

                                    $roleClass = match($role) {
                                        'warga' => 'badge-warga',
                                        'petugas' => 'badge-petugas',
                                        'lurah' => 'badge-lurah',
                                        'admin' => 'badge-admin',
                                        default => 'badge-default'
                                    };

                                    $roleLabel = match($role) {
                                        'warga' => 'Warga',
                                        'petugas' => 'Petugas',
                                        'lurah' => 'Lurah',
                                        'admin' => 'Admin',
                                        default => ucfirst($role)
                                    };
                                @endphp

                                <span class="badge {{ $roleClass }}">
                                    {{ $roleLabel }}
                                </span>

                            </td>


                            <!-- STATUS -->
                            <td>

                                @php
                                    $status = strtolower($item->status_akun ?? 'aktif');

                                    $statusAktif = in_array(
                                        $status,
                                        ['aktif', 'active']
                                    );
                                @endphp

                                @if($statusAktif)

                                    <span class="status status-aktif">
                                        Aktif
                                    </span>

                                @else

                                    <span class="status status-nonaktif">
                                        Nonaktif
                                    </span>

                                @endif

                            </td>


                            <!-- AKSI -->
                            <td>

                                <div class="actions">

                                    {{-- UBAH --}}
                                    @if(\Illuminate\Support\Facades\Route::has('admin.pengguna.edit'))

                                        <a
                                            href="{{ route('admin.pengguna.edit', $item->id_pengguna) }}"
                                            class="action-btn"
                                        >
                                            Ubah
                                        </a>

                                    @endif


                                    {{-- RESET PASSWORD --}}
                                    @if(\Illuminate\Support\Facades\Route::has('admin.pengguna.reset-password'))

                                        <form
                                            method="POST"
                                            action="{{ route('admin.pengguna.reset-password', $item->id_pengguna) }}"
                                            onsubmit="return confirm('Reset password pengguna ini?')"
                                            style="display:inline;"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                class="action-btn reset"
                                            >
                                                Reset sandi
                                            </button>

                                        </form>

                                    @else

                                        <button
                                            type="button"
                                            class="action-btn reset"
                                            onclick="alert('Fitur reset sandi belum tersedia.')"
                                        >
                                            Reset sandi
                                        </button>

                                    @endif


                                    {{-- STATUS AKUN --}}
                                    @if($statusAktif)

                                        @if(\Illuminate\Support\Facades\Route::has('admin.pengguna.nonaktifkan'))

                                            <form
                                                method="POST"
                                                action="{{ route('admin.pengguna.nonaktifkan', $item->id_pengguna) }}"
                                                onsubmit="return confirm('Nonaktifkan akun pengguna ini?')"
                                                style="display:inline;"
                                            >

                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="action-btn disable"
                                                >
                                                    Nonaktifkan
                                                </button>

                                            </form>

                                        @else

                                            <button
                                                type="button"
                                                class="action-btn disable"
                                                onclick="alert('Fitur nonaktifkan akun belum tersedia.')"
                                            >
                                                Nonaktifkan
                                            </button>

                                        @endif

                                    @else

                                        @if(\Illuminate\Support\Facades\Route::has('admin.pengguna.aktifkan'))

                                            <form
                                                method="POST"
                                                action="{{ route('admin.pengguna.aktifkan', $item->id_pengguna) }}"
                                                onsubmit="return confirm('Aktifkan kembali akun pengguna ini?')"
                                                style="display:inline;"
                                            >

                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="action-btn activate"
                                                >
                                                    Aktifkan
                                                </button>

                                            </form>

                                        @else

                                            <button
                                                type="button"
                                                class="action-btn activate"
                                                onclick="alert('Fitur aktifkan akun belum tersedia.')"
                                            >
                                                Aktifkan
                                            </button>

                                        @endif

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5">

                                <div class="empty">
                                    Belum ada data pengguna.
                                </div>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>


            <!-- PAGINATION -->
            @if(method_exists($pengguna, 'links'))

                <div class="table-footer">

                    <span>
                        Menampilkan data pengguna
                    </span>

                    {{ $pengguna->links() }}

                </div>

            @else

                <div class="table-footer">

                    <span>
                        Menampilkan {{ count($pengguna) }} pengguna
                    </span>

                </div>

            @endif

        </section>

    </main>

</div>

</body>

</html>