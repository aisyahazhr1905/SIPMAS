@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')

<style>
    .kategori-page {
        padding: 28px 30px 40px;
    }

    .breadcrumb-kategori {
        font-size: 14px;
        color: #7b8794;
        margin-bottom: 18px;
    }

    .breadcrumb-kategori .active {
        color: #263238;
        font-weight: 600;
    }

    .kategori-title {
        font-size: 34px;
        line-height: 1.2;
        font-weight: 700;
        color: #173f63;
        margin: 0 0 5px;
    }

    .kategori-description {
        color: #718096;
        font-size: 16px;
        margin-bottom: 26px;
    }

    .kategori-card {
        background: #ffffff;
        border: 1px solid #e3e9ef;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .kategori-card-header {
        padding: 22px 26px;
        border-bottom: 1px solid #e5e7eb;
    }

    .kategori-card-header h4 {
        margin: 0;
        color: #173f63;
        font-size: 20px;
        font-weight: 700;
    }

    .kategori-card-header p {
        margin: 6px 0 0;
        color: #718096;
        font-size: 14px;
    }

    .kategori-card-body {
        padding: 28px 30px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-label-kategori {
        display: block;
        margin-bottom: 8px;
        color: #263b53;
        font-size: 14px;
        font-weight: 600;
    }

    .required {
        color: #dc3545;
    }

    .form-control-kategori,
    .form-select-kategori {
        width: 100%;
        min-height: 44px;
        padding: 9px 13px;
        border: 1px solid #cfd8e3;
        border-radius: 8px;
        background: #ffffff;
        color: #263238;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
        transition: 0.2s ease;
    }

    .form-control-kategori:focus,
    .form-select-kategori:focus {
        border-color: #2f8ac4;
        box-shadow: 0 0 0 3px rgba(47, 138, 196, 0.12);
    }

    textarea.form-control-kategori {
        min-height: 120px;
        resize: vertical;
    }

    .form-help {
        display: block;
        margin-top: 6px;
        color: #8995a3;
        font-size: 12px;
    }

    .button-area {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 22px;
        margin-top: 8px;
        border-top: 1px solid #e5e7eb;
    }

    .btn-kategori {
        min-width: 120px;
        min-height: 42px;
        padding: 8px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .btn-simpan {
        border: none;
        background: #2f8ac4;
        color: #ffffff;
    }

    .btn-simpan:hover {
        background: #2479ae;
        color: #ffffff;
    }

    .btn-batal {
        background: #f1f4f7;
        color: #425466;
        border: 1px solid #d9e0e7;
    }

    .btn-batal:hover {
        background: #e5eaf0;
        color: #263238;
    }

    .alert-kategori {
        border-radius: 9px;
        padding: 13px 16px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-danger-kategori {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #b42318;
    }

    .alert-danger-kategori ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    @media (max-width: 768px) {

        .kategori-page {
            padding: 20px;
        }

        .kategori-title {
            font-size: 28px;
        }

        .kategori-card-body {
            padding: 22px;
        }

        .button-area {
            flex-direction: column-reverse;
        }

        .btn-kategori {
            width: 100%;
        }
    }
</style>


<div class="kategori-page">

    {{-- BREADCRUMB --}}
    <div class="breadcrumb-kategori">

        🏠 &nbsp; Admin
        &nbsp;›&nbsp;
        Kategori
        &nbsp;›&nbsp;

        <span class="active">
            Edit Kategori
        </span>

    </div>


    {{-- JUDUL --}}
    <h1 class="kategori-title">
        Edit Kategori
    </h1>

    <p class="kategori-description">
        Perbarui informasi kategori pengaduan yang terdapat di dalam sistem SIPMAS.
    </p>


    {{-- ERROR --}}
    @if($errors->any())

        <div class="alert-kategori alert-danger-kategori">

            <strong>
                Terdapat kesalahan pada data:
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


    {{-- FORM --}}
    <div class="kategori-card">

        {{-- HEADER --}}
        <div class="kategori-card-header">

            <h4>
                Form Edit Kategori
            </h4>

            <p>
                Silakan perbarui data kategori kemudian simpan perubahan.
            </p>

        </div>


        {{-- BODY --}}
        <div class="kategori-card-body">

            <form
                action="{{ route('admin.kategori.update', $kategori->id_kategori ?? $kategori->id) }}"
                method="POST"
            >

                @csrf

                @method('PUT')


                {{-- NAMA KATEGORI --}}
                <div class="form-group">

                    <label
                        for="nama_kategori"
                        class="form-label-kategori"
                    >
                        Nama Kategori
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_kategori"
                        name="nama_kategori"
                        class="form-control-kategori"
                        value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                        placeholder="Masukkan nama kategori"
                        required
                    >

                    <small class="form-help">
                        Masukkan nama kategori pengaduan.
                    </small>

                </div>


                {{-- DESKRIPSI --}}
                <div class="form-group">

                    <label
                        for="deskripsi"
                        class="form-label-kategori"
                    >
                        Deskripsi
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        class="form-control-kategori"
                        placeholder="Masukkan deskripsi kategori"
                    >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

                    <small class="form-help">
                        Jelaskan secara singkat mengenai kategori pengaduan ini.
                    </small>

                </div>


                {{-- BUTTON --}}
                <div class="button-area">

                    <a
                        href="{{ route('admin.kategori.index') }}"
                        class="btn-kategori btn-batal"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn-kategori btn-simpan"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection