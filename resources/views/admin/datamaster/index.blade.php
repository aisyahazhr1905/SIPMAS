@extends('layouts.admin')

@section('title', 'Data Master - Admin SIPMAS')

@section('breadcrumb', 'Data Master › Kelola Kategori, RT/RW, dan Seksi')

@section('content')

<div class="data-master-page">

    {{-- HEADER --}}
    <div class="master-header">

        <div>
            <h1>Kelola Kategori, RT/RW, dan Seksi</h1>

            <p>
                Data master yang dipakai pada formulir dan penelusuran pengaduan.
            </p>
        </div>

        <a href="{{ route('admin.kategori.create') }}"
           class="btn-add-main">
            ⊕&nbsp; Tambah Data
        </a>

    </div>


    {{-- TAB --}}
    <div class="master-tabs">

        <a href="{{ route('admin.kategori.index') }}"
           class="master-tab active">
            Kategori Pengaduan
        </a>

        <a href="{{ route('admin.rt_rw.index') }}"
           class="master-tab">
            RT / RW
        </a>

        <a href="{{ route('admin.seksi.index') }}"
           class="master-tab">
            Seksi Penanggung Jawab
        </a>

    </div>


    {{-- CONTENT --}}
    <div class="master-content">

        {{-- TABEL KATEGORI --}}
        <div class="category-panel">

            <div class="table-wrapper">

                <table class="category-table">

                    <thead>
                        <tr>
                            <th>KATEGORI</th>
                            <th>DESKRIPSI</th>
                            <th>SEKSI TERKAIT</th>
                            <th>AKTIF</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kategoris ?? $kategori ?? [] as $item)

                            <tr>

                                <td>
                                    <strong>
                                        {{ $item->nama_kategori ?? $item->nama ?? '-' }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $item->deskripsi ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->seksi->nama_seksi ?? $item->seksi ?? '-' }}
                                </td>

                                <td>

                                    @if(
                                        ($item->status ?? 'aktif') === 'aktif' ||
                                        ($item->is_aktif ?? 1)
                                    )

                                        <span class="status-toggle active">
                                            <span></span>
                                        </span>

                                    @else

                                        <span class="status-toggle">
                                            <span></span>
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <a href="{{ route('admin.kategori.edit', $item->id_kategori) }}"
                                       class="btn-edit">
                                        Ubah
                                    </a>

                                </td>

                            </tr>

                        @empty

                            {{-- DATA CONTOH --}}
                            <tr>

                                <td>
                                    <strong>Infrastruktur</strong>
                                </td>

                                <td>
                                    Jalan, drainase, penerangan
                                </td>

                                <td>
                                    Pembangunan & Sarana
                                </td>

                                <td>
                                    <span class="status-toggle active">
                                        <span></span>
                                    </span>
                                </td>

                                <td>
                                    <a href="#"
                                       class="btn-edit">
                                        Ubah
                                    </a>
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    <strong>Kebersihan</strong>
                                </td>

                                <td>
                                    Sampah dan saluran air
                                </td>

                                <td>
                                    Kebersihan
                                </td>

                                <td>
                                    <span class="status-toggle active">
                                        <span></span>
                                    </span>
                                </td>

                                <td>
                                    <a href="#"
                                       class="btn-edit">
                                        Ubah
                                    </a>
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    <strong>Keamanan</strong>
                                </td>

                                <td>
                                    Ketertiban lingkungan
                                </td>

                                <td>
                                    Trantib
                                </td>

                                <td>
                                    <span class="status-toggle active">
                                        <span></span>
                                    </span>
                                </td>

                                <td>
                                    <a href="#"
                                       class="btn-edit">
                                        Ubah
                                    </a>
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    <strong>Pelayanan</strong>
                                </td>

                                <td>
                                    Layanan administrasi
                                </td>

                                <td>
                                    Pelayanan Umum
                                </td>

                                <td>
                                    <span class="status-toggle active">
                                        <span></span>
                                    </span>
                                </td>

                                <td>
                                    <a href="#"
                                       class="btn-edit">
                                        Ubah
                                    </a>
                                </td>

                            </tr>


                            <tr>

                                <td>
                                    <strong>Lain-lain</strong>
                                </td>

                                <td>
                                    Di luar kategori utama
                                </td>

                                <td>
                                    Pemerintahan
                                </td>

                                <td>
                                    <span class="status-toggle">
                                        <span></span>
                                    </span>
                                </td>

                                <td>
                                    <a href="#"
                                       class="btn-edit">
                                        Ubah
                                    </a>
                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- FORM TAMBAH KATEGORI --}}
        <div class="add-category-panel">

            <h2>Tambah kategori</h2>

            <form action="{{ route('admin.kategori.store') }}"
                  method="POST">

                @csrf

                <div class="form-group">

                    <label for="nama_kategori">
                        Nama kategori <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_kategori"
                        name="nama_kategori"
                        value="{{ old('nama_kategori') }}"
                        placeholder="Contoh: Kesehatan"
                    >

                </div>


                <div class="form-group">

                    <label for="id_seksi">
                        Seksi terkait <span>*</span>
                    </label>

                    <select
                        id="id_seksi"
                        name="id_seksi">

                        <option value="">
                            Pilih seksi
                        </option>

                        <option value="1">
                            Kesra
                        </option>

                        <option value="2">
                            Pembangunan & Sarana
                        </option>

                        <option value="3">
                            Kebersihan
                        </option>

                        <option value="4">
                            Pelayanan Umum
                        </option>

                        <option value="5">
                            Pemerintahan
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label for="deskripsi">
                        Deskripsi
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="4"
                        placeholder="Wabah dan nyamuk"
                    >{{ old('deskripsi') }}</textarea>

                </div>


                <div class="form-submit">

                    <button type="submit"
                            class="btn-save">
                        Simpan
                    </button>

                </div>

            </form>


            <div class="info-box">

                <span class="info-icon">
                    ⓘ
                </span>

                <span>
                    Data yang sudah dipakai
                    hanya dapat dinonaktifkan.
                </span>

            </div>

        </div>

    </div>

