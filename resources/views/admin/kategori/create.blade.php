@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('breadcrumb', 'Tambah Kategori')

@push('styles')

<style>

    /* =========================================
       PAGE HEADER
    ========================================= */

    .page-header {
        margin-bottom: 20px;
    }

    .page-title {
        margin: 0 0 5px 0;

        font-size: 28px;

        font-weight: 700;

        color: #173b5c;
    }

    .page-description {
        margin: 0;

        font-size: 14px;

        color: #7b8da0;
    }


    /* =========================================
       FORM CARD
    ========================================= */

    .form-card {
        width: 100%;

        max-width: 900px;

        background: #ffffff;

        border: 1px solid #dfe7ee;

        border-radius: 12px;

        overflow: hidden;

        box-shadow:
            0 2px 8px rgba(25, 55, 80, 0.04);
    }


    /* =========================================
       CARD HEADER
    ========================================= */

    .form-card-header {
        padding: 20px 24px;

        border-bottom: 1px solid #e5ebf0;

        background: #ffffff;
    }

    .form-card-title {
        margin: 0 0 5px 0;

        font-size: 17px;

        font-weight: 700;

        color: #173b5c;
    }

    .form-card-subtitle {
        margin: 0;

        font-size: 12px;

        color: #8293a4;
    }


    /* =========================================
       FORM BODY
    ========================================= */

    .form-body {
        padding: 24px;
    }

    .form-group {
        margin-bottom: 21px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }


    /* =========================================
       LABEL
    ========================================= */

    .form-label {
        display: block;

        margin-bottom: 7px;

        font-size: 13px;

        font-weight: 600;

        color: #30485d;
    }

    .required {
        color: #d9534f;
    }


    /* =========================================
       INPUT
    ========================================= */

    .form-control {
        display: block;

        width: 100%;

        height: 42px;

        padding: 0 13px;

        border: 1px solid #d5dfe8;

        border-radius: 7px;

        background: #ffffff;

        color: #263b4d;

        font-size: 13px;

        outline: none;

        transition: all 0.2s ease;
    }

    .form-control::placeholder {
        color: #a0acb7;
    }

    .form-control:focus {
        border-color: #3682bd;

        box-shadow:
            0 0 0 3px rgba(54, 130, 189, 0.10);
    }


    /* =========================================
       TEXTAREA
    ========================================= */

    textarea.form-control {
        min-height: 120px;

        height: 120px;

        padding: 11px 13px;

        resize: vertical;

        line-height: 1.5;
    }


    /* =========================================
       SELECT
    ========================================= */

    select.form-control {
        cursor: pointer;
    }


    /* =========================================
       HELP TEXT
    ========================================= */

    .form-help {
        margin-top: 6px;

        font-size: 11px;

        color: #8999a8;
    }


    /* =========================================
       ERROR
    ========================================= */

    .field-error {
        margin-top: 6px;

        font-size: 11px;

        color: #d9534f;
    }

    .validation-box {
        width: 100%;

        max-width: 900px;

        margin-bottom: 15px;

        padding: 13px 16px;

        background: #fff1f1;

        border: 1px solid #f0cccc;

        border-radius: 8px;

        color: #a63d3d;

        font-size: 12px;
    }

    .validation-box strong {
        font-size: 12px;
    }

    .validation-box ul {
        margin: 7px 0 0 18px;

        padding: 0;
    }

    .validation-box li {
        margin-bottom: 3px;
    }


    /* =========================================
       FOOTER BUTTON
    ========================================= */

    .form-footer {
        display: flex;

        align-items: center;

        justify-content: flex-end;

        gap: 10px;

        padding: 16px 24px;

        border-top: 1px solid #e5ebf0;

        background: #fafcfd;
    }


    /* =========================================
       BUTTON
    ========================================= */

    .btn {
        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-height: 38px;

        padding: 0 17px;

        border-radius: 7px;

        font-size: 13px;

        font-weight: 600;

        cursor: pointer;

        transition: all 0.2s ease;

        text-decoration: none;
    }


    /* BATAL */

    .btn-cancel {
        background: #ffffff;

        border: 1px solid #d3dee7;

        color: #607487;
    }

    .btn-cancel:hover {
        background: #f1f5f8;

        color: #30485d;
    }


    /* SIMPAN */

    .btn-primary {
        border: 1px solid #3682bd;

        background: #3682bd;

        color: #ffffff;
    }

    .btn-primary:hover {
        background: #286d9f;

        border-color: #286d9f;
    }


    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 700px) {

        .page-title {
            font-size: 24px;
        }

        .form-card {
            max-width: 100%;
        }

        .form-body {
            padding: 18px;
        }

        .form-card-header {
            padding: 18px;
        }

        .form-footer {
            padding: 14px 18px;

            flex-direction: column-reverse;

            align-items: stretch;
        }

        .btn {
            width: 100%;
        }
    }

</style>

@endpush


@section('content')


    <!-- =====================================
         HEADER
    ====================================== -->

    <div class="page-header">

        <h1 class="page-title">
            Tambah Kategori
        </h1>

        <p class="page-description">
            Tambahkan kategori baru untuk pengaduan masyarakat.
        </p>

    </div>


    <!-- =====================================
         VALIDATION ERROR
    ====================================== -->

    @if($errors->any())

        <div class="validation-box">

            <strong>
                Data belum dapat disimpan.
            </strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <!-- =====================================
         FORM CARD
    ====================================== -->

    <div class="form-card">


        <!-- CARD HEADER -->

        <div class="form-card-header">

            <h2 class="form-card-title">
                Form Kategori Pengaduan
            </h2>

            <p class="form-card-subtitle">
                Isi data kategori dengan lengkap dan benar.
            </p>

        </div>


        <!-- FORM -->

        <form
            action="{{ route('admin.kategori.store') }}"
            method="POST"
        >

            @csrf


            <!-- FORM BODY -->

            <div class="form-body">


                <!-- NAMA KATEGORI -->

                <div class="form-group">

                    <label
                        for="nama_kategori"
                        class="form-label"
                    >

                        Nama Kategori

                        <span class="required">
                            *
                        </span>

                    </label>


                    <input
                        type="text"
                        id="nama_kategori"
                        name="nama_kategori"
                        class="form-control"
                        value="{{ old('nama_kategori') }}"
                        placeholder="Contoh: Infrastruktur"
                        required
                    >


                    @error('nama_kategori')

                        <div class="field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                <!-- DESKRIPSI -->

                <div class="form-group">

                    <label
                        for="deskripsi"
                        class="form-label"
                    >
                        Deskripsi
                    </label>


                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        class="form-control"
                        placeholder="Masukkan deskripsi kategori..."
                    >{{ old('deskripsi') }}</textarea>


                    <div class="form-help">
                        Jelaskan jenis pengaduan yang termasuk dalam kategori ini.
                    </div>


                    @error('deskripsi')

                        <div class="field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                <!-- STATUS -->

                <div class="form-group">

                    <label
                        for="status"
                        class="form-label"
                    >

                        Status

                        <span class="required">
                            *
                        </span>

                    </label>


                    <select
                        id="status"
                        name="status"
                        class="form-control"
                        required
                    >

                        <option value="">
                            -- Pilih Status --
                        </option>

                        <option
                            value="aktif"
                            {{ old('status') === 'aktif' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="nonaktif"
                            {{ old('status') === 'nonaktif' ? 'selected' : '' }}
                        >
                            Nonaktif
                        </option>

                    </select>


                    <div class="form-help">
                        Kategori aktif dapat digunakan pada pengaduan masyarakat.
                    </div>


                    @error('status')

                        <div class="field-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


            </div>


            <!-- =====================================
                 FORM FOOTER
            ====================================== -->

            <div class="form-footer">


                <a
                    href="{{ route('admin.kategori.index') }}"
                    class="btn btn-cancel"
                >
                    Batal
                </a>


                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Simpan Kategori
                </button>


            </div>


        </form>


    </div>


@endsection