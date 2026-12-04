@extends('petugas.petugas')

@section('title', 'Prioritas & Teruskan - SIPMAS')


@section('breadcrumb')

    <span>Pengaduan Masuk</span>

    <span>›</span>

    <span>
        {{ $pengaduan->no_tiket ?? '-' }}
    </span>

    <span>›</span>

    <strong>
        Prioritas & Teruskan
    </strong>

@endsection


@push('styles')

<style>

/* =========================================================
   HALAMAN
========================================================= */

.forward-page {
    width: 100%;
}

.forward-heading {
    margin-bottom: 15px;
}

.forward-heading h1 {
    margin: 0 0 4px;

    color: #243447;

    font-size: 25px;

    font-weight: 700;
}

.forward-heading p {
    margin: 0;

    color: #71859a;

    font-size: 13px;
}


/* =========================================================
   GRID
========================================================= */

.forward-grid {
    display: grid;

    grid-template-columns:
        minmax(0, 1.65fr)
        minmax(280px, .95fr);

    gap: 14px;

    align-items: start;
}


/* =========================================================
   CARD
========================================================= */

.forward-card {
    background: #ffffff;

    border: 1px solid #dce5ed;

    border-radius: 11px;

    padding: 14px;

    box-shadow: 0 1px 2px rgba(30, 55, 80, .02);
}


/* =========================================================
   INFORMASI PENGADUAN
========================================================= */

.forward-title {
    margin: 0 0 4px;

    color: #26384a;

    font-size: 17px;

    font-weight: 700;
}

.forward-meta {
    margin-bottom: 14px;

    color: #7b8da0;

    font-size: 11px;
}


/* =========================================================
   PRIORITAS
========================================================= */

.form-label {
    display: block;

    margin-bottom: 6px;

    color: #26384a;

    font-size: 12px;

    font-weight: 700;
}

.required {
    color: #d9362b;
}


/* RADIO PRIORITAS */

.priority-group {
    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 9px;

    margin-bottom: 13px;
}

.priority-option {
    position: relative;

    cursor: pointer;
}

.priority-option input {
    position: absolute;

    opacity: 0;

    pointer-events: none;
}

.priority-box {
    min-height: 52px;

    display: flex;

    align-items: center;

    gap: 7px;

    padding: 8px 10px;

    border: 1px solid #cbd8e4;

    border-radius: 8px;

    background: #ffffff;

    transition: .2s ease;
}

.priority-option input:checked + .priority-box {
    border-color: #3975a9;

    background: #edf5fc;

    box-shadow:
        0 0 0 1px #3975a9;
}

.priority-radio {
    width: 13px;

    height: 13px;

    border: 2px solid #aebdcb;

    border-radius: 50%;

    flex-shrink: 0;
}

.priority-option input:checked
+ .priority-box
.priority-radio {
    border: 4px solid #356b9d;
}

.priority-text {
    display: flex;

    flex-direction: column;

    gap: 2px;
}

.priority-name {
    color: #2f4052;

    font-size: 12px;

    font-weight: 700;
}

.priority-time {
    color: #8494a4;

    font-size: 10px;
}


/* =========================================================
   FORM GRID
========================================================= */

.forward-form-grid {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 11px 13px;
}


/* =========================================================
   FIELD
========================================================= */

.form-group {
    min-width: 0;
}

.form-control {
    width: 100%;

    height: 35px;

    padding: 0 10px;

    border: 1px solid #cbd8e4;

    border-radius: 7px;

    outline: none;

    background: #ffffff;

    color: #3c4e60;

    font-family: Arial, Helvetica, sans-serif;

    font-size: 12px;
}

.form-control:focus {
    border-color: #397bb7;

    box-shadow:
        0 0 0 2px rgba(57, 123, 183, .08);
}

textarea.form-control {
    height: 59px;

    padding-top: 9px;

    padding-bottom: 9px;

    resize: vertical;

    line-height: 1.5;
}


/* SELECT */

select.form-control {
    cursor: pointer;

    appearance: auto;
}


/* DATE */

input[type="date"].form-control {
    cursor: pointer;
}


/* =========================================================
   NOTIFIKASI
========================================================= */

.notification-select {
    display: flex;

    align-items: center;

    gap: 7px;
}

.notification-info {
    color: #8192a2;

    font-size: 10px;
}