</div>


<style>

/* =========================================================
   DATA MASTER
========================================================= */

.data-master-page {
    width: 100%;
    color: #243447;
}


/* =========================================================
   HEADER
========================================================= */

.master-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 16px;
}

.master-header h1 {
    margin: 0;
    font-size: 25px;
    line-height: 1.2;
    font-weight: 800;
    color: #183b5d;
}

.master-header p {
    margin: 5px 0 0;
    font-size: 14px;
    color: #70859c;
}


/* =========================================================
   BUTTON TAMBAH DATA
========================================================= */

.btn-add-main {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    min-width: 145px;
    padding: 11px 18px;

    border-radius: 9px;

    background: #286da7;
    color: #ffffff !important;

    text-decoration: none !important;

    font-size: 14px;
    font-weight: 700;

    transition: 0.2s;
}

.btn-add-main:hover {
    background: #1f5c91;
}


/* =========================================================
   TABS
========================================================= */

.master-tabs {
    display: flex;
    align-items: center;
    gap: 7px;

    margin-bottom: 10px;
}

.master-tab {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 6px 15px;

    border: 1px solid #d1dce8;
    border-radius: 18px;

    background: #ffffff;

    color: #60778f !important;
    text-decoration: none !important;

    font-size: 12px;
    font-weight: 700;

    transition: 0.2s;
}

.master-tab:hover {
    border-color: #286da7;
    color: #286da7 !important;
}

.master-tab.active {
    background: #286da7;
    border-color: #286da7;
    color: #ffffff !important;
}


/* =========================================================
   CONTENT
========================================================= */

.master-content {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 238px;
    gap: 12px;

    align-items: start;
}


/* =========================================================
   TABLE PANEL
========================================================= */

.category-panel {
    min-width: 0;
}

.table-wrapper {
    overflow: hidden;

    background: #ffffff;

    border: 1px solid #d9e2ec;
    border-radius: 10px;
}

.category-table {
    width: 100%;
    border-collapse: collapse;

    table-layout: fixed;
}

.category-table thead {
    background: #f7f9fc;
}

.category-table th {
    padding: 8px 7px;

    text-align: left;

    color: #687d93;

    font-size: 10px;
    font-weight: 800;

    letter-spacing: 0.4px;

    border-bottom: 1px solid #d9e2ec;
}

.category-table td {
    padding: 9px 7px;

    color: #33485d;

    font-size: 12px;

    border-bottom: 1px solid #e4eaf0;

    vertical-align: middle;
}

.category-table tbody tr:last-child td {
    border-bottom: none;
}

.category-table td strong {
    color: #31465b;
    font-weight: 600;
}


/* lebar kolom */

.category-table th:nth-child(1),
.category-table td:nth-child(1) {
    width: 18%;
}

.category-table th:nth-child(2),
.category-table td:nth-child(2) {
    width: 33%;
}

.category-table th:nth-child(3),
.category-table td:nth-child(3) {
    width: 28%;
}

.category-table th:nth-child(4),
.category-table td:nth-child(4) {
    width: 9%;
    text-align: center;
}

.category-table th:nth-child(5),
.category-table td:nth-child(5) {
    width: 12%;
}


/* =========================================================
   STATUS TOGGLE
========================================================= */

.status-toggle {
    position: relative;

    display: inline-flex;
    align-items: center;

    width: 31px;
    height: 17px;

    padding: 2px;

    border-radius: 20px;

    background: #cbd8e5;
}

.status-toggle span {
    display: block;

    width: 13px;
    height: 13px;

    border-radius: 50%;

    background: #ffffff;

    transition: 0.2s;
}

.status-toggle.active {
    justify-content: flex-end;

    background: #20985e;
}


/* =========================================================
   BUTTON UBAH
========================================================= */

.btn-edit {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    padding: 3px 9px;

    border: 1px solid #b9cee2;
    border-radius: 6px;

    background: #ffffff;

    color: #286da7 !important;

    text-decoration: none !important;

    font-size: 11px;
    font-weight: 700;
}

.btn-edit:hover {
    background: #eef5fb;
}


/* =========================================================
   FORM TAMBAH KATEGORI
========================================================= */

.add-category-panel {
    background: #ffffff;

    border: 1px solid #d9e2ec;
    border-radius: 10px;

    padding: 15px;
}

.add-category-panel h2 {
    margin: 0 0 9px;

    color: #243447;

    font-size: 16px;
    font-weight: 800;
}


/* =========================================================
   FORM
========================================================= */

.form-group {
    margin-bottom: 9px;
}

.form-group label {
    display: block;

    margin-bottom: 4px;

    color: #30465b;

    font-size: 11px;
    font-weight: 700;
}

.form-group label span {
    color: #e53935;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;

    padding: 7px 9px;

    border: 1px solid #c9d6e4;
    border-radius: 7px;

    background: #ffffff;

    color: #34495e;

    font-family: inherit;
    font-size: 11px;

    outline: none;

    box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #286da7;

    box-shadow:
        0 0 0 2px rgba(40, 109, 167, 0.10);
}

.form-group textarea {
    resize: vertical;
    min-height: 65px;
}


/* =========================================================
   SIMPAN
========================================================= */

.form-submit {
    display: flex;
    justify-content: flex-end;

    margin-top: 5px;
}

.btn-save {
    padding: 8px 18px;

    border: none;
    border-radius: 7px;

    background: #286da7;
    color: #ffffff;

    font-family: inherit;
    font-size: 12px;
    font-weight: 700;

    cursor: pointer;
}

.btn-save:hover {
    background: #1f5c91;
}


/* =========================================================
   INFO BOX
========================================================= */

.info-box {
    display: flex;
    align-items: flex-start;
    gap: 7px;

    margin-top: 10px;
    padding: 8px 9px;

    border: 1px solid #f2c86b;
    border-radius: 8px;

    background: #fff7df;

    color: #996600;

    font-size: 10px;
    line-height: 1.35;
}

.info-icon {
    flex-shrink: 0;

    font-size: 13px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1000px) {

    .master-content {
        grid-template-columns: 1fr;
    }

    .add-category-panel {
        max-width: 100%;
    }

}

@media (max-width: 700px) {

    .master-header {
        flex-direction: column;
    }

    .master-tabs {
        flex-wrap: wrap;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .category-table {
        min-width: 700px;
    }

}

</style>

@endsection