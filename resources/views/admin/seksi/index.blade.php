@extends('layouts.admin')

@section('title', 'Data Seksi')

@section('content')

<style>
    /* =====================================================
       DATA SEKSI
    ===================================================== */

    .seksi-page {
        padding: 25px 20px 40px;
    }

    .seksi-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 25px;
    }

    .seksi-title {
        margin: 0;
        color: #19324d;
        font-size: 32px;
        font-weight: 700;
        line-height: 1.2;
    }

    .seksi-description {
        margin-top: 7px;
        margin-bottom: 0;
        color: #536579;
        font-size: 16px;
    }

    /* =====================================================
       TOMBOL TAMBAH
    ===================================================== */

    .btn-add-seksi {
        display: inline-flex;
        align-items: center;
        justify-content: center;

        padding: 11px 18px;

        border-radius: 8px;

        background: #ffffff;
        color: #63318f;

        border: 1px solid #63318f;

        text-decoration: none;

        font-size: 14px;
        font-weight: 600;

        white-space: nowrap;

        transition: all 0.2s ease;
    }

    .btn-add-seksi:hover {
        background: #63318f;
        color: #ffffff;
    }

    /* =====================================================
       ALERT
    ===================================================== */

    .alert-success {
        margin-bottom: 20px;

        padding: 14px 18px;

        border-radius: 8px;

        background: #ecfdf3;

        border: 1px solid #b7ebc6;

        color: #19713b;

        font-size: 14px;
    }

    /* =====================================================
       TABLE CARD
    ===================================================== */

    .seksi-card {
        width: 100%;

        background: #ffffff;

        border-radius: 10px;

        overflow: hidden;

        border: 1px solid #e4eaf0;
    }

    .seksi-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .seksi-table {
        width: 100%;

        border-collapse: collapse;

        min-width: 750px;
    }

    .seksi-table thead {
        background: #ffffff;
    }

    .seksi-table th {
        padding: 15px 18px;

        text-align: left;

        color: #263b52;

        font-size: 15px;

        font-weight: 700;

        border-bottom: 1px solid #e1e7ed;
    }

    .seksi-table td {
        padding: 13px 18px;

        color: #334155;

        font-size: 15px;

        border-bottom: 1px solid #edf1f5;

        vertical-align: middle;
    }

    .seksi-table tbody tr:last-child td {
        border-bottom: none;
    }

    .seksi-table tbody tr:hover {
        background: #fafbfd;
    }

    /* =====================================================
       KOLOM
    ===================================================== */

    .col-no {
        width: 70px;
    }

    .col-nama {
        width: 35%;
    }

    .col-penanggung {
        width: 40%;
    }

    .col-aksi {
        width: 180px;
    }

    .nama-seksi {
        font-weight: 600;
        color: #243b53;
    }

    /* =====================================================
       ACTION BUTTONS
    ===================================================== */

    .action-buttons {
        display: flex;

        align-items: center;

        gap: 8px;
    }

    .btn-edit {
        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-width: 55px;

        padding: 7px 13px;

        border-radius: 7px;

        background: #eef5ff;

        border: 1px solid #c8ddf6;

        color: #1557a6;

        text-decoration: none;

        font-size: 14px;

        font-weight: 600;

        cursor: pointer;

        transition: all 0.2s ease;
    }

    .btn-edit:hover {
        background: #1557a6;

        border-color: #1557a6;

        color: #ffffff;
    }

    .btn-delete {
        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-width: 60px;

        padding: 7px 13px;

        border-radius: 7px;

        background: #fff2f2;

        border: 1px solid #f4c2c2;

        color: #d62828;

        font-size: 14px;

        font-weight: 600;

        cursor: pointer;

        transition: all 0.2s ease;
    }

    .btn-delete:hover {
        background: #d62828;

        border-color: #d62828;

        color: #ffffff;
    }

    /* =====================================================
       EMPTY DATA
    ===================================================== */

    .empty-data {
        text-align: center !important;

        padding: 40px !important;

        color: #64748b !important;
    }

    /* =====================================================
       DELETE MODAL
    ===================================================== */

    .delete-modal {
        display: none;

        position: fixed;

        z-index: 99999;

        inset: 0;

        width: 100%;
        height: 100%;

        background: rgba(15, 23, 42, 0.55);

        align-items: center;

        justify-content: center;

        padding: 20px;
    }

    .delete-modal.show {
        display: flex;
    }

    .delete-modal-content {
        width: 430px;

        max-width: 100%;

        background: #ffffff;

        border-radius: 16px;

        padding: 30px;

        text-align: center;

        box-shadow:
            0 20px 50px rgba(0, 0, 0, 0.20);

        animation: deleteModalShow 0.2s ease;
    }

    @keyframes deleteModalShow {

        from {
            opacity: 0;

            transform: translateY(-15px) scale(0.97);
        }

        to {
            opacity: 1;

            transform: translateY(0) scale(1);
        }

    }

    .delete-icon {
        width: 62px;

        height: 62px;

        margin: 0 auto 18px;

        border-radius: 50%;

        background: #fff1f1;

        color: #dc2626;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 27px;
    }

    .delete-modal-title {
        margin: 0 0 10px;

        color: #1f2937;

        font-size: 21px;

        font-weight: 700;
    }

    .delete-modal-text {
        margin: 0;

        color: #64748b;

        font-size: 14px;

        line-height: 1.6;
    }

    .delete-modal-text strong {
        color: #1f2937;
    }

    .delete-modal-buttons {
        display: flex;

        justify-content: center;

        gap: 10px;

        margin-top: 25px;
    }

    .btn-modal-cancel {
        min-width: 95px;

        padding: 10px 20px;

        border-radius: 8px;

        background: #ffffff;

        border: 1px solid #d1d5db;

        color: #4b5563;

        font-size: 14px;

        font-weight: 600;

        cursor: pointer;

        transition: all 0.2s ease;
    }

    .btn-modal-cancel:hover {
        background: #f3f4f6;
    }

    .btn-modal-delete {
        min-width: 95px;

        padding: 10px 20px;

        border-radius: 8px;

        background: #dc2626;

        border: 1px solid #dc2626;

        color: #ffffff;

        font-size: 14px;

        font-weight: 600;

        cursor: pointer;

        transition: all 0.2s ease;
    }

    .btn-modal-delete:hover {
        background: #b91c1c;

        border-color: #b91c1c;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media (max-width: 768px) {

        .seksi-page {
            padding: 20px 15px;
        }

        .seksi-header {
            flex-direction: column;
        }

        .btn-add-seksi {
            align-self: flex-start;
        }

        .seksi-title {
            font-size: 27px;
        }

        .delete-modal-content {
            padding: 25px 20px;
        }
    }
</style>


<div class="seksi-page">

    {{-- =================================================
         HEADER
    ================================================== --}}

    <div class="seksi-header">

        <div>

            <h1 class="seksi-title">
                Data Seksi
            </h1>

            <p class="seksi-description">
                Kelola data seksi dan penanggung jawab yang digunakan dalam sistem SIPMAS.
            </p>

        </div>


        {{-- TOMBOL TAMBAH --}}

        <a href="{{ route('admin.seksi.create') }}"
           class="btn-add-seksi">

            + Tambah Data Seksi

        </a>

    </div>


    {{-- =================================================
         ALERT SUCCESS
    ================================================== --}}

    @if(session('success'))

        <div class="alert-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- =================================================
         TABLE
    ================================================== --}}

    <div class="seksi-card">

        <div class="seksi-table-wrapper">

            <table class="seksi-table">

                <thead>

                    <tr>

                        <th class="col-no">
                            No
                        </th>

                        <th class="col-nama">
                            Nama Seksi
                        </th>

                        <th class="col-penanggung">
                            Penanggung Jawab
                        </th>

                        <th class="col-aksi">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($seksi as $item)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>


                            <td>

                                <span class="nama-seksi">
                                    {{ $item->nama_seksi }}
                                </span>

                            </td>


                            <td>
                                {{ $item->penanggung_jawab }}
                            </td>


                            <td>

                                <div class="action-buttons">

                                    {{-- =====================
                                         EDIT
                                    ====================== --}}

                                    <a href="{{ route('admin.seksi.edit', $item->id_seksi) }}"
                                       class="btn-edit">

                                        Edit

                                    </a>


                                    {{-- =====================
                                         HAPUS
                                    ====================== --}}

                                    <button type="button"
                                            class="btn-delete"
                                            data-id="{{ $item->id_seksi }}"
                                            data-nama="{{ e($item->nama_seksi) }}"
                                            data-action="{{ route('admin.seksi.destroy', $item->id_seksi) }}"
                                            onclick="openDeleteModal(this)">

                                        Hapus

                                    </button>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4"
                                class="empty-data">

                                Belum ada data seksi.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


