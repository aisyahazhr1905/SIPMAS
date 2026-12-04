@extends('petugas.petugas')

@section('title', 'Laporan - SIPMAS')

@section('breadcrumb')
    <strong>Laporan</strong>
@endsection

@push('styles')
<style>
    /* =====================================================
       LAPORAN PETUGAS
       Isi halaman saja.
       SIDEBAR + NAVBAR berasal dari layouts.petugas.petugas
    ===================================================== */

    .laporan-heading {
        margin-bottom: 22px;
    }

    .laporan-heading h1 {
        margin: 0 0 5px;
        font-size: 28px;
        line-height: 1.2;
        font-weight: 700;
        color: #203b56;
    }

    .laporan-heading p {
        margin: 0;
        color: #7d91a5;
        font-size: 14px;
    }

    .laporan-grid {
        display: grid;
        grid-template-columns: 365px minmax(0, 1fr);
        gap: 14px;
        align-items: start;
    }

    .laporan-card {
        background: #ffffff;
        border: 1px solid #dfe7ef;
        border-radius: 10px;
        overflow: hidden;
    }

    .laporan-card-header {
        padding: 16px 14px 8px;
    }

    .laporan-card-title {
        margin: 0;
        color: #253c55;
        font-size: 15px;
        font-weight: 700;
    }

    .laporan-form {
        padding: 0 14px 14px;
    }

    .laporan-field {
        margin-bottom: 12px;
    }

    .laporan-field label {
        display: block;
        margin-bottom: 6px;
        color: #263c54;
        font-size: 12px;
        font-weight: 700;
    }

    .laporan-field input,
    .laporan-field select {
        width: 100%;
        height: 34px;
        border: 1px solid #cfdae5;
        border-radius: 6px;
        background: #ffffff;
        color: #34495d;
        padding: 0 10px;
        font-size: 12px;
        outline: none;
    }

    .laporan-field input:focus,
    .laporan-field select:focus {
        border-color: #3978ad;
    }

    .laporan-two-column {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .format-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .format-option {
        height: 34px;
        border: 1px solid #cfdae5;
        border-radius: 6px;
        display: flex;
        align-items: center;
        padding: 0 10px;
        color: #30475d;
        font-size: 12px;
        font-weight: 600;
        background: #fff;
        cursor: pointer;
    }

    .format-option.active {
        border-color: #3978ad;
        background: #eef5fb;
    }

    .format-radio {
        width: 13px;
        height: 13px;
        border: 2px solid #9db0c2;
        border-radius: 50%;
        margin-right: 7px;
        position: relative;
        flex-shrink: 0;
    }

    .format-option.active .format-radio {
        border-color: #3978ad;
    }

    .format-option.active .format-radio::after {
        content: "";
        position: absolute;
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #3978ad;
        left: 2px;
        top: 2px;
    }

    .laporan-export {
        margin-top: 11px;
        width: 155px;
        height: 34px;
        border: none;
        border-radius: 6px;
        background: #356f9f;
        color: white;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .laporan-export:hover {
        background: #2b608d;
    }

    .preview-card {
        min-height: 320px;
    }

    .preview-header {
        padding: 16px 14px 7px;
    }

    .preview-title {
        margin: 0 0 7px;
        color: #253c55;
        font-size: 15px;
        font-weight: 700;
    }

    .preview-info {
        color: #7d91a5;
        font-size: 11px;
    }

    .preview-table-wrapper {
        padding: 0 14px;
        overflow-x: auto;
    }

    .preview-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid #dbe4ec;
        border-radius: 8px;
        overflow: hidden;
        min-width: 440px;
    }

    .preview-table th {
        height: 35px;
        background: #f3f7fa;
        color: #71859a;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        text-align: left;
        padding: 0 10px;
        border-bottom: 1px solid #dbe4ec;
    }

    .preview-table td {
        height: 38px;
        padding: 0 10px;
        color: #354b61;
        font-size: 11px;
        border-bottom: 1px solid #e1e8ee;
    }

    .preview-table tr:last-child td {
        border-bottom: none;
    }

    .export-terakhir {
        padding: 12px 14px 14px;
    }

    .export-terakhir-title {
        margin-bottom: 9px;
        color: #253c55;
        font-size: 14px;
        font-weight: 700;
    }

    .export-terakhir-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        color: #7c91a5;
        font-size: 11px;
    }

    .export-file {
        color: #6d8297;
    }

    .export-date {
        white-space: nowrap;
    }

    .laporan-note {
        margin-top: 12px;
        padding: 11px 13px;
        border: 1px solid #c9dff4;
        background: #eef7ff;
        border-radius: 7px;
        color: #356b9d;
        font-size: 11px;
        line-height: 1.5;
    }

    @media (max-width: 1050px) {
        .laporan-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 650px) {
        .laporan-two-column {
            grid-template-columns: 1fr;
        }

        .format-options {
            grid-template-columns: 1fr;
        }

        .laporan-heading h1 {
            font-size: 24px;
        }
    }
