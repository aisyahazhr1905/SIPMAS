@extends('petugas.petugas')

@section('title', 'Verifikasi Pengaduan - SIPMAS')

@section('breadcrumb')

    <span>Pengaduan Masuk</span>
    <span>›</span>

    <span>
        {{ $pengaduan->no_tiket ?? '-' }}
    </span>

    <span>›</span>

    <strong>Verifikasi</strong>

@endsection


@push('styles')

<style>

/* =========================================================
   HALAMAN VERIFIKASI
========================================================= */

.verification-page {
    width: 100%;
}

.verification-heading {
    margin-bottom: 16px;
}

.verification-heading h1 {
    margin: 0 0 4px;

    color: #243447;

    font-size: 25px;

    font-weight: 700;
}

.verification-heading p {
    margin: 0;

    color: #71859a;

    font-size: 13px;
}


/* =========================================================
   GRID
========================================================= */

.verification-grid {
    display: grid;

    grid-template-columns:
        minmax(0, 1.7fr)
        minmax(280px, 1fr);

    gap: 14px;

    align-items: start;
}


/* =========================================================
   CARD
========================================================= */

.verification-card {
    background: #ffffff;

    border: 1px solid #dce5ed;

    border-radius: 11px;

    padding: 16px;

    box-shadow: 0 1px 2px rgba(30, 55, 80, .02);
}


/* =========================================================
   HEADER PENGADUAN
========================================================= */

.complaint-header {
    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 15px;

    margin-bottom: 13px;
}

.complaint-title {
    margin: 0 0 4px;

    color: #243447;

    font-size: 17px;

    font-weight: 700;
}

.complaint-meta {
    color: #8193a5;

    font-size: 11px;
}


/* =========================================================
   STATUS
========================================================= */

.status-badge {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 5px 12px;

    border-radius: 20px;

    background: #e5edf5;

    color: #356b9d;

    font-size: 11px;

    font-weight: 700;

    white-space: nowrap;
}


/* =========================================================
   INFORMASI PENGADUAN
========================================================= */

.complaint-info-grid {
    display: grid;

    grid-template-columns: 1fr 1fr;

    column-gap: 28px;

    row-gap: 11px;

    margin-bottom: 13px;
}

.info-item {
    min-width: 0;
}

.info-label {
    margin-bottom: 3px;

    color: #8193a5;

    font-size: 11px;
}

.info-value {
    color: #2e4052;

    font-size: 12px;

    line-height: 1.45;

    font-weight: 500;
}

.info-value strong {
    color: #243447;

    font-weight: 700;
}


/* =========================================================
   DESKRIPSI
========================================================= */

.description-section {
    margin-top: 3px;
}

.description-label {
    margin-bottom: 4px;

    color: #8193a5;

    font-size: 11px;
}

.description-text {
    color: #394b5d;

    font-size: 12px;

    line-height: 1.55;
}


/* =========================================================
   FOTO BUKTI
========================================================= */

.attachment-section {
    margin-top: 13px;
}

.attachment-title {
    margin-bottom: 6px;

    color: #8193a5;

    font-size: 11px;
}

.attachment-grid {
    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 8px;
}

.attachment-box {
    height: 82px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 8px;

    background: #dce8f5;

    color: #7b9bbd;

    font-size: 27px;
}


/* =========================================================
   CHECKLIST
========================================================= */

.checklist-title {
    margin: 0 0 10px;

    color: #26394c;

    font-size: 15px;

    font-weight: 700;
}

.checklist {
    display: flex;

    flex-direction: column;

    gap: 8px;

    margin-bottom: 13px;
}

.check-item {
    display: flex;

    align-items: center;

    gap: 8px;

    color: #3d4e60;

    font-size: 12px;
}

.check-item input {
    width: 19px;

    height: 19px;

    margin: 0;

    accent-color: #299b68;

    cursor: pointer;
}

.check-item label {
    cursor: pointer;
}


/* =========================================================
   CATATAN VERIFIKASI
========================================================= */

.verification-note-label {
    display: block;

    margin-bottom: 5px;

    color: #26394c;

    font-size: 12px;

    font-weight: 700;
}

.verification-note {
    width: 100%;

    min-height: 59px;

    resize: vertical;

    padding: 9px 10px;

    border: 1px solid #cbd7e2;

    border-radius: 7px;

    outline: none;

    background: #ffffff;

    color: #394b5d;

    font-family: Arial, Helvetica, sans-serif;

    font-size: 12px;

    line-height: 1.5;
}

.verification-note:focus {
    border-color: #3989d7;

    box-shadow:
        0 0 0 2px rgba(57, 137, 215, .10);
}


/* =========================================================
   ERROR
========================================================= */

.verification-error {
    margin-top: 5px;

    color: #dc3545;

    font-size: 11px;
}


/* =========================================================
   TOMBOL VERIFIKASI
========================================================= */

.verification-actions {
    display: grid;

    grid-template-columns: 1fr 1.15fr;

    gap: 10px;

    margin-top: 11px;
}

.verification-btn {
    min-height: 34px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    border: none;

    border-radius: 7px;

    padding: 0 12px;

    font-size: 12px;

    font-weight: 700;

    cursor: pointer;

    transition: .2s ease;
}


/* TOLAK */

.btn-tolak {
    background: #d8392e;

    color: #ffffff;
}

.btn-tolak:hover {
    background: #bd2e25;
}


/* VERIFIKASI */

.btn-verifikasi {
    background: #24985f;

    color: #ffffff;
}

.btn-verifikasi:hover {
    background: #1d7f4f;
}


/* =========================================================
   ALERT
========================================================= */

.verification-alert {
    margin-bottom: 14px;

    padding: 10px 13px;

    border-radius: 7px;

    font-size: 12px;
}

.verification-alert.success {
    background: #e9f8ef;

    border: 1px solid #bde8cd;

    color: #237447;
}

.verification-alert.error {
    background: #fff0ef;

    border: 1px solid #f2c4c0;

    color: #a52c25;
}


/* =========================================================
   MODAL TOLAK PENGADUAN
========================================================= */

.reject-modal {
    position: fixed;

    inset: 0;

    z-index: 9999;

    display: none;

    align-items: center;

    justify-content: center;
}

.reject-modal.show {
    display: flex;
}


/* OVERLAY */

.reject-overlay {
    position: absolute;

    inset: 0;

    background: rgba(25, 49, 72, .58);
}


/* DIALOG */

.reject-dialog {
    position: relative;

    z-index: 2;

    width: min(460px, calc(100% - 30px));

    background: #ffffff;

    border-radius: 15px;

    padding: 20px;

    box-shadow:
        0 18px 50px rgba(20, 40, 60, .25);

    animation: rejectModalIn .18s ease;
}


@keyframes rejectModalIn {

    from {
        opacity: 0;

        transform:
            translateY(8px)
            scale(.98);
    }

    to {
        opacity: 1;

        transform:
            translateY(0)
            scale(1);
    }

}


/* HEADER MODAL */

.reject-header {
    margin-bottom: 15px;
}

.reject-header h2 {
    margin: 0 0 5px;

    color: #26384a;

    font-size: 20px;

    font-weight: 700;
}

.reject-header p {
    margin: 0;

    color: #7b8da0;

    font-size: 11px;
}


/* =========================================================
   FIELD MODAL
========================================================= */

.reject-field {
    margin-bottom: 13px;
}

.reject-field label {
    display: block;

    margin-bottom: 6px;

    color: #26384a;

    font-size: 12px;

    font-weight: 700;
}

.reject-field label span {
    color: #d9362b;
}


/* SELECT */

.reject-field select {
    width: 100%;

    height: 34px;

    padding: 0 10px;

    border: 1px solid #ccd7e1;

    border-radius: 7px;

    background: #ffffff;

    color: #44576a;

    font-size: 12px;

    outline: none;
}

.reject-field select:focus {
    border-color: #3d7fb8;
}


/* TEXTAREA */

.reject-field textarea {
    width: 100%;

    height: 60px;

    resize: none;

    padding: 9px 10px;

    border: 1px solid #ccd7e1;

    border-radius: 7px;

    background: #ffffff;

    color: #3d4e60;

    font-family: Arial, Helvetica, sans-serif;

    font-size: 12px;

    outline: none;
}

.reject-field textarea:focus {
    border-color: #3d7fb8;
}

.reject-field textarea::placeholder {
    color: #9ba8b5;
}

.reject-field small {
    display: block;

    margin-top: 4px;

    color: #8a98a6;

    font-size: 10px;
}


/* =========================================================
   WARNING MODAL
========================================================= */

.reject-warning {
    display: flex;

    align-items: flex-start;

    gap: 8px;

    margin-top: 5px;

    padding: 9px 10px;

    border: 1px solid #efd88d;

    border-radius: 7px;

    background: #fff8dc;

    color: #8b6d18;

    font-size: 11px;

    line-height: 1.45;
}

.warning-icon {
    font-size: 14px;
}


/* =========================================================
   BUTTON MODAL
========================================================= */

.reject-actions {
    display: flex;

    justify-content: flex-end;

    gap: 9px;

    margin-top: 13px;
}

.reject-cancel,
.reject-submit {
    height: 34px;

    border: none;

    border-radius: 7px;

    padding: 0 15px;

    font-size: 12px;

    font-weight: 700;

    cursor: pointer;
}


/* BATAL */

.reject-cancel {
    background: #edf2f6;

    color: #386283;
}

.reject-cancel:hover {
    background: #e0e8ef;
}


/* TOLAK */

.reject-submit {
    background: #c9362d;

    color: #ffffff;
}

.reject-submit:hover {
    background: #b52e26;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .verification-grid {
        grid-template-columns: 1fr;
    }

}


@media (max-width: 600px) {

    .complaint-info-grid {
        grid-template-columns: 1fr;
    }

    .attachment-grid {
        grid-template-columns: 1fr;
    }

    .attachment-box {
        height: 120px;
    }

    .verification-actions {
        grid-template-columns: 1fr;
    }

    .complaint-header {
        flex-direction: column;
    }

    .reject-dialog {
        padding: 17px;
    }

    .reject-actions {
        flex-direction: column-reverse;
    }

    .reject-cancel,
    .reject-submit {
        width: 100%;
    }

}

</style>

@endpush


@section('content')

