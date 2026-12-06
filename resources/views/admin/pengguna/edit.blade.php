<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Ubah Pengguna - SIPMAS
    </title>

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

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        a {
            text-decoration: none;
        }


        /* =========================================
           SIDEBAR
        ========================================= */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 218px;
            background: #102d49;
            color: white;
            padding: 18px 12px;
            z-index: 100;
        }


        .logo-area {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 8px 20px;
        }


        .logo-box {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            background: #28669d;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: bold;
            color: white;
        }


        .logo-text {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: .3px;
        }


        .logo-subtitle {
            font-size: 10px;
            color: #91a8bc;
            margin-top: 2px;
        }


        .admin-card {
            background: #173b5e;
            border-radius: 12px;

            padding: 11px;

            display: flex;
            align-items: center;

            gap: 9px;

            margin-bottom: 18px;
        }


        .admin-avatar {
            width: 34px;
            height: 34px;

            border-radius: 50%;

            background: #3776ad;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: bold;
            font-size: 12px;
        }


        .admin-name {
            font-size: 13px;
            font-weight: 700;
        }


        .admin-role {
            display: inline-block;

            margin-top: 3px;

            padding: 2px 7px;

            border-radius: 10px;

            background: #2d6597;

            font-size: 8px;

            font-weight: 700;

            letter-spacing: .5px;
        }


        .menu-title {
            font-size: 10px;

            color: #708ba4;

            text-transform: uppercase;

            letter-spacing: .8px;

            margin: 15px 10px 7px;
        }


        .menu-link {
            display: flex;

            align-items: center;

            gap: 10px;

            padding: 10px 11px;

            border-radius: 8px;

            color: #b9c8d5;

            font-size: 13px;

            margin-bottom: 3px;

            transition: .2s;
        }


        .menu-link:hover {
            background: #173b5e;
            color: white;
        }


        .menu-link.active {
            background: #28669d;
            color: white;
            font-weight: 700;
        }


        .menu-icon {
            width: 18px;
            text-align: center;
            font-size: 15px;
        }


        .logout-area {
            position: absolute;

            left: 12px;
            right: 12px;
            bottom: 14px;

            border-top: 1px solid rgba(255,255,255,.08);

            padding-top: 12px;
        }


        .logout-link {
            display: flex;

            align-items: center;

            gap: 10px;

            padding: 9px 11px;

            color: #d9a6a6;

            font-size: 13px;
        }


        .logout-link:hover {
            color: #ffb3b3;
        }


        /* =========================================
           MAIN
        ========================================= */

        .main {
            margin-left: 218px;
            min-height: 100vh;
        }


        /* =========================================
           TOPBAR
        ========================================= */

        .topbar {
            height: 58px;

            background: white;

            border-bottom: 1px solid #dce5ec;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 28px;
        }


        .breadcrumb {
            font-size: 13px;
            color: #7890a5;
        }


        .breadcrumb strong {
            color: #243f5c;
        }


        .topbar-right {
            display: flex;

            align-items: center;

            gap: 18px;
        }


        .top-search {
            width: 138px;
            height: 32px;

            border: 1px solid #d7e0e8;

            border-radius: 8px;

            padding: 0 11px;

            font-size: 12px;

            outline: none;
        }


        .top-search:focus {
            border-color: #3673a7;
        }


        .notification {
            font-size: 19px;
            color: #526d84;
        }


        .profile {
            display: flex;

            align-items: center;

            gap: 8px;
        }


        .profile-avatar {
            width: 31px;
            height: 31px;

            border-radius: 50%;

            background: #28669d;

            color: white;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 11px;

            font-weight: 700;
        }


        .profile-name {
            font-size: 12px;

            font-weight: 700;

            color: #263e56;
        }


        .profile-role {
            font-size: 10px;

            color: #8092a3;

            margin-top: 2px;
        }


        /* =========================================
           CONTENT
        ========================================= */

        .content {
            padding: 22px 28px 35px;
        }


        .page-header {
            margin-bottom: 18px;
        }


        .page-title {
            font-size: 25px;

            color: #1e3852;

            font-weight: 700;

            margin-bottom: 4px;
        }


        .page-subtitle {
            font-size: 13px;

            color: #72879a;
        }


        /* =========================================
           ALERT
        ========================================= */

        .alert-success {
            background: #e1f4e8;

            border: 1px solid #b9e2c7;

            color: #2e7650;

            padding: 10px 13px;

            border-radius: 8px;

            font-size: 12px;

            margin-bottom: 14px;
        }


        .alert-error {
            background: #fde7e7;

            border: 1px solid #f2c5c5;

            color: #a54444;

            padding: 10px 13px;

            border-radius: 8px;

            font-size: 12px;

            margin-bottom: 14px;
        }


        .alert-error ul {
            margin: 6px 0 0 18px;
        }


        /* =========================================
           FORM CARD
        ========================================= */

        .form-card {
            background: white;

            border: 1px solid #d9e3eb;

            border-radius: 10px;

            padding: 28px;
        }


        .form-grid {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 20px 28px;
        }


        .form-group {
            display: flex;

            flex-direction: column;

            gap: 7px;

            margin-bottom: 18px;
        }


        .form-group label {
            font-size: 12px;

            font-weight: 700;

            color: #2e4052;
        }


        .form-group input,
        .form-group select,
        .form-group textarea {

            width: 100%;

            border: 1px solid #cbd7e2;

            border-radius: 8px;

            padding: 0 12px;

            font-size: 13px;

            color: #43576a;

            background: white;

            outline: none;
        }


        .form-group input,
        .form-group select {
            height: 39px;
        }


        .form-group textarea {
            padding: 11px 12px;

            min-height: 100px;

            resize: vertical;
        }


        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {

            border-color: #3673a7;

            box-shadow:
                0 0 0 3px rgba(54,115,167,.10);
        }


        .full-width {
            grid-column: 1 / -1;
        }


        .field-error {
            color: #c04444;

            font-size: 11px;

            margin-top: -2px;
        }


        /* =========================================
           FORM ACTION
        ========================================= */

        .form-actions {

            display: flex;

            justify-content: flex-end;

            gap: 9px;

            margin-top: 8px;

            padding-top: 18px;

            border-top: 1px solid #edf1f4;
        }


        .btn-cancel {

            border: none;

            background: #e9eff5;

            color: #38628b;

            padding: 9px 15px;

            border-radius: 8px;

            font-size: 12px;

            font-weight: 700;

            cursor: pointer;
        }


        .btn-save {

            border: none;

            background: #2f6599;

            color: white;

            padding: 9px 16px;

            border-radius: 8px;

            font-size: 12px;

            font-weight: 700;

            cursor: pointer;
        }


        .btn-cancel:hover {
            background: #dce6ef;
        }


        .btn-save:hover {
            background: #24547f;
        }


        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 900px) {

            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
            }

            .top-search {
                display: none;
            }

            .content {
                padding: 18px;
            }

        }


        @media (max-width: 650px) {

            .sidebar {
                width: 70px;

                padding: 15px 8px;
            }


            .logo-text,
            .logo-subtitle,
            .admin-card > div:last-child,
            .menu-title,
            .menu-link span:not(.menu-icon),
            .logout-link span {

                display: none;
            }


            .logo-area {
                justify-content: center;

                padding-bottom: 15px;
            }


            .admin-card {
                justify-content: center;
            }


            .menu-link,
            .logout-link {
                justify-content: center;
            }


            .main {
                margin-left: 70px;
            }


            .form-grid {
                grid-template-columns: 1fr;
            }


            .full-width {
                grid-column: auto;
            }

        }

    </style>

