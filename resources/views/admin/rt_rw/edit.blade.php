@extends('layouts.admin')

@section('title', 'Tambah Data RT/RW - SIPMAS')
@section('breadcrumb', 'Tambah Data RT/RW')

@section('content')

<style>
    .rt-rw-form-page {
        width: 100%;
    }

    /* =========================
       JUDUL HALAMAN
    ========================= */
    .rt-rw-form-heading {
        margin-bottom: 30px;
    }

    .rt-rw-form-heading h1 {
        margin: 0;
        color: #183b56;
        font-size: 32px;
        font-weight: 700;
        line-height: 1.2;
    }

    .rt-rw-form-heading p {
        margin: 8px 0 0;
        color: #263b50;
        font-size: 16px;
        line-height: 1.5;
    }


    /* =========================
       CARD FORM
    ========================= */
    .rt-rw-form-card {
        width: 100%;
        background: #ffffff;
        border: 1px solid #e2e8ee;
        border-radius: 10px;
        padding: 26px;
        box-sizing: border-box;
    }


    /* =========================
       HEADER FORM
    ========================= */
    .rt-rw-form-header {
        margin-bottom: 25px;
    }

    .rt-rw-form-header h2 {
        margin: 0;
        color: #183b56;
        font-size: 18px;
        font-weight: 700;
    }

    .rt-rw-form-header p {
        margin: 7px 0 0;
        color: #6b7c93;
        font-size: 13px;
    }


    /* =========================
       FORM GROUP
    ========================= */
    .rt-rw-form-group {
        margin-bottom: 20px;
    }

    .rt-rw-form-group label {
        display: block;
        margin-bottom: 8px;
        color: #183b56;
        font-size: 14px;
        font-weight: 600;
    }

    .rt-rw-form-group input {
        width: 100%;
        max-width: 540px;
        height: 44px;
        padding: 10px 13px;
        box-sizing: border-box;

        border: 1px solid #d8e0e7;
        border-radius: 7px;

        background: #ffffff;
        color: #263b50;

        font-size: 14px;
        outline: none;

        transition: 0.2s;
    }

    .rt-rw-form-group input:focus {
        border-color: #198754;
        box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.10);
    }

    .rt-rw-form-group input::placeholder {
        color: #9aa7b4;
    }

    .rt-rw-form-help {
        margin-top: 6px;
        color: #8b99a8;
        font-size: 12px;
    }


    /* =========================
       ERROR VALIDASI
    ========================= */
    .rt-rw-error {
        margin-top: 6px;
        color: #dc3545;
        font-size: 12px;
    }


    /* =========================
       PEMBATAS
    ========================= */
    .rt-rw-form-divider {
        width: 100%;
        height: 1px;
        background: #e5eaee;
        margin: 28px 0 20px;
    }


    /* =========================
       TOMBOL
    ========================= */
    .rt-rw-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
    }

    .rt-rw-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        min-width: 90px;
        height: 40px;
        padding: 0 16px;

        background: #ffffff;
        color: #68798a;

        border: 1px solid #d8e0e7;
        border-radius: 7px;

        text-decoration: none;
        font-size: 13px;
        font-weight: 600;

        box-sizing: border-box;
    }

    .rt-rw-back-btn:hover {
        background: #f7f9fa;
        color: #526273;
    }

    .rt-rw-save-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        min-width: 165px;
        height: 40px;
        padding: 0 18px;

        background: #198754;
        color: #ffffff;

        border: none;
        border-radius: 7px;

        font-size: 13px;
        font-weight: 600;

        cursor: pointer;
        box-sizing: border-box;

        transition: 0.2s;
    }

    .rt-rw-save-btn:hover {
        background: #157347;
    }


    /* =========================
       RESPONSIVE
    ========================= */
    @media (max-width: 768px) {

        .rt-rw-form-heading h1 {
            font-size: 28px;
        }

        .rt-rw-form-card {
            padding: 20px;
        }

        .rt-rw-form-group input {
            max-width: 100%;
        }

        .rt-rw-form-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .rt-rw-back-btn,
        .rt-rw-save-btn {
            width: 100%;
        }
    }
</style>


<div class="rt-rw-form-page">

    {{-- =========================
         JUDUL HALAMAN
    ========================= --}}
    <div class="rt-rw-form-heading">

        <h1>
            Tambah Data RT/RW
        </h1>

        <p>
            Tambahkan data Rukun Tetangga dan Rukun Warga ke dalam sistem SIPMAS.
        </p>

    </div>


    {{-- =========================
         CARD FORM
    ========================= --}}
    <div class="rt-rw-form-card">

        {{-- HEADER FORM --}}
        <div class="rt-rw-form-header">

            <h2>
                Form Data RT/RW
            </h2>

            <p>
                Lengkapi data RT/RW yang akan ditambahkan.
            </p>

        </div>


        {{-- =========================
             FORM
        ========================= --}}
        <form
            action="{{ route('admin.rt_rw.store') }}"
            method="POST"
        >

            @csrf


            {{-- NOMOR RT --}}
            <div class="rt-rw-form-group">

                <label for="no_rt">
                    Nomor RT
                </label>

                <input
                    type="text"
                    id="no_rt"
                    name="no_rt"
                    value="{{ old('no_rt') }}"
                    placeholder="Contoh: 001"
                    maxlength="3"
                    required
                >

                <div class="rt-rw-form-help">
                    Masukkan nomor RT.
                </div>

                @error('no_rt')
                    <div class="rt-rw-error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- NOMOR RW --}}
            <div class="rt-rw-form-group">

                <label for="no_rw">
                    Nomor RW
                </label>

                <input
                    type="text"
                    id="no_rw"
                    name="no_rw"
                    value="{{ old('no_rw') }}"
                    placeholder="Contoh: 005"
                    maxlength="3"
                    required
                >

                <div class="rt-rw-form-help">
                    Masukkan nomor RW.
                </div>

                @error('no_rw')
                    <div class="rt-rw-error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- NAMA KETUA --}}
            <div class="rt-rw-form-group">

                <label for="nama_ketua">
                    Nama Ketua RT/RW
                </label>

                <input
                    type="text"
                    id="nama_ketua"
                    name="nama_ketua"
                    value="{{ old('nama_ketua') }}"
                    placeholder="Masukkan nama ketua RT/RW"
                    required
                >

                <div class="rt-rw-form-help">
                    Masukkan nama ketua RT/RW.
                </div>

                @error('nama_ketua')
                    <div class="rt-rw-error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- PEMBATAS --}}
            <div class="rt-rw-form-divider"></div>


            {{-- =========================
                 TOMBOL
            ========================= --}}
            <div class="rt-rw-form-actions">

                <a
                    href="{{ route('admin.rt_rw.index') }}"
                    class="rt-rw-back-btn"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="rt-rw-save-btn"
                >
                    Simpan Data RT/RW
                </button>

            </div>

        </form>

    </div>

</div>

@endsection