<div class="verification-page">


    {{-- =====================================================
         JUDUL HALAMAN
    ====================================================== --}}

    <div class="verification-heading">

        <h1>
            Verifikasi Pengaduan
        </h1>

        <p>
            Periksa kelengkapan data sebelum diteruskan.
        </p>

    </div>


    {{-- =====================================================
         PESAN
    ====================================================== --}}

    @if(session('success'))

        <div class="verification-alert success">

            {{ session('success') }}

        </div>

    @endif


    @if(session('error'))

        <div class="verification-alert error">

            {{ session('error') }}

        </div>

    @endif


    {{-- =====================================================
         GRID UTAMA
    ====================================================== --}}

    <div class="verification-grid">


        {{-- =================================================
             CARD DATA PENGADUAN
        ================================================== --}}

        <div class="verification-card">


            {{-- HEADER --}}

            <div class="complaint-header">

                <div>

                    <h2 class="complaint-title">

                        {{ $pengaduan->judul ?? 'Judul Pengaduan' }}

                    </h2>


                    <div class="complaint-meta">

                        {{ $pengaduan->no_tiket ?? '-' }}

                        ·

                        Dikirim

                        @if(!empty($pengaduan->tgl_pengaduan))

                            {{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->translatedFormat('d M Y, H:i') }}

                            WIB

                        @else

                            -

                        @endif

                    </div>

                </div>


                <span class="status-badge">

                    {{ ucfirst($pengaduan->status ?? 'Diterima') }}

                </span>

            </div>


            {{-- =================================================
                 DATA PENGADUAN
            ================================================== --}}

            <div class="complaint-info-grid">


                {{-- PELAPOR --}}

                <div class="info-item">

                    <div class="info-label">
                        Pelapor
                    </div>

                    <div class="info-value">

                        <strong>
                            {{ $pengaduan->nama_pelapor ?? '-' }}
                        </strong>

                        @if(!empty($pengaduan->no_hp))

                            · {{ $pengaduan->no_hp }}

                        @endif

                    </div>

                </div>


                {{-- KATEGORI --}}

                <div class="info-item">

                    <div class="info-label">
                        Kategori
                    </div>

                    <div class="info-value">

                        <strong>
                            {{ $pengaduan->nama_kategori ?? '-' }}
                        </strong>

                    </div>

                </div>


                {{-- LOKASI --}}

                <div class="info-item">

                    <div class="info-label">
                        Lokasi
                    </div>

                    <div class="info-value">

                        <strong>
                            {{ $pengaduan->lokasi_kejadian ?? '-' }}
                        </strong>

                    </div>

                </div>


                {{-- LAMPIRAN --}}

                <div class="info-item">

                    <div class="info-label">
                        Lampiran
                    </div>

                    <div class="info-value">

                        <strong>
                            3 foto
                        </strong>

                    </div>

                </div>


            </div>


            {{-- =================================================
                 DESKRIPSI
            ================================================== --}}

            <div class="description-section">

                <div class="description-label">
                    Deskripsi
                </div>

                <div class="description-text">

                    {{ $pengaduan->uraian ?? '-' }}

                </div>

            </div>


            {{-- =================================================
                 FOTO BUKTI
            ================================================== --}}

            <div class="attachment-section">

                <div class="attachment-title">
                    Foto bukti
                </div>


                <div class="attachment-grid">


                    <div class="attachment-box">
                        ▧
                    </div>


                    <div class="attachment-box">
                        ▧
                    </div>


                    <div class="attachment-box">
                        ▧
                    </div>


                </div>

            </div>


        </div>


        {{-- =================================================
             CARD CHECKLIST
        ================================================== --}}

        <div class="verification-card">


            <h2 class="checklist-title">
                Checklist verifikasi
            </h2>


            <form
                id="verificationForm"
                method="POST"
                action="{{ route('petugas.pengaduan.verifikasi', $pengaduan->id_pengaduan) }}"
            >

                @csrf


                {{-- HASIL VERIFIKASI --}}

                <input
                    type="hidden"
                    name="hasil_verifikasi"
                    id="hasilVerifikasi"
                    value="valid"
                >


                {{-- =================================================
                     CHECKLIST
                ================================================== --}}

                <div class="checklist">


                    <div class="check-item">

                        <input
                            type="checkbox"
                            id="checkPelapor"
                            checked
                        >

                        <label for="checkPelapor">
                            Data pelapor lengkap
                        </label>

                    </div>


                    <div class="check-item">

                        <input
                            type="checkbox"
                            id="checkLokasi"
                            checked
                        >

                        <label for="checkLokasi">
                            Lokasi jelas dan dapat ditemukan
                        </label>

                    </div>


                    <div class="check-item">

                        <input
                            type="checkbox"
                            id="checkFoto"
                            checked
                        >

                        <label for="checkFoto">
                            Ada bukti foto pendukung
                        </label>

                    </div>


                    <div class="check-item">

                        <input
                            type="checkbox"
                            id="checkDuplikat"
                            checked
                        >

                        <label for="checkDuplikat">
                            Bukan pengaduan ganda
                        </label>

                    </div>


                </div>


                {{-- =================================================
                     CATATAN VERIFIKASI
                ================================================== --}}

                <label
                    for="catatanVerifikasi"
                    class="verification-note-label"
                >
                    Catatan verifikasi
                </label>


                <textarea
                    id="catatanVerifikasi"
                    name="catatan_verifikasi"
                    class="verification-note"
                    placeholder="Tuliskan catatan hasil verifikasi..."
                >{{ old('catatan_verifikasi') }}</textarea>


                @error('catatan_verifikasi')

                    <div class="verification-error">

                        {{ $message }}

                    </div>

                @enderror


                {{-- =================================================
                     INPUT TERSEMBUNYI UNTUK TOLAK
                ================================================== --}}

                <input
                    type="hidden"
                    name="alasan"
                    id="finalRejectReason"
                >


                {{-- =================================================
                     TOMBOL
                ================================================== --}}

                <div class="verification-actions">


                    {{-- TOLAK --}}

                    <button
                        type="button"
                        class="verification-btn btn-tolak"
                        onclick="tolakPengaduan()"
                    >

                        ✕
                        Tolak

                    </button>


                    {{-- VERIFIKASI --}}

                    <button
                        type="submit"
                        class="verification-btn btn-verifikasi"
                        onclick="return setVerifikasi()"
                    >

                        ◉
                        Verifikasi

                    </button>


                </div>


            </form>


        </div>


    </div>

