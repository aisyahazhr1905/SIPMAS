@extends('layouts.admin')

@section('title', 'Tambah Data Seksi')

@section('breadcrumb')
    <span>Admin</span>
    <span>›</span>
    <strong>Tambah Data Seksi</strong>
@endsection

@section('content')

<style>
    .page-title {
        margin-bottom: 25px;
    }

    .page-title h1 {
        margin: 0 0 5px 0;
        font-size: 34px;
        font-weight: 700;
        color: #17324d;
    }

    .page-title p {
        margin: 0;
        font-size: 18px;
        color: #263746;
    }

    .form-container {
        max-width: 800px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 16px;
        font-weight: 700;
        color: #17324d;
    }

    .form-control {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border: 1px solid #d5dce2;
        border-radius: 7px;
        background: #fff;
        font-size: 16px;
        color: #263746;
        outline: none;
    }

    .form-control:focus {
        border-color: #3d8ac7;
        box-shadow: 0 0 0 2px rgba(61, 138, 199, 0.12);
    }

    .form-help {
        display: block;
        margin-top: 7px;
        color: #8b98a5;
        font-size: 14px;
    }

    .form-actions {
        border-top: 1px solid #e1e6ea;
        margin-top: 30px;
        padding-top: 22px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    .btn-kembali {
        display: inline-block;
        padding: 10px 18px;
        border: 1px solid #d5dce2;
        border-radius: 7px;
        background: #fff;
        color: #65717c;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-simpan {
        padding: 10px 20px;
        border: none;
        border-radius: 7px;
        background: #15945f;
        color: white;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-simpan:hover {
        background: #117b50;
    }

    .error-message {
        color: #c62828;
        font-size: 14px;
        margin-top: 5px;
    }
</style>

<div class="page-title">

    <h1>Tambah Data Seksi</h1>

    <p>
        Tambahkan data seksi dan penanggung jawab ke dalam sistem SIPMAS.
    </p>

</div>


<div class="form-container">

    <form
        action="{{ route('admin.seksi.store') }}"
        method="POST"
    >

        @csrf

        {{-- Nama Seksi --}}
        <div class="form-group">

            <label for="nama_seksi">
                Nama Seksi
            </label>

            <input
                type="text"
                id="nama_seksi"
                name="nama_seksi"
                class="form-control"
                value="{{ old('nama_seksi') }}"
                placeholder="Masukkan nama seksi"
                required
            >

            @error('nama_seksi')
                <div class="error-message">
                    {{ $message }}
                </div>
            @enderror

            <span class="form-help">
                Masukkan nama seksi.
            </span>

        </div>


        {{-- Penanggung Jawab --}}
        <div class="form-group">

            <label for="penanggung_jawab">
                Penanggung Jawab
            </label>

            <input
                type="text"
                id="penanggung_jawab"
                name="penanggung_jawab"
                class="form-control"
                value="{{ old('penanggung_jawab') }}"
                placeholder="Masukkan nama penanggung jawab"
                required
            >

            @error('penanggung_jawab')
                <div class="error-message">
                    {{ $message }}
                </div>
            @enderror

            <span class="form-help">
                Masukkan nama penanggung jawab seksi.
            </span>

        </div>


        {{-- Tombol --}}
        <div class="form-actions">

            <a
                href="{{ route('admin.seksi.index') }}"
                class="btn-kembali"
            >
                Kembali
            </a>

            <button
                type="submit"
                class="btn-simpan"
            >
                Simpan Data Seksi
            </button>

        </div>

    </form>

</div>

@endsection