</head>


<body>


<!-- =========================================
     SIDEBAR ADMIN
========================================= -->

<aside class="sidebar">


    <!-- LOGO -->

    <div class="logo-area">

        <div class="logo-box">
            S
        </div>

        <div>

            <div class="logo-text">
                SIPMAS
            </div>

            <div class="logo-subtitle">
                Kel. Sungai Bangek
            </div>

        </div>

    </div>


    <!-- ADMIN -->

    <div class="admin-card">

        <div class="admin-avatar">
            AD
        </div>

        <div>

            <div class="admin-name">
                Admin SIPMAS
            </div>

            <span class="admin-role">
                ADMIN
            </span>

        </div>

    </div>


    <!-- MENU -->

    <div class="menu-title">
        Menu
    </div>


    <!-- KELOLA PENGGUNA -->

    <a
        href="{{ route('admin.pengguna.index') }}"
        class="menu-link active"
    >

        <span class="menu-icon">
            ♧
        </span>

        <span>
            Kelola Pengguna
        </span>

    </a>


    <!-- DATA MASTER -->

    <a
        href="{{ route('admin.kategori.index') }}"
        class="menu-link"
    >

        <span class="menu-icon">
            ☷
        </span>

        <span>
            Data Master
        </span>

    </a>


    <!-- BACKUP -->

    @if(Route::has('admin.backup.index'))

        <a
            href="{{ route('admin.backup.index') }}"
            class="menu-link"
        >

            <span class="menu-icon">
                ▣
            </span>

            <span>
                Backup & Restore
            </span>

        </a>

    @endif


    <!--
        TIDAK ADA MENU PROFIL
        JANGAN TAMBAHKAN DI SINI
    -->


    <!-- LOGOUT -->

    <div class="logout-area">

        <form
            action="{{ route('logout') }}"
            method="POST"
        >

            @csrf

            <button
                type="submit"
                class="logout-link"
                style="
                    background:none;
                    border:none;
                    width:100%;
                    cursor:pointer;
                    text-align:left;
                "
            >

                <span class="menu-icon">
                    ↪
                </span>

                <span>
                    Keluar
                </span>

            </button>

        </form>

    </div>


</aside>


<!-- =========================================
     MAIN
========================================= -->

