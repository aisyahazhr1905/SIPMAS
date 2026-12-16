@extends('layouts.admin')

@section('title', 'Data RT/RW - SIPMAS')
@section('breadcrumb', 'Data RT/RW')

@section('content')

<style>
    .rt-rw-page {
        width: 100%;
    }

    .rt-rw-heading {
        margin-bottom: 30px;
    }

    .rt-rw-heading h1 {
        margin: 0;
        color: #183b56;
        font-size: 32px;
        font-weight: 700;
        line-height: 1.2;
    }

    .rt-rw-heading p {
        margin: 8px 0 0;
        color: #263b50;
        font-size: 16px;
        line-height: 1.5;
    }

    .rt-rw-card {
        background: #ffffff;
        border: 1px solid #e2e8ee;
        border-radius: 10px;
        padding: 24px;
        box-sizing: border-box;
        width: 100%;
    }

    .rt-rw-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .rt-rw-card-title h2 {
        margin: 0;
        color: #183b56;
        font-size: 18px;
        font-weight: 700;
    }

    .rt-rw-card-title p {
        margin: 7px 0 0;
        color: #6b7c93;
        font-size: 13px;
    }

    .rt-rw-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        background: #198754;
        color: #ffffff;
        border-radius: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        transition: 0.2s;
    }

    .rt-rw-add-btn:hover {
        background: #157347;
        color: #ffffff;
    }

    .rt-rw-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .rt-rw-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border: 1px solid #e2e8ee;
        border-radius: 8px;
        overflow: hidden;
        background: #ffffff;
    }

    .rt-rw-table thead th {
        background: #f5f8fa;
        color: #183b56;
        font-size: 13px;
        font-weight: 700;
        text-align: left;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8ee;
    }

    .rt-rw-table tbody td {
        padding: 14px 16px;
        color: #34495e;
        font-size: 13px;
        border-bottom: 1px solid #edf1f4;
        vertical-align: middle;
    }

    .rt-rw-table tbody tr:last-child td {
        border-bottom: none;
    }

    .rt-rw-table tbody tr:hover {
        background: #fafcfd;
    }

    .rt-rw-no {
        width: 60px;
        text-align: center !important;
    }

    .rt-rw-number {
        width: 110px;
    }

    .rt-rw-name {
        font-weight: 600;
        color: #183b56 !important;
    }

    .rt-rw-action {
        width: 170px;
        text-align: center !important;
    }

    .rt-rw-action-group {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }

    .rt-rw-edit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 13px;
        background: #f0ad4e;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .rt-rw-edit-btn:hover {
        background: #ec9a20;
        color: #ffffff;
    }

    .rt-rw-delete-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 13px;
        background: #dc3545;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .rt-rw-delete-btn:hover {
        background: #bb2d3b;
    }

    .rt-rw-empty {
        text-align: center !important;
        padding: 35px !important;
        color: #8b96a5 !important;
    }

    @media (max-width: 768px) {
        .rt-rw-card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .rt-rw-heading h1 {
            font-size: 28px;
        }

        .rt-rw-add-btn {
            width: 100%;
        }
    }
</style>


<div class="rt-rw-page">

    {{-- =========================
         JUDUL HALAMAN
    ========================== --}}
    <div class="rt-rw-heading">

        <h1>
            Data RT/RW
        </h1>

        <p>
            Kelola data RT dan RW yang digunakan dalam sistem SIPMAS.
        </p>

    </div>


    {{-- =========================
         CARD DATA
    ========================== --}}
    <div class="rt-rw-card">

        {{-- HEADER CARD --}}
        <div class="rt-rw-card-header">

            <div class="rt-rw-card-title">

                <h2>
                    Data RT/RW
                </h2>

                <p>
                    Daftar RT dan RW beserta nama ketua.
                </p>

            </div>


            {{-- TAMBAH DATA --}}
            <a href="{{ route('admin.rt_rw.create') }}"
               class="rt-rw-add-btn">
                + Tambah Data RT/RW
            </a>

        </div>


        {{-- =========================
             TABEL
        ========================== --}}
        <div class="rt-rw-table-wrapper">

            <table class="rt-rw-table">

                <thead>

                    <tr>

                        <th class="rt-rw-no">
                            No
                        </th>

                        <th class="rt-rw-number">
                            RT
                        </th>

                        <th class="rt-rw-number">
                            RW
                        </th>

                        <th>
                            Nama Ketua
                        </th>

                        <th class="rt-rw-action">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($rtRw as $item)

                        <tr>

                            {{-- NOMOR --}}
                            <td class="rt-rw-no">
                                {{ $loop->iteration }}
                            </td>


                            {{-- RT --}}
                            <td>
                                {{ $item->no_rt }}
                            </td>


                            {{-- RW --}}
                            <td>
                                {{ $item->no_rw }}
                            </td>


                            {{-- NAMA KETUA --}}
                            <td class="rt-rw-name">
                                {{ $item->nama_ketua }}
                            </td>


                            {{-- AKSI --}}
                            <td class="rt-rw-action">

                                <div class="rt-rw-action-group">

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.rt_rw.edit', $item->id_rt_rw) }}"
                                       class="rt-rw-edit-btn">
                                        Edit
                                    </a>


                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('admin.rt_rw.destroy', $item->id_rt_rw) }}"
                                        method="POST"
                                        style="margin: 0;"
                                        onsubmit="return confirm('Yakin ingin menghapus data RT/RW ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rt-rw-delete-btn"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="5"
                                class="rt-rw-empty"
                            >
                                Belum ada data RT/RW.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection