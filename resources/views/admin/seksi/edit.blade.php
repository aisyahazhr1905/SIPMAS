@extends('layouts.admin')

@section('title', 'Edit Data Seksi')

@section('content')

<style>

    .edit-seksi-page {
        padding: 25px 20px 40px;
    }


    .edit-header {
        margin-bottom: 25px;
    }


    .edit-title {
        margin: 0;

        color: #19324d;

        font-size: 32px;

        font-weight: 700;
    }


    .edit-description {
        margin-top: 7px;

        color: #536579;

        font-size: 16px;
    }


    .edit-card {
        width: 100%;

        max-width: 800px;

        background: #ffffff;

        border: 1px solid #e4eaf0;

        border-radius: 10px;

        padding: 28px;
    }


    .form-group {
        margin-bottom: 20px;
    }


    .form-label {
        display: block;

        margin-bottom: 8px;

        color: #263b52;

        font-size: 14px;

        font-weight: 600;
    }


    .form-control {
        width: 100%;

        box-sizing: border-box;

        padding: 11px 13px;

        border: 1px solid #d5dde5;

        border-radius: 8px;

        background: #ffffff;

        color: #334155;

        font-size: 14px;

        outline: none;

        transition: 0.2s;
    }


    .form-control:focus {
        border-color: #63318f;

        box-shadow: 0 0 0 3px rgba(99, 49, 143, 0.10);
    }


    .form-error {
        margin-top: 6px;

        color: #dc2626;

        font-size: 13px;
    }


    .form-actions {
        display: flex;

        gap: 10px;

        margin-top: 25px;
    }


    .btn-kembali {
        display: inline-flex;

        align-items: center;

        justify-content: center;

        padding: 10px 18px;

        border-radius: 8px;

        background: #ffffff;

        border: 1px solid #d1d5db;

        color: #4b5563;

        text-decoration: none;

        font-size: 14px;

        font-weight: 600;
    }


    .btn-kembali:hover {
        background: #f3f4f6;
    }


    .btn-simpan {
        display: inline-flex;

        align-items: center;

        justify-content: center;

        padding: 10px 18px;

        border-radius: 8px;

        background: #63318f;

        border: 1px solid #63318f;

        color: #ffffff;

        font-size: 14px;

        font-weight: 600;

        cursor: pointer;
    }


    .btn-simpan:hover {
        background: #512773;

        border-color: #512773;
    }

</style>


<div class="edit-seksi-page">


    {{-- HEADER --}}

    <div class="edit-header">

        <h1 class="edit-title">
            Edit Data Seksi
        </h1>

        <p class="edit-description">
            Perbarui informasi seksi dan penanggung jawab.
        </p>

    </div>


    {{-- FORM --}}

    <div class="edit-card">

        <form action="{{ route('admin.seksi.update', $seksi->id_seksi) }}"
              method="POST">

            @csrf

            @method('PUT')


            {{-- NAMA SEKSI --}}

            <div class="form-group">

                <label for="nama_seksi"
                       class="form-label">

                    Nama Seksi

                </label>

                <input type="text"
                       id="nama_seksi"
                       name="nama_seksi"
                       class="form-control"
                       value="{{ old('nama_seksi', $seksi->nama_seksi) }}"
                       placeholder="Masukkan nama seksi"
                       required>

                @error('nama_seksi')

                    <div class="form-error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- PENANGGUNG JAWAB --}}

            <div class="form-group">

                <label for="penanggung_jawab"
                       class="form-label">

                    Penanggung Jawab

                </label>

                <input type="text"
                       id="penanggung_jawab"
                       name="penanggung_jawab"
                       class="form-control"
                       value="{{ old('penanggung_jawab', $seksi->penanggung_jawab) }}"
                       placeholder="Masukkan penanggung jawab"
                       required>

                @error('penanggung_jawab')

                    <div class="form-error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- BUTTON --}}

            <div class="form-actions">

                <a href="{{ route('admin.seksi.index') }}"
                   class="btn-kembali">

                    Kembali

                </a>


                <button type="submit"
                        class="btn-simpan">

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection