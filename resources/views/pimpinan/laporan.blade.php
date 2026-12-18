@extends('layouts.pimpinan')

@section('title', 'Ekspor Laporan')

@section('content')

<div class="page-header">

    <div>
        <h1>Ekspor Laporan Rekapitulasi</h1>
        <p>Buat laporan per periode untuk dokumentasi dan evaluasi.</p>
    </div>

</div>


{{-- =========================================================
    FORM EKSPOR
========================================================= --}}

<form
    action="{{ route('pimpinan.laporan.export') }}"
    method="GET"
    id="formLaporan"
>

    <div class="laporan-layout">

        {{-- =====================================================
            CARD PENGATURAN
        ====================================================== --}}

        <div class="card export-card">

            {{-- TANGGAL --}}

            <div class="form-row">

                <div class="form-group">

                    <label>
                        Dari tanggal <span>*</span>
                    </label>

                    <input
                        type="date"
                        name="dari_tanggal"
                        value="{{ $dariTanggal ?? '' }}"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Sampai tanggal <span>*</span>
                    </label>

                    <input
                        type="date"
                        name="sampai_tanggal"
                        value="{{ $sampaiTanggal ?? '' }}"
                    >

                </div>

            </div>


            {{-- KATEGORI DAN STATUS --}}

            <div class="form-row">

                <div class="form-group">

                    <label>
                        Kategori
                    </label>

                    <select name="kategori">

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

                    <label>
                        Status
                    </label>

                    <select name="status">

                        <option value="">
                            Semua status
                        </option>

                        <option
                            value="diterima"
                            {{ ($statusTerpilih ?? '') == 'diterima' ? 'selected' : '' }}
                        >
                            Diterima
                        </option>

                        <option
                            value="diajukan"
                            {{ ($statusTerpilih ?? '') == 'diajukan' ? 'selected' : '' }}
                        >
                            Diajukan
                        </option>

                        <option
                            value="diverifikasi"
                            {{ ($statusTerpilih ?? '') == 'diverifikasi' ? 'selected' : '' }}
                        >
                            Diverifikasi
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

                    </select>

                </div>

            </div>


            {{-- FORMAT --}}

            <div class="form-group">

                <label>
                    Format laporan <span>*</span>
                </label>


                <div class="format-options">

                    {{-- PDF --}}

                    <label
                        class="format-option active"
                        data-format="pdf"
                    >

                        <input
                            type="radio"
                            name="format"
                            value="pdf"
                            checked
                        >

                        <span class="radio-circle"></span>

                        <span class="format-icon">
                            ▤
                        </span>

                        <strong>
                            PDF
                        </strong>

                    </label>


                    {{-- EXCEL --}}

                    <label
                        class="format-option"
                        data-format="excel"
                    >

                        <input
                            type="radio"
                            name="format"
                            value="excel"
                        >

                        <span class="radio-circle"></span>

                        <span class="format-icon">
                            ▥
                        </span>

                        <span>
                            Excel (.xlsx)
                        </span>

                    </label>

                </div>

            </div>


            {{-- BUTTON --}}

            <div class="button-area">

                <button
                    type="button"
                    class="btn-reset"
                    onclick="resetForm()"
                >
                    Reset
                </button>


                <button
                    type="submit"
                    class="btn-export"
                >
                    ↓ &nbsp; Ekspor Laporan
                </button>

            </div>

        </div>


        {{-- =====================================================
            RINGKASAN
        ====================================================== --}}

        <div class="card summary-card">

            <h2>
                Ringkasan sebelum ekspor
            </h2>


            <p class="period">

                Periode
                {{ $periode ?? 'Semua Periode' }}

            </p>


            <div class="summary-table">

                <div class="summary-header">

                    <span>
                        STATUS
                    </span>

                    <span>
                        JUMLAH
                    </span>

                </div>


                {{-- DITERIMA --}}

                <div class="summary-row">

                    <span>

                        <b class="badge badge-blue">
                            Diterima
                        </b>

                    </span>

                    <strong>
                        {{ $diterima ?? 0 }}
                    </strong>

                </div>


                {{-- DIAJUKAN --}}

                <div class="summary-row">

                    <span>

                        <b class="badge badge-blue">
                            Diajukan
                        </b>

                    </span>

                    <strong>
                        {{ $diajukan ?? 0 }}
                    </strong>

                </div>


                {{-- DIVERIFIKASI --}}

                <div class="summary-row">

                    <span>

                        <b class="badge badge-light-blue">
                            Diverifikasi
                        </b>

                    </span>

                    <strong>
                        {{ $diverifikasi ?? 0 }}
                    </strong>

                </div>


                {{-- DIPROSES --}}

                <div class="summary-row">

                    <span>

                        <b class="badge badge-yellow">
                            Diproses
                        </b>

                    </span>

                    <strong>
                        {{ $diproses ?? 0 }}
                    </strong>

                </div>


                {{-- SELESAI --}}

                <div class="summary-row">

                    <span>

                        <b class="badge badge-green">
                            Selesai
                        </b>

                    </span>

                    <strong>
                        {{ $selesai ?? 0 }}
                    </strong>

                </div>


                {{-- DITOLAK --}}

                <div class="summary-row">

                    <span>

                        <b class="badge badge-red">
                            Ditolak
                        </b>

                    </span>

                    <strong>
                        {{ $ditolak ?? 0 }}
                    </strong>

                </div>


            </div>


            {{-- TOTAL --}}

            <div class="total-row">

                <strong>
                    Total pengaduan
                </strong>

                <strong>
                    {{ $total ?? 0 }}
                </strong>

            </div>

        </div>

    </div>

</form>


{{-- =========================================================
    STYLE
========================================================= --}}

<style>

* {
    box-sizing: border-box;
}


.page-header {
    margin-bottom: 18px;
}


.page-header h1 {
    margin: 0;
    font-size: 24px;
    font-weight: 800;
    color: #1d2f43;
}


.page-header p {
    margin: 4px 0 0;
    color: #72849a;
    font-size: 13px;
}


/* =========================================================
   LAYOUT
========================================================= */

.laporan-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}


.card {
    background: #ffffff;
    border: 1px solid #dbe4ed;
    border-radius: 13px;
    padding: 16px;
}


.export-card {
    min-height: 320px;
}


/* =========================================================
   FORM
========================================================= */

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}


.form-group {
    margin-bottom: 13px;
}


.form-group label {
    display: block;
    margin-bottom: 5px;
    font-size: 13px;
    font-weight: 700;
    color: #25364a;
}


.form-group label span {
    color: #d73535;
}


.form-group input[type="date"],
.form-group select {

    width: 100%;

    height: 36px;

    border: 1px solid #cbd8e5;

    border-radius: 8px;

    background: #ffffff;

    color: #34475b;

    padding: 0 11px;

    font-size: 13px;

    outline: none;
}


.form-group input[type="date"]:focus,
.form-group select:focus {

    border-color: #3477b5;

    box-shadow:
        0 0 0 2px
        rgba(52,119,181,.08);
}


/* =========================================================
   FORMAT
========================================================= */

.format-options {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 8px;
}


.format-option {

    position: relative;

    display: flex;

    align-items: center;

    gap: 7px;

    height: 36px;

    padding: 0 10px;

    border: 1px solid #cbd8e5;

    border-radius: 8px;

    cursor: pointer;

    color: #34475b;

    font-size: 13px;

    transition: .15s;
}


.format-option:hover {

    border-color: #316ba3;

    background: #f8fbfe;
}


.format-option.active {

    border: 1.5px solid #316ba3;

    background: #f5f9fd;
}


.format-option input {

    display: none;
}


.radio-circle {

    width: 12px;

    height: 12px;

    border: 2px solid #9fb6cd;

    border-radius: 50%;

    display: inline-block;
}


.format-option.active .radio-circle {

    border-color: #316ba3;

    box-shadow:
        inset 0 0 0 3px #ffffff;

    background: #316ba3;
}


.format-icon {

    font-size: 15px;

    color: #405c77;
}


/* =========================================================
   BUTTON
========================================================= */

.button-area {

    display: flex;

    justify-content: flex-end;

    gap: 8px;

    margin-top: 5px;
}


.btn-reset,
.btn-export {

    height: 34px;

    padding: 0 16px;

    border: none;

    border-radius: 8px;

    font-size: 13px;

    font-weight: 700;

    cursor: pointer;
}


.btn-reset {

    background: #edf2f7;

    color: #35618a;
}


.btn-reset:hover {

    background: #e1e9f1;
}


.btn-export {

    background: #2e659b;

    color: #ffffff;
}


.btn-export:hover {

    background: #255783;
}


/* =========================================================
   SUMMARY
========================================================= */

.summary-card h2 {

    margin: 0;

    font-size: 17px;

    color: #25364a;
}


.period {

    margin: 3px 0 8px;

    color: #77899c;

    font-size: 12px;
}


.summary-table {

    border: 1px solid #dce5ed;

    border-radius: 10px;

    overflow: hidden;
}


.summary-header,
.summary-row {

    display: grid;

    grid-template-columns: 1fr 120px;

    align-items: center;
}


.summary-header {

    height: 32px;

    background: #f2f6fa;

    color: #71849a;

    font-size: 11px;

    font-weight: 800;
}


.summary-header span,
.summary-row span,
.summary-row strong {

    padding: 0 8px;
}


.summary-row {

    min-height: 39px;

    border-top: 1px solid #e3e9ef;

    color: #33465a;

    font-size: 13px;
}


.summary-row strong {

    font-weight: 500;
}


.badge {

    display: inline-flex;

    align-items: center;

    padding: 4px 9px;

    border-radius: 12px;

    font-size: 11px;

    font-weight: 700;
}


.badge-blue {

    background: #e8eef5;

    color: #41617e;
}


.badge-light-blue {

    background: #dcecff;

    color: #2467b2;
}


.badge-yellow {

    background: #fff0c9;

    color: #a96d00;
}


.badge-green {

    background: #d8f1e3;

    color: #21824c;
}


.badge-red {

    background: #ffd9d6;

    color: #c7332c;
}


.total-row {

    display: flex;

    justify-content: space-between;

    margin-top: 9px;

    font-size: 14px;

    color: #25364a;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .laporan-layout {

        grid-template-columns: 1fr;

    }

}


@media (max-width: 600px) {

    .form-row,
    .format-options {

        grid-template-columns: 1fr;

    }

}

</style>


{{-- =========================================================
    JAVASCRIPT
========================================================= --}}

<script>

function resetForm() {

    window.location.href =
        "{{ route('pimpinan.laporan') }}";

}


/*
|--------------------------------------------------------------------------
| FORMAT PDF / EXCEL
|--------------------------------------------------------------------------
*/

document
    .querySelectorAll('.format-option input')
    .forEach(function(input) {

        input.addEventListener(
            'change',
            function() {

                document
                    .querySelectorAll('.format-option')
                    .forEach(function(option) {

                        option.classList.remove(
                            'active'
                        );

                    });


                this
                    .closest('.format-option')
                    .classList.add('active');

            }
        );

    });

</script>

@endsection