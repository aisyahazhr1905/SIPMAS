@extends('petugas.petugas')

@section('title', 'Edit Pengaduan - SIPMAS')

@section('breadcrumb')
    <span>Pengaduan Masuk</span>
    <span>›</span>
    <strong>Edit Pengaduan</strong>
@endsection

@push('styles')
<style>
    .edit-page {
        padding: 28px;
        background: #f3f6fa;
        min-height: calc(100vh - 70px);
    }

    .edit-header {
        margin-bottom: 20px;
    }

    .edit-header h1 {
        margin: 0 0 6px;
        font-size: 27px;
        color: #27364a;
        font-weight: 700;
    }

    .edit-header p {
        margin: 0;
        color: #718096;
        font-size: 14px;
    }

    .edit-card {
        max-width: 900px;
        background: #ffffff;
        border: 1px solid #dce4ed;
        border-radius: 12px;
        padding: 22px;
    }

    .ticket-info {
        background: #f5f8fb;
        border: 1px solid #e0e7ef;
        border-radius: 9px;
        padding: 13px 15px;
        margin-bottom: 20px;
    }

    .ticket-label {
        font-size: 11px;
        color: #718096;
        margin-bottom: 4px;
    }

    .ticket-number {
        font-size: 14px;
        font-weight: 700;
        color: #316795;
    }

    .form-group {
        margin-bottom: 17px;
    }

    .form-label {
        display: block;
        margin-bottom: 7px;
        color: #27364a;
        font-size: 13px;
        font-weight: 700;
    }

    .required {
        color: #d7352a;
    }

    .form-control {
        width: 100%;
        min-height: 42px;
        box-sizing: border-box;
        border: 1px solid #cbd6e2;
        border-radius: 8px;
        padding: 10px 13px;
        background: #ffffff;
        color: #374151;
        font-size: 13px;
        outline: none;
    }

    .form-control:focus {
        border-color: #316795;
        box-shadow: 0 0 0 3px rgba(49, 103, 149, 0.08);
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
        line-height: 1.5;
    }

    select.form-control {
        cursor: pointer;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 8px;
        border-top: 1px solid #edf1f5;
        margin-top: 22px;
    }

    .btn {
        border: none;
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-cancel {
        background: #e9eff5;
        color: #316795;
    }

    .btn-save {
        background: #316795;
        color: #ffffff;
    }

    .btn-save:hover {
        background: #28567d;
    }

    .error-message {
        margin-top: 5px;
        color: #dc2626;
        font-size: 12px;
    }

    @media (max-width: 700px) {
        .edit-page {
            padding: 18px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="edit-page">

    <div class="edit-header">

        <h1>Edit Pengaduan</h1>

        <p>
            Perbarui data pengaduan sebelum diproses lebih lanjut.
        </p>

    </div>


    <div class="edit-card">

        <div class="ticket-info">

            <div class="ticket-label">
                Nomor Tiket
            </div>

            <div class="ticket-number">
                {{ $pengaduan->no_tiket ?? '-' }}
            </div>

        </div>


        <form
            method="POST"
            action="{{ route('petugas.pengaduan.update', $pengaduan->id_pengaduan) }}"
        >

            @csrf

            @method('PUT')


            {{-- PELAPOR --}}

            <div class="form-group">

                <label
                    for="id_pelapor"
                    class="form-label"
                >
                    Pelapor
                    <span class="required">*</span>
                </label>

                <select
                    name="id_pelapor"
                    id="id_pelapor"
                    class="form-control"
                    required
                >

                    <option value="">
                        Pilih warga
                    </option>

                    @foreach($warga as $item)

                        <option
                            value="{{ $item->id_pengguna }}"
                            {{ old('id_pelapor', $pengaduan->id_pelapor) == $item->id_pengguna ? 'selected' : '' }}
                        >
                            {{ $item->nama_lengkap }}
                            @if(!empty($item->nik))
                                - {{ $item->nik }}
                            @endif
                        </option>

                    @endforeach

                </select>

                @error('id_pelapor')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- KATEGORI --}}

            <div class="form-group">

                <label
                    for="id_kategori"
                    class="form-label"
                >
                    Kategori Pengaduan
                    <span class="required">*</span>
                </label>

                <select
                    name="id_kategori"
                    id="id_kategori"
                    class="form-control"
                    required
                >

                    <option value="">
                        Pilih kategori
                    </option>

                    @foreach($kategori as $item)

                        <option
                            value="{{ $item->id_kategori }}"
                            {{ old('id_kategori', $pengaduan->id_kategori) == $item->id_kategori ? 'selected' : '' }}
                        >
                            {{ $item->nama_kategori }}
                        </option>

                    @endforeach

                </select>

                @error('id_kategori')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- JUDUL --}}

            <div class="form-group">

                <label
                    for="judul"
                    class="form-label"
                >
                    Judul Pengaduan
                    <span class="required">*</span>
                </label>

                <input
                    type="text"
                    name="judul"
                    id="judul"
                    class="form-control"
                    value="{{ old('judul', $pengaduan->judul) }}"
                    placeholder="Masukkan judul pengaduan"
                    maxlength="150"
                    required
                >

                @error('judul')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- URAIAN --}}

            <div class="form-group">

                <label
                    for="uraian"
                    class="form-label"
                >
                    Uraian Pengaduan
                    <span class="required">*</span>
                </label>

                <textarea
                    name="uraian"
                    id="uraian"
                    class="form-control"
                    placeholder="Jelaskan pengaduan secara lengkap..."
                    required
                >{{ old('uraian', $pengaduan->uraian) }}</textarea>

                @error('uraian')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- LOKASI --}}

            <div class="form-group">

                <label
                    for="lokasi_kejadian"
                    class="form-label"
                >
                    Lokasi Kejadian
                    <span class="required">*</span>
                </label>

                <textarea
                    name="lokasi_kejadian"
                    id="lokasi_kejadian"
                    class="form-control"
                    placeholder="Masukkan lokasi kejadian"
                    required
                >{{ old('lokasi_kejadian', $pengaduan->lokasi_kejadian) }}</textarea>

                @error('lokasi_kejadian')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- SUMBER --}}

            <div class="form-group">

                <label
                    for="sumber_pengaduan"
                    class="form-label"
                >
                    Sumber Pengaduan
                    <span class="required">*</span>
                </label>

                <select
                    name="sumber_pengaduan"
                    id="sumber_pengaduan"
                    class="form-control"
                    required
                >

                    <option
                        value="online"
                        {{ old('sumber_pengaduan', $pengaduan->sumber_pengaduan) == 'online' ? 'selected' : '' }}
                    >
                        Online
                    </option>

                    <option
                        value="offline"
                        {{ old('sumber_pengaduan', $pengaduan->sumber_pengaduan) == 'offline' ? 'selected' : '' }}
                    >
                        Offline
                    </option>

                </select>

                @error('sumber_pengaduan')
                    <div class="error-message">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- BUTTON --}}

            <div class="form-actions">

                <a
                    href="{{ route('petugas.pengaduan.index') }}"
                    class="btn btn-cancel"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-save"
                >
                    ✓ Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection