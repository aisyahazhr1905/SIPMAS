@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')

<style>
    .profile-page {
        padding: 10px 0 40px;
    }

    .profile-breadcrumb {
        font-size: 14px;
        color: #7b8794;
        margin-bottom: 6px;
    }

    .profile-breadcrumb .active {
        color: #243b53;
        font-weight: 600;
    }

    .profile-title {
        font-size: 34px;
        font-weight: 700;
        color: #173f63;
        margin: 0;
    }

    .profile-subtitle {
        color: #718096;
        font-size: 16px;
        margin-top: 4px;
        margin-bottom: 25px;
    }

    .profile-alert {
        padding: 13px 18px;
        border-radius: 9px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .profile-alert-success {
        background: #e7f7ed;
        border: 1px solid #b8e5c7;
        color: #26734d;
    }

    .profile-alert-danger {
        background: #fdeaea;
        border: 1px solid #f2b8b8;
        color: #a12b2b;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(320px, 1fr);
        gap: 24px;
        align-items: start;
    }

    .profile-card {
        background: #ffffff;
        border: 1px solid #e0e6eb;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }

    .profile-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #e8edf1;
        background: #ffffff;
    }

    .profile-card-header h3 {
        margin: 0;
        color: #263b50;
        font-size: 19px;
        font-weight: 700;
    }

    .profile-card-body {
        padding: 22px;
    }

    .profile-form-group {
        margin-bottom: 18px;
    }

    .profile-form-label {
        display: block;
        margin-bottom: 7px;
        font-size: 14px;
        font-weight: 600;
        color: #34495e;
    }

    .profile-form-control {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #cbd5df;
        border-radius: 7px;
        background: #ffffff;
        color: #263238;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
        transition: 0.2s;
    }

    .profile-form-control:focus {
        border-color: #3b8dcc;
        box-shadow: 0 0 0 3px rgba(59, 141, 204, 0.12);
    }

    textarea.profile-form-control {
        resize: vertical;
        min-height: 100px;
    }

    .profile-btn {
        border: none;
        border-radius: 7px;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .profile-btn-primary {
        background: #3182bd;
        color: white;
    }

    .profile-btn-primary:hover {
        background: #276b9c;
    }

    .profile-account {
        display: flex;
        align-items: center;
        gap: 17px;
    }

    .profile-avatar {
        width: 82px;
        height: 82px;
        min-width: 82px;
        border-radius: 50%;
        background: #318dcc;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
    }

    .profile-account-name {
        color: #263b50;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .profile-account-email {
        color: #718096;
        font-size: 14px;
        margin-bottom: 9px;
    }

    .profile-badge {
        display: inline-block;
        background: #318dcc;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .password-card {
        margin-top: 24px;
    }

    .password-note {
        color: #718096;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .password-divider {
        height: 1px;
        background: #e8edf1;
        margin: 20px 0;
    }

    @media (max-width: 900px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="profile-page">

    {{-- BREADCRUMB --}}
    <div class="profile-breadcrumb">
        🏠 &nbsp; Admin &nbsp;›&nbsp;
        <span class="active">Profil</span>
    </div>

    {{-- JUDUL --}}
    <h1 class="profile-title">
        Profil Admin
    </h1>

    <p class="profile-subtitle">
        Informasi akun administrator SIPMAS.
    </p>


    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="profile-alert profile-alert-success">
            {{ session('success') }}
        </div>
    @endif


    {{-- ERROR --}}
    @if(session('error'))
        <div class="profile-alert profile-alert-danger">
            {{ session('error') }}
        </div>
    @endif


    @if($errors->any())
        <div class="profile-alert profile-alert-danger">
            <strong>Terjadi kesalahan:</strong>

            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="profile-grid">

        {{-- ==========================================
             KOLOM KIRI
        =========================================== --}}
        <div>

            {{-- INFORMASI PROFIL --}}
            <div class="profile-card">

                <div class="profile-card-header">
                    <h3>
                        Informasi Profil
                    </h3>
                </div>

                <div class="profile-card-body">

                    <form
                        action="{{ route('admin.profil.update') }}"
                        method="POST"
                    >

                        @csrf
                        @method('PUT')


                        {{-- NAMA LENGKAP --}}
                        <div class="profile-form-group">

                            <label class="profile-form-label">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="nama_lengkap"
                                class="profile-form-control"
                                value="{{ old('nama_lengkap', $admin->nama_lengkap ?? '') }}"
                                required
                            >

                        </div>


                        {{-- EMAIL --}}
                        <div class="profile-form-group">

                            <label class="profile-form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="profile-form-control"
                                value="{{ old('email', $admin->email ?? '') }}"
                                required
                            >

                        </div>


                        {{-- NOMOR HP --}}
                        <div class="profile-form-group">

                            <label class="profile-form-label">
                                Nomor HP
                            </label>

                            <input
                                type="text"
                                name="no_hp"
                                class="profile-form-control"
                                value="{{ old('no_hp', $admin->no_hp ?? '') }}"
                            >

                        </div>


                        {{-- ALAMAT --}}
                        <div class="profile-form-group">

                            <label class="profile-form-label">
                                Alamat
                            </label>

                            <textarea
                                name="alamat"
                                class="profile-form-control"
                                rows="4"
                            >{{ old('alamat', $admin->alamat ?? '') }}</textarea>

                        </div>


                        <button
                            type="submit"
                            class="profile-btn profile-btn-primary"
                        >
                            Simpan Perubahan
                        </button>

                    </form>

                </div>

            </div>

        </div>


        {{-- ==========================================
             KOLOM KANAN
        =========================================== --}}
        <div>

            {{-- INFORMASI AKUN --}}
            <div class="profile-card">

                <div class="profile-card-body">

                    <div class="profile-account">

                        <div class="profile-avatar">
                            {{ strtoupper(substr($admin->nama_lengkap ?? 'AD', 0, 2)) }}
                        </div>

                        <div>

                            <div class="profile-account-name">
                                {{ $admin->nama_lengkap ?? 'Admin SIPMAS' }}
                            </div>

                            <div class="profile-account-email">
                                {{ $admin->email ?? '-' }}
                            </div>

                            <span class="profile-badge">
                                ADMIN
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            {{-- UBAH PASSWORD --}}
            <div class="profile-card password-card">

                <div class="profile-card-header">
                    <h3>
                        Ubah Password
                    </h3>
                </div>

                <div class="profile-card-body">

                    <p class="password-note">
                        Gunakan password baru yang mudah diingat tetapi tetap aman.
                    </p>

                    <form
                        action="{{ route('admin.profil.password') }}"
                        method="POST"
                    >

                        @csrf
                        @method('PUT')


                        {{-- PASSWORD LAMA --}}
                        <div class="profile-form-group">

                            <label class="profile-form-label">
                                Password Lama
                            </label>

                            <input
                                type="password"
                                name="password_lama"
                                class="profile-form-control"
                                required
                            >

                        </div>


                        {{-- PASSWORD BARU --}}
                        <div class="profile-form-group">

                            <label class="profile-form-label">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                name="password_baru"
                                class="profile-form-control"
                                required
                            >

                        </div>


                        {{-- KONFIRMASI PASSWORD --}}
                        <div class="profile-form-group">

                            <label class="profile-form-label">
                                Konfirmasi Password Baru
                            </label>

                            <input
                                type="password"
                                name="password_baru_confirmation"
                                class="profile-form-control"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            class="profile-btn profile-btn-primary"
                        >
                            Ubah Password
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection