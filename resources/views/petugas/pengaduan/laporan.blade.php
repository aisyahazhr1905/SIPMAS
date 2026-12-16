@if(isset($exportPdf) && $exportPdf)

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan SIPMAS</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 18px;
        }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9px;
            color: #222;
        }

        .pdf-header {
            text-align: center;
            margin-bottom: 15px;
        }

        .pdf-header h1 {
            margin: 0;
            font-size: 18px;
        }

        .pdf-header h2 {
            margin: 4px 0;
            font-size: 13px;
        }

        .pdf-header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .pdf-summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .pdf-summary td {
            border: 1px solid #999;
            padding: 7px;
            text-align: center;
        }

        .pdf-summary-number {
            display: block;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .pdf-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pdf-table th {
            background: #1d4ed8;
            color: white;
            border: 1px solid #222;
            padding: 5px;
            text-align: center;
        }

        .pdf-table td {
            border: 1px solid #999;
            padding: 4px;
            vertical-align: top;
        }

        .pdf-center {
            text-align: center;
        }

        .pdf-rekap-title {
            margin-top: 18px;
            margin-bottom: 7px;
            font-size: 12px;
            font-weight: bold;
        }

        .pdf-rekap {
            width: 45%;
            border-collapse: collapse;
        }

        .pdf-rekap th {
            background: #e5e7eb;
            border: 1px solid #999;
            padding: 5px;
        }

        .pdf-rekap td {
            border: 1px solid #999;
            padding: 5px;
        }

        .pdf-footer {
            margin-top: 15px;
            text-align: right;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <div class="pdf-header">

        <h1>LAPORAN PENGADUAN MASYARAKAT</h1>

        <h2>
            SISTEM INFORMASI PENGADUAN MASYARAKAT
        </h2>

        <p>
            SIPMAS
        </p>

        <p>
            Periode: {{ $periode ?? 'Semua Periode' }}
        </p>

    </div>


    <table class="pdf-summary">

        <tr>

            <td>
                <span class="pdf-summary-number">
                    {{ $total ?? 0 }}
                </span>
                Total Pengaduan
            </td>

            <td>
                <span class="pdf-summary-number">
                    {{ $diajukan ?? 0 }}
                </span>
                Diajukan
            </td>

            <td>
                <span class="pdf-summary-number">
                    {{ $diproses ?? 0 }}
                </span>
                Diproses
            </td>

            <td>
                <span class="pdf-summary-number">
                    {{ $selesai ?? 0 }}
                </span>
                Selesai
            </td>

            <td>
                <span class="pdf-summary-number">
                    {{ $ditolak ?? 0 }}
                </span>
                Ditolak
            </td>

        </tr>

    </table>


    <table class="pdf-table">

        <thead>

            <tr>

                <th width="3%">No</th>
                <th width="9%">Nomor Tiket</th>
                <th width="7%">Tanggal</th>
                <th width="11%">Nama Pelapor</th>
                <th width="9%">NIK</th>
                <th width="9%">Kategori</th>
                <th width="11%">Judul</th>
                <th width="17%">Uraian</th>
                <th width="10%">Lokasi</th>
                <th width="8%">Status</th>
                <th width="6%">Prioritas</th>

            </tr>

        </thead>


        <tbody>

            @forelse($laporan as $item)

                <tr>

                    <td class="pdf-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->no_tiket ?? '-' }}
                    </td>

                    <td class="pdf-center">

                        @if(!empty($item->tgl_pengaduan))

                            {{ date(
                                'd/m/Y',
                                strtotime($item->tgl_pengaduan)
                            ) }}

                        @else

                            -

                        @endif

                    </td>

                    <td>
                        {{ $item->nama_lengkap ?? '-' }}
                    </td>

                    <td>
                        {{ $item->nik ?? '-' }}
                    </td>

                    <td>
                        {{ $item->nama_kategori ?? '-' }}
                    </td>

                    <td>
                        {{ $item->judul ?? '-' }}
                    </td>

                    <td>
                        {{ $item->uraian ?? '-' }}
                    </td>

                    <td>
                        {{ $item->lokasi_kejadian ?? '-' }}
                    </td>

                    <td class="pdf-center">
                        {{ $item->status ?? '-' }}
                    </td>

                    <td class="pdf-center">
                        {{ $item->prioritas ?? '-' }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="11"
                        class="pdf-center"
                    >
                        Tidak ada data pengaduan.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>


    <div class="pdf-rekap-title">
        Rekap Pengaduan Per Kategori
    </div>


    <table class="pdf-rekap">

        <thead>

            <tr>

                <th width="15%">No</th>

                <th>
                    Kategori
                </th>

                <th width="25%">
                    Jumlah
                </th>

            </tr>

        </thead>


        <tbody>

            @forelse($rekapKategori as $item)

                <tr>

                    <td class="pdf-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->nama_kategori }}
                    </td>

                    <td class="pdf-center">
                        {{ $item->jumlah }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="3"
                        class="pdf-center"
                    >
                        Tidak ada data.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>


    <div class="pdf-footer">

        Dicetak pada:
        {{ now()->format('d/m/Y H:i') }}

    </div>

</body>
</html>


@else

@extends('petugas.petugas')

@section('content')

<style>

    /* =====================================================
       HALAMAN LAPORAN SIPMAS
       ===================================================== */

    .laporan-page {
        background: #f5f7fb;
        min-height: calc(100vh - 80px);
        padding: 28px 30px 40px;
        font-family: Arial, Helvetica, sans-serif;
    }


    /* HEADER */

    .laporan-header {
        margin-bottom: 24px;
    }

    .laporan-title {
        margin: 0;
        color: #17395c;
        font-size: 30px;
        font-weight: 700;
        line-height: 1.2;
    }

    .laporan-subtitle {
        margin: 7px 0 0;
        color: #7a8797;
        font-size: 14px;
    }


    /* GRID UTAMA */

    .laporan-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(0, 1.35fr);
        gap: 20px;
        align-items: stretch;
    }


    /* CARD */

    .laporan-card {
        background: #ffffff;
        border: 1px solid #e6ebf2;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(25, 55, 90, 0.05);
        overflow: hidden;
    }

    .laporan-card-header {
        padding: 18px 20px 14px;
        border-bottom: 1px solid #edf0f4;
    }

    .laporan-card-title {
        margin: 0;
        color: #25384d;
        font-size: 15px;
        font-weight: 700;
    }

    .laporan-card-description {
        margin: 5px 0 0;
        color: #8a95a3;
        font-size: 12px;
    }

    .laporan-card-body {
        padding: 20px;
    }


    /* FORM */

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        margin-bottom: 7px;
        color: #445467;
        font-size: 12px;
        font-weight: 600;
    }

    .form-input,
    .form-select {
        width: 100%;
        height: 40px;
        padding: 0 12px;
        box-sizing: border-box;

        border: 1px solid #dce3eb;
        border-radius: 8px;

        background: #ffffff;
        color: #35475a;

        font-size: 12px;
        outline: none;

        transition: 0.2s;
    }

    .form-input:focus,
    .form-select:focus {
        border-color: #3f8dcc;
        box-shadow: 0 0 0 3px rgba(63, 141, 204, 0.10);
    }


    /* TANGGAL */

    .tanggal-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }


    /* SELECT GRID */

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }


    /* FORMAT */

    .format-label {
        display: block;
        margin-bottom: 9px;
        color: #445467;
        font-size: 12px;
        font-weight: 600;
    }

    .format-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .format-option {
        position: relative;
        cursor: pointer;
    }

    .format-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .format-box {
        min-height: 58px;
        box-sizing: border-box;

        display: flex;
        align-items: center;
        gap: 10px;

        padding: 10px 12px;

        border: 1px solid #dce3eb;
        border-radius: 9px;

        background: #ffffff;

        transition: 0.2s;
    }

    .format-option input:checked + .format-box {
        border-color: #3f8dcc;
        background: #f1f7fd;
        box-shadow: 0 0 0 1px #3f8dcc inset;
    }

    .format-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 7px;

        font-size: 10px;
        font-weight: 700;
    }

    .format-pdf {
        background: #fff0f0;
        color: #dc4d4d;
    }

    .format-excel {
        background: #edf8f1;
        color: #31945a;
    }

    .format-name {
        color: #33475b;
        font-size: 12px;
        font-weight: 700;
    }

    .format-desc {
        margin-top: 2px;
        color: #929ca8;
        font-size: 10px;
    }


    /* BUTTON */

    .laporan-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 18px;
    }

    .btn-export {
        height: 40px;
        padding: 0 17px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;

        border: 0;
        border-radius: 8px;

        background: #3f8dcc;
        color: #ffffff;

        font-size: 12px;
        font-weight: 700;

        cursor: pointer;
        text-decoration: none;

        transition: 0.2s;
    }

    .btn-export:hover {
        background: #327eb9;
    }

    .btn-reset {
        height: 40px;
        padding: 0 15px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        border: 1px solid #dce3eb;
        border-radius: 8px;

        background: #ffffff;
        color: #647386;

        font-size: 12px;
        font-weight: 600;

        text-decoration: none;
    }

    .btn-reset:hover {
        background: #f7f9fb;
    }


    /* PRATINJAU */

    .preview-table-wrapper {
        overflow-x: auto;
    }

    .preview-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 500px;
    }

    .preview-table th {
        padding: 11px 12px;

        background: #f8fafc;

        border-bottom: 1px solid #e9edf2;

        color: #84909e;

        font-size: 9px;
        font-weight: 700;

        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .preview-table td {
        padding: 12px;

        border-bottom: 1px solid #edf0f3;

        color: #526174;

        font-size: 11px;

        vertical-align: middle;
    }

    .preview-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .preview-table tbody tr:hover {
        background: #fbfcfe;
    }


    /* STATUS BADGE */

    .status-badge {
        display: inline-flex;
        align-items: center;

        padding: 4px 8px;

        border-radius: 20px;

        font-size: 9px;
        font-weight: 700;

        white-space: nowrap;
    }

    .status-diajukan {
        background: #eaf3ff;
        color: #397bc0;
    }

    .status-diproses {
        background: #fff6df;
        color: #b57b14;
    }

    .status-selesai {
        background: #eaf8ef;
        color: #348457;
    }

    .status-ditolak {
        background: #ffeded;
        color: #c44d4d;
    }

    .status-diteruskan {
        background: #f0ecff;
        color: #7658bd;
    }

    .status-diverifikasi {
        background: #e9f7f7;
        color: #318889;
    }

    .status-default {
        background: #f0f2f5;
        color: #6c7886;
    }


    /* PRATINJAU HEADER */

    .preview-period {
        color: #8995a4;
        font-size: 10px;
    }

    .preview-count {
        color: #3f8dcc;
        font-size: 11px;
        font-weight: 700;
    }


    /* EMPTY */

    .empty-data {
        padding: 38px 20px !important;

        color: #9aa5b1 !important;

        text-align: center;
    }


    /* REKAP KATEGORI */

    .rekap-card {
        margin-top: 20px;
    }

    .rekap-table {
        width: 100%;
        border-collapse: collapse;
    }

    .rekap-table th {
        padding: 11px 14px;

        background: #f8fafc;

        border-bottom: 1px solid #e9edf2;

        color: #84909e;

        font-size: 10px;
        font-weight: 700;

        text-align: left;
    }

    .rekap-table td {
        padding: 12px 14px;

        border-bottom: 1px solid #edf0f3;

        color: #526174;

        font-size: 11px;
    }

    .rekap-table tr:last-child td {
        border-bottom: 0;
    }


    /* RINGKASAN */

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-top: 20px;
    }

    .summary-card {
        background: #ffffff;
        border: 1px solid #e6ebf2;
        border-radius: 12px;
        padding: 15px;
        box-shadow: 0 3px 12px rgba(25, 55, 90, 0.04);
    }

    .summary-label {
        color: #8995a4;
        font-size: 10px;
    }

    .summary-value {
        margin-top: 5px;
        font-size: 22px;
        font-weight: 700;
        color: #243b53;
    }

    .summary-blue {
        color: #3f8dcc;
    }

    .summary-yellow {
        color: #d49a2f;
    }

    .summary-green {
        color: #3c9a63;
    }

    .summary-red {
        color: #d25555;
    }


    /* RESPONSIVE */

    @media (max-width: 1100px) {

        .laporan-main-grid {
            grid-template-columns: 1fr;
        }

        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }

    }


    @media (max-width: 700px) {

        .laporan-page {
            padding: 20px 15px 30px;
        }

        .laporan-title {
            font-size: 25px;
        }

        .tanggal-grid,
        .filter-grid,
        .format-options {
            grid-template-columns: 1fr;
        }

        .summary-grid {
            grid-template-columns: 1fr 1fr;
        }

    }


    @media (max-width: 450px) {

        .summary-grid {
            grid-template-columns: 1fr;
        }

    }

