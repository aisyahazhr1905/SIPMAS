@extends('layouts.warga')

@section('title', 'Profil Warga')

@section('content')

<style>
    .profile-wrapper {
        max-width: 1000px;
        margin: 0 auto;
    }

    .profile-header {
        margin-bottom: 20px;
    }

    .profile-header h1 {
        font-size: 22px;
        color: #253b51;
        margin-bottom: 6px;
    }

    .profile-header p {
        font-size: 13px;
        color: #8a9aaa;
    }

    .alert-success {
        background: #e6f7ef;
        color: #19744c;
        border: 1px solid #bde8d2;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-error {
        background: #fff0f0;
        color: #b42318;
        border: 1px solid #f2c5c5;
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .profile-card {
        background: white;
        border: 1px solid #dce5ec;
        border-radius: 10px;
        padding: 22px;
    }

    .profile-card.full {
        grid-column: 1 / -1;
    }

    .card-title {
        font-size: 16px;
        font-weight: 700;
        color: #253b51;
        margin-bottom: 5px;
    }

    .card-description {
        font-size: 12px;
        color: #8a9aaa;
        margin-bottom: 20px;
    }

    .profile-avatar {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        background: #e5eef7;
        color: #23669b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .profile-name {
        font-size: 18px;
        font-weight: 700;
        color: #253b51;
    }

    .profile-role {
        font-size: 12px;
        color: #8a9aaa;
        margin-top: 4px;
    }

    .info-list {
        margin-top: 20px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 11px 0;
        border-bottom: 1px solid #edf1f5;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        font-size: 12px;
        color: #8a9aaa;
    }

    .info-value {
        font-size: 12px;
        color: #344a5f;
        font-weight: 600;
        text-align: right;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        margin-bottom: 7px;
        font-size: 12px;
        font-weight: 600;
        color: #344a5f;
    }

    .form-control {
        width: 100%;
        border: 1px solid #d7e1ea;
        border-radius: 7px;
        padding: 10px 12px;
        font-size: 12px;
        color: #344a5f;
        outline: none;
        background: white;
    }

    .form-control:focus {
        border-color: #23669b;
        box-shadow: 0 0 0 2px rgba(35, 102, 155, .08);
    }

    textarea.form-control {
        min-height: 90px;
        resize: vertical;
    }

    .error-text {
        display: block;
        margin-top: 5px;
        font-size: 11px;
        color: #d33f3f;
    }

    .button {
        border: none;
        border-radius: 7px;
        padding: 10px 17px;
        background: #23669b;
        color: white;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .button:hover {
        background: #1d5784;
    }

    .password-note {
        background: #f4f8fc;
        border: 1px solid #dce8f2;
        border-radius: 7px;
        padding: 10px 12px;
        margin-bottom: 17px;
        color: #6f8191;
        font-size: 11px;
        line-height: 1.5;
    }

    @media (max-width: 800px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }

        .profile-card.full {
            grid-column: auto;
        }
    }
</style>

<div class="profile-wrapper">

    <div class="profile-header">
        <h1>Profil Saya</h1>
        <p>Kelola informasi pribadi dan keamanan akun Anda.</p>
    </div>

    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    {{-- ERROR --}}
    @if($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan:</strong>

            <ul style="margin: 7px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="profile-grid">

        {{-- INFORMASI AKUN --}}
        <div class="profile-card">

            <div class="profile-avatar">
                {{ strtoupper(substr($warga->nama ?? 'W', 0, 1)) }}
            </div>

            <div class="profile-name">
                {{ $warga->nama ?? '-' }}
            </div>

            <div class="profile-role">
                Warga Kelurahan Sungai Bangek
            </div>

            <div class="info-list">

                <div class="info-item">
                    <span class="info-label">
                        Email
                    </span>

                    <span class="info-value">
                        {{ $warga->email ?? '-' }}
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">
                        No. HP
                    </span>

                    <span class="info-value">
                        {{ $warga->no_hp ?? '-' }}
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">
                        NIK
                    </span>

                    <span class="info-value">
                        {{ $warga->nik ?? '-' }}
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">
                        Username
                    </span>

                    <span class="info-value">
                        {{ $warga->username ?? '-' }}
                    </span>
                </div>

            </div>

        </div>

        {{-- EDIT PROFIL --}}
        <div class="profile-card">

            <div class="card-title">
                Informasi Pribadi
            </div>

            <div class="card-description">
                Perbarui informasi pribadi Anda.
            </div>

            <form
                action="{{ route('warga.profil.update') }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="form-group">

                    <label class="form-label">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="{{ old('nama', $warga->nama ?? '') }}"
                        required
                    >

                    @error('nama')
                        <span class="error-text">{{ $message }}</span>
                    @enderror

                </div>

                <div class="form-group">

                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $warga->email ?? '') }}"
                        required
                    >

                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror

                </div>

                <div class="form-group">

                    <label class="form-label">
                        No. HP
                    </label>

                    <input
                        type="text"
                        name="no_hp"
                        class="form-control"
                        value="{{ old('no_hp', $warga->no_hp ?? '') }}"
                    >

                    @error('no_hp')
                        <span class="error-text">{{ $message }}</span>
                    @enderror

                </div>

                <div class="form-group">

                    <label class="form-label">
                        Alamat
                    </label>

                    <textarea
                        name="alamat"
                        class="form-control"
                    >{{ old('alamat', $warga->alamat ?? '') }}</textarea>

                    @error('alamat')
                        <span class="error-text">{{ $message }}</span>
                    @enderror

                </div>

                <button type="submit" class="button">
                    Simpan Perubahan
                </button>

            </form>

        </div>

        {{-- PASSWORD --}}
        <div class="profile-card full">

            <div class="card-title">
                Keamanan Akun
            </div>

            <div class="card-description">
                Ubah password akun Anda secara berkala untuk menjaga keamanan akun.
            </div>

            <div class="password-note">
                Password baru harus memiliki minimal 8 karakter.
            </div>

            <form
                action="{{ route('warga.profil.password') }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="profile-grid">

                    <div class="form-group">

                        <label class="form-label">
                            Password Lama
                        </label>

                        <input
                            type="password"
                            name="password_lama"
                            class="form-control"
                            required
                        >

                        @error('password_lama')
                            <span class="error-text">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="form-group">

                        <label class="form-label">
                            Password Baru
                        </label>

                        <input
                            type="password"
                            name="password_baru"
                            class="form-control"
                            required
                        >

                        @error('password_baru')
                            <span class="error-text">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="form-group">

                        <label class="form-label">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            name="password_baru_confirmation"
                            class="form-control"
                            required
                        >

                    </div>

                </div>

                <button type="submit" class="button">
                    Ubah Password
                </button>

            </form>

        </div>

    </div>

</div>

@endsection