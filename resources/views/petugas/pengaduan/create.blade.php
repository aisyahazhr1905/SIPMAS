@extends('petugas.petugas')

@section('title', 'Input Pengaduan')

@section('content')

<style>
    .input-page {
        max-width: 100%;
        padding: 0 4px 35px;
    }

    .page-title {
        margin-bottom: 22px;
    }

    .page-title h1 {
        margin: 0 0 5px;
        color: #173d60;
        font-size: 30px;
        line-height: 1.2;
        font-weight: 700;
    }

    .page-title p {
        margin: 0;
        color: #7892aa;
        font-size: 15px;
    }

    .main-card {
        background: #fff;
        border: 1px solid #d9e5ef;
        border-radius: 12px;
        overflow: hidden;
    }

    .section {
        padding: 24px 28px;
    }

    .section + .section {
        border-top: 1px solid #e4ecf3;
    }

    .section-title {
        margin: 0 0 22px;
        color: #234765;
        font-size: 20px;
        font-weight: 700;
    }

    .fields-3 {
        display: grid;
        grid-template-columns: 1.35fr 1fr 1fr;
        gap: 16px;
    }

    .fields-4 {
        display: grid;
        grid-template-columns: 1fr 1fr 1.25fr 1fr;
        gap: 16px;
    }

    .field {
        min-width: 0;
    }

    .field label {
        display: block;
        margin: 0 0 7px;
        color: #294b68;
        font-size: 14px;
        font-weight: 600;
    }

    .required {
        color: #e45454;
    }

    .control {
        width: 100%;
        height: 42px;
        box-sizing: border-box;
        border: 1px solid #d2dfeb;
        border-radius: 7px;
        background: #fff;
        color: #294b68;
        font-family: inherit;
        font-size: 14px;
        padding: 0 13px;
        outline: none;
        transition: border .2s, box-shadow .2s;
    }

    .control:focus {
        border-color: #4385ba;
        box-shadow: 0 0 0 3px rgba(67, 133, 186, .10);
    }

    .control::placeholder {
        color: #9aabbc;
    }

    textarea.control {
        height: 88px;
        padding: 11px 13px;
        resize: vertical;
    }

    .readonly {
        background: #f5f8fb;
        color: #7890a6;
    }

    .full {
        grid-column: 1 / -1;
    }

    .lower-grid {
        display: grid;
        grid-template-columns: 1.45fr 1fr;
        gap: 16px;
        margin-top: 16px;
    }

    .channel-options {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        height: 42px;
        border: 1px solid #d2dfeb;
        border-radius: 7px;
        overflow: hidden;
    }

    .channel-option {
        position: relative;
    }

    .channel-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .channel-option label {
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        cursor: pointer;
        color: #71899e;
        background: #fff;
        border-right: 1px solid #d2dfeb;
        font-size: 13px;
        font-weight: 600;
        box-sizing: border-box;
    }

    .channel-option:last-child label {
        border-right: 0;
    }

    .channel-option input:checked + label {
        color: #fff;
        background: #3d83ba;
    }

    .radio-dot {
        width: 9px;
        height: 9px;
        border: 2px solid currentColor;
        border-radius: 50%;
        box-sizing: border-box;
    }

    .upload-box {
        height: 42px;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        border: 1px dashed #c5d5e2;
        border-radius: 7px;
        padding: 0 10px;
        background: #fbfcfd;
    }

    .upload-box input {
        width: 100%;
        font-family: inherit;
        color: #728ba0;
        font-size: 12px;
    }

    .upload-help {
        margin-top: 5px;
        color: #98aaba;
        font-size: 10px;
    }

    .footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 17px 28px;
        border-top: 1px solid #e4ecf3;
        background: #fbfcfd;
    }

    .btn {
        height: 42px;
        padding: 0 22px;
        border-radius: 7px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-sizing: border-box;
    }

    .btn-cancel {
        color: #55718a;
        background: #fff;
        border: 1px solid #d2dfeb;
    }

    .btn-save {
        color: #fff;
        background: #3d83ba;
        border: 1px solid #3d83ba;
        min-width: 165px;
    }

    .btn-save:hover {
        background: #3378ae;
    }

    .error-box {
        margin-bottom: 18px;
        padding: 12px 15px;
        border-radius: 7px;
        background: #fff3f3;
        border: 1px solid #f0caca;
        color: #a53f3f;
        font-size: 13px;
    }

    .error-box ul {
        margin: 6px 0 0 18px;
        padding: 0;
    }

    .success-box {
        margin-bottom: 18px;
        padding: 12px 15px;
        border-radius: 7px;
        background: #eef9f1;
        border: 1px solid #c9e8d0;
        color: #327347;
        font-size: 13px;
    }

    @media (max-width: 1000px) {
        .fields-3,
        .fields-4,
        .lower-grid {
            grid-template-columns: 1fr;
        }

        .full {
            grid-column: auto;
        }
    }

    @media (max-width: 650px) {
        .section {
            padding: 20px 16px;
        }

        .footer {
            padding: 15px 16px;
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .btn {
            width: 100%;
        }

        .channel-options {
            grid-template-columns: 1fr;
            height: auto;
        }

        .channel-option label {
            border-right: 0;
            border-bottom: 1px solid #d2dfeb;
        }

        .channel-option:last-child label {
            border-bottom: 0;
        }
    }
</style>


<div class="input-page">

    <div class="page-title">
        <h1>Input Pengaduan Warga</h1>
        <p>Catat pengaduan warga yang datang langsung atau menghubungi kelurahan.</p>
    </div>


    {{-- PESAN ERROR --}}
    @if ($errors->any())
        <div class="error-box">
            <strong>Data belum dapat disimpan.</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- PESAN BERHASIL --}}
    @if (session('success'))
        <div class="success-box">
            {{ session('success') }}
        </div>
    @endif


    <form
        action="{{ route('petugas.pengaduan.store') }}"
        method="POST"
        enctype="multipart/form-data"
        id="form-pengaduan"
    >

        @csrf


        <div class="main-card">


            {{-- ========================================================= --}}
            {{-- DATA PELAPOR --}}
            {{-- ========================================================= --}}

            <section class="section">

                <h2 class="section-title">
                    Data pelapor
                </h2>


                <div class="fields-3">


                    {{-- NAMA --}}
                    <div class="field">

                        <label for="nama_pelapor">
                            Nama pelapor
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="nama_pelapor"
                            id="nama_pelapor"
                            class="control"
                            value="{{ old('nama_pelapor') }}"
                            placeholder="Nama lengkap"
                            maxlength="150"
                            required
                        >

                    </div>


                    {{-- NIK --}}
                    <div class="field">

                        <label for="nik_pelapor">
                            NIK
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="nik_pelapor"
                            id="nik_pelapor"
                            class="control"
                            value="{{ old('nik_pelapor') }}"
                            placeholder="NIK warga"
                            maxlength="30"
                            required
                        >

                    </div>


                    {{-- NO HP --}}
                    <div class="field">

                        <label for="no_hp_pelapor">
                            No. HP
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="no_hp_pelapor"
                            id="no_hp_pelapor"
                            class="control"
                            value="{{ old('no_hp_pelapor') }}"
                            placeholder="0812-xxx-3345"
                            maxlength="30"
                            required
                        >

                    </div>


                </div>

            </section>



            {{-- ========================================================= --}}
            {{-- ISI PENGADUAN --}}
            {{-- ========================================================= --}}

            <section class="section">

                <h2 class="section-title">
                    Isi pengaduan
                </h2>


                <div class="fields-4">


                    {{-- KATEGORI --}}
                    <div class="field">

                        <label for="id_kategori">
                            Kategori
                            <span class="required">*</span>
                        </label>

                        <select
                            name="id_kategori"
                            id="id_kategori"
                            class="control"
                            required
                        >

                            <option value="">
                                Pilih kategori
                            </option>

                            @foreach ($kategori as $item)

                                <option
                                    value="{{ $item->id_kategori }}"
                                    {{ old('id_kategori') == $item->id_kategori ? 'selected' : '' }}
                                >
                                    {{ $item->nama_kategori }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- RT RW --}}
                    <div class="field">

                        <label for="id_rt_rw">
                            RT / RW
                            <span class="required">*</span>
                        </label>

                        <select
                            name="id_rt_rw"
                            id="id_rt_rw"
                            class="control"
                            required
                        >

                            <option value="">
                                Pilih RT / RW
                            </option>

                            @foreach ($rtRw as $item)

                                <option
                                    value="{{ $item->id_rt_rw }}"
                                    {{ old('id_rt_rw') == $item->id_rt_rw ? 'selected' : '' }}
                                >

                                    RT {{ $item->no_rt }}
                                    /
                                    RW {{ $item->no_rw }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- LOKASI --}}
                    <div class="field">

                        <label for="lokasi_kejadian">
                            Lokasi kejadian
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="lokasi_kejadian"
                            id="lokasi_kejadian"
                            class="control"
                            value="{{ old('lokasi_kejadian') }}"
                            placeholder="Jl. Mawar No. 12"
                            maxlength="500"
                            required
                        >

                    </div>


                    {{-- TANGGAL --}}
                    <div class="field">

                        <label for="tgl_pengaduan">
                            Tanggal kejadian
                            <span class="required">*</span>
                        </label>

                        <input
                            type="date"
                            name="tgl_pengaduan"
                            id="tgl_pengaduan"
                            class="control"
                            value="{{ old('tgl_pengaduan', date('Y-m-d')) }}"
                            required
                        >

                    </div>


                    {{-- JUDUL --}}
                    <div class="field full">

                        <label for="judul">
                            Judul pengaduan
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="judul"
                            id="judul"
                            class="control"
                            value="{{ old('judul') }}"
                            placeholder="Pohon tumbang menutup jalan"
                            maxlength="150"
                            required
                        >

                    </div>


                    {{-- DESKRIPSI --}}
                    <div class="field full">

                        <label for="uraian">
                            Deskripsi
                            <span class="required">*</span>
                        </label>

                        <textarea
                            name="uraian"
                            id="uraian"
                            class="control"
                            placeholder="Jelaskan masalah secara singkat dan jelas..."
                            required
                        >{{ old('uraian') }}</textarea>

                    </div>

                </div>



                {{-- ===================================================== --}}
                {{-- SALURAN + FOTO --}}
                {{-- ===================================================== --}}

                <div class="lower-grid">


                    {{-- SALURAN --}}
                    <div class="field">

                        <label>
                            Saluran pengaduan
                            <span class="required">*</span>
                        </label>


                        <div class="channel-options">


                            <div class="channel-option">

                                <input
                                    type="radio"
                                    name="sumber_pengaduan"
                                    id="langsung"
                                    value="langsung"
                                    {{ old('sumber_pengaduan', 'langsung') === 'langsung' ? 'checked' : '' }}
                                >

                                <label for="langsung">

                                    <span class="radio-dot"></span>

                                    Langsung

                                </label>

                            </div>



                            <div class="channel-option">

                                <input
                                    type="radio"
                                    name="sumber_pengaduan"
                                    id="telepon"
                                    value="telepon"
                                    {{ old('sumber_pengaduan') === 'telepon' ? 'checked' : '' }}
                                >

                                <label for="telepon">

                                    <span class="radio-dot"></span>

                                    Telepon

                                </label>

                            </div>



                            <div class="channel-option">

                                <input
                                    type="radio"
                                    name="sumber_pengaduan"
                                    id="whatsapp"
                                    value="whatsapp"
                                    {{ old('sumber_pengaduan') === 'whatsapp' ? 'checked' : '' }}
                                >

                                <label for="whatsapp">

                                    <span class="radio-dot"></span>

                                    WhatsApp

                                </label>

                            </div>


                        </div>

                    </div>



                    {{-- FOTO --}}
                    <div class="field">

                        <label for="lampiran">
                            Lampiran foto
                        </label>


                        <div class="upload-box">

                            <input
                                type="file"
                                name="lampiran"
                                id="lampiran"
                                accept="image/jpeg,image/png,image/webp"
                            >

                        </div>


                        <div class="upload-help">
                            JPG, JPEG, PNG atau WEBP. Maksimal 5 MB.
                        </div>

                    </div>


                </div>

            </section>



            {{-- ========================================================= --}}
            {{-- TOMBOL --}}
            {{-- ========================================================= --}}

            <div class="footer">

                <a
                    href="{{ route('petugas.pengaduan.index') }}"
                    class="btn btn-cancel"
                >
                    Batal
                </a>


                <button
                    type="submit"
                    class="btn btn-save"
                    id="btn-simpan"
                >
                    Simpan &amp; Buat Tiket
                </button>

            </div>


        </div>

    </form>

</div>


@endsection