@extends('layouts.pimpinan')

@section('title', 'Dashboard Pimpinan - SIPMAS')

@section('breadcrumb', 'Dashboard Pimpinan')

@section('content')

<style>

    /* =====================================================
       DASHBOARD PIMPINAN
    ===================================================== */

    .dashboard-page {
        width: 100%;
    }


    /* =====================================================
       HEADER
    ===================================================== */

    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .page-header h1 {
        margin: 0;
        font-size: 32px;
        line-height: 1.2;
        color: #1d3855;
        font-weight: 800;
    }

    .page-header p {
        margin: 7px 0 0;
        color: #71859a;
        font-size: 15px;
    }

    .export-button {
        border: none;
        background: #28659c;
        color: #ffffff;
        padding: 11px 18px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
    }

    .export-button:hover {
        background: #1f527f;
    }


    /* =====================================================
       FILTER
    ===================================================== */

    .filter-row {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
    }

    .filter-select {
        width: 230px;
        height: 42px;
        border: 1px solid #cbd9e7;
        border-radius: 9px;
        background: #ffffff;
        color: #33485e;
        padding: 0 13px;
        font-size: 14px;
        outline: none;
    }

    .filter-select:focus {
        border-color: #3d8bd8;
    }


    /* =====================================================
       STATISTICS
    ===================================================== */

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .stat-card {
        min-height: 145px;
        background: #ffffff;
        border: 1px solid #dce5ee;
        border-radius: 14px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .icon-blue {
        background: #e4f0fb;
        color: #2e6fa7;
    }

    .icon-yellow {
        background: #fff0c9;
        color: #bc7b00;
    }

    .icon-green {
        background: #dff3e8;
        color: #16814f;
    }

    .icon-orange {
        background: #fff1d0;
        color: #b87900;
    }

    .stat-label {
        color: #7890a5;
        font-size: 14px;
        line-height: 1.3;
        margin-bottom: 5px;
    }

    .stat-number {
        color: #2c5f91;
        font-size: 28px;
        line-height: 1.1;
        font-weight: 800;
    }

    .stat-number.yellow {
        color: #ad7100;
    }

    .stat-number.green {
        color: #17834f;
    }

    .stat-number.orange {
        color: #b47800;
    }

    .stat-note {
        margin-top: 5px;
        color: #8194a7;
        font-size: 12px;
    }


    /* =====================================================
       DASHBOARD BAWAH
    ===================================================== */

    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.35fr 1fr 1fr;
        gap: 16px;
    }

    .dashboard-card {
        background: #ffffff;
        border: 1px solid #dce5ee;
        border-radius: 14px;
        padding: 20px;
        min-height: 260px;
    }

    .dashboard-card h2 {
        margin: 0 0 20px;
        color: #27394d;
        font-size: 18px;
        font-weight: 800;
    }


    /* =====================================================
       CHART
    ===================================================== */

    .chart {
        height: 165px;
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        border-bottom: 1px solid #dbe5ee;
        padding: 0 8px;
    }

    .chart-column {
        height: 100%;
        display: flex;
        align-items: flex-end;
        position: relative;
    }

    .bar-group {
        height: 135px;
        display: flex;
        align-items: flex-end;
        gap: 4px;
    }

    .bar {
        width: 13px;
        border-radius: 3px 3px 0 0;
    }

    .bar-in {
        background: #2f6494;
    }

    .bar-done {
        background: #42ad7b;
    }

    .month {
        position: absolute;
        bottom: -22px;
        left: 50%;
        transform: translateX(-50%);
        color: #8093a7;
        font-size: 11px;
    }

    .chart-legend {
        display: flex;
        justify-content: center;
        gap: 22px;
        margin-top: 28px;
        color: #8093a7;
        font-size: 12px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .legend-box {
        width: 10px;
        height: 10px;
        border-radius: 2px;
    }

    .legend-in {
        background: #2f6494;
    }

    .legend-done {
        background: #42ad7b;
    }


    /* =====================================================
       KATEGORI
    ===================================================== */

    .category-item {
        margin-bottom: 18px;
    }

    .category-item:last-child {
        margin-bottom: 0;
    }

    .category-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 7px;
        color: #33475c;
        font-size: 13px;
    }

    .category-header strong {
        color: #273b51;
    }

    .progress {
        width: 100%;
        height: 9px;
        background: #e7edf3;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress span {
        display: block;
        height: 100%;
        border-radius: 10px;
    }

    .progress.one span {
        width: 100%;
        background: #3e7db5;
    }

    .progress.two span {
        width: 82%;
        background: #468ed2;
    }

    .progress.three span {
        width: 59%;
        background: #68a3df;
    }

    .progress.four span {
        width: 37%;
        background: #9ac2e9;
    }


    /* =====================================================
       DEADLINE
    ===================================================== */

    .deadline-item {
        padding: 12px 0;
        border-bottom: 1px solid #e3eaf1;
    }

    .deadline-item:first-child {
        padding-top: 0;
    }

    .deadline-item:last-child {
        border-bottom: none;
    }

    .deadline-code {
        color: #273b51;
        font-size: 13px;
        font-weight: 800;
    }

    .deadline-text {
        margin-top: 5px;
        color: #7a8da1;
        font-size: 12px;
    }


    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media (max-width: 1100px) {

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

    }


    @media (max-width: 700px) {

        .page-header {
            flex-direction: column;
            gap: 15px;
        }

        .filter-row {
            flex-direction: column;
        }

        .filter-select {
            width: 100%;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

    }

</style>


<div class="dashboard-page">


    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="page-header">

        <div>

            <h1>
                Dashboard Pimpinan
            </h1>

            <p>
                Ringkasan kinerja layanan pengaduan Kelurahan Sungai Bangek.
            </p>

        </div>


        <a href="{{ route('pimpinan.laporan') }}"
           class="export-button">

            ⇩ &nbsp; Ekspor Laporan

        </a>

    </div>


    {{-- =====================================================
         FILTER
    ====================================================== --}}

    <div class="filter-row">

        <select class="filter-select">

            <option>
                Agt – Okt 2026
            </option>

            <option>
                Mei – Jul 2026
            </option>

            <option>
                Jan – Mar 2026
            </option>

        </select>


        <select class="filter-select">

            <option>
                Semua kategori
            </option>

            <option>
                Infrastruktur
            </option>

            <option>
                Kebersihan
            </option>

            <option>
                Pelayanan
            </option>

            <option>
                Keamanan
            </option>

        </select>

    </div>


    {{-- =====================================================
         STATISTICS
    ====================================================== --}}

    <div class="stats-grid">


        {{-- PENGADUAN MASUK --}}

        <div class="stat-card">

            <div class="stat-icon icon-blue">
                ▱
            </div>

            <div>

                <div class="stat-label">
                    Pengaduan masuk
                </div>

                <div class="stat-number">
                    128
                </div>

                <div class="stat-note">
                    Agt – Okt 2026
                </div>

            </div>

        </div>


        {{-- DIPROSES --}}

        <div class="stat-card">

            <div class="stat-icon icon-yellow">
                ◷
            </div>

            <div>

                <div class="stat-label">
                    Sedang diproses
                </div>

                <div class="stat-number yellow">
                    21
                </div>

                <div class="stat-note">
                    16% dari total
                </div>

            </div>

        </div>


        {{-- SELESAI --}}

        <div class="stat-card">

            <div class="stat-icon icon-green">
                ✓
            </div>

            <div>

                <div class="stat-label">
                    Selesai
                </div>

                <div class="stat-number green">
                    92
                </div>

                <div class="stat-note">
                    72% terselesaikan
                </div>

            </div>

        </div>


        {{-- PENILAIAN --}}

        <div class="stat-card">

            <div class="stat-icon icon-orange">
                ★
            </div>

            <div>

                <div class="stat-label">
                    Rata-rata penilaian
                </div>

                <div class="stat-number orange">
                    4,3 / 5
                </div>

                <div class="stat-note">
                    dari 74 penilaian
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         DASHBOARD BAWAH
    ====================================================== --}}

    <div class="dashboard-grid">


        {{-- PENGADUAN PER BULAN --}}

        <div class="dashboard-card">

            <h2>
                Pengaduan per bulan
            </h2>


            <div class="chart">


                <div class="chart-column">

                    <div class="bar-group">

                        <div
                            class="bar bar-in"
                            style="height: 57px;">
                        </div>

                        <div
                            class="bar bar-done"
                            style="height: 37px;">
                        </div>

                    </div>

                    <span class="month">
                        Mei
                    </span>

                </div>


                <div class="chart-column">

                    <div class="bar-group">

                        <div
                            class="bar bar-in"
                            style="height: 67px;">
                        </div>

                        <div
                            class="bar bar-done"
                            style="height: 48px;">
                        </div>

                    </div>

                    <span class="month">
                        Jun
                    </span>

                </div>


                <div class="chart-column">

                    <div class="bar-group">

                        <div
                            class="bar bar-in"
                            style="height: 78px;">
                        </div>

                        <div
                            class="bar bar-done"
                            style="height: 58px;">
                        </div>

                    </div>

                    <span class="month">
                        Jul
                    </span>

                </div>


                <div class="chart-column">

                    <div class="bar-group">

                        <div
                            class="bar bar-in"
                            style="height: 68px;">
                        </div>

                        <div
                            class="bar bar-done"
                            style="height: 53px;">
                        </div>

                    </div>

                    <span class="month">
                        Agt
                    </span>

                </div>


                <div class="chart-column">

                    <div class="bar-group">

                        <div
                            class="bar bar-in"
                            style="height: 88px;">
                        </div>

                        <div
                            class="bar bar-done"
                            style="height: 65px;">
                        </div>

                    </div>

                    <span class="month">
                        Sep
                    </span>

                </div>


                <div class="chart-column">

                    <div class="bar-group">

                        <div class="bar bar-in"
                             style="height: 96px;">
                        </div>

                        <div class="bar bar-done"
                             style="height: 70px;">
                        </div>

                    </div>

                    <span class="month">
                        Okt
                    </span>

                </div>

            </div>


            <div class="chart-legend">

                <div class="legend-item">

                    <span class="legend-box legend-in"></span>

                    Masuk

                </div>


                <div class="legend-item">

                    <span class="legend-box legend-done"></span>

                    Selesai

                </div>

            </div>

        </div>


        {{-- KATEGORI TERBANYAK --}}

        <div class="dashboard-card">

            <h2>
                Kategori terbanyak
            </h2>


            <div class="category-item">

                <div class="category-header">

                    <span>
                        Infrastruktur
                    </span>

                    <strong>
                        46
                    </strong>

                </div>

                <div class="progress one">
                    <span></span>
                </div>

            </div>


            <div class="category-item">

                <div class="category-header">

                    <span>
                        Kebersihan
                    </span>

                    <strong>
                        38
                    </strong>

                </div>

                <div class="progress two">
                    <span></span>
                </div>

            </div>


            <div class="category-item">

                <div class="category-header">

                    <span>
                        Pelayanan
                    </span>

                    <strong>
                        27
                    </strong>

                </div>

                <div class="progress three">
                    <span></span>
                </div>

            </div>


            <div class="category-item">

                <div class="category-header">

                    <span>
                        Keamanan
                    </span>

                    <strong>
                        17
                    </strong>

                </div>

                <div class="progress four">
                    <span></span>
                </div>

            </div>

        </div>


        {{-- MELEWATI BATAS WAKTU --}}

        <div class="dashboard-card">

            <h2>
                Melewati batas waktu
            </h2>


            <div class="deadline-item">

                <div class="deadline-code">
                    SPM-2610-0038
                </div>

                <div class="deadline-text">
                    Pelayanan surat lambat · +4 hari
                </div>

            </div>


            <div class="deadline-item">

                <div class="deadline-code">
                    SPM-2610-0031
                </div>

                <div class="deadline-text">
                    Saluran air meluap · +2 hari
                </div>

            </div>


            <div class="deadline-item">

                <div class="deadline-code">
                    SPM-2609-0027
                </div>

                <div class="deadline-text">
                    Lampu taman mati · +1 hari
                </div>

            </div>

        </div>

    </div>

</div>

@endsection