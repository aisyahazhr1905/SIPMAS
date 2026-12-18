@extends('layouts.warga')

@section('title', 'Profil Warga')

@section('breadcrumb', 'Profil')

@section('content')

<style>

    /* =====================================================
       PROFIL
    ====================================================== */

    .profil-page {
        width: 100%;
    }

    .profil-header {
        margin-bottom: 24px;
    }

    .profil-header h1 {
        margin: 0 0 6px;
        color: #27364a;
        font-size: 26px;
        font-weight: 700;
    }

    .profil-header p {
        margin: 0;
        color: #8796a6;
        font-size: 13px;
    }


    /* =====================================================
       ALERT
    ====================================================== */

    .profil-alert {
        padding: 12px 15px;
        margin-bottom: 18px;
        border-radius: 8px;
        font-size: 13px;
    }

    .profil-alert-success {
        background: #ecf8f1;
        border: 1px solid #ccebd9;
        color: #267348;
    }

    .profil-alert-error {
        background: #fff0ef;
        border: 1px solid #f1cfcc;
        color: #b43831;
    }

    .profil-alert-error ul {
        margin: 7px 0 0 18px;
        padding: 0;
    }


    /* =====================================================
       GRID
    ====================================================== */

    .profil-grid {
        display: grid;
        grid-template-columns: minmax(280px, 1fr) minmax(420px, 1.35fr);
        gap: 22px;
        margin-bottom: 22px;
    }


    /* =====================================================
       CARD
    ====================================================== */

    .profil-card {
        background: #ffffff;
        border: 1px solid #dfe6ed;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(30, 55, 80, 0.03);
        overflow: hidden;
    }


    /* =====================================================
       PROFILE SUMMARY
    ====================================================== */

    .profil-summary {
        padding: 25px;
    }

    .profil-avatar {
        width: 82px;
        height: 82px;
        margin-bottom: 15px;

        border-radius: 50%;

        background: #eaf2fa;
        color: #3175a9;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 25px;
        font-weight: 700;
    }

    .profil-name {
        color: #27364a;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .profil-role {
        color: #8998a8;
        font-size: 12px;
        margin-bottom: 20px;
    }


    /* =====================================================
       INFO
    ====================================================== */

    .profil-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;

        gap: 15px;

        padding: 12px 0;

        border-top: 1px solid #edf1f4;
    }

    .profil-info-label {
        color: #8a98a7;
        font-size: 12px;
    }

    .profil-info-value {
        color: #35485b;
        font-size: 12px;
        font-weight: 600;
        text-align: right;
        word-break: break-word;
    }


    /* =====================================================
       CARD HEADER
    ====================================================== */

    .profil-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #edf1f4;
    }

    .profil-card-header h2 {
        margin: 0 0 5px;
        color: #27364a;
        font-size: 17px;
        font-weight: 700;
    }

    .profil-card-header p {
        margin: 0;
        color: #8a98a7;
        font-size: 12px;
    }


    /* =====================================================
       FORM
    ====================================================== */

    .profil-form {
        padding: 22px 24px;
    }

    .profil-group {
        margin-bottom: 17px;
    }

    .profil-group label {
        display: block;
        margin-bottom: 7px;

        color: #34475a;

        font-size: 12px;
        font-weight: 700;
    }

    .profil-input {
        width: 100%;
        min-height: 42px;

        box-sizing: border-box;

        padding: 10px 12px;

        border: 1px solid #d2dce5;
        border-radius: 7px;

        background: #ffffff;

        color: #35485b;

        font-size: 12px;

        outline: none;
    }

    .profil-input:focus {
        border-color: #397db3;

        box-shadow:
            0 0 0 3px rgba(57, 125, 179, 0.08);
    }

    textarea.profil-input {
        min-height: 105px;
        resize: vertical;
        line-height: 1.5;
    }

    .profil-error {
        margin-top: 5px;
        color: #c13d36;
        font-size: 11px;
    }


    /* =====================================================
       BUTTON
    ====================================================== */

    .profil-button {
        min-height: 38px;

        padding: 9px 18px;

        border: none;
        border-radius: 7px;

        background: #3179b5;
        color: #ffffff;

        font-size: 12px;
        font-weight: 700;

        cursor: pointer;
    }

    .profil-button:hover {
        background: #286a9f;
    }


    /* =====================================================
       PASSWORD
    ====================================================== */

    .password-card {
        margin-bottom: 30px;
    }

    .password-form {
        padding: 22px 24px;
    }

    .password-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .password-full {
        grid-column: 1 / -1;
    }

    .password-note {
        margin-top: 5px;
        color: #8b99a7;
        font-size: 11px;
    }


    /* =====================================================
       RESPONSIVE
    ====================================================== */

    @media (max-width: 900px) {

        .profil-grid {
            grid-template-columns: 1fr;
        }

        .password-grid {
            grid-template-columns: 1fr;
        }

        .password-full {
            grid-column: auto;
        }

    }

    @media (max-width: 600px) {

        .profil-form,
        .password-form,
        .profil-summary {
            padding: 18px;
        }

        .profil-card-header {
            padding: 17px 18px;
        }

        .profil-info-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }

        .profil-info-value {
            text-align: left;
        }

    }

</style>


@php

    $namaLengkap = $warga->nama_lengkap ?? 'Warga';

    $namaParts = preg_split(
        '/\s+/',
        trim($namaLengkap)
    );

    $initials = '';

    foreach (array_slice($namaParts, 0, 2) as $part) {

        if ($part !== '') {

            $initials .= strtoupper(
                substr($part, 0, 1)
            );

        }

    }

    $initials = $initials ?: 'WR';

@endphp


<div class="profil-page">


    {{-- =================================================
         HEADER
    ================================================== --}}

    <div class="profil-header">

        <h1>
            Profil Saya
        </h1>

        <p>
            Kelola informasi pribadi dan keamanan akun Anda.
        </p>

    </div>


    {{-- =================================================
         SUCCESS
    ================================================== --}}

    @if(session('success'))

        <div class="profil-alert profil-alert-success">

            {{ session('success') }}

        </div>

    @endif


    {{-- =================================================
         ERROR
    ================================================== --}}

    @if($errors->any())

        <div class="profil-alert profil-alert-error">

            <strong>
                Terjadi kesalahan:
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


    {{-- =================================================
         PROFILE + INFORMASI PRIBADI
    ================================================== --}}

    <div class="profil-grid">


        {{-- =================================================
             PROFILE
        ================================================== --}}

        <div class="profil-card">

            <div class="profil-summary">

                <div class="profil-avatar">

                    {{ $initials }}

                </div>


                <div class="profil-name">

                    {{ $namaLengkap }}

                </div>


                <div class="profil-role">

                    Warga Kelurahan Sungai Bangek

                </div>


                {{-- EMAIL --}}

                <div class="profil-info-row">

                    <span class="profil-info-label">
                        Email
                    </span>

                    <span class="profil-info-value">
                        {{ $warga->email ?? '-' }}
                    </span>

                </div>


                {{-- NO HP --}}

                <div class="profil-info-row">

                    <span class="profil-info-label">
                        No. HP
                    </span>

                    <span class="profil-info-value">
                        {{ $warga->no_hp ?? '-' }}
                    </span>

                </div>


                {{-- NIK --}}

                <div class="profil-info-row">

                    <span class="profil-info-label">
                        NIK
                    </span>

                    <span class="profil-info-value">
                        {{ $warga->nik ?? '-' }}
                    </span>

                </div>


                {{-- USERNAME --}}

                <div class="profil-info-row">

                    <span class="profil-info-label">
                        Username
                    </span>

                    <span class="profil-info-value">
                        {{ $warga->username ?? '-' }}
                    </span>

                </div>

            </div>

        </div>


        {{-- =================================================
             INFORMASI PRIBADI
        ================================================== --}}

        <div class="profil-card">

            <div class="profil-card-header">

                <h2>
                    Informasi Pribadi
                </h2>

                <p>
                    Perbarui informasi pribadi Anda.
                </p>

            </div>


            <form
                action="{{ route('warga.profil.update') }}"
                method="POST"
                class="profil-form"
            >

                @csrf

                @method('PUT')


                {{-- NAMA --}}

                <div class="profil-group">

                    <label for="nama_lengkap">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        id="nama_lengkap"
                        name="nama_lengkap"
                        class="profil-input"
                        value="{{ old('nama_lengkap', $warga->nama_lengkap) }}"
                        required
                    >

                    @error('nama_lengkap')

                        <div class="profil-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- EMAIL --}}

                <div class="profil-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="profil-input"
                        value="{{ old('email', $warga->email) }}"
                        required
                    >

                    @error('email')

                        <div class="profil-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- NO HP --}}

                <div class="profil-group">

                    <label for="no_hp">
                        No. HP
                    </label>

                    <input
                        type="text"
                        id="no_hp"
                        name="no_hp"
                        class="profil-input"
                        value="{{ old('no_hp', $warga->no_hp) }}"
                    >

                    @error('no_hp')

                        <div class="profil-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- ALAMAT --}}

                <div class="profil-group">

                    <label for="alamat">
                        Alamat
                    </label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        class="profil-input"
                    >{{ old('alamat', $warga->alamat) }}</textarea>

                    @error('alamat')

                        <div class="profil-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                <button
                    type="submit"
                    class="profil-button"
                >
                    Simpan Perubahan
                </button>

            </form>

        </div>

    </div>


    {{-- =================================================
         KEAMANAN AKUN
    ================================================== --}}

    <div class="profil-card password-card">

        <div class="profil-card-header">

            <h2>
                Keamanan Akun
            </h2>

            <p>
                Ubah password akun Anda secara berkala
                untuk menjaga keamanan akun.
            </p>

        </div>


        <form
            action="{{ route('warga.profil.password') }}"
            method="POST"
            class="password-form"
        >

            @csrf

            @method('PUT')


            <div class="password-grid">


                {{-- PASSWORD LAMA --}}

                <div class="profil-group">

                    <label for="password_lama">
                        Password Lama
                    </label>

                    <input
                        type="password"
                        id="password_lama"
                        name="password_lama"
                        class="profil-input"
                        autocomplete="current-password"
                        required
                    >

                    @error('password_lama')

                        <div class="profil-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- PASSWORD BARU --}}

                <div class="profil-group">

                    <label for="password_baru">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        id="password_baru"
                        name="password_baru"
                        class="profil-input"
                        autocomplete="new-password"
                        required
                    >

                    <div class="password-note">
                        Minimal 8 karakter.
                    </div>

                    @error('password_baru')

                        <div class="profil-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- KONFIRMASI --}}

                <div class="profil-group password-full">

                    <label for="password_baru_confirmation">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        id="password_baru_confirmation"
                        name="password_baru_confirmation"
                        class="profil-input"
                        autocomplete="new-password"
                        required
                    >

                </div>


                <div class="password-full">

                    <button
                        type="submit"
                        class="profil-button"
                    >
                        Ubah Password
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection