@extends('petugas.petugas')

@section('title', 'Perbarui Pengaduan - SIPMAS')


@section('breadcrumb')

    <span>Pengaduan Masuk</span>

    <span>›</span>

    <span>
        {{ $pengaduan->no_tiket ?? '-' }}
    </span>

    <span>›</span>

    <strong>
        Perbarui Pengaduan
    </strong>

@endsection


@push('styles')

<style>

/* =========================================================
   HALAMAN
========================================================= */

.update-page {
    width: 100%;
}

.update-heading {
    margin-bottom: 15px;
}

.update-heading h1 {
    margin: 0 0 4px;

    color: #243447;

    font-size: 25px;

    font-weight: 700;
}

.update-heading p {
    margin: 0;

    color: #71859a;

    font-size: 13px;
}


/* =========================================================
   GRID
========================================================= */

.update-grid {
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

.update-card {
    background: #ffffff;

    border: 1px solid #dce5ed;

    border-radius: 11px;

    padding: 14px;

    box-shadow: 0 1px 2px rgba(30, 55, 80, .02);
}


/* =========================================================
   INFORMASI PENGADUAN
========================================================= */

.update-title {
    margin: 0 0 4px;

    color: #26384a;

    font-size: 17px;

    font-weight: 700;
}

.update-meta {
    margin-bottom: 16px;

    color: #7b8da0;

    font-size: 11px;
}


/* =========================================================
   FORM
========================================================= */

.form-label {
    display: block;

    margin-bottom: 7px;

    color: #26384a;

    font-size: 12px;

    font-weight: 700;
}

.required {
    color: #d9362b;
}


/* =========================================================
   STATUS
========================================================= */

.status-group {
    display: grid;

    grid-template-columns:
        1fr
        1fr;

    gap: 10px;

    margin-bottom: 15px;
}

.status-option {
    position: relative;

    cursor: pointer;
}

.status-option input {
    position: absolute;

    opacity: 0;

    pointer-events: none;
}

.status-box {
    min-height: 64px;

    display: flex;

    align-items: center;

    gap: 9px;

    padding: 10px 12px;

    border: 1px solid #cbd8e4;

    border-radius: 8px;

    background: #ffffff;

    transition: .2s ease;
}

.status-option input:checked + .status-box {
    border-color: #3975a9;

    background: #edf5fc;

    box-shadow:
        0 0 0 1px #3975a9;
}

.status-radio {
    width: 14px;

    height: 14px;

    border: 2px solid #aebdcb;

    border-radius: 50%;

    flex-shrink: 0;
}

.status-option input:checked
+ .status-box
.status-radio {
    border: 4px solid #356b9d;
}

.status-text {
    display: flex;

    flex-direction: column;

    gap: 3px;
}

.status-name {
    color: #2f4052;

    font-size: 12px;

    font-weight: 700;
}

.status-description {
    color: #8494a4;

    font-size: 10px;

    line-height: 1.4;
}


/* =========================================================
   TEXTAREA
========================================================= */

.form-control {
    width: 100%;

    min-height: 110px;

    padding: 10px;

    border: 1px solid #cbd8e4;

    border-radius: 7px;

    outline: none;

    background: #ffffff;

    color: #3c4e60;

    font-family: Arial, Helvetica, sans-serif;

    font-size: 12px;

    line-height: 1.5;

    resize: vertical;
}

.form-control:focus {
    border-color: #397bb7;

    box-shadow:
        0 0 0 2px rgba(57, 123, 183, .08);
}

.form-control::placeholder {
    color: #a0adba;
}


/* =========================================================
   ERROR
========================================================= */

.form-error {
    margin-top: 5px;

    color: #d9362b;

    font-size: 10px;
}


/* =========================================================
   BUTTON
========================================================= */

.update-actions {
    display: flex;

    justify-content: flex-end;

    gap: 9px;

    margin-top: 14px;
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

.btn-save {
    background: #398a67;

    color: #ffffff;
}

.btn-save:hover {
    background: #317756;
}


/* =========================================================
   SUMMARY
========================================================= */

.summary-title {
    margin: 0 0 12px;

    color: #26384a;

    font-size: 15px;

    font-weight: 700;
}


/* =========================================================
   DETAIL PENGADUAN
========================================================= */

.detail-item {
    margin-bottom: 13px;
}

.detail-item:last-child {
    margin-bottom: 0;
}

.detail-label {
    margin-bottom: 3px;

    color: #8a9aaa;

    font-size: 10px;
}

.detail-value {
    color: #34475a;

    font-size: 12px;

    font-weight: 600;

    line-height: 1.5;
}


/* =========================================================
   STATUS BADGE
========================================================= */

.current-status {
    display: inline-flex;

    align-items: center;

    padding: 4px 9px;

    border-radius: 12px;

    background: #f0e8ff;

    color: #7651a8;

    font-size: 10px;

    font-weight: 700;
}


/* =========================================================
   INFO
========================================================= */

.update-info {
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

.update-info-icon {
    font-size: 14px;

    line-height: 1;
}


/* =========================================================
   ALERT
========================================================= */

.update-alert {
    margin-bottom: 13px;

    padding: 9px 12px;

    border-radius: 7px;

    font-size: 11px;
}

.update-alert.success {
    background: #e9f8ef;

    border: 1px solid #bde8cd;

    color: #237447;
}

.update-alert.error {
    background: #fff0ef;

    border: 1px solid #f2c4c0;

    color: #a52c25;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .update-grid {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 650px) {

    .status-group {
        grid-template-columns: 1fr;
    }

    .update-actions {
        flex-direction: column-reverse;
    }

    .btn {
        width: 100%;
    }

}

</style>

@endpush


@section('content')

<div class="update-page">


    {{-- =====================================================
         JUDUL
    ====================================================== --}}

    <div class="update-heading">

        <h1>
            Perbarui Pengaduan
        </h1>

        <p>
            Perbarui status penanganan dan berikan tanggapan kepada warga.
        </p>

    </div>


    {{-- =====================================================
         PESAN
    ====================================================== --}}

    @if(session('success'))

        <div class="update-alert success">
            {{ session('success') }}
        </div>

    @endif


    @if(session('error'))

        <div class="update-alert error">
            {{ session('error') }}
        </div>

    @endif


    {{-- =====================================================
         GRID
    ====================================================== --}}

    <div class="update-grid">


        {{-- =================================================
             FORM UTAMA
        ================================================== --}}

        <div class="update-card">


            {{-- HEADER PENGADUAN --}}

            <h2 class="update-title">

                {{ $pengaduan->judul ?? 'Pengaduan' }}

            </h2>


            <div class="update-meta">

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
                action="{{ route('petugas.pengaduan.perbarui', $pengaduan->id_pengaduan) }}"
            >

                @csrf


                {{-- =================================================
                     STATUS
                ================================================== --}}

                <label class="form-label">

                    Status penanganan

                    <span class="required">
                        *
                    </span>

                </label>


                <div class="status-group">


                    {{-- DIPROSES --}}

                    <label class="status-option">

                        <input
                            type="radio"
                            name="status"
                            value="diproses"
                            {{ old('status', $pengaduan->status === 'diproses' ? 'diproses' : '') === 'diproses' ? 'checked' : '' }}
                            required
                        >

                        <div class="status-box">

                            <span class="status-radio"></span>

                            <span class="status-text">

                                <span class="status-name">
                                    Diproses
                                </span>

                                <span class="status-description">
                                    Pengaduan sedang dalam proses penanganan.
                                </span>

                            </span>

                        </div>

                    </label>


                    {{-- SELESAI --}}

                    <label class="status-option">

                        <input
                            type="radio"
                            name="status"
                            value="selesai"
                            {{ old('status') === 'selesai' ? 'checked' : '' }}
                        >

                        <div class="status-box">

                            <span class="status-radio"></span>

                            <span class="status-text">

                                <span class="status-name">
                                    Selesai
                                </span>

                                <span class="status-description">
                                    Penanganan selesai dan warga dapat memberikan penilaian.
                                </span>

                            </span>

                        </div>

                    </label>


                </div>


                @error('status')

                    <div class="form-error">
                        {{ $message }}
                    </div>

                @enderror


                {{-- =================================================
                     TANGGAPAN
                ================================================== --}}

                <div class="form-group">

                    <label
                        for="isi_tanggapan"
                        class="form-label"
                    >

                        Tanggapan petugas

                        <span class="required">
                            *
                        </span>

                    </label>


                    <textarea
                        name="isi_tanggapan"
                        id="isi_tanggapan"
                        class="form-control"
                        placeholder="Tuliskan perkembangan atau hasil penanganan pengaduan..."
                        required
                    >{{ old('isi_tanggapan') }}</textarea>


                    @error('isi_tanggapan')

                        <div class="form-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- =================================================
                     BUTTON
                ================================================== --}}

                <div class="update-actions">


                    <a
                        href="{{ route('petugas.pengaduan.show', $pengaduan->id_pengaduan) }}"
                        class="btn btn-cancel"
                    >

                        Batal

                    </a>


                    <button
                        type="submit"
                        class="btn btn-save"
                    >

                        ✓

                        Simpan Perubahan

                    </button>


                </div>


            </form>


        </div>


        {{-- =================================================
             RINGKASAN
        ================================================== --}}

        <div class="update-card">


            <h2 class="summary-title">
                Ringkasan Pengaduan
            </h2>


            {{-- STATUS SAAT INI --}}

            <div class="detail-item">

                <div class="detail-label">
                    Status saat ini
                </div>

                <div class="detail-value">

                    @php
                        $statusLabel = [
                            'diajukan' => 'Diajukan',
                            'diverifikasi' => 'Diverifikasi',
                            'diteruskan' => 'Diteruskan',
                            'diproses' => 'Diproses',
                            'selesai' => 'Selesai',
                            'ditolak' => 'Ditolak',
                        ];
                    @endphp

                    <span class="current-status">

                        {{ $statusLabel[$pengaduan->status] ?? ucfirst($pengaduan->status ?? '-') }}

                    </span>

                </div>

            </div>


            {{-- PRIORITAS --}}

            <div class="detail-item">

                <div class="detail-label">
                    Prioritas
                </div>

                <div class="detail-value">

                    {{ ucfirst($pengaduan->prioritas ?? '-') }}

                </div>

            </div>


            {{-- KATEGORI --}}

            <div class="detail-item">

                <div class="detail-label">
                    Kategori
                </div>

                <div class="detail-value">

                    {{ $pengaduan->nama_kategori ?? '-' }}

                </div>

            </div>


            {{-- PELAPOR --}}

            <div class="detail-item">

                <div class="detail-label">
                    Pelapor
                </div>

                <div class="detail-value">

                    {{ $pengaduan->nama_pelapor ?? '-' }}

                </div>

            </div>


            {{-- TANGGAL PENGADUAN --}}

            <div class="detail-item">

                <div class="detail-label">
                    Tanggal pengaduan
                </div>

                <div class="detail-value">

                    @if(!empty($pengaduan->tgl_pengaduan))

                        {{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->translatedFormat('d M Y, H:i') }}

                    @else

                        -

                    @endif

                </div>

            </div>


            {{-- BATAS WAKTU --}}

            <div class="detail-item">

                <div class="detail-label">
                    Batas waktu
                </div>

                <div class="detail-value">

                    @if(!empty($pengaduan->batas_waktu))

                        {{ \Carbon\Carbon::parse($pengaduan->batas_waktu)->translatedFormat('d M Y, H:i') }}

                    @else

                        -

                    @endif

                </div>

            </div>


            {{-- INFO --}}

            <div class="update-info">

                <span class="update-info-icon">
                    ⓘ
                </span>

                <span>

                    Setiap perubahan status akan dicatat
                    ke dalam riwayat pengaduan dan warga
                    akan menerima notifikasi.

                </span>

            </div>


        </div>


    </div>


</div>

@endsection