</style>
@endpush


@section('content')

    <div class="laporan-heading">
        <h1>Laporan</h1>

        <p>
            Unduh rekap pengaduan dalam format PDF atau Excel.
        </p>
    </div>


    <div class="laporan-grid">

        {{-- =================================================
             KOLOM KIRI
        ================================================== --}}
        <div class="laporan-card">

            <div class="laporan-card-header">
                <h2 class="laporan-card-title">
                    Pengaturan laporan
                </h2>
            </div>


            <div class="laporan-form">

                <div class="laporan-field">

                    <label>
                        Jenis laporan
                    </label>

                    <select>
                        <option>
                            Rekap pengaduan per kategori
                        </option>

                        <option>
                            Rekap seluruh pengaduan
                        </option>

                        <option>
                            Rekap berdasarkan status
                        </option>

                        <option>
                            Rekap berdasarkan prioritas
                        </option>
                    </select>

                </div>


                <div class="laporan-two-column">

                    <div class="laporan-field">

                        <label>
                            Dari tanggal
                        </label>

                        <input
                            type="date"
                            value="2026-08-01"
                        >

                    </div>


                    <div class="laporan-field">

                        <label>
                            Sampai tanggal
                        </label>

                        <input
                            type="date"
                            value="2026-10-31"
                        >

                    </div>

                </div>


                <div class="laporan-two-column">

                    <div class="laporan-field">

                        <label>
                            Kategori
                        </label>

                        <select>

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


                    <div class="laporan-field">

                        <label>
                            Status
                        </label>

                        <select>

                            <option>
                                Semua status
                            </option>

                            <option>
                                Diterima
                            </option>

                            <option>
                                Diverifikasi
                            </option>

                            <option>
                                Diproses
                            </option>

                            <option>
                                Selesai
                            </option>

                            <option>
                                Ditolak
                            </option>

                        </select>

                    </div>

                </div>


                <div class="laporan-field">

                    <label>
                        Format berkas
                    </label>


                    <div class="format-options">

                        <div class="format-option active">

                            <span class="format-radio"></span>

                            <span>
                                PDF
                            </span>

                        </div>


                        <div class="format-option">

                            <span class="format-radio"></span>

                            <span>
                                Excel (.xlsx)
                            </span>

                        </div>

                    </div>

                </div>


                <button
                    type="button"
                    class="laporan-export"
                >
                    ↓ &nbsp; Ekspor Laporan
                </button>

            </div>

        </div>


        {{-- =================================================
             KOLOM KANAN
        ================================================== --}}
        <div>

            <div class="laporan-card preview-card">

                <div class="preview-header">

                    <h2 class="preview-title">
                        Pratinjau laporan
                    </h2>

                    <div class="preview-info">
                        Agt - Okt 2026 · 128 pengaduan
                    </div>

                </div>


                <div class="preview-table-wrapper">

                    <table class="preview-table">

                        <thead>

                            <tr>
                                <th>Kategori</th>
                                <th>Masuk</th>
                                <th>Selesai</th>
                                <th>Ditolak</th>
                            </tr>

                        </thead>


                        <tbody>

                            <tr>
                                <td>Infrastruktur</td>
                                <td>46</td>
                                <td>38</td>
                                <td>2</td>
                            </tr>

                            <tr>
                                <td>Kebersihan</td>
                                <td>38</td>
                                <td>33</td>
                                <td>1</td>
                            </tr>

                            <tr>
                                <td>Pelayanan</td>
                                <td>27</td>
                                <td>22</td>
                                <td>3</td>
                            </tr>

                            <tr>
                                <td>Keamanan</td>
                                <td>17</td>
                                <td>12</td>
                                <td>2</td>
                            </tr>

                        </tbody>

                    </table>

                </div>


                <div class="export-terakhir">

                    <div class="export-terakhir-title">
                        Ekspor terakhir
                    </div>


                    <div class="export-terakhir-info">

                        <span class="export-file">
                            Rekap_Agt-Okt_2026.pdf
                        </span>

                        <span class="export-date">
                            14 Okt 2026
                        </span>

                    </div>

                </div>

            </div>


            <div class="laporan-note">
                ⓘ &nbsp;
                Pilih jenis laporan, periode, kategori, status,
                dan format berkas sebelum melakukan ekspor laporan.
            </div>

        </div>

    </div>

@endsection