/* =========================================================
   CATATAN
========================================================= */

.note-group {
    grid-column: 1 / -1;
}


/* =========================================================
   ERROR
========================================================= */

.form-error {
    margin-top: 4px;

    color: #d9362b;

    font-size: 10px;
}


/* =========================================================
   BUTTON
========================================================= */

.forward-actions {
    display: flex;

    justify-content: flex-end;

    gap: 9px;

    margin-top: 11px;
}

.btn {
    height: 34px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    padding: 0 15px;

    border: none;

    border-radius: 7px;

    font-size: 12px;

    font-weight: 700;

    text-decoration: none;

    cursor: pointer;

    transition: .2s ease;
}

.btn-cancel {
    background: #e9f0f6;

    color: #37658a;
}

.btn-cancel:hover {
    background: #dce7ef;
}

.btn-forward {
    background: #326997;

    color: #ffffff;
}

.btn-forward:hover {
    background: #285a84;
}


/* =========================================================
   RINGKASAN PENERUSAN
========================================================= */

.summary-title {
    margin: 0 0 12px;

    color: #26384a;

    font-size: 15px;

    font-weight: 700;
}

.timeline {
    position: relative;

    padding-left: 18px;
}

.timeline::before {
    content: "";

    position: absolute;

    left: 4px;

    top: 8px;

    bottom: 39px;

    width: 2px;

    background: #d9e3ed;
}

.timeline-item {
    position: relative;

    margin-bottom: 16px;
}

.timeline-item:last-child {
    margin-bottom: 0;
}

.timeline-dot {
    position: absolute;

    left: -18px;

    top: 3px;

    width: 11px;

    height: 11px;

    border-radius: 50%;

    background: #c6d4e1;

    border: 2px solid #ffffff;

    box-shadow: 0 0 0 1px #c6d4e1;
}

.timeline-item.active .timeline-dot {
    background: #3989d7;

    box-shadow:
        0 0 0 1px #3989d7;
}

.timeline-title {
    margin-bottom: 2px;

    color: #34475a;

    font-size: 12px;

    font-weight: 700;
}

.timeline-date {
    color: #8393a3;

    font-size: 10px;

    line-height: 1.4;
}


/* =========================================================
   INFO BOX
========================================================= */

.forward-info {
    display: flex;

    align-items: flex-start;

    gap: 8px;

    margin-top: 16px;

    padding: 10px;

    border: 1px solid #b9d7f5;

    border-radius: 7px;

    background: #eaf4ff;

    color: #3971a6;

    font-size: 11px;

    line-height: 1.45;
}

.forward-info-icon {
    font-size: 14px;

    line-height: 1;
}


/* =========================================================
   ALERT
========================================================= */

.forward-alert {
    margin-bottom: 13px;

    padding: 9px 12px;

    border-radius: 7px;

    font-size: 11px;
}

.forward-alert.success {
    background: #e9f8ef;

    border: 1px solid #bde8cd;

    color: #237447;
}

.forward-alert.error {
    background: #fff0ef;

    border: 1px solid #f2c4c0;

    color: #a52c25;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .forward-grid {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 650px) {

    .priority-group {
        grid-template-columns: 1fr;
    }

    .forward-form-grid {
        grid-template-columns: 1fr;
    }

    .note-group {
        grid-column: auto;
    }

    .forward-actions {
        flex-direction: column-reverse;
    }

    .btn {
        width: 100%;
    }

}

</style>

@endpush


@section('content')

