@extends('layouts.admin')

@section('title', 'Tambah Pengguna')

@section('content')

<style>
    .page-content {
        padding: 28px 30px 40px;
    }

    .breadcrumb-custom {
        font-size: 14px;
        color: #7b8794;
        margin-bottom: 18px;
    }

    .breadcrumb-custom span {
        color: #263238;
        font-weight: 600;
    }

    .page-title {
        font-size: 34px;
        font-weight: 700;
        color: #173f63;
        margin-bottom: 4px;
        line-height: 1.2;
    }

    .page-description {
        font-size: 16px;
        color: #718096;
        margin-bottom: 26px;
    }

    .form-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e4eaf0;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .form-card-header {
        padding: 22px 26px;
        border-bottom: 1px solid #e5e7eb;
        background: #ffffff;
    }

    .form-card-header h4 {
        margin: 0;
        color: #173f63;
        font-size: 20px;
        font-weight: 700;
    }

    .form-card-header p {
        margin: 6px 0 0;
        color: #718096;
        font-size: 14px;
    }

    .form-card-body {
        padding: 28px 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label-custom {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #263b53;
    }

    .required {
        color: #dc3545;
    }

    .form-control-custom,
    .form-select-custom {
        width: 100%;
        height: 44px;
        padding: 9px 13px;
        border: 1px solid #cfd8e3;
        border-radius: 8px;
        background: #ffffff;
        color: #263238;
        font-size: 14px;
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    textarea.form-control-custom {
        height: auto;
        min-height: 100px;
        resize: vertical;
    }

    .form-control-custom:focus,
    .form-select-custom:focus {
        border-color: #2f8ac4;
        box-shadow: 0 0 0 3px rgba(47, 138, 196, 0.12);
    }

    .form-control-custom::placeholder {
        color: #9aa5b1;
    }

    .form-help {
        display: block;
        margin-top: 6px;
        color: #8995a3;
        font-size: 12px;
    }

    .password-section {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid #e5e7eb;
    }

    .password-title {
        font-size: 17px;
        font-weight: 700;
        color: #173f63;
        margin-bottom: 18px;
    }

    .button-area {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding-top: 22px;
        margin-top: 8px;
        border-top: 1px solid #e5e7eb;
    }

    .btn-custom {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 125px;
        height: 42px;
        padding: 8px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-primary-custom {
        background: #2f8ac4;
        color: white;
    }

    .btn-primary-custom:hover {
        background: #2479ae;
        color: white;
    }

    .btn-secondary-custom {
        background: #f1f4f7;
        color: #425466;
        border: 1px solid #d9e0e7;
    }

    .btn-secondary-custom:hover {
        background: #e5eaf0;
        color: #263238;
    }

    .alert-custom {
        border-radius: 9px;
        padding: 13px 16px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-danger-custom {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #b42318;
    }

    .alert-danger-custom ul {
        margin: 0;
        padding-left: 20px;
    }

    .row-form {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
    }

    @media (max-width: 900px) {
        .page-content {
            padding: 20px;
        }

        .row-form {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .page-title {
            font-size: 28px;
        }
    }

    @media (max-width: 576px) {
        .page-content {
            padding: 16px;
        }

        .form-card-body {
            padding: 20px;
        }

        .button-area {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .btn-custom {
            width: 100%;
        }
    }
</style>


<div class="page-content">

    {{-- BREADCRUMB --}}
    <div class="breadcrumb-custom">
        🏠 &nbsp; Admin
        &nbsp;›&nbsp;
        <span>Tambah Pengguna</span>
    </div>


    {{-- JUDUL --}}
    <div>
        <h1 class="page-title">
            Tambah Pengguna
        </h1>

        <p class="page-description">
            Tambahkan pengguna baru dan tentukan hak aksesnya dalam sistem SIPMAS.
        </p>
    </div>


    {{-- ERROR --}}
    @if($errors->any())

        <div class="alert-custom alert-danger-custom">

            <strong>
                Terdapat kesalahan pada data:
            </strong>

            <ul class="mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    {{-- FORM CARD --}}
    <div class="form-card">

        {{-- HEADER --}}
        <div class="form-card-header">

            <h4>
                Form Data Pengguna
            </h4>

            <p>
                Lengkapi data pengguna yang akan ditambahkan ke dalam sistem.
            </p>

        </div>


        {{-- BODY --}}
        <div class="form-card-body">

            <form
                action="{{ route('admin.pengguna.store') }}"
                method="POST"
            >

                @csrf


                {{-- BARIS 1 --}}
                <div class="row-form">

                    {{-- NAMA --}}
                    <div class="form-group">

                        <label
                            for="nama_lengkap"
                            class="form-label-custom"
                        >
                            Nama Lengkap
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="nama_lengkap"
                            name="nama_lengkap"
                            class="form-control-custom"
                            value="{{ old('nama_lengkap') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >

                    </div>


                    {{-- NIK --}}
                    <div class="form-group">

                        <label
                            for="nik"
                            class="form-label-custom"
                        >
                            NIK
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="nik"
                            name="nik"
                            class="form-control-custom"
                            value="{{ old('nik') }}"
                            placeholder="Masukkan NIK"
                            required
                        >

                    </div>

                </div>


                {{-- BARIS 2 --}}
                <div class="row-form">

                    {{-- EMAIL --}}
                    <div class="form-group">

                        <label
                            for="email"
                            class="form-label-custom"
                        >
                            Email
                            <span class="required">*</span>
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control-custom"
                            value="{{ old('email') }}"
                            placeholder="contoh@email.com"
                            required
                        >

                    </div>


                    {{-- NO HP --}}
                    <div class="form-group">

                        <label
                            for="no_hp"
                            class="form-label-custom"
                        >
                            Nomor HP
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="no_hp"
                            name="no_hp"
                            class="form-control-custom"
                            value="{{ old('no_hp') }}"
                            placeholder="Masukkan nomor HP"
                            required
                        >

                    </div>

                </div>


                {{-- ALAMAT --}}
                <div class="form-group">

                    <label
                        for="alamat"
                        class="form-label-custom"
                    >
                        Alamat
                        <span class="required">*</span>
                    </label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        class="form-control-custom"
                        rows="4"
                        placeholder="Masukkan alamat lengkap"
                        required
                    >{{ old('alamat') }}</textarea>

                </div>


                {{-- ROLE --}}
                <div class="form-group">

                    <label
                        for="role"
                        class="form-label-custom"
                    >
                        Role / Hak Akses
                        <span class="required">*</span>
                    </label>

                    <select
                        id="role"
                        name="role"
                        class="form-select-custom"
                        required
                    >

                        <option value="">
                            -- Pilih Role --
                        </option>

                        <option
                            value="admin"
                            {{ old('role') == 'admin' ? 'selected' : '' }}
                        >
                            Admin
                        </option>

                        <option
                            value="petugas"
                            {{ old('role') == 'petugas' ? 'selected' : '' }}
                        >
                            Petugas
                        </option>

                        <option
                            value="lurah"
                            {{ old('role') == 'lurah' ? 'selected' : '' }}
                        >
                            Lurah
                        </option>

                        <option
                            value="warga"
                            {{ old('role') == 'warga' ? 'selected' : '' }}
                        >
                            Warga
                        </option>

                    </select>

                    <small class="form-help">
                        Pilih hak akses sesuai dengan peran pengguna.
                    </small>

                </div>


                {{-- PASSWORD --}}
                <div class="password-section">

                    <div class="password-title">
                        Keamanan Akun
                    </div>


                    {{-- PASSWORD --}}
                    <div class="row-form">

                        <div class="form-group">

                            <label
                                for="password"
                                class="form-label-custom"
                            >
                                Password
                                <span class="required">*</span>
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control-custom"
                                placeholder="Masukkan password"
                                required
                            >

                            <small class="form-help">
                                Password minimal 6 karakter.
                            </small>

                        </div>


                        {{-- KONFIRMASI PASSWORD --}}
                        <div class="form-group">

                            <label
                                for="password_confirmation"
                                class="form-label-custom"
                            >
                                Konfirmasi Password
                                <span class="required">*</span>
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control-custom"
                                placeholder="Masukkan kembali password"
                                required
                            >

                        </div>

                    </div>

                </div>


                {{-- BUTTON --}}
                <div class="button-area">

                    <a
                        href="{{ route('admin.pengguna.index') }}"
                        class="btn-custom btn-secondary-custom"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn-custom btn-primary-custom"
                    >
                        +&nbsp; Simpan Pengguna
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection