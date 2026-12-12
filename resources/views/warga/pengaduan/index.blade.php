```blade
@extends('layouts.warga')

@section('title', 'Pengaduan Saya')

@section('content')

<div class="page-header">
    <div>
        <h1>Pengaduan Saya</h1>
        <p>Lihat dan pantau seluruh pengaduan yang telah Anda ajukan.</p>
    </div>

    <a href="{{ route('warga.pengaduan.create') }}" class="btn-primary">
        + Ajukan Pengaduan
    </a>
</div>

@if(session('success'))
<div class="alert-success">
    {{ session('success') }}
</div>
@endif

<div class="filter-card">

    <form method="GET" action="{{ route('warga.pengaduan.index') }}">

        <div class="filter-row">

            <div class="search-box">
                <label for="search">Cari Pengaduan</label>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nomor tiket atau judul...">
            </div>

            <div class="status-box">
                <label for="status">Status</label>

                <select
                    id="status"
                    name="status">
                    <option value="">Semua Status</option>

                    <option
                        value="diajukan"
                        {{ request('status') == 'diajukan' ? 'selected' : '' }}>
                        Diajukan
                    </option>

                    <option
                        value="diterima"
                        {{ request('status') == 'diterima' ? 'selected' : '' }}>
                        Diterima
                    </option>

                    <option
                        value="diverifikasi"
                        {{ request('status') == 'diverifikasi' ? 'selected' : '' }}>
                        Diverifikasi
                    </option>

                    <option
                        value="diteruskan"
                        {{ request('status') == 'diteruskan' ? 'selected' : '' }}>
                        Diteruskan
                    </option>

                    <option
                        value="diproses"
                        {{ request('status') == 'diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option
                        value="selesai"
                        {{ request('status') == 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option
                        value="ditolak"
                        {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>
            </div>

            <button type="submit" class="btn-filter">
                Cari
            </button>

            @if(request()->filled('search') || request()->filled('status'))
            <a
                href="{{ route('warga.pengaduan.index') }}"
                class="btn-reset">
                Reset
            </a>
            @endif

        </div>

    </form>

</div>

<div class="table-card">

    <div class="table-header">
        <div>
            <h2>Daftar Pengaduan</h2>
            <span>
                {{ $pengaduan->total() }} pengaduan
            </span>
        </div>
    </div>

    @if($pengaduan->count() > 0)

    <div class="table-wrapper">

        <table>

            <thead>
                <tr>
                    <th>No. Tiket</th>
                    <th>Judul Pengaduan</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($pengaduan as $item)

                <tr>

                    <td>
                        <strong>
                            {{ $item->no_tiket }}
                        </strong>
                    </td>

                    <td>
                        <div class="judul">
                            {{ $item->judul }}
                        </div>

                        <div class="lokasi">
                            {{ Str::limit($item->lokasi_kejadian, 50) }}
                        </div>
                    </td>

                    <td>
                        {{ $item->kategori->nama_kategori ?? '-' }}
                    </td>

                    <td>
                        {{ $item->tgl_pengaduan?->format('d/m/Y') ?? '-' }}
                    </td>

                    <td>
                        @php
                        $statusClass = match($item->status) {
                        'diajukan' => 'status-diajukan',
                        'diterima' => 'status-diterima',
                        'diverifikasi' => 'status-verifikasi',
                        'diteruskan' => 'status-diteruskan',
                        'diproses' => 'status-proses',
                        'selesai' => 'status-selesai',
                        'ditolak' => 'status-ditolak',
                        default => 'status-default',
                        };

                        $statusLabel = match($item->status) {
                        'diajukan' => 'Diajukan',
                        'diterima' => 'Diterima',
                        'diverifikasi' => 'Diverifikasi',
                        'diteruskan' => 'Diteruskan',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Ditolak',
                        default => ucfirst($item->status),
                        };
                        @endphp

                        <span class="status {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </td>

                    <td>
                        <a
                            href="{{ route('warga.pengaduan.show', $item->id_pengaduan) }}"
                            class="btn-detail">
                            Lihat Detail
                        </a>
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $pengaduan->links() }}
    </div>

    @else

    <div class="empty-state">

        <div class="empty-icon">
            📋
        </div>

        <h3>Belum Ada Pengaduan</h3>

        <p>
            Anda belum pernah mengajukan pengaduan.
        </p>

        <a
            href="{{ route('warga.pengaduan.create') }}"
            class="btn-primary">
            Ajukan Pengaduan Sekarang
        </a>

    </div>

    @endif

</div>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
    }

    .page-header h1 {
        margin: 0 0 6px;
        font-size: 26px;
        color: #172554;
    }

    .page-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        border-radius: 8px;
        background: #1e3a8a;
        color: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        border: none;
        cursor: pointer;
    }

    .btn-primary:hover {
        background: #172554;
    }

    .alert-success {
        margin-bottom: 20px;
        padding: 13px 16px;
        border-radius: 8px;
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .filter-card,
    .table-card {
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .filter-card {
        padding: 20px;
        margin-bottom: 20px;
    }

    .filter-row {
        display: flex;
        align-items: flex-end;
        gap: 14px;
        flex-wrap: wrap;
    }

    .search-box {
        flex: 1;
        min-width: 260px;
    }

    .status-box {
        width: 190px;
    }

    .filter-row label {
        display: block;
        margin-bottom: 7px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .filter-row input,
    .filter-row select {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        outline: none;
        background: white;
        color: #334155;
    }

    .filter-row input:focus,
    .filter-row select:focus {
        border-color: #1e3a8a;
    }

    .btn-filter,
    .btn-reset {
        height: 42px;
        padding: 0 18px;
        border-radius: 7px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
    }

    .btn-filter {
        border: none;
        background: #1e3a8a;
        color: white;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        text-decoration: none;
        border: 1px solid #cbd5e1;
        color: #475569;
        background: white;
    }

    .table-header {
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-header h2 {
        margin: 0 0 5px;
        color: #172554;
        font-size: 18px;
    }

    .table-header span {
        color: #64748b;
        font-size: 13px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        padding: 13px 16px;
        text-align: left;
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    td {
        padding: 15px 16px;
        border-top: 1px solid #f1f5f9;
        color: #334155;
        font-size: 13px;
        vertical-align: middle;
    }

    tbody tr:hover {
        background: #f8fafc;
    }

    td strong {
        color: #1e3a8a;
        white-space: nowrap;
    }

    .judul {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .lokasi {
        color: #94a3b8;
        font-size: 12px;
    }

    .status {
        display: inline-flex;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-diajukan {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-diterima {
        background: #e0f2fe;
        color: #0369a1;
    }

    .status-verifikasi {
        background: #fef3c7;
        color: #92400e;
    }

    .status-diteruskan {
        background: #ede9fe;
        color: #6d28d9;
    }

    .status-proses {
        background: #fef3c7;
        color: #a16207;
    }

    .status-selesai {
        background: #dcfce7;
        color: #166534;
    }

    .status-ditolak {
        background: #fee2e2;
        color: #b91c1c;
    }

    .status-default {
        background: #e2e8f0;
        color: #475569;
    }

    .btn-detail {
        display: inline-block;
        padding: 7px 12px;
        border: 1px solid #1e3a8a;
        border-radius: 6px;
        color: #1e3a8a;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-detail:hover {
        background: #1e3a8a;
        color: white;
    }

    .pagination {
        padding: 18px 20px;
        border-top: 1px solid #e2e8f0;
    }

    .empty-state {
        padding: 60px 20px;
        text-align: center;
    }

    .empty-icon {
        font-size: 42px;
        margin-bottom: 12px;
    }

    .empty-state h3 {
        margin: 0 0 8px;
        color: #1e293b;
    }

    .empty-state p {
        margin: 0 0 20px;
        color: #64748b;
    }

    @media (max-width: 768px) {

        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-header .btn-primary {
            width: 100%;
        }

        .status-box {
            width: 100%;
        }

        .btn-filter,
        .btn-reset {
            flex: 1;
        }
    }
</style>

@endsection
```