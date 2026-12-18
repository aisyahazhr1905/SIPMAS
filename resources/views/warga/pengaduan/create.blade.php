```blade
@extends('layouts.warga')

@section('title', 'Ajukan Pengaduan')

@section('content')

<div class="page-header">
    <div>
        <a
            href="{{ route('warga.dashboard') }}"
            class="back-link"
        >
            ← Kembali ke Beranda
        </a>

        <h1>Ajukan Pengaduan</h1>

        <p>
            Sampaikan permasalahan yang terjadi di lingkungan Anda.
        </p>
    </div>
</div>


@if($errors->any())

    <div class="alert-error">

        <strong>
            Pengaduan belum dapat dikirim.
        </strong>

        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif


<div class="form-card">

    <div class="form-header">

        <h2>
            Form Pengaduan Masyarakat
        </h2>

        <p>
            Isi data pengaduan dengan lengkap dan benar.
        </p>

    </div>


    <form
        action="{{ route('warga.pengaduan.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf


        {{-- JUDUL --}}
        <div class="form-group">

            <label for="judul">
                Judul Pengaduan
                <span>*</span>
            </label>

            <input
                type="text"
                id="judul"
                name="judul"
                value="{{ old('judul') }}"
                placeholder="Contoh: Lampu jalan mati di sekitar RT 02"
                maxlength="150"
                required
            >

            <small>
                Masukkan judul singkat yang menggambarkan permasalahan.
            </small>

        </div>


        {{-- KATEGORI --}}
        <div class="form-group">

            <label for="id_kategori">
                Kategori Pengaduan
                <span>*</span>
            </label>

            <select
                id="id_kategori"
                name="id_kategori"
                required
            >

                <option value="">
                    -- Pilih Kategori --
                </option>

                @foreach($kategoris as $kategori)

                    <option
                        value="{{ $kategori->id_kategori }}"
                        {{ old('id_kategori') == $kategori->id_kategori ? 'selected' : '' }}
                    >
                        {{ $kategori->nama_kategori }}
                    </option>

                @endforeach

            </select>

        </div>


        {{-- RT RW --}}
        <div class="form-group">

            <label for="id_rt_rw">
                RT / RW
            </label>

            <select
                id="id_rt_rw"
                name="id_rt_rw"
            >

                <option value="">
                    -- Pilih RT / RW --
                </option>

                @foreach($rtRws as $rtRw)

                    <option
                        value="{{ $rtRw->id_rt_rw }}"
                        {{ old('id_rt_rw') == $rtRw->id_rt_rw ? 'selected' : '' }}
                    >
                        RT {{ $rtRw->no_rt }} / RW {{ $rtRw->no_rw }}
                    </option>

                @endforeach

            </select>

        </div>


        {{-- LOKASI --}}
        <div class="form-group">

            <label for="lokasi_kejadian">
                Lokasi Kejadian
                <span>*</span>
            </label>

            <textarea
                id="lokasi_kejadian"
                name="lokasi_kejadian"
                rows="3"
                maxlength="1000"
                placeholder="Tuliskan lokasi terjadinya permasalahan..."
                required
            >{{ old('lokasi_kejadian') }}</textarea>

        </div>


        {{-- URAIAN --}}
        <div class="form-group">

            <div class="label-row">

                <label for="uraian">
                    Uraian Pengaduan
                    <span>*</span>
                </label>

                <small id="counter">
                    0 / 1000
                </small>

            </div>

            <textarea
                id="uraian"
                name="uraian"
                rows="7"
                maxlength="1000"
                placeholder="Jelaskan permasalahan secara lengkap..."
                required
            >{{ old('uraian') }}</textarea>

            <small>
                Minimal 10 karakter dan maksimal 1000 karakter.
            </small>

        </div>


        {{-- LAMPIRAN --}}
        <div class="form-group">

            <label for="lampiran">
                Foto Pendukung
            </label>

            <div class="upload-box">

                <input
                    type="file"
                    id="lampiran"
                    name="lampiran[]"
                    accept=".jpg,.jpeg,.png"
                    multiple
                >

                <div class="upload-info">

                    <div class="upload-icon">
                        📷
                    </div>

                    <strong>
                        Pilih foto pendukung
                    </strong>

                    <p>
                        Maksimal 3 foto, JPG/JPEG/PNG, ukuran maksimal 2 MB per foto.
                    </p>

                </div>

            </div>

            <div
                id="preview"
                class="preview-container"
            ></div>

        </div>


        {{-- PERNYATAAN --}}
        <div class="agreement">

            <label>

                <input
                    type="checkbox"
                    id="agreement"
                    required
                >

                <span>
                    Saya memastikan informasi yang saya berikan
                    adalah benar dan dapat dipertanggungjawabkan.
                </span>

            </label>

        </div>


        {{-- BUTTON --}}
        <div class="form-actions">

            <a
                href="{{ route('warga.dashboard') }}"
                class="btn-cancel"
            >
                Batal
            </a>

            <button
                type="submit"
                class="btn-submit"
            >
                Kirim Pengaduan
            </button>

        </div>

    </form>

</div>


<style>

    .page-header {
        margin-bottom: 22px;
    }

    .back-link {
        display: inline-block;
        margin-bottom: 12px;
        color: #1e3a8a;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .page-header h1 {
        margin: 0 0 6px;
        color: #172554;
        font-size: 26px;
    }

    .page-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .alert-error {
        margin-bottom: 20px;
        padding: 15px 18px;
        border: 1px solid #fecaca;
        border-radius: 9px;
        background: #fef2f2;
        color: #991b1b;
        font-size: 13px;
    }

    .alert-error strong {
        display: block;
        margin-bottom: 7px;
    }

    .alert-error ul {
        margin: 0;
        padding-left: 20px;
    }

    .form-card {
        max-width: 900px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .form-header {
        padding: 22px 24px;
        border-bottom: 1px solid #e2e8f0;
    }

    .form-header h2 {
        margin: 0 0 5px;
        color: #172554;
        font-size: 19px;
    }

    .form-header p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    form {
        padding: 24px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label,
    .label-row label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
    }

    .form-group label span,
    .label-row label span {
        color: #dc2626;
    }

    .form-group input[type="text"],
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        outline: none;
        background: white;
        color: #1e293b;
        font-family: inherit;
        font-size: 14px;
        transition: border-color .2s;
    }

    .form-group input[type="text"],
    .form-group select {
        height: 44px;
    }

    .form-group textarea {
        resize: vertical;
        line-height: 1.6;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #1e3a8a;
    }

    .form-group > small,
    .label-row small {
        display: block;
        margin-top: 6px;
        color: #94a3b8;
        font-size: 11px;
    }

    .label-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .label-row label {
        margin-bottom: 8px;
    }

    #counter {
        color: #64748b;
    }

    .upload-box {
        position: relative;
        min-height: 130px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px dashed #cbd5e1;
        border-radius: 9px;
        background: #f8fafc;
        cursor: pointer;
        overflow: hidden;
    }

    .upload-box:hover {
        border-color: #1e3a8a;
        background: #f8fafc;
    }

    .upload-box input[type="file"] {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .upload-info {
        text-align: center;
        pointer-events: none;
    }

    .upload-icon {
        margin-bottom: 5px;
        font-size: 28px;
    }

    .upload-info strong {
        display: block;
        color: #334155;
        font-size: 13px;
    }

    .upload-info p {
        margin: 5px 0 0;
        color: #94a3b8;
        font-size: 11px;
    }

    .preview-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 12px;
    }

    .preview-item {
        position: relative;
        width: 100px;
        height: 100px;
        overflow: hidden;
        border-radius: 7px;
        border: 1px solid #e2e8f0;
    }

    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .agreement {
        margin-top: 5px;
        margin-bottom: 22px;
        padding: 14px;
        border-radius: 8px;
        background: #f8fafc;
    }

    .agreement label {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        cursor: pointer;
    }

    .agreement input {
        margin-top: 3px;
    }

    .agreement span {
        color: #475569;
        font-size: 12px;
        line-height: 1.5;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-cancel,
    .btn-submit {
        min-width: 120px;
        height: 42px;
        padding: 0 18px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #cbd5e1;
        background: white;
        color: #475569;
    }

    .btn-submit {
        border: none;
        background: #1e3a8a;
        color: white;
    }

    .btn-submit:hover {
        background: #172554;
    }

    @media (max-width: 600px) {

        form {
            padding: 18px;
        }

        .form-header {
            padding: 18px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel,
        .btn-submit {
            width: 100%;
        }

    }

</style>


<script>

    // COUNTER URAIAN
    const uraian = document.getElementById('uraian');
    const counter = document.getElementById('counter');

    function updateCounter() {

        counter.textContent =
            uraian.value.length + ' / 1000';

    }

    uraian.addEventListener(
        'input',
        updateCounter
    );

    updateCounter();


    // PREVIEW FOTO
    const lampiran = document.getElementById('lampiran');
    const preview = document.getElementById('preview');

    lampiran.addEventListener(
        'change',
        function () {

            preview.innerHTML = '';

            const files = Array.from(
                this.files
            );

            if (files.length > 3) {

                alert(
                    'Maksimal 3 foto yang dapat dipilih.'
                );

                this.value = '';

                return;
            }

            files.forEach(
                function (file) {

                    if (!file.type.startsWith('image/')) {
                        return;
                    }

                    const reader =
                        new FileReader();

                    reader.onload =
                        function (event) {

                            const item =
                                document.createElement('div');

                            item.className =
                                'preview-item';

                            const img =
                                document.createElement('img');

                            img.src =
                                event.target.result;

                            item.appendChild(img);

                            preview.appendChild(item);
                        };

                    reader.readAsDataURL(file);

                }
            );

        }
    );

</script>

@endsection
```