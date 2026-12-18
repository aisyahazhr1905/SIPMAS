@extends('layouts.admin')

@section('title', 'Dashboard Admin - SIPMAS')

@section('breadcrumb', 'Dashboard')

@section('content')

<style>
    .dashboard-page {
        width: 100%;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    .dashboard-header h1 {
        margin: 0;
        font-size: 34px;
        line-height: 1.2;
        font-weight: 800;
        color: #183b5d;
    }

    .dashboard-header p {
        margin: 7px 0 0;
        color: #6b8299;
        font-size: 16px;
    }

    .welcome-card {
        background: #ffffff;
        border: 1px solid #d7e1eb;
        border-radius: 14px;
        padding: 22px 24px;
        margin-bottom: 24px;
    }

    .welcome-card h2 {
        margin: 0 0 7px;
        color: #183b5d;
        font-size: 23px;
        font-weight: 800;
    }

    .welcome-card p {
        margin: 0;
        color: #607890;
        font-size: 15px;
        line-height: 1.6;
    }

    .section-title {
        margin-bottom: 14px;
    }

    .section-title h2 {
        margin: 0;
        color: #183b5d;
        font-size: 22px;
        font-weight: 800;
    }

    .section-title p {
        margin: 5px 0 0;
        color: #6b8299;
        font-size: 14px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #ffffff;
        border: 1px solid #d7e1eb;
        border-radius: 14px;
        padding: 20px;
        min-height: 130px;
        position: relative;
        overflow: hidden;
    }

    .stat-card::after {
        content: "";
        position: absolute;
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: #edf5fc;
        right: -18px;
        top: -18px;
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #e8f2fb;
        color: #286ca5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 13px;
        position: relative;
        z-index: 1;
    }

    .stat-card h3 {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: #607890;
    }

    .stat-number {
        margin-top: 5px;
        font-size: 30px;
        line-height: 1;
        font-weight: 800;
        color: #183b5d;
    }

    .stat-description {
        margin-top: 7px;
        color: #7b8fa3;
        font-size: 13px;
    }

    .management-section {
        margin-top: 4px;
    }

    .management-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .management-card {
        background: #ffffff;
        border: 1px solid #d7e1eb;
        border-radius: 14px;
        padding: 20px;
        text-decoration: none;
        display: block;
        transition: 0.2s ease;
    }

    .management-card:hover {
        border-color: #286ca5;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(24, 59, 93, 0.08);
    }

    .management-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #e8f2fb;
        color: #286ca5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        margin-bottom: 14px;
    }

    .management-card h3 {
        margin: 0;
        color: #183b5d;
        font-size: 16px;
        font-weight: 800;
    }

    .management-card p {
        margin: 7px 0 0;
        color: #6b8299;
        font-size: 13px;
        line-height: 1.5;
    }

    .management-arrow {
        margin-top: 14px;
        color: #286ca5;
        font-size: 13px;
        font-weight: 700;
    }

    @media (max-width: 1000px) {
        .stats-grid,
        .management-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 700px) {
        .dashboard-header {
            flex-direction: column;
            gap: 15px;
        }

        .stats-grid,
        .management-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-header h1 {
            font-size: 28px;
        }
    }
</style>


<div class="dashboard-page">

    {{-- HEADER --}}
    <div class="dashboard-header">
        <div>
            <h1>Dashboard Admin</h1>
            <p>
                Kelola dan pantau sistem SIPMAS melalui menu administrasi yang tersedia.
            </p>
        </div>
    </div>


    {{-- WELCOME --}}
    <div class="welcome-card">

        <h2>
            👋 Selamat Datang, Admin
        </h2>

        <p>
            Kelola data pengguna, kategori pengaduan, RT/RW,
            seksi penanggung jawab, serta backup data SIPMAS.
        </p>

    </div>


    {{-- RINGKASAN DATA --}}
    <div class="section-title">

        <h2>
            Ringkasan Data
        </h2>

        <p>
            Informasi singkat mengenai data yang terdapat dalam sistem.
        </p>

    </div>


    <div class="stats-grid">

        {{-- TOTAL PENGGUNA --}}
        <div class="stat-card">

            <div class="stat-icon">
                👤
            </div>

            <h3>
                Total Pengguna
            </h3>

            <div class="stat-number">
                {{ $totalPengguna ?? 0 }}
            </div>

            <div class="stat-description">
                Pengguna terdaftar
            </div>

        </div>


        {{-- TOTAL PENGADUAN --}}
        <div class="stat-card">

            <div class="stat-icon">
                📋
            </div>

            <h3>
                Total Pengaduan
            </h3>

            <div class="stat-number">
                {{ $totalPengaduan ?? 0 }}
            </div>

            <div class="stat-description">
                Seluruh pengaduan
            </div>

        </div>


        {{-- PENGADUAN SELESAI --}}
        <div class="stat-card">

            <div class="stat-icon">
                ✓
            </div>

            <h3>
                Pengaduan Selesai
            </h3>

            <div class="stat-number">
                {{ $pengaduanSelesai ?? 0 }}
            </div>

            <div class="stat-description">
                Pengaduan yang telah selesai
            </div>

        </div>

    </div>


    {{-- MANAJEMEN SISTEM --}}
    <div class="management-section">

        <div class="section-title">

            <h2>
                Manajemen Sistem
            </h2>

            <p>
                Gunakan menu berikut untuk mengelola data SIPMAS.
            </p>

        </div>


        <div class="management-grid">

            {{-- PENGGUNA --}}
            <a
                href="{{ route('admin.pengguna.index') }}"
                class="management-card"
            >

                <div class="management-icon">
                    ♟
                </div>

                <h3>
                    Pengguna & Hak Akses
                </h3>

                <p>
                    Kelola akun pengguna dan hak akses berdasarkan peran.
                </p>

                <div class="management-arrow">
                    Kelola Pengguna →
                </div>

            </a>


            {{-- KATEGORI --}}
            <a
                href="{{ route('admin.kategori.index') }}"
                class="management-card"
            >

                <div class="management-icon">
                    ▣
                </div>

                <h3>
                    Kategori Pengaduan
                </h3>

                <p>
                    Kelola kategori pengaduan masyarakat.
                </p>

                <div class="management-arrow">
                    Kelola Kategori →
                </div>

            </a>


            {{-- RT RW --}}
            <a
                href="{{ route('admin.rt_rw.index') }}"
                class="management-card"
            >

                <div class="management-icon">
                    ⌂
                </div>

                <h3>
                    Data RT/RW
                </h3>

                <p>
                    Kelola data RT dan RW kelurahan.
                </p>

                <div class="management-arrow">
                    Kelola RT/RW →
                </div>

            </a>


            {{-- SEKSI --}}
            <a
                href="{{ route('admin.seksi.index') }}"
                class="management-card"
            >

                <div class="management-icon">
                    ♙
                </div>

                <h3>
                    Seksi Penanggung Jawab
                </h3>

                <p>
                    Kelola seksi yang bertanggung jawab terhadap pengaduan.
                </p>

                <div class="management-arrow">
                    Kelola Seksi →
                </div>

            </a>


            {{-- BACKUP --}}
            <a
                href="{{ route('admin.backup.index') }}"
                class="management-card"
            >

                <div class="management-icon">
                    ▣
                </div>

                <h3>
                    Backup & Restore
                </h3>

                <p>
                    Kelola pencadangan dan pemulihan data SIPMAS.
                </p>

                <div class="management-arrow">
                    Kelola Backup →
                </div>

            </a>

        </div>

    </div>

</div>

@endsection