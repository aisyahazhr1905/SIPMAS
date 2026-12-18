@extends('layouts.warga')

@section('title', 'Beranda Warga - SIPMAS')

@section('breadcrumb', 'Beranda')

@section('content')

<style>
    .warga-dashboard {
        width: 100%;
    }

    /* =========================================
       HEADER
    ========================================= */

    .dashboard-header {
        margin-bottom: 12px;
    }

    .dashboard-header h1 {
        margin: 0;
        color: #1e2a38;
        font-size: 24px;
        line-height: 29px;
        font-weight: 800;
    }

    .dashboard-header p {
        margin: 3px 0 0;
        color: #7b8b9d;
        font-size: 11px;
    }

    /* =========================================
       BANNER
    ========================================= */

    .complaint-banner {
        min-height: 64px;
        margin-bottom: 13px;
        padding: 10px 13px;

        border-radius: 9px;

        background: linear-gradient(90deg,
                #2f6fa8 0%,
                #3f86d6 100%);

        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;

        color: #ffffff;
    }

    .complaint-banner-content {
        min-width: 0;
    }

    .complaint-banner-title {
        margin: 0;

        font-size: 16px;
        line-height: 20px;
        font-weight: 800;
    }

    .complaint-banner-text {
        margin: 2px 0 0;

        color: #dceafa;
        font-size: 10px;
        line-height: 14px;
    }

    .btn-new-complaint {
        min-height: 35px;
        padding: 0 14px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;

        border: none;
        border-radius: 7px;

        background: #ffffff;
        color: #315f89;

        font-size: 11px;
        font-weight: 800;

        white-space: nowrap;
        text-decoration: none;

        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        transition: 0.15s ease;
    }

    .btn-new-complaint:hover {
        background: #f4f8fc;
        color: #244e76;
        transform: translateY(-1px);
    }

    /* =========================================
       STATISTICS
    ========================================= */

    .warga-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 11px;

        margin-bottom: 13px;
    }

    .warga-stat-card {
        min-height: 83px;

        padding: 12px;

        background: #ffffff;

        border: 1px solid #e0e7ee;
        border-radius: 10px;

        display: flex;
        align-items: center;
        gap: 10px;

        box-shadow: 0 1px 2px rgba(31, 53, 73, 0.03);
    }

    .warga-stat-icon {
        width: 35px;
        height: 35px;
        min-width: 35px;

        border-radius: 8px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 17px;
        font-weight: 800;
    }

    .stat-icon-blue {
        background: #e5f0fb;
        color: #3777ad;
    }

    .stat-icon-yellow {
        background: #fff2d0;
        color: #b67b16;
    }

    .stat-icon-green {
        background: #dff3e7;
        color: #26925c;
    }

    .stat-icon-red {
        background: #fbe3e1;
        color: #d04a45;
    }

    .warga-stat-info {
        min-width: 0;
    }

    .warga-stat-label {
        color: #8795a4;
        font-size: 10px;
        line-height: 13px;
    }

    .warga-stat-number {
        margin-top: 1px;

        color: #26384b;
        font-size: 21px;
        line-height: 24px;
        font-weight: 800;
    }

    .warga-stat-note {
        margin-top: 1px;

        color: #9aa6b2;
        font-size: 9px;
        line-height: 12px;
    }

    .number-yellow {
        color: #a87112;
    }

    .number-green {
        color: #25895a;
    }

    .number-red {
        color: #ca4843;
    }

    /* =========================================
       CARD PENGADUAN TERBARU
    ========================================= */

    .recent-complaints-card {
        background: #ffffff;

        border: 1px solid #e0e7ee;
        border-radius: 10px;

        overflow: hidden;

        box-shadow: 0 1px 2px rgba(31, 53, 73, 0.03);
    }

    .recent-card-header {
        min-height: 43px;
        padding: 0 12px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        border-bottom: 1px solid #e8edf2;
    }

    .recent-card-title {
        margin: 0;

        color: #26384b;
        font-size: 14px;
        font-weight: 800;
    }

    .view-all-link {
        color: #356d9e;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
    }

    .view-all-link:hover {
        color: #244f75;
    }

    /* =========================================
       TABLE
    ========================================= */

    .complaint-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .complaint-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: auto;
    }

    .complaint-table th {
        height: 34px;

        padding: 0 10px;

        background: #f7f9fb;

        border-bottom: 1px solid #e3e9ef;

        color: #718194;

        font-size: 9px;
        font-weight: 800;

        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .complaint-table td {
        height: 41px;

        padding: 0 10px;

        border-bottom: 1px solid #edf1f5;

        color: #4c5d6e;

        font-size: 10px;
        white-space: nowrap;
    }

    .complaint-table tbody tr:last-child td {
        border-bottom: none;
    }

    .complaint-table tbody tr:hover {
        background: #fafcfe;
    }

    .ticket-code {
        color: #356d9e;
        font-weight: 700;
    }

    .complaint-title {
        color: #35485b;
        font-weight: 600;
    }

    .category-text {
        color: #607284;
    }

    .date-text {
        color: #66788a;
    }

    /* =========================================
       STATUS
    ========================================= */

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        min-height: 21px;
        padding: 0 8px;

        border-radius: 11px;

        font-size: 9px;
        line-height: 12px;
        font-weight: 800;
    }

    .status-diajukan,
    .status-diterima {
        background: #e7eef7;
        color: #50739a;
    }

    .status-diverifikasi {
        background: #dcecfb;
        color: #3270a7;
    }

    .status-diproses,
    .status-diteruskan {
        background: #fff0c9;
        color: #a87516;
    }

    .status-selesai {
        background: #dcefe5;
        color: #27865a;
    }

    .status-ditolak {
        background: #f7dedd;
        color: #c64b46;
    }

    /* =========================================
       DETAIL BUTTON
    ========================================= */

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;

        min-height: 25px;
        padding: 0 9px;

        border: 1px solid #ccd8e3;
        border-radius: 6px;

        background: #ffffff;
        color: #557087;

        font-size: 9px;
        font-weight: 800;

        text-decoration: none;

        transition: 0.15s ease;
    }

    .btn-detail:hover {
        background: #f2f7fc;
        border-color: #9eb9d1;
        color: #315f88;
    }

    /* =========================================
       EMPTY STATE
    ========================================= */

    .empty-complaint {
        padding: 35px 20px;

        text-align: center;

        color: #8493a2;
        font-size: 11px;
    }

    .empty-complaint-icon {
        margin-bottom: 7px;

        color: #a9b7c4;
        font-size: 25px;
    }

    .empty-complaint-text {
        margin: 0;
    }

    .empty-complaint-link {
        display: inline-block;
        margin-top: 9px;

        color: #356d9e;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 1000px) {

        .warga-stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

    }

    @media (max-width: 650px) {

        .dashboard-header h1 {
            font-size: 21px;
        }

        .complaint-banner {
            align-items: flex-start;
            flex-direction: column;
        }

        .btn-new-complaint {
            width: 100%;
        }

        .warga-stats-grid {
            grid-template-columns: 1fr;
        }

        .recent-card-header {
            padding: 9px 11px;
        }

    }
</style>


@php
$namaWarga = $warga->nama_lengkap ?? 'Warga SIPMAS';

$jumlahTotal = $totalPengaduan ?? 0;
$jumlahProses = $sedangDiproses ?? 0;
$jumlahSelesai = $selesai ?? 0;
$jumlahNotif = $jumlahNotifikasi ?? 0;
@endphp


<div class="warga-dashboard">

    <!-- =========================================
         HEADER
    ========================================== -->

    <div class="dashboard-header">

        <h1>
            Beranda
        </h1>

        <p>
            Selamat datang kembali, {{ $namaWarga }}.
        </p>

    </div>


    <!-- =========================================
         BANNER AJUKAN PENGADUAN
    ========================================== -->

    <div class="complaint-banner">

        <div class="complaint-banner-content">

            <h2 class="complaint-banner-title">
                Ada masalah di lingkungan Anda?
            </h2>

            <p class="complaint-banner-text">
                Sampaikan sekarang, nomor tiket langsung Anda terima.
            </p>

        </div>


        @if(Route::has('warga.pengaduan.create'))

        <a
            href="{{ route('warga.pengaduan.create') }}"
            class="btn-new-complaint">
            ⊕ &nbsp; Ajukan Pengaduan Baru
        </a>

        @else

        <a
            href="#"
            class="btn-new-complaint">
            ⊕ &nbsp; Ajukan Pengaduan Baru
        </a>

        @endif

    </div>


    <!-- =========================================
         STATISTICS
    ========================================== -->

    <div class="warga-stats-grid">

        <!-- TOTAL PENGADUAN -->

        <div class="warga-stat-card">

            <div class="warga-stat-icon stat-icon-blue">
                ▣
            </div>

            <div class="warga-stat-info">

                <div class="warga-stat-label">
                    Total pengaduan
                </div>

                <div class="warga-stat-number">
                    {{ $jumlahTotal }}
                </div>

                <div class="warga-stat-note">
                    seluruh pengaduan Anda
                </div>

            </div>

        </div>


        <!-- SEDANG DIPROSES -->

        <div class="warga-stat-card">

            <div class="warga-stat-icon stat-icon-yellow">
                ◷
            </div>

            <div class="warga-stat-info">

                <div class="warga-stat-label">
                    Sedang diproses
                </div>

                <div class="warga-stat-number number-yellow">
                    {{ $jumlahProses }}
                </div>

                <div class="warga-stat-note">
                    menunggu tindak lanjut
                </div>

            </div>

        </div>


        <!-- SELESAI -->

        <div class="warga-stat-card">

            <div class="warga-stat-icon stat-icon-green">
                ✓
            </div>

            <div class="warga-stat-info">

                <div class="warga-stat-label">
                    Selesai
                </div>

                <div class="warga-stat-number number-green">
                    {{ $jumlahSelesai }}
                </div>

                <div class="warga-stat-note">
                    telah ditangani
                </div>

            </div>

        </div>


        <!-- NOTIFIKASI -->

        <div class="warga-stat-card">

            <div class="warga-stat-icon stat-icon-red">
                ♧
            </div>

            <div class="warga-stat-info">

                <div class="warga-stat-label">
                    Notifikasi baru
                </div>

                <div class="warga-stat-number number-red">
                    {{ $jumlahNotif }}
                </div>

                <div class="warga-stat-note">
                    belum dibaca
                </div>

            </div>

        </div>

    </div>


    <!-- =========================================
         PENGADUAN TERBARU
    ========================================== -->

    <div class="recent-complaints-card">

        <div class="recent-card-header">

            <h2 class="recent-card-title">
                Pengaduan terbaru
            </h2>


            @if(Route::has('warga.pengaduan.index'))

            <a
                href="{{ route('warga.pengaduan.index') }}"
                class="view-all-link">
                Lihat semua →
            </a>

            @else

            <a
                href="#"
                class="view-all-link">
                Lihat semua →
            </a>

            @endif

        </div>


        <div class="complaint-table-wrapper">

            @if(isset($pengaduanTerbaru) && $pengaduanTerbaru->count() > 0)

            <table class="complaint-table">

                <thead>

                    <tr>

                        <th>
                            Tiket
                        </th>

                        <th>
                            Judul
                        </th>

                        <th>
                            Kategori
                        </th>

                        <th>
                            Tanggal
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($pengaduanTerbaru as $pengaduan)

                    @php
                    $status = strtolower($pengaduan->status ?? '');

                    $statusClass = 'status-diajukan';

                    if ($status === 'diterima') {
                    $statusClass = 'status-diterima';
                    } elseif ($status === 'diverifikasi') {
                    $statusClass = 'status-diverifikasi';
                    } elseif ($status === 'diproses') {
                    $statusClass = 'status-diproses';
                    } elseif ($status === 'diteruskan') {
                    $statusClass = 'status-diteruskan';
                    } elseif ($status === 'selesai') {
                    $statusClass = 'status-selesai';
                    } elseif ($status === 'ditolak') {
                    $statusClass = 'status-ditolak';
                    }

                    $statusLabel = ucfirst($status ?: 'Diajukan');
                    @endphp

                    <tr>

                        <td>
                            <span class="ticket-code">
                                {{ $pengaduan->no_tiket ?? $pengaduan->kode_pengaduan ?? '-' }}
                            </span>
                        </td>


                        <td>
                            <span class="complaint-title">
                                {{ $pengaduan->judul ?? $pengaduan->judul_pengaduan ?? '-' }}
                            </span>
                        </td>


                        <td>
                            <span class="category-text">
                                {{ $pengaduan->kategori->nama_kategori ?? $pengaduan->kategori->nama ?? '-' }}
                            </span>
                        </td>


                        <td>
                            <span class="date-text">

                                @if(!empty($pengaduan->tgl_pengaduan))

                                {{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('d M Y') }}

                                @else

                                -

                                @endif

                            </span>
                        </td>


                        <td>

                            <span class="status-badge {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>

                        </td>


                        <td>

                            @if(Route::has('warga.pengaduan.show'))

                            <a
                                href="{{ route('warga.pengaduan.show', $pengaduan->id_pengaduan ?? $pengaduan->id) }}"
                                class="btn-detail">
                                ◉ Detail
                            </a>

                            @else

                            <a
                                href="#"
                                class="btn-detail">
                                ◉ Detail
                            </a>

                            @endif

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

            @else

            <div class="empty-complaint">

                <div class="empty-complaint-icon">
                    ▣
                </div>

                <p class="empty-complaint-text">
                    Belum ada pengaduan.
                </p>


                @if(Route::has('warga.pengaduan.create'))

                <a
                    href="{{ route('warga.pengaduan.create') }}"
                    class="empty-complaint-link">
                    Ajukan pengaduan pertama →
                </a>

                @endif

            </div>

            @endif

        </div>

    </div>

</div>

@endsection