<main class="main">


    <!-- =====================================
         TOPBAR
    ====================================== -->

    <header class="topbar">


        <div class="breadcrumb">

            ADMIN

            <span style="margin:0 5px;">
                ›
            </span>

            <a
                href="{{ route('admin.pengguna.index') }}"
                style="color:#7890a5;"
            >
                Kelola Pengguna
            </a>

            <span style="margin:0 5px;">
                ›
            </span>

            <strong>
                Ubah Pengguna
            </strong>

        </div>


        <div class="topbar-right">


            <input
                type="text"
                class="top-search"
                placeholder="⌕ Cari..."
            >


            <div class="notification">
                ♧
            </div>


            <div class="profile">

                <div class="profile-avatar">
                    AD
                </div>

                <div>

                    <div class="profile-name">
                        Admin SIPMAS
                    </div>

                    <div class="profile-role">
                        Administrator
                    </div>

                </div>

            </div>


        </div>

    </header>


    <!-- =====================================
         CONTENT
    ====================================== -->

    <section class="content">


        <!-- ALERT SUCCESS -->

        @if(session('success'))

            <div class="alert-success">

                {{ session('success') }}

            </div>

        @endif


        <!-- ALERT ERROR -->

        @if($errors->any())

            <div class="alert-error">

                <strong>
                    Data belum dapat disimpan.
                </strong>

                <ul>

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <!-- PAGE HEADER -->

        <div class="page-header">

            <h1 class="page-title">
                Ubah Pengguna
            </h1>

            <p class="page-subtitle">
                Perbarui data dan hak akses pengguna.
            </p>

        </div>


        <!-- FORM CARD -->

        <div class="form-card">


            <form
                action="{{ route('admin.pengguna.update', $pengguna->id_pengguna) }}"
                method="POST"
            >

                @csrf

                @method('PUT')


                <div class="form-grid">


                    <!-- NAMA -->

                    <div class="form-group">

                        <label for="nama_lengkap">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="nama_lengkap"
                            name="nama_lengkap"
                            value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}"
                            required
                        >

                        @error('nama_lengkap')

                            <div class="field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- EMAIL -->

                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $pengguna->email) }}"
                            required
                        >

                        @error('email')

                            <div class="field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- NIK -->

                    <div class="form-group">

                        <label for="nik">
                            NIK
                        </label>

                        <input
                            type="text"
                            id="nik"
                            name="nik"
                            value="{{ old('nik', $pengguna->nik) }}"
                            required
                        >

                        @error('nik')

                            <div class="field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- NO HP -->

                    <div class="form-group">

                        <label for="no_hp">
                            No. HP
                        </label>

                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            value="{{ old('no_hp', $pengguna->no_hp) }}"
                            required
                        >

                        @error('no_hp')

                            <div class="field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- PERAN -->

                    <div class="form-group">

                        <label for="role">
                            Peran
                        </label>

                        <select
                            id="role"
                            name="role"
                            required
                        >

                            <option
                                value="admin"
                                {{ old('role', $pengguna->role) == 'admin' ? 'selected' : '' }}
                            >
                                Admin
                            </option>

                            <option
                                value="petugas"
                                {{ old('role', $pengguna->role) == 'petugas' ? 'selected' : '' }}
                            >
                                Petugas
                            </option>

                            <option
                                value="lurah"
                                {{ old('role', $pengguna->role) == 'lurah' ? 'selected' : '' }}
                            >
                                Lurah
                            </option>

                            <option
                                value="warga"
                                {{ old('role', $pengguna->role) == 'warga' ? 'selected' : '' }}
                            >
                                Warga
                            </option>

                        </select>

                        @error('role')

                            <div class="field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- STATUS -->

                    <div class="form-group">

                        <label for="status_akun">
                            Status Akun
                        </label>

                        <select
                            id="status_akun"
                            name="status_akun"
                            required
                        >

                            <option
                                value="aktif"
                                {{ old('status_akun', $pengguna->status_akun) == 'aktif' ? 'selected' : '' }}
                            >
                                Aktif
                            </option>

                            <option
                                value="nonaktif"
                                {{ old('status_akun', $pengguna->status_akun) == 'nonaktif' ? 'selected' : '' }}
                            >
                                Nonaktif
                            </option>

                        </select>

                        @error('status_akun')

                            <div class="field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- ALAMAT -->

                    <div class="form-group full-width">

                        <label for="alamat">
                            Alamat
                        </label>

                        <textarea
                            id="alamat"
                            name="alamat"
                            rows="4"
                            required
                        >{{ old('alamat', $pengguna->alamat) }}</textarea>

                        @error('alamat')

                            <div class="field-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                </div>


                <!-- BUTTON -->

                <div class="form-actions">


                    <a
                        href="{{ route('admin.pengguna.index') }}"
                        class="btn-cancel"
                    >
                        Batal
                    </a>


                    <button
                        type="submit"
                        class="btn-save"
                    >
                        Simpan Perubahan
                    </button>


                </div>


            </form>


        </div>


    </section>


</main>


</body>

</html>