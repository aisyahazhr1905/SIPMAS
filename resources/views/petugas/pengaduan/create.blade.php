@extends('petugas.petugas')

@section('title', 'Input Pengaduan Warga - SIPMAS')

@push('styles')
<style>
    .page-content {
        padding: 30px;
        background: #f4f7fb;
        min-height: calc(100vh - 80px);
    }

    .page-header {
        margin-bottom: 24px;
    }

    .breadcrumb {
        color: #8da1b3;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .page-title {
        color: #173653;
        font-size: 30px;
        font-weight: 700;
        margin: 0;
    }

    .page-subtitle {
        color: #7c91a4;
        margin-top: 7px;
        font-size: 14px;
    }

    .input-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 22px;
        align-items: start;
    }

    .card {
        background: #ffffff;
        border: 1px solid #dce5ee;
        border-radius: 12px;
        margin-bottom: 18px;
        overflow: hidden;
    }

    .card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #edf1f5;
    }

    .card-title {
        color: #25435f;
        font-size: 18px;
        font-weight: 700;
        margin: 0;
    }

    .card-body {
        padding: 24px;
    }

    .form-row {
        display: grid;
        gap: 16px;
        margin-bottom: 18px;
    }

    .form-row.three {
        grid-template-columns: 1fr 1fr 1fr;
    }

    .form-row.two {
        grid-template-columns: 1fr 1fr;
    }

    .form-group {
        min-width: 0;
        margin-bottom: 18px;
    }

    .form-label {
        display: block;
        color: #39556e;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .required {
        color: #e05b63;
    }

    .form-control,
    .form-select,
    .form-textarea {
        width: 100%;
        border: 1px solid #d6e1eb;
        border-radius: 8px;
        background: #ffffff;
        color: #344f67;
        font-size: 14px;
        outline: none;
        transition: .2s;
        font-family: inherit;
    }

    .form-control,
    .form-select {
        height: 44px;
        padding: 0 13px;
    }

    .form-textarea {
        min-height: 140px;
        padding: 13px;
        resize: vertical;
        line-height: 1.5;
    }

    .form-control:focus,
    .form-select:focus,
    .form-textarea:focus {
        border-color: #3977ac;
        box-shadow: 0 0 0 3px rgba(57, 119, 172, .10);
    }

    .form-control[readonly] {
        background: #f3f7fb;
        color: #6f8496;
    }

    .search-warga {
        position: relative;
    }

    .search-warga .search-icon {
        position: absolute;
        left: 14px;
        top: 11px;
        color: #91a5b7;
        font-size: 20px;
        z-index: 2;
    }

    .search-warga input {
        padding-left: 40px;
    }

    .source-buttons {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0;
    }

    .source-option {
        position: relative;
    }

    .source-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .source-option label {
        height: 44px;
        border: 1px solid #d6e1eb;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #72879a;
        background: #ffffff;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .source-option:first-child label {
        border-radius: 8px 0 0 8px;
    }

    .source-option:last-child label {
        border-radius: 0 8px 8px 0;
    }

    .source-option:not(:first-child) label {
        border-left: 0;
    }

    .source-option input:checked + label {
        background: #3977ac;
        border-color: #3977ac;
        color: #ffffff;
    }

    .summary-card {
        position: sticky;
        top: 20px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #edf1f5;
    }

    .summary-item:last-child {
        border-bottom: 0;
    }

    .summary-label {
        color: #8b9cac;
        font-size: 13px;
    }

    .summary-value {
        color: #304a61;
        font-size: 13px;
        font-weight: 700;
        text-align: right;
    }

    .info-box {
        background: #eaf4ff;
        border: 1px solid #c9e1f7;
        color: #52728f;
        border-radius: 9px;
        padding: 14px;
        font-size: 13px;
        line-height: 1.5;
        margin-bottom: 15px;
    }

    .btn {
        width: 100%;
        min-height: 46px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 700;
        transition: .2s;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-primary {
        border: 0;
        background: #3977ac;
        color: #ffffff;
    }

    .btn-primary:hover {
        background: #2f6697;
    }

    .btn-secondary {
        border: 1px solid #d6e1eb;
        background: #ffffff;
        color: #3f6787;
        margin-top: 10px;
    }

    .btn-secondary:hover {
        background: #f6f9fc;
    }

    .alert-error {
        background: #fff1f1;
        border: 1px solid #f0c8c8;
        color: #a94442;
        border-radius: 9px;
        padding: 15px 18px;
        margin-bottom: 20px;
    }

    .alert-error ul {
        margin: 8px 0 0 20px;
    }

    .field-error {
        color: #d9534f;
        font-size: 12px;
        margin-top: 5px;
    }

    .help-text {
        color: #8b9cac;
        font-size: 12px;
        margin-top: 6px;
    }

    @media (max-width: 1100px) {
        .input-grid {
            grid-template-columns: 1fr;
        }

        .summary-card {
            position: static;
        }
    }

    @media (max-width: 750px) {
        .page-content {
            padding: 20px;
        }

        .form-row.three,
        .form-row.two {
            grid-template-columns: 1fr;
        }

        .source-buttons {
            grid-template-columns: 1fr;
            gap: 6px;
        }

        .source-option label {
            border: 1px solid #d6e1eb !important;
            border-radius: 8px !important;
        }
    }
</style>
@endpush


@section('content')

<div class="page-content">

    {{-- HEADER --}}
    <div class="page-header">

        <div class="breadcrumb">
            Petugas / Input Pengaduan
        </div>

        <h1 class="page-title">
            Input Pengaduan Warga
        </h1>

        <div class="page-subtitle">
            Catat pengaduan warga yang datang dan masukkan ke proses penanganan SIPMAS.
        </div>

    </div>


    {{-- PESAN ERROR --}}
    @if ($errors->any())

        <div class="alert-error">

            <strong>
                Data belum dapat disimpan.
            </strong>

            <ul>

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        action="{{ route('petugas.pengaduan.store') }}"
        method="POST"
    >

        @csrf


        <div class="input-grid">


            {{-- =====================================================
                 KOLOM KIRI
            ====================================================== --}}

            <div>


                {{-- =================================================
                     DATA PELAPOR
                ================================================== --}}

                <div class="card">

                    <div class="card-header">

                        <h2 class="card-title">
                            Data pelapor
                        </h2>

                    </div>


                    <div class="card-body">


                        {{-- CARI WARGA --}}
                        <div class="form-group">

                            <label class="form-label">
                                Cari warga terdaftar
                            </label>

                            <div class="search-warga">

                                <span class="search-icon">
                                    ⌕
                                </span>

                                <input
                                    type="text"
                                    id="cari-warga"
                                    class="form-control"
                                    placeholder="Cari nama atau NIK warga..."
                                >

                            </div>

                            <div class="help-text">
                                Pilih warga pada daftar nama pelapor di bawah.
                            </div>

                        </div>


                        {{-- PELAPOR --}}
                        <div class="form-row three">

                            <div class="form-group">

                                <label class="form-label">
                                    Nama pelapor
                                    <span class="required">*</span>
                                </label>

                                <select
                                    name="id_pelapor"
                                    id="id_pelapor"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Pilih warga
                                    </option>

                                    @foreach($warga as $item)

                                        <option
                                            value="{{ $item->id_pengguna }}"
                                            data-nama="{{ $item->nama_lengkap }}"
                                            data-nik="{{ $item->nik ?? '' }}"
                                            data-hp="{{ $item->no_hp ?? '' }}"
                                            {{ old('id_pelapor') == $item->id_pengguna ? 'selected' : '' }}
                                        >
                                            {{ $item->nama_lengkap }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('id_pelapor')

                                    <div class="field-error">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- NIK --}}
                            <div class="form-group">

                                <label class="form-label">
                                    NIK
                                </label>

                                <input
                                    type="text"
                                    id="nik"
                                    class="form-control"
                                    value=""
                                    placeholder="NIK warga"
                                    readonly
                                >

                            </div>


                            {{-- HP --}}
                            <div class="form-group">

                                <label class="form-label">
                                    No. HP
                                </label>

                                <input
                                    type="text"
                                    id="no_hp"
                                    class="form-control"
                                    value=""
                                    placeholder="Nomor HP"
                                    readonly
                                >

                            </div>

                        </div>


                        {{-- SALURAN --}}
                        <div class="form-group">

                            <label class="form-label">
                                Saluran pengaduan
                                <span class="required">*</span>
                            </label>

                            <div class="source-buttons">


                                <div class="source-option">

                                    <input
                                        type="radio"
                                        name="sumber_pengaduan"
                                        id="langsung"
                                        value="offline"
                                        {{ old('sumber_pengaduan', 'offline') === 'offline' ? 'checked' : '' }}
                                    >

                                    <label for="langsung">
                                        Langsung
                                    </label>

                                </div>


                                <div class="source-option">

                                    <input
                                        type="radio"
                                        name="sumber_pengaduan"
                                        id="telepon"
                                        value="online"
                                        {{ old('sumber_pengaduan') === 'online' ? 'checked' : '' }}
                                    >

                                    <label for="telepon">
                                        Telepon
                                    </label>

                                </div>


                                <div class="source-option">

                                    <input
                                        type="radio"
                                        name="sumber_pengaduan"
                                        id="whatsapp"
                                        value="online"
                                    >

                                    <label for="whatsapp">
                                        WhatsApp
                                    </label>

                                </div>


                            </div>

                            @error('sumber_pengaduan')

                                <div class="field-error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                    </div>

                </div>


                {{-- =================================================
                     ISI PENGADUAN
                ================================================== --}}

                <div class="card">

                    <div class="card-header">

                        <h2 class="card-title">
                            Isi pengaduan
                        </h2>

                    </div>


                    <div class="card-body">


                        {{-- KATEGORI + LOKASI --}}
                        <div class="form-row two">


                            <div class="form-group">

                                <label class="form-label">
                                    Kategori
                                    <span class="required">*</span>
                                </label>

                                <select
                                    name="id_kategori"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Pilih kategori
                                    </option>

                                    @foreach($kategori as $item)

                                        <option
                                            value="{{ $item->id_kategori }}"
                                            {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}
                                        >
                                            {{ $item->nama_kategori }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('id_kategori')

                                    <div class="field-error">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            <div class="form-group">

                                <label class="form-label">
                                    Lokasi kejadian
                                    <span class="required">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="lokasi_kejadian"
                                    class="form-control"
                                    value="{{ old('lokasi_kejadian') }}"
                                    placeholder="Contoh: Jalan utama RT 02"
                                    required
                                >

                                @error('lokasi_kejadian')

                                    <div class="field-error">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                        </div>


                        {{-- JUDUL --}}
                        <div class="form-group">

                            <label class="form-label">
                                Judul pengaduan
                                <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="judul"
                                class="form-control"
                                value="{{ old('judul') }}"
                                placeholder="Masukkan judul pengaduan"
                                maxlength="150"
                                required
                            >

                            @error('judul')

                                <div class="field-error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- URAIAN --}}
                        <div class="form-group">

                            <label class="form-label">
                                Uraian pengaduan
                                <span class="required">*</span>
                            </label>

                            <textarea
                                name="uraian"
                                class="form-textarea"
                                placeholder="Jelaskan pengaduan secara lengkap..."
                                required
                            >{{ old('uraian') }}</textarea>

                            @error('uraian')

                                <div class="field-error">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                    </div>

                </div>


            </div>


            {{-- =====================================================
                 KOLOM KANAN
            ====================================================== --}}

            <div>


                {{-- RINGKASAN --}}
                <div class="card summary-card">

                    <div class="card-body">

                        <h2 class="card-title" style="margin-bottom: 15px;">
                            Ringkasan
                        </h2>


                        <div class="summary-item">

                            <span class="summary-label">
                                Sumber
                            </span>

                            <span
                                class="summary-value"
                                id="summary-sumber"
                            >
                                Langsung
                            </span>

                        </div>


                        <div class="summary-item">

                            <span class="summary-label">
                                Status awal
                            </span>

                            <span class="summary-value">
                                Diterima
                            </span>

                        </div>


                        <div class="summary-item">

                            <span class="summary-label">
                                Nomor tiket
                            </span>

                            <span class="summary-value">
                                Dibuat otomatis
                            </span>

                        </div>


                        <div class="summary-item">

                            <span class="summary-label">
                                Diinput oleh
                            </span>

                            <span class="summary-value">
                                {{ auth()->user()->nama_lengkap ?? 'Petugas SIPMAS' }}
                            </span>

                        </div>


                    </div>

                </div>


                {{-- INFO --}}
                <div class="info-box">

                    Warga akan menerima notifikasi apabila memiliki akun
                    yang terdaftar di SIPMAS.

                </div>


                {{-- SIMPAN --}}
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Simpan Pengaduan
                </button>


                {{-- BATAL --}}
                <a
                    href="{{ route('petugas.pengaduan.index') }}"
                    class="btn btn-secondary"
                >
                    Batal
                </a>


            </div>


        </div>

    </form>

</div>

@endsection


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const wargaSelect =
        document.getElementById('id_pelapor');

    const nikInput =
        document.getElementById('nik');

    const hpInput =
        document.getElementById('no_hp');

    const cariWarga =
        document.getElementById('cari-warga');

    const summarySumber =
        document.getElementById('summary-sumber');


    /*
    |--------------------------------------------------------------------------
    | DATA WARGA
    |--------------------------------------------------------------------------
    */

    const wargaData =
        @json($warga);


    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN DATA WARGA
    |--------------------------------------------------------------------------
    */

    function updateWarga() {

        const selected =
            wargaSelect.options[
                wargaSelect.selectedIndex
            ];

        if (!selected || !selected.value) {

            nikInput.value = '';
            hpInput.value = '';

            return;
        }


        nikInput.value =
            selected.dataset.nik || '';

        hpInput.value =
            selected.dataset.hp || '';

    }


    wargaSelect.addEventListener(
        'change',
        updateWarga
    );


    /*
    |--------------------------------------------------------------------------
    | PENCARIAN WARGA
    |--------------------------------------------------------------------------
    */

    cariWarga.addEventListener(
        'input',
        function () {

            const keyword =
                this.value.toLowerCase().trim();


            Array.from(
                wargaSelect.options
            ).forEach(function (option, index) {

                if (index === 0) {
                    return;
                }


                const nama =
                    option.dataset.nama
                        ? option.dataset.nama.toLowerCase()
                        : option.textContent.toLowerCase();


                const nik =
                    option.dataset.nik
                        ? option.dataset.nik.toLowerCase()
                        : '';


                const cocok =
                    nama.includes(keyword) ||
                    nik.includes(keyword);


                option.hidden =
                    keyword !== '' && !cocok;

            });

        }
    );


    /*
    |--------------------------------------------------------------------------
    | SUMBER PENGADUAN
    |--------------------------------------------------------------------------
    */

    const sourceRadios =
        document.querySelectorAll(
            'input[name="sumber_pengaduan"]'
        );


    sourceRadios.forEach(function (radio) {

        radio.addEventListener(
            'change',
            function () {

                if (this.value === 'offline') {

                    summarySumber.textContent =
                        'Langsung';

                } else {

                    summarySumber.textContent =
                        'Telepon / WhatsApp';

                }

            }
        );

    });


    /*
    |--------------------------------------------------------------------------
    | KHUSUS WHATSAPP
    |--------------------------------------------------------------------------
    */

    const whatsapp =
        document.getElementById('whatsapp');


    whatsapp.addEventListener(
        'change',
        function () {

            summarySumber.textContent =
                'WhatsApp';

        }
    );


    /*
    |--------------------------------------------------------------------------
    | DATA AWAL
    |--------------------------------------------------------------------------
    */

    updateWarga();


});

</script>

@endpush