<div class="forward-page">


    {{-- =====================================================
         JUDUL
    ====================================================== --}}

    <div class="forward-heading">

        <h1>
            Prioritas & Teruskan
        </h1>

        <p>
            Tentukan prioritas dan seksi yang menangani.
        </p>

    </div>


    {{-- =====================================================
         PESAN
    ====================================================== --}}

    @if(session('success'))

        <div class="forward-alert success">
            {{ session('success') }}
        </div>

    @endif


    @if(session('error'))

        <div class="forward-alert error">
            {{ session('error') }}
        </div>

    @endif


    {{-- =====================================================
         GRID
    ====================================================== --}}

    <div class="forward-grid">


        {{-- =================================================
             FORM UTAMA
        ================================================== --}}

        <div class="forward-card">


            {{-- HEADER PENGADUAN --}}

            <h2 class="forward-title">

                {{ $pengaduan->judul ?? 'Pengaduan' }}

            </h2>


            <div class="forward-meta">

                {{ $pengaduan->no_tiket ?? '-' }}

                ·

                {{ $pengaduan->nama_pelapor ?? 'Pelapor' }}

                @if(!empty($pengaduan->alamat))

                    · {{ $pengaduan->alamat }}

                @endif

            </div>


            {{-- =================================================
                 FORM
            ================================================== --}}

            <form
                method="POST"
                action="{{ route('petugas.pengaduan.teruskan', $pengaduan->id_pengaduan) }}"
            >

                @csrf


                {{-- =================================================
                     PRIORITAS
                ================================================== --}}

                <label class="form-label">

                    Tingkat prioritas

                    <span class="required">
                        *
                    </span>

                </label>


                <div class="priority-group">


                    {{-- TINGGI --}}

                    <label class="priority-option">

                        <input
                            type="radio"
                            name="prioritas"
                            value="tinggi"
                            {{ old('prioritas', $pengaduan->prioritas ?? 'sedang') === 'tinggi' ? 'checked' : '' }}
                        >

                        <div class="priority-box">

                            <span class="priority-radio"></span>

                            <span class="priority-text">

                                <span class="priority-name">
                                    Tinggi
                                </span>

                                <span class="priority-time">
                                    Batas 3 hari
                                </span>

                            </span>

                        </div>

                    </label>


                    {{-- SEDANG --}}

                    <label class="priority-option">

                        <input
                            type="radio"
                            name="prioritas"
                            value="sedang"
                            {{ old('prioritas', $pengaduan->prioritas ?? 'sedang') === 'sedang' ? 'checked' : '' }}
                        >

                        <div class="priority-box">

                            <span class="priority-radio"></span>

                            <span class="priority-text">

                                <span class="priority-name">
                                    Sedang
                                </span>

                                <span class="priority-time">
                                    Batas 7 hari
                                </span>

                            </span>

                        </div>

                    </label>


                    {{-- RENDAH --}}

                    <label class="priority-option">

                        <input
                            type="radio"
                            name="prioritas"
                            value="rendah"
                            {{ old('prioritas', $pengaduan->prioritas ?? '') === 'rendah' ? 'checked' : '' }}
                        >

                        <div class="priority-box">

                            <span class="priority-radio"></span>

                            <span class="priority-text">

                                <span class="priority-name">
                                    Rendah
                                </span>

                                <span class="priority-time">
                                    Batas 14 hari
                                </span>

                            </span>

                        </div>

                    </label>


                </div>


                @error('prioritas')

                    <div class="form-error">
                        {{ $message }}
                    </div>

                @enderror


                {{-- =================================================
                     FORM GRID
                ================================================== --}}

                <div class="forward-form-grid">


                    {{-- =================================================
                         SEKSI
                    ================================================== --}}

                    <div class="form-group">

                        <label
                            for="id_seksi"
                            class="form-label"
                        >

                            Teruskan ke seksi

                            <span class="required">
                                *
                            </span>

                        </label>


                        <select
                            name="id_seksi"
                            id="id_seksi"
                            class="form-control"
                            required
                        >

                            <option value="">
                                Pilih seksi
                            </option>


                            @foreach($seksi ?? [] as $item)

                                <option
                                    value="{{ $item->id_seksi }}"
                                    {{ old('id_seksi') == $item->id_seksi ? 'selected' : '' }}
                                >

                                    {{ $item->nama_seksi }}

                                </option>

                            @endforeach


                        </select>


                        @error('id_seksi')

                            <div class="form-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                         PENANGGUNG JAWAB
                         MENGGUNAKAN DATA RT/RW YANG SUDAH DISEDIAKAN
                    ================================================== --}}

                    <div class="form-group">

                        <label
                            for="id_rt_rw"
                            class="form-label"
                        >

                            Penanggung jawab

                            <span class="required">
                                *
                            </span>

                        </label>


                        <select
                            name="id_rt_rw"
                            id="id_rt_rw"
                            class="form-control"
                            required
                        >

                            <option value="">
                                Pilih penanggung jawab
                            </option>


                            @foreach($rtRw ?? [] as $item)

                                <option
                                    value="{{ $item->id_rt_rw }}"
                                    {{ old('id_rt_rw') == $item->id_rt_rw ? 'selected' : '' }}
                                >

                                    RT {{ $item->no_rt }}

                                    /

                                    RW {{ $item->no_rw }}

                                </option>

                            @endforeach


                        </select>


                        @error('id_rt_rw')

                            <div class="form-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- =================================================
                         BATAS WAKTU
                    ================================================== --}}

                    <div class="form-group">

                        <label
                            for="batas_waktu"
                            class="form-label"
                        >

                            Batas waktu penanganan

                        </label>


                        <input
                            type="date"
                            name="batas_waktu"
                            id="batas_waktu"
                            class="form-control"
                            value="{{ old('batas_waktu', $pengaduan->batas_waktu ?? '') }}"
                        >

                    </div>


                    {{-- =================================================
                         NOTIFIKASI
                    ================================================== --}}

                    <div class="form-group">

                        <label
                            for="notifikasi"
                            class="form-label"
                        >

                            Notifikasi ke warga

                        </label>


                        <select
                            id="notifikasi"
                            class="form-control"
                        >

                            <option value="otomatis">
                                Kirim otomatis
                            </option>

                            <option value="manual">
                                Kirim setelah disimpan
                            </option>

                        </select>


                        <div class="notification-info">

                            Warga akan menerima pemberitahuan
                            saat pengaduan diteruskan.

                        </div>

                    </div>


                    {{-- =================================================
                         CATATAN
                    ================================================== --}}

                    <div class="form-group note-group">

                        <label
                            for="catatan"
                            class="form-label"
                        >

                            Catatan untuk seksi

                        </label>


                        <textarea
                            name="catatan"
                            id="catatan"
                            class="form-control"
                            placeholder="Tuliskan catatan atau arahan untuk seksi..."
                        >{{ old('catatan') }}</textarea>


                        @error('catatan')

                            <div class="form-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                </div>


                {{-- =================================================
                     BUTTON
                ================================================== --}}

                <div class="forward-actions">


                    <a
                        href="{{ route('petugas.pengaduan.show', $pengaduan->id_pengaduan) }}"
                        class="btn btn-cancel"
                    >

                        Batal

                    </a>


                    <button
                        type="submit"
                        class="btn btn-forward"
                    >

                        ➤

                        Simpan & Teruskan

                    </button>


                </div>


            </form>


        </div>


        {{-- =================================================
             RINGKASAN PENERUSAN
        ================================================== --}}

        <div class="forward-card">


            <h2 class="summary-title">
                Ringkasan penerusan
            </h2>


            <div class="timeline">


                {{-- =================================================
                     PENGADUAN DITERIMA
                ================================================== --}}

                <div class="timeline-item active">

                    <span class="timeline-dot"></span>


                    <div class="timeline-title">

                        Pengaduan diterima

                    </div>


                    <div class="timeline-date">

                        @if(!empty($pengaduan->tgl_pengaduan))

                            {{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->translatedFormat('d M Y, H:i') }}

                        @else

                            Data waktu belum tersedia

                        @endif

                    </div>

                </div>


                {{-- =================================================
                     DIVERIFIKASI
                ================================================== --}}

                <div class="timeline-item active">

                    <span class="timeline-dot"></span>


                    <div class="timeline-title">

                        Diverifikasi petugas

                    </div>


                    <div class="timeline-date">

                        {{ auth()->user()->nama_lengkap ?? 'Petugas' }}

                    </div>

                </div>


                {{-- =================================================
                     DITERUSKAN
                ================================================== --}}

                <div class="timeline-item">

                    <span class="timeline-dot"></span>


                    <div class="timeline-title">

                        Diteruskan ke seksi

                    </div>


                    <div class="timeline-date">

                        Menunggu Anda

                    </div>

                </div>


                {{-- =================================================
                     DIPROSES
                ================================================== --}}

                <div class="timeline-item">

                    <span class="timeline-dot"></span>


                    <div class="timeline-title">

                        Diproses

                    </div>


                    <div class="timeline-date">

                        Belum dimulai

                    </div>

                </div>


            </div>


            {{-- =================================================
                 INFO
            ================================================== --}}

            <div class="forward-info">

                <span class="forward-info-icon">
                    ⓘ
                </span>


                <span>

                    Email pengingat dikirim otomatis
                    bila melewati batas waktu.

                </span>

            </div>


        </div>


    </div>

</div>

@endsection