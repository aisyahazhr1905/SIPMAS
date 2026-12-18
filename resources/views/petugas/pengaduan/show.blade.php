@extends('petugas.petugas')

@section('title', 'Detail Pengaduan - SIPMAS')

@section('breadcrumb')

    <span>Pengaduan Masuk</span>

    <span>›</span>

    <span>
        {{ $pengaduan->no_tiket ?? '-' }}
    </span>

    <span>›</span>

    <strong>Detail Pengaduan</strong>

@endsection


@push('styles')

<style>

/* =========================================================
   DETAIL PENGADUAN
========================================================= */

.detail-page {
    width: 100%;
}

.detail-heading {
    margin-bottom: 16px;
}

.detail-heading h1 {
    margin: 0 0 4px;

    color: #243447;

    font-size: 25px;

    font-weight: 700;
}

.detail-heading p {
    margin: 0;

    color: #71859a;

    font-size: 13px;
}


/* =========================================================
   GRID UTAMA
========================================================= */

.detail-grid {
    display: grid;

    grid-template-columns:
        minmax(0, 1.7fr)
        minmax(280px, .95fr);

    gap: 14px;

    align-items: start;
}


/* =========================================================
   CARD
========================================================= */

.detail-card {
    background: #ffffff;

    border: 1px solid #dce5ed;

    border-radius: 11px;

    padding: 16px;

    box-shadow: 0 1px 2px rgba(30, 55, 80, .02);

    margin-bottom: 14px;
}


/* =========================================================
   HEADER
========================================================= */

.complaint-header {
    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 15px;

    padding-bottom: 13px;

    border-bottom: 1px solid #edf1f5;

    margin-bottom: 14px;
}

.complaint-title {
    margin: 0 0 5px;

    color: #243447;

    font-size: 18px;

    font-weight: 700;

    line-height: 1.35;
}

.complaint-ticket {
    color: #316a9f;

    font-size: 11px;

    font-weight: 700;
}


/* =========================================================
   STATUS
========================================================= */

.status-badge {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 6px 12px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: 700;

    white-space: nowrap;
}

.status-diajukan {
    background: #e3edf8;
    color: #356d9f;
}

.status-diverifikasi {
    background: #dcecff;
    color: #2164bd;
}

.status-diteruskan {
    background: #e8e4f7;
    color: #6656a0;
}

.status-diproses {
    background: #fff0d1;
    color: #ad7516;
}

.status-selesai {
    background: #dff3e7;
    color: #287957;
}

.status-ditolak {
    background: #ffe0e0;
    color: #cc4d55;
}


/* =========================================================
   INFO GRID
========================================================= */

.info-grid {
    display: grid;

    grid-template-columns: 1fr 1fr;

    column-gap: 30px;

    row-gap: 14px;
}

.info-item {
    min-width: 0;
}

.info-label {
    margin-bottom: 4px;

    color: #8193a5;

    font-size: 11px;
}

.info-value {
    color: #2e4052;

    font-size: 12px;

    line-height: 1.5;

    font-weight: 500;

    word-break: break-word;
}

.info-value strong {
    color: #243447;

    font-weight: 700;
}


/* =========================================================
   SECTION TITLE
========================================================= */

.section-title {
    margin: 0 0 12px;

    color: #26384a;

    font-size: 14px;

    font-weight: 700;
}


/* =========================================================
   DESKRIPSI
========================================================= */

.description-box {
    margin-top: 16px;

    padding-top: 14px;

    border-top: 1px solid #edf1f5;
}

.description-label {
    margin-bottom: 5px;

    color: #8193a5;

    font-size: 11px;
}

.description-text {
    color: #394b5d;

    font-size: 12px;

    line-height: 1.65;

    white-space: pre-line;
}


/* =========================================================
   PRIORITAS
========================================================= */

.priority-badge {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 6px 12px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: 700;
}

.priority-tinggi {
    background: #ffdede;
    color: #d34e56;
}

.priority-sedang {
    background: #fff0d0;
    color: #ad7516;
}

.priority-rendah {
    background: #d9f2e5;
    color: #287a58;
}


/* =========================================================
   TIMELINE
========================================================= */

.timeline {
    position: relative;

    padding-left: 22px;
}

.timeline::before {
    content: "";

    position: absolute;

    left: 5px;

    top: 5px;

    bottom: 5px;

    width: 1px;

    background: #d9e3ec;
}