</div>


{{-- =========================================================
     MODAL TOLAK PENGADUAN
========================================================= --}}

<div
    id="rejectModal"
    class="reject-modal"
    aria-hidden="true"
>


    {{-- OVERLAY --}}

    <div
        class="reject-overlay"
        onclick="tutupModalTolak()"
    ></div>


    {{-- DIALOG --}}

    <div class="reject-dialog">


        {{-- HEADER --}}

        <div class="reject-header">

            <h2>
                Tolak pengaduan?
            </h2>


            <p>

                {{ $pengaduan->no_tiket ?? '-' }}

                ·

                {{ $pengaduan->judul ?? 'Pengaduan' }}

            </p>

        </div>


        {{-- FORM TOLAK --}}

        <form
            id="rejectForm"
            method="POST"
            action="{{ route('petugas.pengaduan.tolak', $pengaduan->id_pengaduan) }}"
        >

            @csrf


            {{-- =================================================
                 ALASAN PENOLAKAN
            ================================================== --}}

            <div class="reject-field">


                <label for="rejectReason">

                    Alasan penolakan

                    <span>
                        *
                    </span>

                </label>


                <select
                    id="rejectReason"
                    name="alasan_penolakan"
                    onchange="isiAlasanTolak()"
                >

                    <option value="">
                        Pilih alasan penolakan
                    </option>


                    <option value="Bukan kewenangan kelurahan">
                        Bukan kewenangan kelurahan
                    </option>


                    <option value="Data pengaduan tidak lengkap">
                        Data pengaduan tidak lengkap
                    </option>


                    <option value="Pengaduan tidak valid">
                        Pengaduan tidak valid
                    </option>


                    <option value="Pengaduan ganda">
                        Pengaduan ganda
                    </option>


                    <option value="Lokasi tidak sesuai wilayah">
                        Lokasi tidak sesuai wilayah
                    </option>


                    <option value="Lainnya">
                        Lainnya
                    </option>

                </select>

            </div>


            {{-- =================================================
                 PENJELASAN
            ================================================== --}}

            <div class="reject-field">


                <label for="rejectExplanation">

                    Penjelasan untuk pelapor

                    <span>
                        *
                    </span>

                </label>


                <textarea
                    id="rejectExplanation"
                    placeholder="Mohon sampaikan alasan yang jelas..."
                ></textarea>


                <small>

                    Alasan ini akan dikirim ke warga
                    lewat notifikasi dan email.

                </small>

            </div>


            {{-- =================================================
                 FIELD YANG DIKIRIM KE CONTROLLER
            ================================================== --}}

            <input
                type="hidden"
                name="alasan"
                id="finalRejectReason"
            >


            {{-- =================================================
                 PERINGATAN
            ================================================== --}}

            <div class="reject-warning">


                <span class="warning-icon">
                    ⓘ
                </span>


                <span>

                    Pengaduan berstatus

                    <strong>
                        Ditolak
                    </strong>

                    tidak dapat diproses kembali.

                </span>


            </div>


            {{-- =================================================
                 TOMBOL MODAL
            ================================================== --}}

            <div class="reject-actions">


                {{-- BATAL --}}

                <button
                    type="button"
                    class="reject-cancel"
                    onclick="tutupModalTolak()"
                >

                    Batal

                </button>


                {{-- TOLAK PENGADUAN --}}

                <button
                    type="submit"
                    class="reject-submit"
                    onclick="return validasiTolak()"
                >

                    ✕

                    Tolak Pengaduan

                </button>


            </div>


        </form>


    </div>

