@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('breadcrumb', 'Profil')

@section('content')

<style>
    /* =====================================================
       PROFIL ADMIN
       Semua class dibuat khusus agar tidak bentrok
       dengan sidebar dan navbar layouts.admin
    ====================================================== */

    .admin-profil-page {
        padding: 0 0 35px;
    }

    .admin-profil-breadcrumb {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 12px;
        color: #7b8794;
        font-size: 14px;
        line-height: 1.4;
    }

    .admin-profil-breadcrumb-active {
        color: #263b50;
        font-weight: 600;
    }

    .admin-profil-title {
        margin: 0;
        color: #173f63;
        font-size: 30px;
        line-height: 1.2;
        font-weight: 800;
    }

    .admin-profil-subtitle {
        margin: 5px 0 22px;
        color: #718096;
        font-size: 14px;
        line-height: 1.5;
    }

    /* ALERT */

    .admin-profil-alert {
        margin-bottom: 18px;
        padding: 12px 16px;
        border-radius: 8px;
        font-size: 13px;
    }

    .admin-profil-alert-success {
        background: #e9f7ef;
        border: 1px solid #b9e4c8;
        color: #26734d;
    }

    .admin-profil-alert-danger {
        background: #fdeaea;
        border: 1px solid #f0bcbc;
        color: #a12b2b;
    }

    .admin-profil-alert ul {
        margin: 7px 0 0 18px;
        padding: 0;
    }

    /* GRID */

    .admin-profil-grid {
        display: grid;
        grid-template-columns: 235px minmax(0, 1fr);
        gap: 18px;
        align-items: start;
    }

    /* CARD */

    .admin-profil-card {
        background: #ffffff;
        border: 1px solid #e0e6eb;
        border-radius: 12px;
        box-shadow: 0 2px 7px rgba(30, 55, 75, 0.04);
    }

    /* KARTU KIRI */

    .admin-profil-left-card {
        padding: 22px 16px;
        text-align: center;
    }

    .admin-profil-avatar {
        width: 82px;
        height: 82px;
        margin: 0 auto 11px;
        border-radius: 50%;
        background: #318dcc;
        color: #ffffff;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 27px;
        font-weight: 700;

        overflow: hidden;
    }

    .admin-profil-avatar img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
    }

    /*
     * PENTING:
     * Nama di kartu profil menggunakan class khusus.
     * Jangan memakai .admin-profile-name karena class
     * tersebut dipakai oleh sidebar layouts.admin.
     */

    .admin-profil-card-name {
        margin-bottom: 3px;
        color: #263b50;
        font-size: 19px;
        line-height: 1.3;
        font-weight: 700;
    }

    .admin-profil-card-role {
        margin-bottom: 7px;
        color: #718096;
        font-size: 13px;
    }

    .admin-profil-card-badge {
        display: inline-block;
        margin-bottom: 16px;
        padding: 4px 11px;
        border-radius: 20px;

        background: #318dcc;
        color: #ffffff;

        font-size: 10px;
        line-height: 1.2;
        font-weight: 700;
    }

    .admin-profil-photo-button {
        width: 138px;
        min-height: 37px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;

        border: 1px solid #cbd5df;
        border-radius: 7px;

        background: #ffffff;
        color: #315d82;

        font-family: inherit;
        font-size: 13px;
        font-weight: 600;

        cursor: pointer;
        transition: 0.2s;
    }

    .admin-profil-photo-button:hover {
        background: #f5f9fc;
        border-color: #318dcc;
    }

    .admin-profil-upload-icon {
        font-size: 17px;
    }

    /* KOLOM KANAN */

    .admin-profil-right {
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-width: 0;
    }

    /* HEADER CARD */

    .admin-profil-card-header {
        padding: 16px 17px 7px;
    }

    .admin-profil-card-header h3 {
        margin: 0;
        color: #263b50;
        font-size: 17px;
        line-height: 1.3;
        font-weight: 700;
    }

    .admin-profil-card-body {
        padding: 0 17px 16px;
    }

    /* FORM */

    .admin-profil-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 13px 15px;
    }

    .admin-profil-form-group {
        min-width: 0;
    }

    .admin-profil-form-label {
        display: block;
        margin-bottom: 5px;

        color: #34495e;

        font-size: 13px;
        line-height: 1.4;
        font-weight: 600;
    }

    .admin-profil-required {
        color: #d9534f;
    }

    .admin-profil-form-control {
        width: 100%;
        height: 40px;

        padding: 8px 11px;

        border: 1px solid #cbd5df;
        border-radius: 7px;

        background: #ffffff;
        color: #263238;

        font-family: inherit;
        font-size: 13px;

        outline: none;
        box-sizing: border-box;

        transition: 0.2s;
    }

    .admin-profil-form-control:focus {
        border-color: #3b8dcc;
        box-shadow: 0 0 0 3px rgba(59, 141, 204, 0.10);
    }

    /* BUTTON DATA AKUN */

    .admin-profil-button-row {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        margin-top: 13px;
    }

    .admin-profil-button {
        min-height: 38px;

        padding: 8px 15px;

        border: none;
        border-radius: 7px;

        font-family: inherit;
        font-size: 13px;
        font-weight: 600;

        cursor: pointer;
        white-space: nowrap;

        transition: 0.2s;
    }

    .admin-profil-button-primary {
        background: #3182bd;
        color: #ffffff;
    }

    .admin-profil-button-primary:hover {
        background: #276b9c;
    }

    .admin-profil-button-secondary {
        background: #edf2f7;
        color: #315d82;
    }

    .admin-profil-button-secondary:hover {
        background: #e3eaf1;
    }

    /* PASSWORD */

    .admin-profil-password-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 11px;
    }

    .admin-profil-password-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;

        margin-top: 13px;
    }

    .admin-profil-password-note {
        color: #8a949f;
        font-size: 12px;
    }

    /* RESPONSIVE */

    @media (max-width: 1000px) {

        .admin-profil-grid {
            grid-template-columns: 220px minmax(0, 1fr);
        }

        .admin-profil-password-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 800px) {

        .admin-profil-grid {
            grid-template-columns: 1fr;
        }

        .admin-profil-form-grid {
            grid-template-columns: 1fr;
        }

        .admin-profil-password-grid {
            grid-template-columns: 1fr;
        }

        .admin-profil-password-footer {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>


<div class="admin-profil-page">

    {{-- BREADCRUMB --}}

    <div class="admin-profil-breadcrumb">

        <span>
            🏠
        </span>

        <span>
            Admin
        </span>

        <span>
            ›
        </span>

        <span class="admin-profil-breadcrumb-active">
            Profil
        </span>

    </div>


    {{-- JUDUL --}}

    <h1 class="admin-profil-title">
        Profil
    </h1>

    <p class="admin-profil-subtitle">
        Kelola data akun dan kata sandi Anda.
    </p>


    {{-- SUCCESS --}}

    @if(session('success'))

        <div class="admin-profil-alert admin-profil-alert-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- ERROR --}}

    @if(session('error'))

        <div class="admin-profil-alert admin-profil-alert-danger">
            {{ session('error') }}
        </div>

    @endif


    {{-- VALIDATION ERROR --}}

    @if($errors->any())

        <div class="admin-profil-alert admin-profil-alert-danger">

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


    {{-- KONTEN PROFIL --}}

    <div class="admin-profil-grid">


        {{-- =================================================
             KARTU PROFIL
        ================================================== --}}

        <div class="admin-profil-card">

            <div class="admin-profil-left-card">


                {{-- AVATAR --}}

                <div class="admin-profil-avatar">

                    @if(!empty($admin->foto))

                        <img
                            src="{{ asset('storage/' . $admin->foto) }}"
                            alt="Foto Profil"
                        >

                    @else

                        {{ strtoupper(substr($admin->nama_lengkap ?? 'AD', 0, 2)) }}

                    @endif

                </div>


                {{-- NAMA --}}

                <div class="admin-profil-card-name">

                    {{ $admin->nama_lengkap ?? 'Admin SIPMAS' }}

                </div>


                {{-- ROLE --}}

                <div class="admin-profil-card-role">

                    Administrator

                </div>


                {{-- BADGE --}}

                <span class="admin-profil-card-badge">

                    ADMIN

                </span>


                {{-- TOMBOL FOTO --}}

                <button
                    type="button"
                    class="admin-profil-photo-button"
                    onclick="document.getElementById('adminFotoInput').click();"
                >

                    <span class="admin-profil-upload-icon">
                        ↥
                    </span>

                    Ubah foto

                </button>

            </div>

        </div>



        {{-- =================================================
             BAGIAN KANAN
        ================================================== --}}

        <div class="admin-profil-right">


            {{-- =================================================
                 DATA AKUN
            ================================================== --}}

            <div class="admin-profil-card">

                <div class="admin-profil-card-header">

                    <h3>
                        Data akun
                    </h3>

                </div>


                <div class="admin-profil-card-body">

                    <form
                        action="{{ route('admin.profil.update') }}"
                        method="POST"
                    >

                        @csrf

                        @method('PUT')


                        <div class="admin-profil-form-grid">


                            {{-- NAMA --}}

                            <div class="admin-profil-form-group">

                                <label class="admin-profil-form-label">

                                    Nama lengkap
                                    <span class="admin-profil-required">
                                        *
                                    </span>

                                </label>

                                <input
                                    type="text"
                                    name="nama_lengkap"
                                    class="admin-profil-form-control"
                                    value="{{ old('nama_lengkap', $admin->nama_lengkap ?? '') }}"
                                    required
                                >

                            </div>


                            {{-- EMAIL --}}

                            <div class="admin-profil-form-group">

                                <label class="admin-profil-form-label">

                                    Email
                                    <span class="admin-profil-required">
                                        *
                                    </span>

                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="admin-profil-form-control"
                                    value="{{ old('email', $admin->email ?? '') }}"
                                    required
                                >

                            </div>


                            {{-- NO HP --}}

                            <div class="admin-profil-form-group">

                                <label class="admin-profil-form-label">

                                    No. HP

                                </label>

                                <input
                                    type="text"
                                    name="no_hp"
                                    class="admin-profil-form-control"
                                    value="{{ old('no_hp', $admin->no_hp ?? '') }}"
                                >

                            </div>


                            {{-- NIP / ID PEGAWAI --}}

                            <div class="admin-profil-form-group">

                                <label class="admin-profil-form-label">

                                    NIP / ID pegawai

                                </label>

                                <input
                                    type="text"
                                    name="nik"
                                    class="admin-profil-form-control"
                                    value="{{ old('nik', $admin->nik ?? '') }}"
                                >

                            </div>


                        </div>


                        {{-- BUTTON --}}

                        <div class="admin-profil-button-row">

                            <button
                                type="reset"
                                class="admin-profil-button admin-profil-button-secondary"
                            >
                                Batal
                            </button>

                            <button
                                type="submit"
                                class="admin-profil-button admin-profil-button-primary"
                            >
                                ✓ &nbsp; Simpan Profil
                            </button>

                        </div>

                    </form>

                </div>

            </div>



            {{-- =================================================
                 UBAH KATA SANDI
            ================================================== --}}

            <div class="admin-profil-card">

                <div class="admin-profil-card-header">

                    <h3>
                        Ubah kata sandi
                    </h3>

                </div>


                <div class="admin-profil-card-body">

                    <form
                        action="{{ route('admin.profil.password') }}"
                        method="POST"
                    >

                        @csrf

                        @method('PUT')


                        <div class="admin-profil-password-grid">


                            {{-- PASSWORD LAMA --}}

                            <div class="admin-profil-form-group">

                                <label class="admin-profil-form-label">

                                    Kata sandi lama

                                </label>

                                <input
                                    type="password"
                                    name="password_lama"
                                    class="admin-profil-form-control"
                                    required
                                >

                            </div>


                            {{-- PASSWORD BARU --}}

                            <div class="admin-profil-form-group">

                                <label class="admin-profil-form-label">

                                    Kata sandi baru

                                </label>

                                <input
                                    type="password"
                                    name="password_baru"
                                    class="admin-profil-form-control"
                                    required
                                >

                            </div>


                            {{-- KONFIRMASI --}}

                            <div class="admin-profil-form-group">

                                <label class="admin-profil-form-label">

                                    Ulangi kata sandi baru

                                </label>

                                <input
                                    type="password"
                                    name="password_baru_confirmation"
                                    class="admin-profil-form-control"
                                    required
                                >

                            </div>


                        </div>


                        {{-- FOOTER PASSWORD --}}

                        <div class="admin-profil-password-footer">

                            <div class="admin-profil-password-note">

                                Minimal 8 karakter, kombinasi huruf dan angka.

                            </div>

                            <button
                                type="submit"
                                class="admin-profil-button admin-profil-button-primary"
                            >

                                🔒 &nbsp; Perbarui Kata Sandi

                            </button>

                        </div>

                    </form>

                </div>

            </div>


        </div>

    </div>

</div>

@endsection