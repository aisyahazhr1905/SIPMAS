```blade
@extends('layouts.warga')

@section('title', 'Detail Pengaduan')

@section('content')

<div class="page-header">

    <div>
        <a
            href="{{ route('warga.pengaduan.index') }}"
            class="back-link"
        >
            ← Kembali ke Pengaduan Saya
        </a>

        <h1>Detail Pengaduan</h1>
        <p>Informasi lengkap mengenai pengaduan Anda.</p>
    </div>

</div>


{{-- INFORMASI UTAMA --}}
<div class="detail-card">

    <div class="detail-header">

        <div>
            <span class="ticket-label">Nomor Tiket</span>

            <h2>
                {{ $pengaduan->no_tiket }}
            </h2>
        </div>

        @php

            $statusClass = match($pengaduan->status) {

                'diajukan' =>
                    'status-diajukan',

                'diterima' =>
                    'status-diterima',

                'diverifikasi' =>
                    'status-verifikasi',

                'diteruskan' =>
                    'status-diteruskan',

                'diproses' =>
                    'status-proses',

                'selesai' =>
                    'status-selesai',

                'ditolak' =>
                    'status-ditolak',

                default =>
                    'status-default',
            };

            $statusLabel = match($pengaduan->status) {

                'diajukan' =>
                    'Diajukan',

                'diterima' =>
                    'Diterima',

                'diverifikasi' =>
                    'Diverifikasi',

                'diteruskan' =>
                    'Diteruskan',

                'diproses' =>
                    'Diproses',

                'selesai' =>
                    'Selesai',

                'ditolak' =>
                    'Ditolak',

                default =>
                    ucfirst($pengaduan->status),
            };

        @endphp

        <span class="status {{ $statusClass }}">
            {{ $statusLabel }}
        </span>

    </div>


    <div class="detail-grid">

        <div class="detail-item">

            <span class="label">
                Judul Pengaduan
            </span>

            <span class="value">
                {{ $pengaduan->judul }}
            </span>

        </div>


        <div class="detail-item">

            <span class="label">
                Kategori
            </span>

            <span class="value">
                {{ $pengaduan->kategori->nama_kategori ?? '-' }}
            </span>

        </div>


        <div class="detail-item">

            <span class="label">
                Tanggal Pengaduan
            </span>

            <span class="value">

                {{ $pengaduan->tgl_pengaduan?->format('d F Y, H:i') ?? '-' }}

            </span>

        </div>


        <div class="detail-item">

            <span class="label">
                Prioritas
            </span>

            <span class="value">

                {{ ucfirst($pengaduan->prioritas ?? '-') }}

            </span>

        </div>


        <div class="detail-item full">

            <span class="label">
                Lokasi Kejadian
            </span>

            <span class="value">

                {{ $pengaduan->lokasi_kejadian }}

            </span>

        </div>


        <div class="detail-item full">

            <span class="label">
                Uraian Pengaduan
            </span>

            <div class="description">

                {{ $pengaduan->uraian }}

            </div>

        </div>

    </div>

</div>


{{-- BATAS WAKTU --}}
@if($pengaduan->batas_waktu)

<div class="deadline-card">

    <div class="deadline-icon">
        ⏰
    </div>

    <div>

        <strong>
            Batas Waktu Penanganan
        </strong>

        <p>
            {{ $pengaduan->batas_waktu->format('d F Y, H:i') }}
        </p>

    </div>

</div>

@endif


{{-- STATUS TIMELINE --}}
<div class="detail-card">

    <div class="section-title">

        <h2>
            Riwayat Status
        </h2>

        <p>
            Perkembangan pengaduan Anda.
        </p>

    </div>


    <div class="timeline">

        {{-- DIAJUKAN --}}
        <div class="timeline-item active">

            <div class="timeline-dot">
                ✓
            </div>

            <div class="timeline-content">

                <h3>
                    Pengaduan Diajukan
                </h3>

                <p>
                    Pengaduan berhasil dikirim oleh warga.
                </p>

                <span>

                    {{ $pengaduan->tgl_pengaduan?->format('d F Y, H:i') ?? '-' }}

                </span>

            </div>

        </div>


        {{-- DITERIMA --}}
        @if(in_array($pengaduan->status, [
            'diterima',
            'diverifikasi',
            'diteruskan',
            'diproses',
            'selesai'
        ]))

        <div class="timeline-item active">

            <div class="timeline-dot">
                ✓
            </div>

            <div class="timeline-content">

                <h3>
                    Pengaduan Diterima
                </h3>

                <p>
                    Pengaduan telah diterima oleh petugas.
                </p>

            </div>

        </div>

        @endif


        {{-- DIVERIFIKASI --}}
        @if(in_array($pengaduan->status, [
            'diverifikasi',
            'diteruskan',
            'diproses',
            'selesai'
        ]))

        <div class="timeline-item active">

            <div class="timeline-dot">
                ✓
            </div>

            <div class="timeline-content">

                <h3>
                    Pengaduan Diverifikasi
                </h3>

                <p>
                    Pengaduan telah diverifikasi oleh petugas.
                </p>

            </div>

        </div>

        @endif


        {{-- DITERUSKAN --}}
        @if(in_array($pengaduan->status, [
            'diteruskan',
            'diproses',
            'selesai'
        ]))

        <div class="timeline-item active">

            <div class="timeline-dot">
                ✓
            </div>

            <div class="timeline-content">

                <h3>
                    Pengaduan Diteruskan
                </h3>

                <p>
                    Pengaduan telah diteruskan untuk ditindaklanjuti.
                </p>

            </div>

        </div>

        @endif


        {{-- DIPROSES --}}
        @if(in_array($pengaduan->status, [
            'diproses',
            'selesai'
        ]))

        <div class="timeline-item active">

            <div class="timeline-dot">
                ✓
            </div>

            <div class="timeline-content">

                <h3>
                    Pengaduan Diproses
                </h3>

                <p>
                    Pengaduan sedang dalam proses penanganan.
                </p>

            </div>

        </div>

        @endif


        {{-- SELESAI --}}
        @if($pengaduan->status === 'selesai')

        <div class="timeline-item active">

            <div class="timeline-dot">
                ✓
            </div>

            <div class="timeline-content">

                <h3>
                    Pengaduan Selesai
                </h3>

                <p>
                    Pengaduan telah selesai ditangani.
                </p>

                @if($pengaduan->tgl_selesai)

                    <span>
                        {{ $pengaduan->tgl_selesai->format('d F Y, H:i') }}
                    </span>

                @endif

            </div>

        </div>

        @endif


        {{-- DITOLAK --}}
        @if($pengaduan->status === 'ditolak')

        <div class="timeline-item rejected">

            <div class="timeline-dot">
                !
            </div>

            <div class="timeline-content">

                <h3>
                    Pengaduan Ditolak
                </h3>

                <p>
                    Pengaduan tidak dapat diproses lebih lanjut.
                </p>

            </div>

        </div>

        @endif

    </div>

</div>


{{-- INFORMASI PETUGAS --}}
@if($pengaduan->petugas)

<div class="detail-card">

    <div class="section-title">

        <h2>
            Petugas Penanganan
        </h2>

    </div>

    <div class="officer">

        <div class="officer-avatar">
            {{ strtoupper(substr($pengaduan->petugas->nama ?? 'P', 0, 1)) }}
        </div>

        <div>

            <strong>
                {{ $pengaduan->petugas->nama ?? '-' }}
            </strong>

            <p>
                Petugas SIPMAS
            </p>

        </div>

    </div>

</div>

@endif


{{-- PENILAIAN --}}
{{-- PENILAIAN --}}
@if($pengaduan->status === 'selesai')

<div class="rating-card">

    <div class="section-title">

        <h2>
            Penilaian Pengaduan
        </h2>

        <p>
            Berikan penilaian terhadap pelayanan pengaduan Anda.
        </p>

    </div>

    @if($pengaduan->penilaian)

        <div class="rating-info">

            <div class="stars">
                @for($i = 1; $i <= 5; $i++)
                    <span style="color: {{ $i <= $pengaduan->penilaian->rating ? '#f59e0b' : '#cbd5e1' }};">
                        ★
                    </span>
                @endfor
            </div>

            <p>
                Anda sudah memberikan penilaian
                <strong>{{ $pengaduan->penilaian->rating }}/5</strong>.
            </p>

            @if($pengaduan->penilaian->komentar)
                <p style="margin-top:10px;">
                    "{{ $pengaduan->penilaian->komentar }}"
                </p>
            @endif

        </div>

    @else

        <div class="rating-info">

            <div class="stars">
                <span>★</span>
                <span>★</span>
                <span>★</span>
                <span>★</span>
                <span>★</span>
            </div>

            <p>
                Penilaian dapat diberikan setelah pengaduan selesai.
            </p>

            <a
                href="{{ route('warga.penilaian.create', $pengaduan->id_pengaduan) }}"
                style="
                    display:inline-block;
                    margin-top:15px;
                    padding:10px 18px;
                    background:#1e3a8a;
                    color:white;
                    text-decoration:none;
                    border-radius:8px;
                    font-size:13px;
                    font-weight:600;
                "
            >
                ★ Beri Penilaian
            </a>

        </div>

    @endif

</div>

@endif


<style>

    .page-header {
        margin-bottom: 22px;
    }

    .back-link {
        display: inline-block;
        margin-bottom: 12px;
        color: #1e3a8a;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .page-header h1 {
        margin: 0 0 6px;
        color: #172554;
        font-size: 26px;
    }

    .page-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .detail-card,
    .rating-card {
        margin-bottom: 20px;
        padding: 22px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .detail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .ticket-label {
        display: block;
        margin-bottom: 5px;
        color: #64748b;
        font-size: 12px;
    }

    .detail-header h2 {
        margin: 0;
        color: #1e3a8a;
        font-size: 19px;
    }

    .status {
        display: inline-flex;
        padding: 7px 12px;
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

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        padding-top: 20px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .detail-item.full {
        grid-column: 1 / -1;
    }

    .label {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .value {
        color: #1e293b;
        font-size: 14px;
        line-height: 1.6;
    }

    .description {
        padding: 14px;
        border-radius: 8px;
        background: #f8fafc;
        color: #334155;
        line-height: 1.7;
        font-size: 14px;
        white-space: pre-line;
    }

    .deadline-card {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        padding: 17px 20px;
        border: 1px solid #fde68a;
        border-radius: 10px;
        background: #fffbeb;
    }

    .deadline-icon {
        font-size: 25px;
    }

    .deadline-card strong {
        display: block;
        margin-bottom: 4px;
        color: #92400e;
    }

    .deadline-card p {
        margin: 0;
        color: #78350f;
        font-size: 13px;
    }

    .section-title {
        margin-bottom: 20px;
    }

    .section-title h2 {
        margin: 0 0 5px;
        color: #172554;
        font-size: 18px;
    }

    .section-title p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .timeline {
        position: relative;
        padding-left: 10px;
    }

    .timeline-item {
        position: relative;
        display: flex;
        gap: 15px;
        padding-bottom: 25px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-dot {
        position: relative;
        z-index: 2;
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #1e3a8a;
        color: white;
        font-size: 13px;
        font-weight: 700;
    }

    .timeline-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 14px;
        top: 30px;
        width: 2px;
        height: calc(100% - 20px);
        background: #cbd5e1;
    }

    .timeline-content h3 {
        margin: 2px 0 5px;
        color: #1e293b;
        font-size: 14px;
    }

    .timeline-content p {
        margin: 0 0 5px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.5;
    }

    .timeline-content span {
        color: #94a3b8;
        font-size: 11px;
    }

    .timeline-item.rejected .timeline-dot {
        background: #dc2626;
    }

    .officer {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .officer-avatar {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #dbeafe;
        color: #1e3a8a;
        font-weight: 700;
    }

    .officer strong {
        color: #1e293b;
        font-size: 14px;
    }

    .officer p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .rating-card {
        border: 1px solid #dbeafe;
    }

    .rating-info {
        padding: 20px;
        text-align: center;
        border-radius: 10px;
        background: #f8fafc;
    }

    .stars {
        margin-bottom: 8px;
        color: #f59e0b;
        font-size: 30px;
        letter-spacing: 4px;
    }

    .rating-info p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    @media (max-width: 700px) {

        .detail-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-item.full {
            grid-column: auto;
        }

    }

</style>

@endsection
```