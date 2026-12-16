@extends('petugas.petugas')

@section('title', 'Input Pengaduan')

@section('content')

<style>
    .input-page {
        width: 100%;
        max-width: 100%;
        padding: 0 4px 40px;
        box-sizing: border-box;
    }

    .page-title {
        margin-bottom: 24px;
    }

    .page-title h1 {
        margin: 0 0 6px;
        color: #173d60;
        font-size: 32px;
        line-height: 1.2;
        font-weight: 700;
    }

    .page-title p {
        margin: 0;
        color: #7892aa;
        font-size: 16px;
    }

    /*
    |--------------------------------------------------------------------------
    | ALERT
    |--------------------------------------------------------------------------
    */

    .alert-success {
        margin-bottom: 18px;
        padding: 13px 16px;
        border-radius: 8px;
        background: #edf9f1;
        border: 1px solid #bfe5ca;
        color: #287044;
        font-size: 14px;
    }

    .error-box {
        margin-bottom: 18px;
        padding: 14px 16px;
        border-radius: 8px;
        background: #fff3f3;
        border: 1px solid #f0caca;
        color: #a53f3f;
        font-size: 14px;
    }

    .error-box strong {
        display: block;
        margin-bottom: 5px;
    }

    .error-box ul {
        margin: 6px 0 0 20px;
        padding: 0;
    }

    /*
    |--------------------------------------------------------------------------
    | CARD UTAMA
    |--------------------------------------------------------------------------
    */

    .main-card {
        width: 100%;
        background: #ffffff;
        border: 1px solid #d9e5ef;
        border-radius: 13px;
        overflow: visible;
        box-sizing: border-box;
    }

    .section {
        padding: 28px 36px;
    }

    .section + .section {
        border-top: 1px solid #e4ecf3;
    }

    .section-title {
        margin: 0 0 24px;
        color: #234765;
        font-size: 23px;
        line-height: 1.3;
        font-weight: 700;
    }

    /*
    |--------------------------------------------------------------------------
    | GRID
    |--------------------------------------------------------------------------
    */

    .fields-3 {
        display: grid;
        grid-template-columns: 1.35fr 1fr 1fr;
        gap: 20px;
        align-items: start;
    }

    .fields-4 {
        display: grid;
        grid-template-columns: 1fr 1fr 1.25fr 1fr;
        gap: 18px;
        align-items: start;
    }

    .field {
        min-width: 0;
    }

    .full {
        grid-column: 1 / -1;
    }

    .lower-grid {
        display: grid;
        grid-template-columns: 1.45fr 1fr;
        gap: 18px;
        margin-top: 18px;
    }

    /*
    |--------------------------------------------------------------------------
    | LABEL
    |--------------------------------------------------------------------------
    */

    .field label {
        display: block;
        margin: 0 0 8px;
        color: #294b68;
        font-size: 15px;
        font-weight: 600;
    }

    .required {
        color: #e45454;
    }

    /*
    |--------------------------------------------------------------------------
    | INPUT
    |--------------------------------------------------------------------------
    */

    .control {
        width: 100%;
        height: 46px;
        box-sizing: border-box;
        border: 1px solid #d2dfeb;
        border-radius: 8px;
        background: #ffffff;
        color: #294b68;
        font-family: inherit;
        font-size: 15px;
        padding: 0 14px;
        outline: none;
        transition: border .2s, box-shadow .2s;
    }

    .control:focus {
        border-color: #4385ba;
        box-shadow: 0 0 0 3px rgba(67, 133, 186, .10);
    }

    .control::placeholder {
        color: #9aabbc;
    }

    .control.readonly {
        background: #f3f7fa;
        color: #71899e;
        cursor: not-allowed;
    }

    select.control {
        cursor: pointer;
    }

    textarea.control {
        height: 105px;
        padding: 12px 14px;
        resize: vertical;
        line-height: 1.5;
    }

    /*
    |--------------------------------------------------------------------------
    | SEARCH WARGA
    |--------------------------------------------------------------------------
    */

    .search-box {
        position: relative;
    }

    .search-symbol {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #7895ac;
        font-size: 18px;
        line-height: 1;
        pointer-events: none;
        z-index: 2;
    }

    .search-box .control {
        padding-left: 42px;
    }

    .search-help {
        margin-top: 7px;
        color: #91a5b7;
        font-size: 12px;
    }

    /*
    |--------------------------------------------------------------------------
    | SUGGESTION
    |--------------------------------------------------------------------------
    */

    .suggestions {
        display: none;
        position: absolute;
        z-index: 1000;
        left: 0;
        right: 0;
        top: calc(100% + 6px);
        max-height: 230px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #d5e2ec;
        border-radius: 8px;
        box-shadow: 0 10px 28px rgba(35, 71, 101, .15);
    }

    .suggestion-item {
        padding: 12px 14px;
        cursor: pointer;
        border-bottom: 1px solid #edf2f6;
        background: #ffffff;
    }

    .suggestion-item:last-child {
        border-bottom: 0;
    }

    .suggestion-item:hover {
        background: #f1f7fc;
    }

    .suggestion-name {
        color: #264a67;
        font-size: 14px;
        font-weight: 600;
    }

    .suggestion-meta {
        margin-top: 4px;
        color: #91a4b5;
        font-size: 12px;
    }

    .selected-note {
        display: none;
        margin-top: 8px;
        padding: 7px 10px;
        color: #52728b;
        background: #f3f8fc;
        border-radius: 6px;
        font-size: 12px;
    }

    /*
    |--------------------------------------------------------------------------
    | CHANNEL
    |--------------------------------------------------------------------------
    */

    .channel-options {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        height: 46px;
        border: 1px solid #d2dfeb;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
    }

    .channel-option {
        position: relative;
    }

    .channel-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .channel-option label {
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin: 0;
        cursor: pointer;
        color: #71899e;
        background: #ffffff;
        border-right: 1px solid #d2dfeb;
        font-size: 14px;
        font-weight: 600;
        box-sizing: border-box;
    }

    .channel-option:last-child label {
        border-right: 0;
    }

    .channel-option input:checked + label {
        color: #ffffff;
        background: #3d83ba;
    }

    .radio-dot {
        width: 10px;
        height: 10px;
        border: 2px solid currentColor;
        border-radius: 50%;
        box-sizing: border-box;
    }

    /*
    |--------------------------------------------------------------------------
    | FILE
    |--------------------------------------------------------------------------
    */

    .upload-box {
        height: 46px;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        border: 1px dashed #c5d5e2;
        border-radius: 8px;
        padding: 0 10px;
        background: #fbfcfd;
    }

    .upload-box input {
        width: 100%;
        font-family: inherit;
        color: #728ba0;
        font-size: 13px;
    }

    .upload-help {
        margin-top: 6px;
        color: #98aaba;
        font-size: 11px;
    }

    /*
    |--------------------------------------------------------------------------
    | FOOTER
    |--------------------------------------------------------------------------
    */

    .footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        padding: 18px 36px;
        border-top: 1px solid #e4ecf3;
        background: #fbfcfd;
        border-radius: 0 0 13px 13px;
    }

    .btn {
        height: 45px;
        padding: 0 24px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
        transition: .2s;
    }

    .btn-cancel {
        color: #55718a;
        background: #ffffff;
        border: 1px solid #d2dfeb;
        min-width: 100px;
    }

    .btn-cancel:hover {
        background: #f4f7f9;
    }

    .btn-save {
        color: #ffffff;
        background: #3d83ba;
        border: 1px solid #3d83ba;
        min-width: 190px;
    }

    .btn-save:hover {
        background: #3378ae;
        border-color: #3378ae;
    }

    .btn-save:disabled {
        opacity: .7;
        cursor: wait;
    }

    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1100px) {
        .fields-4 {
            grid-template-columns: 1fr 1fr;
        }

        .fields-3 {
            grid-template-columns: 1fr 1fr;
        }

        .lower-grid {
            grid-template-columns: 1fr;
        }

        .full {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 700px) {
        .page-title h1 {
            font-size: 26px;
        }

        .page-title p {
            font-size: 14px;
        }

        .section {
            padding: 22px 18px;
        }

        .section-title {
            font-size: 20px;
        }

        .fields-3,
        .fields-4,
        .lower-grid {
            grid-template-columns: 1fr;
        }

        .full {
            grid-column: auto;
        }

        .channel-options {
            grid-template-columns: 1fr;
            height: auto;
        }

        .channel-option label {
            border-right: 0;
            border-bottom: 1px solid #d2dfeb;
        }

        .channel-option:last-child label {
            border-bottom: 0;
        }

        .footer {
            padding: 16px 18px;
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .btn {
            width: 100%;
        }
    }
</style>


<div class="input-page">

    {{-- =========================================================
         JUDUL HALAMAN
    ========================================================== --}}

    <div class="page-title">
        <h1>Input Pengaduan Warga</h1>
        <p>
            Catat pengaduan warga yang datang langsung atau menghubungi kelurahan.
        </p>
    </div>


    {{-- =========================================================
         PESAN SUKSES
    ========================================================== --}}

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif


    {{-- =========================================================
         ERROR VALIDASI
    ========================================================== --}}

    @if ($errors->any())
        <div class="error-box">
            <strong>Data belum dapat disimpan.</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- =========================================================
         FORM
    ========================================================== --}}

    <form
        action="{{ route('petugas.pengaduan.store') }}"
        method="POST"
        enctype="multipart/form-data"
        id="form-pengaduan"
    >

        @csrf


        <div class="main-card">


            {{-- =====================================================
                 DATA PELAPOR
            ====================================================== --}}

            <section class="section">

                <h2 class="section-title">
                    Data pelapor
                </h2>


                <div class="fields-3">


                    {{-- =================================================
                         CARI WARGA
                    ================================================== --}}

                    <div class="field">

                        <label for="cari_warga">
                            Cari NIK atau nama...
                        </label>

                        <div class="search-box">

                            <span class="search-symbol">
                                ⌕
                            </span>

                            <input
                                type="text"
                                id="cari_warga"
                                class="control"
                                placeholder="Ketik NIK atau nama..."
                                autocomplete="off"
                                value="{{ old('nama_pelapor') }}"
                            >

                            <div
                                id="suggestions"
                                class="suggestions"
                            ></div>

                        </div>

                        <div class="search-help">
                            Pilih warga terdaftar untuk mengisi data pelapor.
                        </div>

                        <div
                            id="selected-note"
                            class="selected-note"
                        ></div>

                    </div>


                    {{-- =================================================
                         NAMA PELAPOR
                    ================================================== --}}

                    <div class="field">

                        <label for="nama_pelapor">
                            Nama pelapor
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="nama_pelapor"
                            id="nama_pelapor"
                            class="control"
                            value="{{ old('nama_pelapor') }}"
                            placeholder="Nama lengkap"
                            maxlength="150"
                            required
                        >

                    </div>


                    {{-- =================================================
                         NO HP
                    ================================================== --}}

                    <div class="field">

                        <label for="no_hp_pelapor">
                            No. HP
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="no_hp_pelapor"
                            id="no_hp_pelapor"
                            class="control"
                            value="{{ old('no_hp_pelapor') }}"
                            placeholder="0812-xxx-3345"
                            maxlength="30"
                            required
                        >

                    </div>

                </div>


                {{-- ID WARGA YANG AKAN DISIMPAN KE DATABASE --}}

                <input
                    type="hidden"
                    name="id_pelapor"
                    id="id_pelapor"
                    value="{{ old('id_pelapor') }}"
                >

            </section>



            {{-- =====================================================
                 ISI PENGADUAN
            ====================================================== --}}

            <section class="section">

                <h2 class="section-title">
                    Isi pengaduan
                </h2>


                <div class="fields-4">


                    {{-- =================================================
                         KATEGORI
                    ================================================== --}}

                    <div class="field">

                        <label for="id_kategori">
                            Kategori
                            <span class="required">*</span>
                        </label>

                        <select
                            name="id_kategori"
                            id="id_kategori"
                            class="control"
                            required
                        >

                            <option value="">
                                Pilih kategori
                            </option>

                            @foreach ($kategori as $item)

                                <option
                                    value="{{ $item->id_kategori }}"
                                    {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}
                                >
                                    {{ $item->nama_kategori }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- =================================================
                         RT / RW
                         OTOMATIS DARI DATA WARGA
                    ================================================== --}}

                    <div class="field">

                        <label for="rt_rw">
                            RT / RW
                        </label>

                        <input
                            type="text"
                            id="rt_rw"
                            class="control readonly"
                            placeholder="RT / RW otomatis"
                            value="{{ old('rt_rw') }}"
                            readonly
                        >

                    </div>


                    {{-- =================================================
                         LOKASI
                    ================================================== --}}

                    <div class="field">

                        <label for="lokasi_kejadian">
                            Lokasi kejadian
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="lokasi_kejadian"
                            id="lokasi_kejadian"
                            class="control"
                            value="{{ old('lokasi_kejadian') }}"
                            placeholder="Jl. Mawar No. 12"
                            maxlength="500"
                            required
                        >

                    </div>


                    {{-- =================================================
                         TANGGAL
                    ================================================== --}}

                    <div class="field">

                        <label for="tgl_pengaduan">
                            Tanggal kejadian
                            <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="tgl_pengaduan"
                            id="tgl_pengaduan"
                            class="control"
                            value="{{ old('tgl_pengaduan', date('Y-m-d')) }}"
                            required
                        >

                    </div>


                    {{-- =================================================
                         JUDUL
                    ================================================== --}}

                    <div class="field full">

                        <label for="judul">
                            Judul pengaduan
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="judul"
                            id="judul"
                            class="control"
                            value="{{ old('judul') }}"
                            placeholder="Pohon tumbang menutup jalan"
                            maxlength="150"
                            required
                        >

                    </div>


                    {{-- =================================================
                         DESKRIPSI
                    ================================================== --}}

                    <div class="field full">

                        <label for="uraian">
                            Deskripsi
                            <span class="required">*</span>
                        </label>

                        <textarea
                            name="uraian"
                            id="uraian"
                            class="control"
                            placeholder="Jelaskan masalah secara singkat dan jelas..."
                            required
                        >{{ old('uraian') }}</textarea>

                    </div>

                </div>



                {{-- =====================================================
                     SALURAN + LAMPIRAN
                ====================================================== --}}

                <div class="lower-grid">


                    {{-- =================================================
                         SALURAN
                    ================================================== --}}

                    <div class="field">

                        <label>
                            Saluran pengaduan
                            <span class="required">*</span>
                        </label>


                        <div class="channel-options">


                            {{-- LANGSUNG --}}

                            <div class="channel-option">

                                <input
                                    type="radio"
                                    name="sumber_pengaduan"
                                    id="langsung"
                                    value="langsung"
                                    {{ old('sumber_pengaduan', 'langsung') === 'langsung' ? 'checked' : '' }}
                                >

                                <label for="langsung">

                                    <span class="radio-dot"></span>

                                    Langsung

                                </label>

                            </div>


                            {{-- TELEPON --}}

                            <div class="channel-option">

                                <input
                                    type="radio"
                                    name="sumber_pengaduan"
                                    id="telepon"
                                    value="telepon"
                                    {{ old('sumber_pengaduan') === 'telepon' ? 'checked' : '' }}
                                >

                                <label for="telepon">

                                    <span class="radio-dot"></span>

                                    Telepon

                                </label>

                            </div>


                            {{-- WHATSAPP --}}

                            <div class="channel-option">

                                <input
                                    type="radio"
                                    name="sumber_pengaduan"
                                    id="whatsapp"
                                    value="whatsapp"
                                    {{ old('sumber_pengaduan') === 'whatsapp' ? 'checked' : '' }}
                                >

                                <label for="whatsapp">

                                    <span class="radio-dot"></span>

                                    WhatsApp

                                </label>

                            </div>


                        </div>

                    </div>



                    {{-- =================================================
                         LAMPIRAN
                    ================================================== --}}

                    <div class="field">

                        <label for="lampiran">
                            Lampiran foto
                        </label>

                        <div class="upload-box">

                            <input
                                type="file"
                                name="lampiran"
                                id="lampiran"
                                accept="image/jpeg,image/png,image/webp"
                            >

                        </div>

                        <div class="upload-help">
                            JPG, JPEG, PNG atau WEBP. Maksimal 5 MB.
                        </div>

                    </div>

                </div>

            </section>



            {{-- =====================================================
                 TOMBOL
            ====================================================== --}}

            <div class="footer">

                <a
                    href="{{ route('petugas.pengaduan.index') }}"
                    class="btn btn-cancel"
                >
                    Batal
                </a>


                <button
                    type="submit"
                    class="btn btn-save"
                    id="btn-simpan"
                >
                    Simpan &amp; Buat Tiket
                </button>

            </div>


        </div>

    </form>

</div>



@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {


    /*
    |--------------------------------------------------------------------------
    | DATA WARGA DARI DATABASE
    |--------------------------------------------------------------------------
    */

    const warga = @json($warga ?? []);


    /*
    |--------------------------------------------------------------------------
    | ELEMENT
    |--------------------------------------------------------------------------
    */

    const searchInput =
        document.getElementById('cari_warga');

    const suggestions =
        document.getElementById('suggestions');

    const idPelapor =
        document.getElementById('id_pelapor');

    const namaPelapor =
        document.getElementById('nama_pelapor');

    const noHp =
        document.getElementById('no_hp_pelapor');

    const rtRw =
        document.getElementById('rt_rw');

    const selectedNote =
        document.getElementById('selected-note');

    const form =
        document.getElementById('form-pengaduan');

    const btnSimpan =
        document.getElementById('btn-simpan');



    /*
    |--------------------------------------------------------------------------
    | FORMAT RT / RW
    |--------------------------------------------------------------------------
    */

    function formatRtRw(item) {

        const rt =
            item.no_rt
                ? 'RT ' + item.no_rt
                : '';

        const rw =
            item.no_rw
                ? 'RW ' + item.no_rw
                : '';

        if (!rt && !rw) {
            return '';
        }

        return [rt, rw]
            .filter(Boolean)
            .join(' / ');
    }



    /*
    |--------------------------------------------------------------------------
    | PILIH WARGA
    |--------------------------------------------------------------------------
    */

    function pilihWarga(item) {

        if (!item) {
            return;
        }


        idPelapor.value =
            item.id_pengguna || '';


        namaPelapor.value =
            item.nama_lengkap || '';


        noHp.value =
            item.no_hp || '';


        rtRw.value =
            formatRtRw(item);


        searchInput.value =
            item.nama_lengkap || '';


        suggestions.style.display =
            'none';


        let note =
            'Warga terpilih';


        if (item.nik) {

            note +=
                ' • NIK: ' +
                item.nik;

        }


        selectedNote.textContent =
            note;


        selectedNote.style.display =
            'block';

    }



    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN HASIL PENCARIAN
    |--------------------------------------------------------------------------
    */

    function tampilkanHasil(keyword) {

        const q =
            (keyword || '')
                .trim()
                .toLowerCase();


        const hasil =
            warga
                .filter(function (item) {

                    const nama =
                        String(
                            item.nama_lengkap || ''
                        ).toLowerCase();

                    const nik =
                        String(
                            item.nik || ''
                        ).toLowerCase();

                    const hp =
                        String(
                            item.no_hp || ''
                        ).toLowerCase();


                    return (
                        q === '' ||
                        nama.includes(q) ||
                        nik.includes(q) ||
                        hp.includes(q)
                    );

                })
                .slice(0, 8);


        suggestions.innerHTML =
            '';


        /*
        |--------------------------------------------------------------------------
        | TIDAK ADA DATA
        |--------------------------------------------------------------------------
        */

        if (!hasil.length) {

            suggestions.innerHTML = `
                <div class="suggestion-item">
                    <div class="suggestion-name">
                        Warga tidak ditemukan
                    </div>

                    <div class="suggestion-meta">
                        Pastikan nama atau NIK sesuai data warga.
                    </div>
                </div>
            `;

            suggestions.style.display =
                'block';

            return;
        }



        /*
        |--------------------------------------------------------------------------
        | HASIL
        |--------------------------------------------------------------------------
        */

        hasil.forEach(function (item) {

            const div =
                document.createElement('div');


            div.className =
                'suggestion-item';


            const nama =
                item.nama_lengkap || '-';


            const nik =
                item.nik
                    ? 'NIK: ' + item.nik
                    : '';


            const hp =
                item.no_hp
                    ? ' • HP: ' + item.no_hp
                    : '';


            const rt =
                formatRtRw(item);


            div.innerHTML = `
                <div class="suggestion-name">
                    ${escapeHtml(nama)}
                </div>

                <div class="suggestion-meta">
                    ${escapeHtml(nik)}
                    ${escapeHtml(hp)}
                    ${rt ? ' • ' + escapeHtml(rt) : ''}
                </div>
            `;


            div.addEventListener(
                'click',
                function () {

                    pilihWarga(item);

                }
            );


            suggestions.appendChild(div);

        });


        suggestions.style.display =
            'block';

    }



    /*
    |--------------------------------------------------------------------------
    | ESCAPE HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {

        return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');

    }



    /*
    |--------------------------------------------------------------------------
    | SEARCH FOCUS
    |--------------------------------------------------------------------------
    */

    searchInput.addEventListener(
        'focus',
        function () {

            tampilkanHasil(
                this.value
            );

        }
    );



    /*
    |--------------------------------------------------------------------------
    | SEARCH INPUT
    |--------------------------------------------------------------------------
    */

    searchInput.addEventListener(
        'input',
        function () {

            /*
            | Jika user mengetik ulang,
            | ID warga lama dihapus.
            */

            idPelapor.value =
                '';

            rtRw.value =
                '';

            selectedNote.style.display =
                'none';


            tampilkanHasil(
                this.value
            );

        }
    );



    /*
    |--------------------------------------------------------------------------
    | JIKA NAMA DIUBAH MANUAL
    |--------------------------------------------------------------------------
    */

    namaPelapor.addEventListener(
        'input',
        function () {

            const nama =
                this.value
                    .trim()
                    .toLowerCase();


            /*
            | Cari apakah nama sesuai
            | dengan warga yang tersedia.
            */

            const match =
                warga.find(function (item) {

                    return (
                        String(
                            item.nama_lengkap || ''
                        )
                        .toLowerCase()
                        === nama
                    );

                });


            if (match) {

                pilihWarga(match);

            }

        }
    );



    /*
    |--------------------------------------------------------------------------
    | KLIK DI LUAR SEARCH
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'click',
        function (event) {

            if (
                !event.target.closest(
                    '.search-box'
                )
            ) {

                suggestions.style.display =
                    'none';

            }

        }
    );



    /*
    |--------------------------------------------------------------------------
    | SUBMIT FORM
    |--------------------------------------------------------------------------
    */

    form.addEventListener(
        'submit',
        function (event) {


            /*
            | Warga wajib dipilih karena
            | database pengaduan menggunakan
            | id_pelapor.
            */

            if (!idPelapor.value) {

                event.preventDefault();


                alert(
                    'Silakan cari dan pilih warga terlebih dahulu.'
                );


                searchInput.focus();


                tampilkanHasil(
                    searchInput.value
                );


                return;

            }


            /*
            | Cegah klik dua kali
            */

            btnSimpan.disabled =
                true;


            btnSimpan.textContent =
                'Menyimpan...';

        }
    );



    /*
    |--------------------------------------------------------------------------
    | RESTORE OLD DATA
    |--------------------------------------------------------------------------
    */

    const oldId =
        idPelapor.value;


    if (oldId) {

        const existing =
            warga.find(function (item) {

                return String(
                    item.id_pengguna
                ) === String(oldId);

            });


        if (existing) {

            pilihWarga(
                existing
            );

        }

    }

});

</script>

@endpush

@endsection