.timeline-item {
    position: relative;

    padding-bottom: 18px;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-dot {
    position: absolute;

    left: -22px;

    top: 3px;

    width: 11px;

    height: 11px;

    border-radius: 50%;

    background: #3975a9;

    border: 2px solid #ffffff;

    box-shadow: 0 0 0 1px #3975a9;
}

.timeline-status {
    color: #2e4052;

    font-size: 12px;

    font-weight: 700;

    margin-bottom: 3px;
}

.timeline-meta {
    color: #8495a5;

    font-size: 10px;

    margin-bottom: 5px;
}

.timeline-note {
    color: #536779;

    font-size: 11px;

    line-height: 1.5;
}


/* =========================================================
   TANGGAPAN
========================================================= */

.response-item {
    padding: 12px;

    border: 1px solid #e2e9ef;

    border-radius: 8px;

    background: #fafcfe;

    margin-bottom: 9px;
}

.response-item:last-child {
    margin-bottom: 0;
}

.response-header {
    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 10px;

    margin-bottom: 6px;
}

.response-name {
    color: #30475c;

    font-size: 11px;

    font-weight: 700;
}

.response-date {
    color: #8a9aaa;

    font-size: 10px;
}

.response-text {
    color: #526577;

    font-size: 11px;

    line-height: 1.55;

    white-space: pre-line;
}


/* =========================================================
   PENERUSAN
========================================================= */

.forward-box {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 12px;
}

.forward-item {
    padding: 10px;

    background: #f7f9fb;

    border-radius: 7px;
}

.forward-label {
    color: #8393a2;

    font-size: 10px;

    margin-bottom: 3px;
}

.forward-value {
    color: #34495a;

    font-size: 11px;

    font-weight: 600;
}


/* =========================================================
   ACTION
========================================================= */

.action-card {
    position: sticky;

    top: 15px;
}

.action-list {
    display: flex;

    flex-direction: column;

    gap: 8px;
}

.detail-action {
    width: 100%;

    min-height: 38px;

    padding: 0 12px;

    border: 1px solid #bfd3e5;

    border-radius: 7px;

    background: #ffffff;

    color: #316a9f;

    text-decoration: none;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 12px;

    font-weight: 600;

    transition: .2s ease;
}

.detail-action:hover {
    background: #f1f6fa;
}

.detail-action.primary {
    background: #316fa5;

    border-color: #316fa5;

    color: #ffffff;
}

.detail-action.primary:hover {
    background: #285d8b;
}

.detail-action.success {
    background: #3c8b65;

    border-color: #3c8b65;

    color: #ffffff;
}

.detail-action.success:hover {
    background: #327653;
}

.detail-action.warning {
    background: #b98528;

    border-color: #b98528;

    color: #ffffff;
}

.detail-action.warning:hover {
    background: #9c6f20;
}

.detail-action.danger {
    background: #c85a60;

    border-color: #c85a60;

    color: #ffffff;
}

.detail-action.danger:hover {
    background: #ad4b51;
}

.back-action {
    margin-top: 8px;

    color: #687d90;

    border-color: #d3dee7;
}


/* =========================================================
   ALERT
========================================================= */

.detail-alert {
    padding: 11px 13px;

    margin-bottom: 14px;

    border-radius: 8px;

    font-size: 12px;

    line-height: 1.5;
}

.detail-alert.success {
    background: #e7f6ed;

    border: 1px solid #c5e8d2;

    color: #287957;
}

.detail-alert.error {
    background: #fff0f0;

    border: 1px solid #f0caca;

    color: #bd4d55;
}


/* =========================================================
   EMPTY
========================================================= */

.empty-data {
    padding: 18px;

    border-radius: 8px;

    background: #f7f9fb;

    color: #8a9aaa;

    font-size: 11px;

    text-align: center;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .detail-grid {
        grid-template-columns: 1fr;
    }

    .action-card {
        position: static;
    }

}

@media (max-width: 600px) {

    .info-grid,
    .forward-box {
        grid-template-columns: 1fr;
    }

    .complaint-header {
        flex-direction: column;
    }

}

</style>

@endpush


@section('content')

<div class="detail-page">


    {{-- =====================================================
         FLASH MESSAGE
    ====================================================== --}}

    @if(session('success'))

        <div class="detail-alert success">
            {{ session('success') }}
        </div>

    @endif


    @if(session('error'))

        <div class="detail-alert error">
            {{ session('error') }}
        </div>

    @endif


    {{-- =====================================================
         JUDUL
    ====================================================== --}}

    <div class="detail-heading">

        <h1>
            Detail Pengaduan
        </h1>

        <p>
            Informasi lengkap dan riwayat proses pengaduan masyarakat.
        </p>

    </div>


    {{-- =====================================================
         GRID
    ====================================================== --}}

    <div class="detail-grid">


        {{-- =================================================
             KOLOM KIRI
        ================================================== --}}

        <div>


            {{-- =============================================
                 INFORMASI PENGADUAN
            ============================================== --}}

            <div class="detail-card">

                <div class="complaint-header">

                    <div>

                        <h2 class="complaint-title">
                            {{ $pengaduan->judul ?? 'Tanpa Judul' }}
                        </h2>

                        <div class="complaint-ticket">
                            Tiket:
                            {{ $pengaduan->no_tiket ?? '-' }}
                        </div>

                    </div>


                    @php
                        $status = strtolower($pengaduan->status ?? '');
                    @endphp

                    <span class="status-badge status-{{ $status }}">

                        {{ ucfirst(str_replace('_', ' ', $status ?: '-')) }}

                    </span>

                </div>


                <div class="info-grid">


                    <div class="info-item">

                        <div class="info-label">
                            Nama Pelapor
                        </div>

                        <div class="info-value">
                            {{ $pengaduan->nama_pelapor ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            NIK
                        </div>

                        <div class="info-value">
                            {{ $pengaduan->nik ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            No. HP
                        </div>

                        <div class="info-value">
                            {{ $pengaduan->no_hp ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Kategori
                        </div>

                        <div class="info-value">
                            {{ $pengaduan->nama_kategori ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Prioritas
                        </div>

                        <div class="info-value">

                            @php
                                $prioritas = strtolower($pengaduan->prioritas ?? '');
                            @endphp

                            @if($prioritas === 'tinggi')

                                <span class="priority-badge priority-tinggi">
                                    Tinggi
                                </span>

                            @elseif($prioritas === 'sedang')

                                <span class="priority-badge priority-sedang">
                                    Sedang
                                </span>

                            @elseif($prioritas === 'rendah')

                                <span class="priority-badge priority-rendah">
                                    Rendah
                                </span>

                            @else

                                -

                            @endif

                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Sumber Pengaduan
                        </div>

                        <div class="info-value">
                            {{ $pengaduan->sumber_pengaduan ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Tanggal Pengaduan
                        </div>

                        <div class="info-value">

                            @if($pengaduan->tgl_pengaduan)

                                {{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('d F Y H:i') }}

                            @elseif($pengaduan->created_at)

                                {{ \Carbon\Carbon::parse($pengaduan->created_at)->format('d F Y H:i') }}

                            @else

                                -

                            @endif

                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Batas Waktu
                        </div>

                        <div class="info-value">

                            @if($pengaduan->batas_waktu)

                                {{ \Carbon\Carbon::parse($pengaduan->batas_waktu)->format('d F Y H:i') }}

                            @else

                                -

                            @endif

                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Lokasi Kejadian
                        </div>

                        <div class="info-value">
                            {{ $pengaduan->lokasi_kejadian ?? '-' }}
                        </div>

                    </div>

                </div>


                <div class="description-box">

                    <div class="description-label">
                        Uraian Pengaduan
                    </div>

                    <div class="description-text">
                        {{ $pengaduan->uraian ?? '-' }}
                    </div>

                </div>

            </div>


            {{-- =============================================
                 RIWAYAT STATUS
            ============================================== --}}

            <div class="detail-card">

                <h3 class="section-title">
                    Riwayat Status
                </h3>


                @if(isset($riwayat) && $riwayat->count())

                    <div class="timeline">

                        @foreach($riwayat as $item)

                            <div class="timeline-item">

                                <span class="timeline-dot"></span>


                                <div class="timeline-status">

                                    {{ ucfirst(str_replace('_', ' ', $item->status ?? '-')) }}

                                </div>


                                <div class="timeline-meta">

                                    {{ $item->nama_lengkap ?? 'Petugas' }}

                                    •


                                    @if($item->tgl_perubahan)

                                        {{ \Carbon\Carbon::parse($item->tgl_perubahan)->format('d M Y H:i') }}

                                    @else

                                        -

                                    @endif

                                </div>


                                @if(!empty($item->keterangan))

                                    <div class="timeline-note">
                                        {{ $item->keterangan }}
                                    </div>

                                @elseif(!empty($item->catatan))

                                    <div class="timeline-note">
                                        {{ $item->catatan }}
                                    </div>

                                @endif

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="empty-data">
                        Belum ada riwayat status pengaduan.
                    </div>

                @endif

            </div>


            {{-- =============================================
                 TANGGAPAN PETUGAS
            ============================================== --}}

            <div class="detail-card">

                <h3 class="section-title">
                    Tanggapan Petugas
                </h3>


                @if(isset($tanggapan) && $tanggapan->count())

                    @foreach($tanggapan as $item)

                        <div class="response-item">

                            <div class="response-header">

                                <div class="response-name">
                                    {{ $item->nama_lengkap ?? 'Petugas' }}
                                </div>

                                <div class="response-date">

                                    @if($item->tgl_tanggapan)

                                        {{ \Carbon\Carbon::parse($item->tgl_tanggapan)->format('d M Y H:i') }}

                                    @else

                                        -

                                    @endif

                                </div>

                            </div>


                            <div class="response-text">
                                {{ $item->isi_tanggapan ?? '-' }}
                            </div>

                        </div>

                    @endforeach

                @else

                    <div class="empty-data">
                        Belum ada tanggapan dari petugas.
                    </div>

                @endif

            </div>


            {{-- =============================================
                 PENERUSAN
            ============================================== --}}

            <div class="detail-card">

                <h3 class="section-title">
                    Informasi Penerusan
                </h3>


                @if($penerusan)

                    <div class="forward-box">


                        <div class="forward-item">

                            <div class="forward-label">
                                Seksi Tujuan
                            </div>

                            <div class="forward-value">
                                {{ $penerusan->nama_seksi ?? '-' }}
                            </div>

                        </div>


                        <div class="forward-item">

                            <div class="forward-label">
                                RT / RW
                            </div>

                            <div class="forward-value">

                                RT {{ $penerusan->no_rt ?? '-' }}

                                /

                                RW {{ $penerusan->no_rw ?? '-' }}

                            </div>

                        </div>


                        <div class="forward-item">

                            <div class="forward-label">
                                Tanggal Penerusan
                            </div>

                            <div class="forward-value">

                                @if($penerusan->tgl_penerusan)

                                    {{ \Carbon\Carbon::parse($penerusan->tgl_penerusan)->format('d M Y H:i') }}

                                @else

                                    -

                                @endif

                            </div>

                        </div>


                        <div class="forward-item">

                            <div class="forward-label">
                                Catatan
                            </div>

                            <div class="forward-value">
                                {{ $penerusan->catatan ?? '-' }}
                            </div>

                        </div>

                    </div>

                @else

                    <div class="empty-data">
                        Pengaduan belum pernah diteruskan.
                    </div>

                @endif

            </div>


        </div>


        {{-- =================================================
             KOLOM KANAN
        ================================================== --}}

        <div>


            {{-- =============================================
                 AKSI
            ============================================== --}}

            <div class="detail-card action-card">

                <h3 class="section-title">
                    Aksi Pengaduan
                </h3>


                <div class="action-list">


                    {{-- VERIFIKASI --}}

                    @if(in_array($status, ['diajukan', 'diterima']))

                        <a
                            href="{{ route('petugas.pengaduan.form-verifikasi', $pengaduan->id_pengaduan) }}"
                            class="detail-action primary"
                        >
                            Verifikasi Pengaduan
                        </a>

                    @endif


                    {{-- TERUSKAN --}}

                    @if(in_array($status, ['diverifikasi', 'diteruskan']))

                        <a
                            href="{{ route('petugas.pengaduan.form-teruskan', $pengaduan->id_pengaduan) }}"
                            class="detail-action warning"
                        >
                            Atur Prioritas & Teruskan
                        </a>

                    @endif


                    {{-- PERBARUI --}}

                    @if(in_array($status, ['diteruskan', 'diproses']))

                        <a
                            href="{{ route('petugas.pengaduan.form-perbarui', $pengaduan->id_pengaduan) }}"
                            class="detail-action success"
                        >
                            Perbarui Pengaduan
                        </a>

                    @endif


                    {{-- EDIT --}}

                    @if(!in_array($status, ['selesai', 'ditolak']))

                        <a
                            href="{{ route('petugas.pengaduan.edit', $pengaduan->id_pengaduan) }}"
                            class="detail-action"
                        >
                            Edit Pengaduan
                        </a>

                    @endif


                    {{-- KEMBALI --}}

                    <a
                        href="{{ route('petugas.pengaduan.index') }}"
                        class="detail-action back-action"
                    >
                        ← Kembali ke Pengaduan
                    </a>

                </div>

            </div>


            {{-- =============================================
                 DATA PELAPOR
            ============================================== --}}

            <div class="detail-card">

                <h3 class="section-title">
                    Data Pelapor
                </h3>


                <div class="info-grid">

                    <div class="info-item">

                        <div class="info-label">
                            Nama Lengkap
                        </div>

                        <div class="info-value">
                            {{ $pengaduan->nama_pelapor ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            NIK
                        </div>

                        <div class="info-value">
                            {{ $pengaduan->nik ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            No. HP
                        </div>

                        <div class="info-value">
                            {{ $pengaduan->no_hp ?? '-' }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Alamat
                        </div>

                        <div class="info-value">
                            {{ $pengaduan->alamat ?? '-' }}
                        </div>

                    </div>

                </div>

            </div>


        </div>


    </div>

</div>

@endsection