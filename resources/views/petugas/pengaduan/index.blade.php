@extends('petugas.petugas')

@section('title', 'Pengaduan Masuk - SIPMAS')

@section('breadcrumb')
    <strong>Pengaduan Masuk</strong>
@endsection

@push('styles')
<style>
    /* =====================================================
       PENGADUAN MASUK
       Sidebar + Navbar menggunakan petugas.blade.php
    ===================================================== */

    .pengaduan-heading {
        margin-bottom: 18px;
    }

    .pengaduan-heading h1 {
        margin: 0 0 5px;
        color: #26384c;
        font-size: 30px;
        line-height: 1.2;
        font-weight: 700;
    }

    .pengaduan-heading p {
        margin: 0;
        color: #8291a0;
        font-size: 14px;
    }

    /* FILTER */

    .filter-row {
        display: grid;
        grid-template-columns: minmax(300px, 1fr) 180px 180px 150px;
        gap: 12px;
        margin-bottom: 14px;
    }

    .filter-input,
    .filter-select {
        width: 100%;
        height: 46px;
        border: 1px solid #d8e2eb;
        border-radius: 8px;
        background: #fff;
        color: #34485c;
        font-size: 13px;
        padding: 0 14px;
        outline: none;
    }

    .filter-input:focus,
    .filter-select:focus {
        border-color: #3975a9;
        box-shadow: 0 0 0 2px rgba(57,117,169,.08);
    }

    /* TABS */

    .tabs {
        display: flex;
        align-items: center;
        gap: 30px;
        height: 50px;
        border-bottom: 1px solid #dfe6ed;
        margin-bottom: 12px;
    }

    .tab {
        position: relative;
        height: 50px;
        border: none;
        background: transparent;
        color: #8291a0;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 0;
    }

    .tab.active {
        color: #316a9f;
        font-weight: 700;
    }

    .tab.active::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 2px;
        background: #316a9f;
    }

    .tab-count {
        min-width: 22px;
        height: 20px;
        padding: 0 6px;
        border-radius: 10px;
        background: #e8eef4;
        color: #8192a3;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 600;
    }

    .tab.active .tab-count {
        color: #316a9f;
    }

    /* TABLE */

    .table-card {
        background: #fff;
        border: 1px solid #dce4eb;
        border-radius: 10px;
        overflow: hidden;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .pengaduan-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .pengaduan-table thead {
        background: #f6f8fb;
    }

    .pengaduan-table th {
        height: 48px;
        padding: 0 14px;
        color: #718398;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 700;
        text-align: left;
        border-bottom: 1px solid #e0e7ee;
        white-space: nowrap;
    }

    .pengaduan-table td {
        min-height: 60px;
        padding: 14px;
        color: #34485c;
        font-size: 13px;
        border-bottom: 1px solid #e7edf2;
        vertical-align: middle;
        white-space: nowrap;
    }

    .pengaduan-table tbody tr:hover {
        background: #fafcff;
    }

    .pengaduan-table tbody tr:last-child td {
        border-bottom: none;
    }

    .ticket {
        color: #316a9f;
        font-weight: 700;
        font-size: 12px;
    }

    .title-cell {
        color: #34485c;
        max-width: 240px;
    }

    /* PRIORITAS */

    .priority,
    .status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .priority-high {
        background: #ffdede;
        color: #d34e56;
    }

    .priority-medium {
        background: #fff0d0;
        color: #ad7516;
    }

    .priority-low {
        background: #d9f2e5;
        color: #287a58;
    }

    /* STATUS */

    .status-diterima,
    .status-diajukan {
        background: #e3edf8;
        color: #356d9f;
    }

    .status-diverifikasi {
        background: #dcecff;
        color: #2164bd;
    }

    .status-diproses {
        background: #fff0d1;
        color: #ad7516;
    }

    .status-diteruskan {
        background: #e8e4f7;
        color: #6656a0;
    }

    .status-selesai {
        background: #dff3e7;
        color: #287957;
    }

    .status-ditolak {
        background: #ffe0e0;
        color: #cc4d55;
    }

    /* AKSI */

    .action-btn {
        min-width: 82px;
        height: 36px;
        padding: 0 14px;
        border: 1px solid #bfd3e5;
        border-radius: 7px;
        background: #fff;
        color: #316a9f;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .action-btn:hover {
        background: #f1f6fa;
    }

    .action-btn.primary {
        background: #316fa5;
        border-color: #316fa5;
        color: #fff;
    }

    .action-btn.primary:hover {
        background: #285d8b;
    }

    /* EMPTY */

    .empty-row {
        padding: 55px 20px !important;
        text-align: center;
        color: #91a0ad;
    }

    .empty-row strong {
        display: block;
        margin-bottom: 6px;
        color: #40566b;
        font-size: 15px;
    }

    /* FOOTER */

    .table-footer {
        min-height: 60px;
        padding: 0 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #8291a0;
        font-size: 12px;
    }

    .pagination {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .page-btn {
        min-width: 34px;
        height: 34px;
        padding: 0 8px;
        border: 1px solid #d8e1e9;
        background: #fff;
        color: #718398;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .page-btn:hover {
        background: #f2f6fa;
    }

    .page-btn.active {
        background: #316fa5;
        border-color: #316fa5;
        color: #fff;
        font-weight: 700;
    }

    /* INFO */

    .info-box {
        margin-top: 14px;
        padding: 12px 15px;
        background: #eaf4ff;
        border: 1px solid #c6ddf5;
        border-radius: 8px;
        color: #2868ad;
        font-size: 12px;
        line-height: 1.6;
    }

    .info-box strong {
        font-weight: 700;
    }

    @media (max-width: 1100px) {
        .filter-row {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 700px) {
        .filter-row {
            grid-template-columns: 1fr;
        }

        .tabs {
            gap: 18px;
            overflow-x: auto;
        }

        .table-footer {
            flex-direction: column;
            gap: 10px;
            padding: 14px;
        }
    }
</style>
@endpush


@section('content')

    {{-- FLASH SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- FLASH ERROR --}}
    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif


    {{-- JUDUL HALAMAN --}}
    <div class="pengaduan-heading">

        <h1>
            Pengaduan Masuk
        </h1>

        <p>
            Verifikasi, tentukan prioritas, lalu teruskan ke seksi terkait.
        </p>

    </div>


    {{-- FILTER --}}
    <form
        method="GET"
        action="{{ route('petugas.pengaduan.index') }}"
        class="filter-row"
    >

        <input
            type="text"
            name="keyword"
            class="filter-input"
            placeholder="⌕  Cari tiket, judul, atau pelapor..."
            value="{{ request('keyword') }}"
        >


        <select
            name="kategori"
            class="filter-select"
        >

            <option value="">
                Semua kategori
            </option>

            @if(isset($kategori))

                @foreach($kategori as $kat)

                    <option
                        value="{{ $kat->id_kategori }}"
                        {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}
                    >
                        {{ $kat->nama_kategori }}
                    </option>

                @endforeach

            @endif

        </select>


        <select
            name="prioritas"
            class="filter-select"
        >

            <option value="">
                Semua prioritas
            </option>

            <option
                value="tinggi"
                {{ request('prioritas') == 'tinggi' ? 'selected' : '' }}
            >
                Tinggi
            </option>

            <option
                value="sedang"
                {{ request('prioritas') == 'sedang' ? 'selected' : '' }}
            >
                Sedang
            </option>

            <option
                value="rendah"
                {{ request('prioritas') == 'rendah' ? 'selected' : '' }}
            >
                Rendah
            </option>

        </select>


        <select
            name="status"
            class="filter-select"
        >

            <option value="">
                Semua status
            </option>

            <option
                value="diterima"
                {{ request('status') == 'diterima' ? 'selected' : '' }}
            >
                Diterima
            </option>

            <option
                value="diajukan"
                {{ request('status') == 'diajukan' ? 'selected' : '' }}
            >
                Diajukan
            </option>

            <option
                value="diverifikasi"
                {{ request('status') == 'diverifikasi' ? 'selected' : '' }}
            >
                Diverifikasi
            </option>

            <option
                value="diproses"
                {{ request('status') == 'diproses' ? 'selected' : '' }}
            >
                Diproses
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


    {{-- TAB STATUS --}}
    <div class="tabs">

        <div class="tab active">
            Semua

            <span class="tab-count">
                {{ $jumlahSemua ?? (isset($rows) ? $rows->count() : 0) }}
            </span>
        </div>


        <div class="tab">

            Diterima

            <span class="tab-count">
                {{ $jumlahDiterima ?? 0 }}
            </span>

        </div>


        <div class="tab">

            Diverifikasi

            <span class="tab-count">
                {{ $jumlahDiverifikasi ?? 0 }}
            </span>

        </div>


        <div class="tab">

            Diproses

            <span class="tab-count">
                {{ $jumlahDiproses ?? 0 }}
            </span>

        </div>

    </div>


    {{-- DATA --}}
    <div class="table-card">

        <div class="table-wrapper">

            <table class="pengaduan-table">

                <thead>

                    <tr>

                        <th>Tiket</th>

                        <th>Judul</th>

                        <th>Pelapor</th>

                        <th>Tanggal</th>

                        <th>Prioritas</th>

                        <th>Status</th>

                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>

                    @php
                        $dataPengaduan = $rows ?? $pengaduan ?? collect();
                    @endphp


                    @forelse($dataPengaduan as $item)

                        @php
                            $status = strtolower($item->status ?? '');
                        @endphp

                        <tr>

                            {{-- TIKET --}}
                            <td>

                                <span class="ticket">
                                    {{ $item->no_tiket ?? '-' }}
                                </span>

                            </td>


                            {{-- JUDUL --}}
                            <td>

                                <div class="title-cell">
                                    {{ $item->judul ?? '-' }}
                                </div>

                            </td>


                            {{-- PELAPOR --}}
                            <td>
                                {{ $item->nama_pelapor ?? '-' }}
                            </td>


                            {{-- TANGGAL --}}
                            <td>

                                @if($item->created_at)

                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d M') }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- PRIORITAS --}}
                            <td>

                                @if(($item->prioritas ?? '') === 'tinggi')

                                    <span class="priority priority-high">
                                        Tinggi
                                    </span>

                                @elseif(($item->prioritas ?? '') === 'sedang')

                                    <span class="priority priority-medium">
                                        Sedang
                                    </span>

                                @elseif(($item->prioritas ?? '') === 'rendah')

                                    <span class="priority priority-low">
                                        Rendah
                                    </span>

                                @else

                                    <span>
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- STATUS --}}
                            <td>

                                @if($status === 'diterima' || $status === 'diajukan')

                                    <span class="status status-diterima">
                                        {{ ucfirst($item->status) }}
                                    </span>

                                @elseif($status === 'diverifikasi')

                                    <span class="status status-diverifikasi">
                                        Diverifikasi
                                    </span>

                                @elseif($status === 'diproses')

                                    <span class="status status-diproses">
                                        Diproses
                                    </span>

                                @elseif($status === 'diteruskan')

                                    <span class="status status-diteruskan">
                                        Diteruskan
                                    </span>

                                @elseif($status === 'selesai')

                                    <span class="status status-selesai">
                                        Selesai
                                    </span>

                                @elseif($status === 'ditolak')

                                    <span class="status status-ditolak">
                                        Ditolak
                                    </span>

                                @else

                                    <span class="status status-diterima">
                                        {{ ucfirst($item->status ?? '-') }}
                                    </span>

                                @endif

                            </td>


                            {{-- AKSI --}}
                            <td>
                                @php
                                    $status = strtolower($item->status ?? '');
                                @endphp

                                @if($status === 'diajukan' || $status === 'diterima')
                                    {{-- Pengaduan baru --}}
                                    <a
                                        href="{{ route('petugas.pengaduan.form-verifikasi', $item->id_pengaduan) }}"
                                        class="action-btn primary"
                                    >
                                        Verifikasi
                                    </a>

                                @elseif($status === 'diverifikasi')
                                    {{-- Sudah diverifikasi --}}
                                    <a
                                        href="{{ route('petugas.pengaduan.form-teruskan', $item->id_pengaduan) }}"
                                        class="action-btn primary"
                                    >
                                        Teruskan
                                    </a>

                                @elseif($status === 'diteruskan' || $status === 'diproses')
                                    {{-- Sedang diproses --}}
                                    <a
                                        href="{{ route('petugas.pengaduan.form-perbarui', $item->id_pengaduan) }}"
                                        class="action-btn primary"
                                    >
                                        Perbarui
                                    </a>

                                @elseif($status === 'selesai' || $status === 'ditolak')
                                    {{-- Sudah selesai / ditolak --}}
                                    <a
                                        href="{{ route('petugas.pengaduan.show', $item->id_pengaduan) }}"
                                        class="action-btn"
                                    >
                                        Lihat
                                    </a>

                                @else
                                    {{-- Status lainnya --}}
                                    <a
                                        href="{{ route('petugas.pengaduan.show', $item->id_pengaduan) }}"
                                        class="action-btn"
                                    >
                                        Lihat
                                    </a>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="empty-row"
                            >

                                <strong>
                                    Belum ada pengaduan masuk
                                </strong>

                                Tidak ada data pengaduan yang dapat ditampilkan.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- FOOTER --}}
        <div class="table-footer">

            <div>

                @if(isset($rows) && $rows instanceof \Illuminate\Pagination\AbstractPaginator)

                    Menampilkan
                    {{ $rows->firstItem() ?? 0 }}
                    -
                    {{ $rows->lastItem() ?? 0 }}
                    dari
                    {{ $rows->total() }}
                    pengaduan

                @else

                    Menampilkan
                    {{ isset($dataPengaduan) ? $dataPengaduan->count() : 0 }}
                    pengaduan

                @endif

            </div>


            @if(isset($rows) && $rows instanceof \Illuminate\Pagination\AbstractPaginator)

                <div class="pagination">

                    @if($rows->onFirstPage())

                        <span class="page-btn">
                            ‹
                        </span>

                    @else

                        <a
                            href="{{ $rows->previousPageUrl() }}"
                            class="page-btn"
                        >
                            ‹
                        </a>

                    @endif


                    @foreach($rows->getUrlRange(1, $rows->lastPage()) as $page => $url)

                        <a
                            href="{{ $url }}"
                            class="page-btn {{ $page == $rows->currentPage() ? 'active' : '' }}"
                        >
                            {{ $page }}
                        </a>

                    @endforeach


                    @if($rows->hasMorePages())

                        <a
                            href="{{ $rows->nextPageUrl() }}"
                            class="page-btn"
                        >
                            ›
                        </a>

                    @else

                        <span class="page-btn">
                            ›
                        </span>

                    @endif

                </div>

            @endif

        </div>

    </div>


    {{-- INFORMASI ALUR --}}
    <div class="info-box">

        <strong>ⓘ Cara membaca kolom Aksi:</strong>

        tombol berubah mengikuti status.

        <strong>Diterima → Verifikasi</strong>

        ·

        <strong>Diverifikasi → Teruskan</strong>

        ·

        <strong>Diproses → Perbarui</strong>

    </div>

@endsection