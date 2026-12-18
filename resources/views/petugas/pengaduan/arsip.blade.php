@extends('petugas.petugas')

@section('title', 'Arsip Pengaduan')

@section('content')

<style>
    .arsip-page {
        width: 100%;
        padding: 0 4px 40px;
        box-sizing: border-box;
    }

    /* ==============================
       HEADER
    ============================== */

    .arsip-header {
        margin-bottom: 20px;
    }

    .arsip-header h1 {
        margin: 0 0 5px;
        color: #173d60;
        font-size: 30px;
        line-height: 1.2;
        font-weight: 700;
    }

    .arsip-header p {
        margin: 0;
        color: #7892aa;
        font-size: 14px;
    }


    /* ==============================
       BREADCRUMB
    ============================== */

    .arsip-breadcrumb {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 12px;
        color: #8ba0b2;
        font-size: 12px;
    }

    .arsip-breadcrumb .active {
        color: #344d64;
        font-weight: 600;
    }


    /* ==============================
       FILTER
    ============================== */

    .arsip-filter {
        display: grid;
        grid-template-columns: minmax(250px, 1fr) 125px 145px 150px;
        gap: 9px;
        margin-bottom: 10px;
        width: 100%;
    }

    .arsip-search {
        position: relative;
    }

    .arsip-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #91a5b5;
        font-size: 16px;
        pointer-events: none;
    }

    .arsip-input,
    .arsip-select {
        width: 100%;
        height: 38px;
        box-sizing: border-box;
        border: 1px solid #d5e1ea;
        border-radius: 7px;
        background: #ffffff;
        color: #4c6579;
        font-family: inherit;
        font-size: 12px;
        outline: none;
    }

    .arsip-input {
        padding: 0 12px 0 34px;
    }

    .arsip-select {
        padding: 0 10px;
        cursor: pointer;
    }

    .arsip-input:focus,
    .arsip-select:focus {
        border-color: #4b8abd;
        box-shadow: 0 0 0 2px rgba(75, 138, 189, .08);
    }

    .arsip-input::placeholder {
        color: #9aaab7;
    }


    /* ==============================
       TABLE CARD
    ============================== */

    .arsip-card {
        width: 100%;
        background: #ffffff;
        border: 1px solid #e1e8ee;
        border-radius: 8px;
        overflow: hidden;
    }

    .arsip-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .arsip-table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
    }

    .arsip-table thead th {
        height: 38px;
        padding: 0 9px;
        background: #f7f9fb;
        border-bottom: 1px solid #e3e9ee;
        color: #63788b;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        text-align: left;
        white-space: nowrap;
    }

    .arsip-table tbody td {
        height: 42px;
        padding: 0 9px;
        border-bottom: 1px solid #edf1f4;
        color: #455d70;
        font-size: 11px;
        vertical-align: middle;
    }

    .arsip-table tbody tr:last-child td {
        border-bottom: none;
    }

    .arsip-table tbody tr:hover {
        background: #fbfdff;
    }


    /* ==============================
       COLUMN
    ============================== */

    .tiket-col {
        width: 115px;
    }

    .judul-col {
        width: 205px;
    }

    .kategori-col {
        width: 110px;
    }

    .ditutup-col {
        width: 75px;
    }

    .status-col {
        width: 85px;
    }

    .penilaian-col {
        width: 100px;
    }

    .aksi-col {
        width: 65px;
        text-align: center !important;
    }


    /* ==============================
       TEXT
    ============================== */

    .tiket {
        color: #3c566b;
        font-weight: 600;
        white-space: nowrap;
    }

    .judul {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .kategori {
        max-width: 110px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }


    /* ==============================
       STATUS
    ============================== */

    .status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 55px;
        height: 21px;
        padding: 0 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        box-sizing: border-box;
    }

    .status-selesai {
        background: #dff2e7;
        color: #32835e;
    }

    .status-ditolak {
        background: #f7dcd8;
        color: #c15b51;
    }


    /* ==============================
       RATING
    ============================== */

    .rating {
        white-space: nowrap;
        letter-spacing: 0;
    }

    .rating .star {
        color: #e4ad1e;
        font-size: 12px;
    }

    .rating .empty {
        color: #d8e0e6;
    }

    .no-rating {
        color: #aebac3;
        font-size: 13px;
    }


    /* ==============================
       BUTTON LIHAT
    ============================== */

    .btn-lihat {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 47px;
        height: 26px;
        padding: 0 9px;
        border: 1px solid #cbdce8;
        border-radius: 6px;
        background: #ffffff;
        color: #3c6c8f;
        font-family: inherit;
        font-size: 10px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-lihat:hover {
        background: #eef6fb;
        border-color: #9dbdd2;
    }


    /* ==============================
       EMPTY
    ============================== */

    .empty {
        padding: 45px 20px !important;
        text-align: center;
        color: #8da0af !important;
    }

    .empty-title {
        margin-bottom: 4px;
        color: #5d7487;
        font-size: 13px;
        font-weight: 600;
    }

    .empty-text {
        color: #99aab7;
        font-size: 11px;
    }


    /* ==============================
       FOOTER
    ============================== */

    .arsip-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        min-height: 48px;
        padding: 0 10px;
        border-top: 1px solid #edf1f4;
        box-sizing: border-box;
    }

    .arsip-info {
        margin-right: 4px;
        color: #8b9ba8;
        font-size: 10px;
    }

    .pagination {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .pagination a,
    .pagination span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 27px;
        height: 27px;
        padding: 0 7px;
        border: 1px solid #d9e2e9;
        border-radius: 5px;
        background: #ffffff;
        color: #718596;
        font-size: 10px;
        text-decoration: none;
        box-sizing: border-box;
    }

    .pagination a:hover {
        background: #f1f6fa;
    }

    .pagination .active {
        background: #326c9b;
        border-color: #326c9b;
        color: #ffffff;
        font-weight: 700;
    }

    .pagination .disabled {
        color: #c2ccd3;
        background: #fafcfd;
    }


    /* ==============================
       RESPONSIVE
    ============================== */

    @media (max-width: 1050px) {

        .arsip-filter {
            grid-template-columns: 1fr 1fr;
        }

    }

    @media (max-width: 650px) {

        .arsip-filter {
            grid-template-columns: 1fr;
        }

        .arsip-header h1 {
            font-size: 26px;
        }

        .arsip-footer {
            justify-content: center;
            flex-wrap: wrap;
            padding: 10px;
        }

    }
