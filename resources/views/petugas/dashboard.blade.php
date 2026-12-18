@extends('petugas.petugas')

@section('title', 'Dashboard Petugas - SIPMAS')

@section('breadcrumb')
    <strong>Dashboard</strong>
@endsection

@push('styles')
<style>
    /* =====================================================
       DASHBOARD PETUGAS
    ===================================================== */

    .dashboard-alert {
        min-height: 55px;
        background: #fff5df;
        border: 1px solid #f1d99f;
        border-radius: 7px;
        color: #a16c19;
        display: flex;
        align-items: center;
        padding: 0 18px;
        font-size: 14px;
        margin-bottom: 22px;
    }

    /* =====================================================
       STATISTIK
    ===================================================== */

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 22px;
    }

    .dashboard-stat {
        min-height: 108px;
        background: white;
        border: 1px solid #e1e7ed;
        border-radius: 9px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .dashboard-stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 10px;
        background: #e9f0f8;
        color: #3b71a3;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .dashboard-stat-icon.yellow {
        background: #fff2d4;
        color: #e2a62e;
    }

    .dashboard-stat-icon.red {
        background: #ffe2e2;
        color: #dc5b62;
    }

    .dashboard-stat-number {
        font-size: 30px;
        line-height: 1;
        font-weight: 700;
        color: #263d54;
        margin-bottom: 7px;
    }

    .dashboard-stat-label {
        font-size: 14px;
        color: #8e9dac;
    }

    /* =====================================================
       CARD
    ===================================================== */

    .dashboard-card {
        background: white;
        border: 1px solid #e1e7ed;
        border-radius: 9px;
        overflow: hidden;
    }

    .dashboard-card-header {
        min-height: 78px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 20px;
        border-bottom: 1px solid #edf1f5;
        gap: 15px;
    }

    .dashboard-card-title {
        font-size: 20px;
        font-weight: 600;
        color: #2c4359;
    }

    .dashboard-card-actions {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .dashboard-filter {
        height: 45px;
        border: 1px solid #dce4ec;
        background: white;
        border-radius: 7px;
        padding: 0 15px;
        color: #41647f;
        font-size: 13px;
        cursor: pointer;
    }

    .dashboard-add {
        height: 45px;
        border: none;
        border-radius: 7px;
        background: #356b9d;
        color: white;
        padding: 0 18px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        white-space: nowrap;
    }

    .dashboard-add:hover {
        background: #285c8c;
    }

    /* =====================================================
       TABLE
    ===================================================== */

    .dashboard-table-wrapper {
        overflow-x: auto;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .dashboard-table th {
        height: 50px;
        padding: 0 16px;
        background: #fafbfd;
        color: #8797a7;
        font-size: 11px;
        text-align: left;
        text-transform: uppercase;
        font-weight: 600;
        white-space: nowrap;
    }

    .dashboard-table td {
        height: 58px;
        padding: 0 16px;
        border-top: 1px solid #edf1f5;
        color: #516579;
        font-size: 14px;
        white-space: nowrap;
    }

    .dashboard-ticket {
        color: #316a9f;
        font-weight: 700;
        font-size: 13px;
    }

    /* =====================================================
       STATUS & PRIORITAS
    ===================================================== */

    .dashboard-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
    }

    .priority-rendah {
        background: #d9f2e5;
        color: #287a58;
    }

    .priority-sedang {
        background: #fff0d0;
        color: #a87516;
    }

    .priority-tinggi {
        background: #ffdede;
        color: #d34e56;
    }

    .status-diajukan,
    .status-diterima,
    .status-diverifikasi {
        background: #e3edf8;
        color: #356d9f;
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

    .dashboard-late {
        color: #e95258 !important;
        font-weight: 600;
    }

    /* =====================================================
       BUTTON PROSES
    ===================================================== */

    .dashboard-process {
        border: 1px solid #dce5ed;
        background: white;
        color: #3970a2;
        border-radius: 15px;
        padding: 7px 13px;
        font-size: 12px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }

    .dashboard-process:hover {
        background: #f1f6fa;
    }

    .dashboard-process-primary {
        background: #356b9d;
        border-color: #356b9d;
        color: #ffffff;
        font-weight: 600;
    }

    .dashboard-process-primary:hover {
        background: #285c8c;
        border-color: #285c8c;
        color: #ffffff;
    }

    /* =====================================================
       PAGINATION
    ===================================================== */

    .dashboard-pagination {
        height: 65px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 7px;
        padding: 0 18px;
    }

    .dashboard-page {
        width: 34px;
        height: 34px;
        border: 1px solid #dce4ec;
        background: white;
        border-radius: 6px;
        color: #8c9baa;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
    }

    .dashboard-page.active {
        background: #356b9d;
        border-color: #356b9d;
        color: white;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media (max-width: 1200px) {
        .dashboard-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 700px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
        }

        .dashboard-card-header {
            align-items: flex-start;
            flex-direction: column;
            padding-top: 18px;
            padding-bottom: 18px;
        }

        .dashboard-card-actions {
            width: 100%;
            flex-direction: column;
            align-items: stretch;
        }

        .dashboard-filter,
        .dashboard-add {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush


@section('content')

    <!-- =====================================================
         JUDUL DASHBOARD
    ===================================================== -->

    <div class="page-heading">
        <h1>Dashboard Petugas</h1>
        <p>
            Kelola dan tindak lanjuti pengaduan masyarakat
            Kelurahan Sungai Bangek.
        </p>
    </div>


    <!-- =====================================================
         PERINGATAN BATAS WAKTU
    ===================================================== -->

    @php
        $pengaduanTerlambat = $pengaduan->filter(function ($item) {
            return $item->batas_waktu
                && $item->batas_waktu < now()->toDateString()
                && $item->status != 'selesai';
        })->count();
    @endphp

    @if($pengaduanTerlambat > 0)

        <div class="dashboard-alert">
            <span style="font-size: 18px;">⚠</span>

            <span style="margin-left: 10px;">
                {{ $pengaduanTerlambat }}
                pengaduan melewati batas waktu dan belum ditindaklanjuti.
            </span>
        </div>

    @endif


    <!-- =====================================================
         STATISTIK
    ===================================================== -->

    <div class="dashboard-stats">

        <!-- PENGADUAN BARU -->
        <div class="dashboard-stat">

            <div class="dashboard-stat-icon">
                ✉
            </div>

            <div>

                <div class="dashboard-stat-number">
                    {{ $pengaduan->where('status', 'diajukan')->count() }}
                </div>

                <div class="dashboard-stat-label">
                    Pengaduan baru
                </div>

            </div>

        </div>


        <!-- PERLU VERIFIKASI -->
        <div class="dashboard-stat">

            <div class="dashboard-stat-icon">
                ✓
            </div>

            <div>

                <div class="dashboard-stat-number">
                    {{ $pengaduan->where('status', 'diajukan')->count() }}
                </div>

                <div class="dashboard-stat-label">
                    Perlu verifikasi
                </div>

            </div>

        </div>


        <!-- SEDANG DIPROSES -->
        <div class="dashboard-stat">

            <div class="dashboard-stat-icon yellow">
                ◷
            </div>

            <div>

                <div class="dashboard-stat-number">
                    {{ $pengaduan->where('status', 'diproses')->count() }}
                </div>

                <div class="dashboard-stat-label">
                    Sedang diproses
                </div>

            </div>

        </div>


        <!-- PRIORITAS TINGGI -->
        <div class="dashboard-stat">

            <div class="dashboard-stat-icon red">
                ⚑
            </div>

            <div>

                <div class="dashboard-stat-number">
                    {{ $pengaduan->where('prioritas', 'tinggi')->count() }}
                </div>

                <div class="dashboard-stat-label">
                    Prioritas tinggi
                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         PENGADUAN MASUK
    ===================================================== -->

    <div class="dashboard-card">

        <div class="dashboard-card-header">

            <div class="dashboard-card-title">
                Pengaduan masuk
            </div>

            <div class="dashboard-card-actions">

                <select class="dashboard-filter">
                    <option>Semua status</option>
                    <option>Diajukan</option>
                    <option>Diverifikasi</option>
                    <option>Diproses</option>
                    <option>Selesai</option>
                    <option>Ditolak</option>
                </select>

                <a
                    href="{{ route('petugas.pengaduan.create') }}"
                    class="dashboard-add"
                >
                    + Input Pengaduan Warga
                </a>

            </div>

        </div>


        <!-- =================================================
             TABLE
        ================================================== -->

        <div class="dashboard-table-wrapper">

            <table class="dashboard-table">

                <thead>

                    <tr>
                        <th>No. Tiket</th>
                        <th>Judul</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Batas Waktu</th>
                        <th>Aksi</th>
                    </tr>

                </thead>


                <tbody>

                    @forelse($pengaduan->take(5) as $item)

                        <tr>

                            <!-- NO TIKET -->
                            <td>
                                <span class="dashboard-ticket">
                                    {{ $item->no_tiket }}
                                </span>
                            </td>


                            <!-- JUDUL -->
                            <td>
                                {{ \Illuminate\Support\Str::limit($item->judul, 30) }}
                            </td>


                            <!-- PELAPOR -->
                            <td>
                                {{ $item->nama_pelapor ?? '-' }}
                            </td>


                            <!-- KATEGORI -->
                            <td>
                                {{ $item->nama_kategori ?? '-' }}
                            </td>


                            <!-- PRIORITAS -->
                            <td>

                                @if($item->prioritas)

                                    <span class="dashboard-pill priority-{{ $item->prioritas }}">
                                        {{ ucfirst($item->prioritas) }}
                                    </span>

                                @else

                                    -

                                @endif

                            </td>


                            <!-- STATUS -->
                            <td>

                                <span class="dashboard-pill status-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>

                            </td>


                            <!-- BATAS WAKTU -->
                            <td
                                class="
                                    @if(
                                        $item->batas_waktu &&
                                        $item->batas_waktu < now()->toDateString() &&
                                        $item->status != 'selesai'
                                    )
                                        dashboard-late
                                    @endif
                                "
                            >

                                @if($item->batas_waktu)

                                    {{ \Carbon\Carbon::parse($item->batas_waktu)->format('d M Y') }}

                                @else

                                    -

                                @endif

                            </td>


                            <!-- AKSI -->

                            <td>

                                @php
                                    $status = strtolower(trim($item->status ?? ''));
                                @endphp

                                {{-- DITERIMA / DIAJUKAN --}}
                                @if($status === 'diterima' || $status === 'diajukan')

                                    <a
                                        href="{{ route('petugas.pengaduan.form-verifikasi', $item->id_pengaduan) }}"
                                        class="dashboard-process dashboard-process-primary"
                                    >
                                        Verifikasi
                                    </a>

                                {{-- DIVERIFIKASI --}}
                                @elseif($status === 'diverifikasi')

                                    <a
                                        href="{{ route('petugas.pengaduan.form-teruskan', $item->id_pengaduan) }}"
                                        class="dashboard-process dashboard-process-primary"
                                    >
                                        Teruskan
                                    </a>

                                {{-- DITERUSKAN / DIPROSES --}}
                                @elseif($status === 'diteruskan' || $status === 'diproses')

                                    <a
                                        href="{{ route('petugas.pengaduan.form-perbarui', $item->id_pengaduan) }}"
                                        class="dashboard-process"
                                    >
                                        Perbarui
                                    </a>

                                {{-- SELESAI / DITOLAK --}}
                                @elseif($status === 'selesai' || $status === 'ditolak')

                                    <a
                                        href="{{ route('petugas.pengaduan.show', $item->id_pengaduan) }}"
                                        class="dashboard-process"
                                    >
                                        Lihat
                                    </a>

                                {{-- STATUS LAIN --}}
                                @else

                                    <a
                                        href="{{ route('petugas.pengaduan.show', $item->id_pengaduan) }}"
                                        class="dashboard-process"
                                    >
                                        Lihat
                                    </a>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                style="
                                    text-align: center;
                                    padding: 40px;
                                    font-size: 14px;
                                    color: #8e9dac;
                                "
                            >
                                Belum ada pengaduan masuk.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- =================================================
             PAGINATION
        ================================================== -->

        <div class="dashboard-pagination">

            <div class="dashboard-page">
                ‹
            </div>

            <div class="dashboard-page active">
                1
            </div>

            <div class="dashboard-page">
                2
            </div>

            <div class="dashboard-page">
                ›
            </div>

        </div>

    </div>

@endsection