</style>


<div class="laporan-page">


    {{-- =================================================
         HEADER
         ================================================= --}}

    <div class="laporan-header">

        <h1 class="laporan-title">
            Laporan
        </h1>

        <p class="laporan-subtitle">
            Unduh rekap pengaduan dalam bentuk PDF atau Excel.
        </p>

    </div>


    {{-- =================================================
         GRID PENGATURAN + PRATINJAU
         ================================================= --}}

    <div class="laporan-main-grid">


        {{-- =================================================
             PENGATURAN LAPORAN
             ================================================= --}}

        <div class="laporan-card">

            <div class="laporan-card-header">

                <h2 class="laporan-card-title">
                    Pengaturan laporan
                </h2>

            </div>


            <div class="laporan-card-body">

                <form
                    action="{{ route('petugas.laporan.export') }}"
                    method="GET"
                >


                    {{-- JENIS LAPORAN --}}

                    <div class="form-group">

                        <label class="form-label">
                            Jenis laporan
                        </label>

                        <select
                            name="jenis_laporan"
                            class="form-select"
                        >

                            <option
                                value="semua"
                                {{ ($jenisLaporan ?? 'semua') == 'semua' ? 'selected' : '' }}
                            >
                                Rekap pengaduan
                            </option>

                            <option
                                value="diajukan"
                                {{ ($jenisLaporan ?? '') == 'diajukan' ? 'selected' : '' }}
                            >
                                Pengaduan diajukan
                            </option>

                            <option
                                value="diproses"
                                {{ ($jenisLaporan ?? '') == 'diproses' ? 'selected' : '' }}
                            >
                                Pengaduan diproses
                            </option>

                            <option
                                value="selesai"
                                {{ ($jenisLaporan ?? '') == 'selesai' ? 'selected' : '' }}
                            >
                                Pengaduan selesai
                            </option>

                            <option
                                value="ditolak"
                                {{ ($jenisLaporan ?? '') == 'ditolak' ? 'selected' : '' }}
                            >
                                Pengaduan ditolak
                            </option>

                        </select>

                    </div>


                    {{-- TANGGAL --}}

                    <div class="tanggal-grid">

                        <div class="form-group">

                            <label class="form-label">
                                Dari tanggal
                            </label>

                            <input
                                type="date"
                                name="dari_tanggal"
                                value="{{ $dariTanggal ?? '' }}"
                                class="form-input"
                            >

                        </div>


                        <div class="form-group">

                            <label class="form-label">
                                Sampai tanggal
                            </label>

                            <input
                                type="date"
                                name="sampai_tanggal"
                                value="{{ $sampaiTanggal ?? '' }}"
                                class="form-input"
                            >

                        </div>

                    </div>


                    {{-- KATEGORI + STATUS --}}

                    <div class="filter-grid">

                        <div class="form-group">

                            <label class="form-label">
                                Kategori
                            </label>

                            <select
                                name="kategori"
                                class="form-select"
                            >

                                <option value="">
                                    Semua kategori
                                </option>

                                @foreach($daftarKategori as $kategori)

                                    <option
                                        value="{{ $kategori->id_kategori }}"
                                        {{ ($kategoriTerpilih ?? '') == $kategori->id_kategori ? 'selected' : '' }}
                                    >
                                        {{ $kategori->nama_kategori }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="form-group">

                            <label class="form-label">
                                Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                            >

                                <option value="">
                                    Semua status
                                </option>

                                <option
                                    value="diajukan"
                                    {{ ($statusTerpilih ?? '') == 'diajukan' ? 'selected' : '' }}
                                >
                                    Diajukan
                                </option>

                                <option
                                    value="diproses"
                                    {{ ($statusTerpilih ?? '') == 'diproses' ? 'selected' : '' }}
                                >
                                    Diproses
                                </option>

                                <option
                                    value="selesai"
                                    {{ ($statusTerpilih ?? '') == 'selesai' ? 'selected' : '' }}
                                >
                                    Selesai
                                </option>

                                <option
                                    value="ditolak"
                                    {{ ($statusTerpilih ?? '') == 'ditolak' ? 'selected' : '' }}
                                >
                                    Ditolak
                                </option>

                                <option
                                    value="diteruskan"
                                    {{ ($statusTerpilih ?? '') == 'diteruskan' ? 'selected' : '' }}
                                >
                                    Diteruskan
                                </option>

                                <option
                                    value="diverifikasi"
                                    {{ ($statusTerpilih ?? '') == 'diverifikasi' ? 'selected' : '' }}
                                >
                                    Diverifikasi
                                </option>

                            </select>

                        </div>

                    </div>


                    {{-- FORMAT --}}

                    <div class="form-group">

                        <label class="format-label">
                            Format berkas
                        </label>


                        <div class="format-options">


                            {{-- PDF --}}

                            <label class="format-option">

                                <input
                                    type="radio"
                                    name="format"
                                    value="pdf"
                                    checked
                                >

                                <div class="format-box">

                                    <div class="format-icon format-pdf">
                                        PDF
                                    </div>

                                    <div>

                                        <div class="format-name">
                                            PDF
                                        </div>

                                        <div class="format-desc">
                                            Dokumen PDF
                                        </div>

                                    </div>

                                </div>

                            </label>


                            {{-- EXCEL --}}

                            <label class="format-option">

                                <input
                                    type="radio"
                                    name="format"
                                    value="excel"
                                >

                                <div class="format-box">

                                    <div class="format-icon format-excel">
                                        XLS
                                    </div>

                                    <div>

                                        <div class="format-name">
                                            Excel (.xlsx)
                                        </div>

                                        <div class="format-desc">
                                            File Excel
                                        </div>

                                    </div>

                                </div>

                            </label>

                        </div>

                    </div>


                    {{-- BUTTON --}}

                    <div class="laporan-actions">

                        <button
                            type="submit"
                            class="btn-export"
                        >

                            <span>
                                ↓
                            </span>

                            <span>
                                Ekspor Laporan
                            </span>

                        </button>


                        <a
                            href="{{ route('petugas.pengaduan.laporan') }}"
                            class="btn-reset"
                        >
                            Reset
                        </a>

                    </div>

                </form>

            </div>

        </div>



        {{-- =================================================
             PRATINJAU
             ================================================= --}}

        <div class="laporan-card">

            <div class="laporan-card-header">

                <div style="
                    display:flex;
                    align-items:flex-start;
                    justify-content:space-between;
                    gap:15px;
                ">

                    <div>

                        <h2 class="laporan-card-title">
                            Pratinjau laporan
                        </h2>

                        <p class="laporan-card-description">
                            Periode:
                            {{ $periode ?? 'Semua Periode' }}
                        </p>

                    </div>


                    <div class="preview-count">

                        {{ $total ?? 0 }}
                        pengaduan

                    </div>

                </div>

            </div>


            <div class="preview-table-wrapper">

                <table class="preview-table">

                    <thead>

                        <tr>

                            <th>
                                Kategori
                            </th>

                            <th>
                                Masuk
                            </th>

                            <th>
                                Selesai
                            </th>

                            <th>
                                Ditolak
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($rekapKategori as $item)

                            @php

                                $kategoriId = $item->id_kategori ?? null;

                                $jumlahMasuk = $item->jumlah ?? 0;

                                $jumlahSelesai = $laporan
                                    ->where('id_kategori', $kategoriId)
                                    ->filter(function ($data) {
                                        return strtolower(
                                            trim((string) ($data->status ?? ''))
                                        ) === 'selesai';
                                    })
                                    ->count();

                                $jumlahDitolak = $laporan
                                    ->where('id_kategori', $kategoriId)
                                    ->filter(function ($data) {
                                        return strtolower(
                                            trim((string) ($data->status ?? ''))
                                        ) === 'ditolak';
                                    })
                                    ->count();

                            @endphp


                            <tr>

                                <td>
                                    <strong>
                                        {{ $item->nama_kategori }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $jumlahMasuk }}
                                </td>

                                <td>
                                    {{ $jumlahSelesai }}
                                </td>

                                <td>
                                    {{ $jumlahDitolak }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="4"
                                    class="empty-data"
                                >
                                    Belum ada data pengaduan.
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- EKSPOR TERAKHIR --}}

            <div style="
                padding:16px 20px;
                border-top:1px solid #edf0f4;
            ">

                <div style="
                    color:#647386;
                    font-size:11px;
                    font-weight:700;
                    margin-bottom:4px;
                ">
                    Ekspor laporan
                </div>

                <div style="
                    color:#9aa4b0;
                    font-size:10px;
                ">
                    Pilih PDF atau Excel kemudian klik
                    <strong>Ekspor Laporan</strong>.
                </div>

            </div>

        </div>

    </div>



    {{-- =================================================
         RINGKASAN
         ================================================= --}}

    <div class="summary-grid">


        <div class="summary-card">

            <div class="summary-label">
                Total Pengaduan
            </div>

            <div class="summary-value">
                {{ $total ?? 0 }}
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-label">
                Diajukan
            </div>

            <div class="summary-value summary-blue">
                {{ $diajukan ?? 0 }}
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-label">
                Diproses
            </div>

            <div class="summary-value summary-yellow">
                {{ $diproses ?? 0 }}
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-label">
                Selesai
            </div>

            <div class="summary-value summary-green">
                {{ $selesai ?? 0 }}
            </div>

        </div>


        <div class="summary-card">

            <div class="summary-label">
                Ditolak
            </div>

            <div class="summary-value summary-red">
                {{ $ditolak ?? 0 }}
            </div>

        </div>

    </div>



    {{-- =================================================
         DETAIL PENGADUAN
         ================================================= --}}

    <div class="laporan-card" style="margin-top:20px;">

        <div class="laporan-card-header">

            <h2 class="laporan-card-title">
                Detail Pengaduan
            </h2>

            <p class="laporan-card-description">
                Data pengaduan berdasarkan filter yang dipilih.
            </p>

        </div>


        <div class="preview-table-wrapper">

            <table class="preview-table">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nomor Tiket</th>
                        <th>Tanggal</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Prioritas</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($laporan as $item)

                        @php

                            $status =
                                strtolower(
                                    trim(
                                        (string) ($item->status ?? '')
                                    )
                                );

                            $statusClass = match($status) {

                                'diajukan'
                                    => 'status-diajukan',

                                'diproses'
                                    => 'status-diproses',

                                'selesai'
                                    => 'status-selesai',

                                'ditolak'
                                    => 'status-ditolak',

                                'diteruskan'
                                    => 'status-diteruskan',

                                'diverifikasi'
                                    => 'status-diverifikasi',

                                default
                                    => 'status-default',
                            };

                        @endphp


                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>

                                <strong>
                                    {{ $item->no_tiket ?? '-' }}
                                </strong>

                            </td>

                            <td>

                                @if(!empty($item->tgl_pengaduan))

                                    {{ date(
                                        'd/m/Y',
                                        strtotime($item->tgl_pengaduan)
                                    ) }}

                                @else

                                    -

                                @endif

                            </td>

                            <td>
                                {{ $item->nama_lengkap ?? '-' }}
                            </td>

                            <td>
                                {{ $item->nama_kategori ?? '-' }}
                            </td>

                            <td>
                                {{ $item->judul ?? '-' }}
                            </td>

                            <td>

                                <span class="status-badge {{ $statusClass }}">

                                    {{ ucfirst($status ?: '-') }}

                                </span>

                            </td>

                            <td>
                                {{ $item->prioritas ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="empty-data"
                            >
                                Belum ada data pengaduan.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>



    {{-- =================================================
         REKAP KATEGORI
         ================================================= --}}

    <div class="laporan-card rekap-card">

        <div class="laporan-card-header">

            <h2 class="laporan-card-title">
                Rekap Pengaduan Per Kategori
            </h2>

        </div>


        <div class="preview-table-wrapper">

            <table class="rekap-table">

                <thead>

                    <tr>

                        <th width="70">
                            No
                        </th>

                        <th>
                            Kategori
                        </th>

                        <th width="120">
                            Jumlah
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($rekapKategori as $item)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $item->nama_kategori }}
                            </td>

                            <td>
                                <strong>
                                    {{ $item->jumlah }}
                                </strong>
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="3"
                                class="empty-data"
                            >
                                Belum ada data kategori.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


</div>

@endsection

@endif