</div>


{{-- =========================================================
     JAVASCRIPT
========================================================= --}}

<script>


/* =========================================================
   VERIFIKASI PENGADUAN
========================================================= */

function setVerifikasi() {


    const checklist = [

        document.getElementById('checkPelapor'),

        document.getElementById('checkLokasi'),

        document.getElementById('checkFoto'),

        document.getElementById('checkDuplikat')

    ];


    const semuaTercentang =
        checklist.every(function(item) {

            return item.checked;

        });


    if (!semuaTercentang) {

        alert(
            'Pastikan semua checklist verifikasi sudah dicentang.'
        );

        return false;

    }


    document
        .getElementById('hasilVerifikasi')
        .value = 'valid';


    return true;

}


/* =========================================================
   BUKA MODAL TOLAK
========================================================= */

function tolakPengaduan() {


    const modal =
        document.getElementById('rejectModal');


    modal.classList.add('show');


    modal.setAttribute(
        'aria-hidden',
        'false'
    );


    document
        .getElementById('rejectReason')
        .focus();

}


/* =========================================================
   TUTUP MODAL
========================================================= */

function tutupModalTolak() {


    const modal =
        document.getElementById('rejectModal');


    modal.classList.remove('show');


    modal.setAttribute(
        'aria-hidden',
        'true'
    );

}


/* =========================================================
   PERUBAHAN PILIHAN ALASAN
========================================================= */

function isiAlasanTolak() {


    const select =
        document.getElementById('rejectReason');


    const textarea =
        document.getElementById('rejectExplanation');


    if (select.value !== '') {

        textarea.placeholder =
            'Mohon jelaskan alasan penolakan...';

    }

}


/* =========================================================
   VALIDASI TOLAK
========================================================= */

function validasiTolak() {


    const alasan =
        document
            .getElementById('rejectReason')
            .value
            .trim();


    const penjelasan =
        document
            .getElementById('rejectExplanation')
            .value
            .trim();


    /* CEK ALASAN */

    if (alasan === '') {


        alert(
            'Silakan pilih alasan penolakan.'
        );


        document
            .getElementById('rejectReason')
            .focus();


        return false;

    }


    /* CEK PENJELASAN */

    if (penjelasan === '') {


        alert(
            'Penjelasan untuk pelapor wajib diisi.'
        );


        document
            .getElementById('rejectExplanation')
            .focus();


        return false;

    }


    /*
     * Controller menggunakan field "alasan".
     *
     * Karena desain memiliki:
     * 1. alasan penolakan
     * 2. penjelasan untuk pelapor
     *
     * keduanya digabung menjadi satu nilai
     * yang dikirim ke controller.
     */

    document
        .getElementById('finalRejectReason')
        .value =
            alasan +
            ': ' +
            penjelasan;


    return true;

}


/* =========================================================
   TOMBOL ESC UNTUK MENUTUP MODAL
========================================================= */

document.addEventListener(
    'keydown',
    function(event) {


        if (event.key === 'Escape') {

            tutupModalTolak();

        }


    }
);


</script>


@endsection