@extends('layouts.admin')

@section('title', 'Data Master - Admin SIPMAS')

@section('breadcrumb', 'Data Master')

@section('content')

<div class="data-master-page">

    <!-- HEADER -->
    <div class="page-header">

        <div>
            <h1>Data Master</h1>

            <p>
                Data acuan yang dipakai pada formulir dan penelusuran pengaduan.
            </p>
        </div>

        <button
            type="button"
            class="btn-primary"
            onclick="alert('Silakan pilih data master yang ingin ditambahkan.')"
        >
            <span>⊕</span>
            Tambah Data
        </button>

    </div>


    <!-- TAB -->
    <div class="master-tabs">

        <a
            href="{{ route('admin.kategori.index') }}"
            class="master-tab active"
        >
            Kategori Pengaduan
        </a>

        <a
            href="{{ route('admin.rt_rw.index') }}"
            class="master-tab"
        >
            RT / RW
        </a>

        <a
            href="{{ route('admin.seksi.index') }}"
            class="master-tab"
        >
            Seksi Penanggung Jawab
        </a>

    </div>


    <!-- CONTENT -->
    <div class="master-grid">


        <!-- KATEGORI -->
        <div class="master-card">

            <div class="card-header">

                <div>
                    <h2>Kategori</h2>

                    <p>
                        4 kategori aktif
                    </p>
                </div>

                <a
                    href="{{ route('admin.kategori.index') }}"
                    class="small-add"
                >
                    ⊕ Tambah
                </a>

            </div>


            <div class="master-list">

                <div class="master-item">

                    <div>
                        <strong>Infrastruktur</strong>

                        <span>
                            46 pengaduan
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.kategori.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>


                <div class="master-item">

                    <div>
                        <strong>Kebersihan</strong>

                        <span>
                            38 pengaduan
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.kategori.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>


                <div class="master-item">

                    <div>
                        <strong>Pelayanan</strong>

                        <span>
                            27 pengaduan
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.kategori.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>


                <div class="master-item">

                    <div>
                        <strong>Keamanan</strong>

                        <span>
                            17 pengaduan
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.kategori.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>

            </div>

        </div>



        <!-- RT / RW -->
        <div class="master-card">

            <div class="card-header">

                <div>
                    <h2>RT / RW</h2>

                    <p>
                        RW 01–05
                    </p>
                </div>

                <a
                    href="{{ route('admin.rt_rw.index') }}"
                    class="small-add"
                >
                    ⊕ Tambah
                </a>

            </div>


            <div class="master-list">

                <div class="master-item">

                    <div>
                        <strong>RW 01 · RT 01–05</strong>

                        <span>
                            112 warga
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.rt_rw.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>


                <div class="master-item">

                    <div>
                        <strong>RW 02 · RT 01–04</strong>

                        <span>
                            98 warga
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.rt_rw.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>


                <div class="master-item">

                    <div>
                        <strong>RW 03 · RT 01–06</strong>

                        <span>
                            143 warga
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.rt_rw.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>


                <div class="master-item">

                    <div>
                        <strong>RW 05 · RT 01–05</strong>

                        <span>
                            127 warga
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.rt_rw.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>

            </div>

        </div>



        <!-- SEKSI -->
        <div class="master-card">

            <div class="card-header">

                <div>
                    <h2>Seksi</h2>

                    <p>
                        Penerima penerusan
                    </p>
                </div>

                <a
                    href="{{ route('admin.seksi.index') }}"
                    class="small-add"
                >
                    ⊕ Tambah
                </a>

            </div>


            <div class="master-list">

                <div class="master-item">

                    <div>
                        <strong>Seksi Pembangunan</strong>

                        <span>
                            Pak Rudi
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.seksi.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>


                <div class="master-item">

                    <div>
                        <strong>
                            Seksi Ketentraman & Ketertiban
                        </strong>

                        <span>
                            Pak Ahmad
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.seksi.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>


                <div class="master-item">

                    <div>
                        <strong>
                            Seksi Pelayanan Umum
                        </strong>

                        <span>
                            Bu Lina
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.seksi.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>


                <div class="master-item">

                    <div>
                        <strong>
                            Seksi Kesejahteraan
                        </strong>

                        <span>
                            Bu Yanti
                        </span>
                    </div>

                    <div class="item-actions">

                        <a
                            href="{{ route('admin.seksi.index') }}"
                            class="edit-button"
                        >
                            ✎
                        </a>

                        <button
                            type="button"
                            class="delete-button"
                        >
                            ♧
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<style>

.data-master-page {
    width: 100%;
}


/* HEADER */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
}

.page-header h1 {
    margin: 0;
    color: #20344d;
    font-size: 28px;
    font-weight: 800;
}

.page-header p {
    margin: 4px 0 0;
    color: #71839a;
    font-size: 14px;
}


/* BUTTON */

.btn-primary {
    border: none;
    background: #28689f;
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
}

.btn-primary:hover {
    background: #205782;
}


/* TABS */

.master-tabs {
    display: flex;
    gap: 7px;
    margin-bottom: 12px;
}

.master-tab {
    text-decoration: none;
    color: #5f7084;
    background: white;
    border: 1px solid #d7e0e9;
    padding: 9px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
}

.master-tab:hover {
    color: #28689f;
}

.master-tab.active {
    color: white;
    background: #28689f;
    border-color: #28689f;
}


/* GRID */

.master-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
}


/* CARD */

.master-card {
    background: #ffffff;
    border: 1px solid #dce4ec;
    border-radius: 12px;
    padding: 12px;
    min-width: 0;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 8px;
}

.card-header h2 {
    margin: 0;
    color: #26374b;
    font-size: 16px;
    font-weight: 800;
}

.card-header p {
    margin: 2px 0 0;
    color: #78899d;
    font-size: 12px;
}


/* TAMBAH */

.small-add {
    text-decoration: none;
    background: #28689f;
    color: white;
    padding: 6px 11px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
}

.small-add:hover {
    background: #205782;
}


/* LIST */

.master-list {
    border: 1px solid #dce4ec;
    border-radius: 9px;
    overflow: hidden;
}

.master-item {
    min-height: 53px;
    padding: 8px 9px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #e1e7ed;
}

.master-item:last-child {
    border-bottom: none;
}

.master-item strong {
    display: block;
    color: #26374b;
    font-size: 13px;
    line-height: 1.25;
}

.master-item span {
    display: block;
    color: #78899d;
    font-size: 11px;
    margin-top: 2px;
}


/* ACTION */

.item-actions {
    display: flex;
    gap: 5px;
    flex-shrink: 0;
}

.edit-button,
.delete-button {
    width: 29px;
    height: 29px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    text-decoration: none;
    cursor: pointer;
    font-size: 14px;
}

.edit-button {
    color: #28689f;
    background: white;
    border: 1px solid #c9d7e5;
}

.delete-button {
    color: #e05252;
    background: #edf2f7;
    border: none;
}


/* RESPONSIVE */

@media (max-width: 1000px) {

    .master-grid {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 700px) {

    .page-header {
        flex-direction: column;
        gap: 12px;
    }

    .master-tabs {
        overflow-x: auto;
    }

}

</style>

@endsection