</style>


<div class="arsip-page">


    {{-- ======================================================
         BREADCRUMB
    ======================================================= --}}

    <div class="arsip-breadcrumb">

        <span>⌂</span>

        <span>›</span>

        <span>Arsip Pengaduan</span>

        <span>›</span>

        <span class="active">
            Pengaduan Selesai & Ditolak
        </span>

    </div>


    {{-- ======================================================
         HEADER
    ======================================================= --}}

    <div class="arsip-header">

        <h1>
            Arsip Pengaduan
        </h1>

        <p>
            Pengaduan yang sudah selesai atau ditolak. Hanya dapat dilihat.
        </p>

    </div>


    {{-- ======================================================
         FILTER
    ======================================================= --}}

    <form
        action="{{ route('petugas.pengaduan.arsip') }}"
        method="GET"
        class="arsip-filter"
    >

        {{-- SEARCH --}}

        <div class="arsip-search">

            <span class="arsip-search-icon">
                ⌕
            </span>

            <input
                type="text"
                name="keyword"
                class="arsip-input"
                value="{{ request('keyword') }}"
                placeholder="Cari arsip berdasarkan tiket atau judul..."
            >

        </div>


        {{-- PERIODE --}}

        <select
            name="periode"
            class="arsip-select"
            onchange="this.form.submit()"
        >

            <option value="">
                Semua periode
            </option>

            <option
                value="2026-08_2026-10"
                {{ request('periode') == '2026-08_2026-10' ? 'selected' : '' }}
            >
                Agt - Okt 2026
            </option>

            <option
                value="2026-05_2026-07"
                {{ request('periode') == '2026-05_2026-07' ? 'selected' : '' }}
            >
                Mei - Jul 2026
            </option>

            <option
                value="2026-02_2026-04"
                {{ request('periode') == '2026-02_2026-04' ? 'selected' : '' }}
            >
                Feb - Apr 2026
            </option>

        </select>


        {{-- KATEGORI --}}

        <select
            name="kategori"
            class="arsip-select"
            onchange="this.form.submit()"
        >

            <option value="">
                Semua kategori
            </option>

            @foreach ($kategori as $item)

                <option
                    value="{{ $item->id_kategori }}"
                    {{ request('kategori') == $item->id_kategori ? 'selected' : '' }}
                >
                    {{ $item->nama_kategori }}
                </option>

            @endforeach

        </select>


        {{-- STATUS --}}

        <select
            name="status"
            class="arsip-select"
            onchange="this.form.submit()"
        >

            <option
                value=""
                {{ request('status') == '' ? 'selected' : '' }}
            >
                Selesai & Ditolak
            </option>

            <option
                value="selesai"
                {{ request('status') == 'selesai' ? 'selected' : '' }}
            >
                Selesai
            </option>

            <option
                value="ditolak"
                {{ request('status') == 'ditolak' ? 'selected' : '' }}
            >
                Ditolak
            </option>

        </select>

    </form>


    {{-- ======================================================
         TABLE
    ======================================================= --}}

    <div class="arsip-card">

        <div class="arsip-table-wrapper">

            <table class="arsip-table">

                <thead>

                    <tr>

                        <th class="tiket-col">
                            Tiket
                        </th>

                        <th class="judul-col">
                            Judul
                        </th>

                        <th class="kategori-col">
                            Kategori
                        </th>

                        <th class="ditutup-col">
                            Ditutup
                        </th>

                        <th class="status-col">
                            Status
                        </th>

                        <th class="penilaian-col">
                            Penilaian
                        </th>

                        <th class="aksi-col">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($arsip as $item)

                        <tr>

                            {{-- TIKET --}}

                            <td>

                                <span class="tiket">
                                    {{ $item->no_tiket ?? '-' }}
                                </span>

                            </td>


                            {{-- JUDUL --}}

                            <td>

                                <div
                                    class="judul"
                                    title="{{ $item->judul ?? '-' }}"
                                >
                                    {{ $item->judul ?? '-' }}
                                </div>

                            </td>


                            {{-- KATEGORI --}}

                            <td>

                                <div
                                    class="kategori"
                                    title="{{ $item->nama_kategori ?? '-' }}"
                                >
                                    {{ $item->nama_kategori ?? '-' }}
                                </div>

                            </td>


                            {{-- DITUTUP --}}

                            <td>

                                @if ($item->updated_at)

                                    {{ \Carbon\Carbon::parse($item->updated_at)->format('d M') }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- STATUS --}}

                            <td>

                                @if ($item->status === 'selesai')

                                    <span class="status status-selesai">
                                        Selesai
                                    </span>

                                @elseif ($item->status === 'ditolak')

                                    <span class="status status-ditolak">
                                        Ditolak
                                    </span>

                                @else

                                    <span class="status">
                                        {{ ucfirst($item->status ?? '-') }}
                                    </span>

                                @endif

                            </td>


                            {{-- PENILAIAN --}}

                            <td>

                                @php

                                    $nilai = null;

                                    if (isset($item->penilaian)) {
                                        $nilai = $item->penilaian;
                                    } elseif (isset($item->rating)) {
                                        $nilai = $item->rating;
                                    } elseif (isset($item->nilai)) {
                                        $nilai = $item->nilai;
                                    }

                                    $nilai = is_numeric($nilai)
                                        ? (int) $nilai
                                        : 0;

                                @endphp


                                @if ($nilai > 0)

                                    <span class="rating">

                                        @for ($i = 1; $i <= 5; $i++)

                                            @if ($i <= $nilai)

                                                <span class="star">
                                                    ★
                                                </span>

                                            @else

                                                <span class="star empty">
                                                    ★
                                                </span>

                                            @endif

                                        @endfor

                                    </span>

                                @else

                                    <span class="no-rating">
                                        —
                                    </span>

                                @endif

                            </td>


                            {{-- LIHAT --}}

                            <td class="aksi-col">

                                <a
                                    href="{{ route('petugas.pengaduan.show', $item->id_pengaduan) }}"
                                    class="btn-lihat"
                                >
                                    Lihat
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="empty"
                            >

                                <div class="empty-title">
                                    Belum ada arsip pengaduan
                                </div>

                                <div class="empty-text">
                                    Pengaduan selesai atau ditolak akan tampil di sini.
                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- ==================================================
             PAGINATION
        =================================================== --}}

        @if ($arsip->total() > 0)

            <div class="arsip-footer">

                <div class="arsip-info">

                    Menampilkan
                    {{ $arsip->firstItem() }}
                    -
                    {{ $arsip->lastItem() }}
                    dari
                    {{ $arsip->total() }}

                </div>


                <div class="pagination">

                    @if ($arsip->onFirstPage())

                        <span class="disabled">
                            ‹
                        </span>

                    @else

                        <a href="{{ $arsip->previousPageUrl() }}">
                            ‹
                        </a>

                    @endif


                    @foreach (
                        $arsip->getUrlRange(
                            max(1, $arsip->currentPage() - 2),
                            min($arsip->lastPage(), $arsip->currentPage() + 2)
                        )
                        as $page => $url
                    )

                        @if ($page == $arsip->currentPage())

                            <span class="active">
                                {{ $page }}
                            </span>

                        @else

                            <a href="{{ $url }}">
                                {{ $page }}
                            </a>

                        @endif

                    @endforeach


                    @if ($arsip->hasMorePages())

                        <a href="{{ $arsip->nextPageUrl() }}">
                            ›
                        </a>

                    @else

                        <span class="disabled">
                            ›
                        </span>

                    @endif

                </div>

            </div>

        @endif

    </div>

</div>

@endsection