{{-- =====================================================
     FORM DELETE TERSEMBUNYI
====================================================== --}}

<form id="deleteForm"
      method="POST"
      style="display: none;">

    @csrf

    @method('DELETE')

</form>


{{-- =====================================================
     MODAL KONFIRMASI HAPUS
====================================================== --}}

<div id="deleteModal"
     class="delete-modal">

    <div class="delete-modal-content">


        {{-- ICON --}}

        <div class="delete-icon">
            🗑
        </div>


        {{-- TITLE --}}

        <h3 class="delete-modal-title">
            Hapus Data Seksi?
        </h3>


        {{-- TEXT --}}

        <p class="delete-modal-text">

            Apakah Anda yakin ingin menghapus data seksi

            <strong id="deleteSeksiName"></strong>?

        </p>


        {{-- BUTTON --}}

        <div class="delete-modal-buttons">

            <button type="button"
                    class="btn-modal-cancel"
                    onclick="closeDeleteModal()">

                Batal

            </button>


            <button type="button"
                    class="btn-modal-delete"
                    onclick="confirmDelete()">

                Hapus

            </button>

        </div>

    </div>

</div>


<script>

    /*
    |--------------------------------------------------------------------------
    | Variabel ID yang akan dihapus
    |--------------------------------------------------------------------------
    */

    let deleteId = null;


    /*
    |--------------------------------------------------------------------------
    | Membuka modal hapus
    |--------------------------------------------------------------------------
    */

    function openDeleteModal(button)
    {
        const id = button.dataset.id;
        const nama = button.dataset.nama;
        const actionUrl = button.dataset.action;

        deleteId = id;

        document.getElementById('deleteSeksiName').textContent = nama;

        document.getElementById('deleteForm').action = actionUrl;

        document.getElementById('deleteModal').classList.add('show');
    }


    /*
    |--------------------------------------------------------------------------
    | Menutup modal
    |--------------------------------------------------------------------------
    */

    function closeDeleteModal()
    {
        deleteId = null;

        document.getElementById('deleteModal').classList.remove('show');
    }


    /*
    |--------------------------------------------------------------------------
    | Konfirmasi hapus
    |--------------------------------------------------------------------------
    */

    function confirmDelete()
    {
        if (!deleteId) {
            return;
        }

        document.getElementById('deleteForm').submit();
    }


    /*
    |--------------------------------------------------------------------------
    | Klik area luar modal
    |--------------------------------------------------------------------------
    */

    document.getElementById('deleteModal').addEventListener('click', function(event)
    {
        if (event.target === this) {
            closeDeleteModal();
        }
    });


    /*
    |--------------------------------------------------------------------------
    | Tombol ESC
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function(event)
    {
        if (event.key === 'Escape') {
            closeDeleteModal();
        }
    });

</script>

@endsection