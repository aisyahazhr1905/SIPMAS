@extends('layouts.warga')

@section('title', 'Detail Pengaduan')

@section('breadcrumb', 'Detail Pengaduan')

@section('content')

@php
    $statusClass = match($pengaduan->status) {
        'diajukan' => 'status-diajukan',
        'diterima' => 'status-diterima',
        'diverifikasi' => 'status-verifikasi',
        'diteruskan' => 'status-diteruskan',
        'diproses' => 'status-proses',
        'selesai' => 'status-selesai',
        'ditolak' => 'status-ditolak',
        default => 'status-default',
    };

    $statusLabel = match($pengaduan->status) {
        'diajukan' => 'Diajukan',
        'diterima' => 'Diterima',
        'diverifikasi' => 'Diverifikasi',
        'diteruskan' => 'Diteruskan',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
        default => ucfirst($pengaduan->status),
    };
@endphp


{{-- HEADER --}}
<div class="page-header">

    <div>

        <a
            href="{{ route('warga.pengaduan.index') }}"
            class="back-link"
        >
            ← Kembali ke Pengaduan Saya
        </a>

        <h1>Detail Pengaduan</h1>

        <p>
            Informasi lengkap mengenai pengaduan Anda.
        </p>

    </div>

</div>


{{-- NOTIFIKASI BERHASIL --}}
@if(session('success'))

    <div class="alert-success">
        {{ session('success') }}
    </div>

@endif


{{-- INFORMASI UTAMA --}}
<div class="detail-card">

    <div class="detail-header">

        <div>

            <span class="ticket-label">
                Nomor Tiket
            </span>

            <h2>
                {{ $pengaduan->no_tiket }}
            </h2>

        </div>

        <span class="status {{ $statusClass }}">
            {{ $statusLabel }}
        </span>

    </div>


    <div class="detail-grid">

        {{-- JUDUL --}}
        <div class="detail-item">

            <span class="label">
                Judul Pengaduan
            </span>

            <span class="value">
                {{ $pengaduan->judul }}
            </span>

        </div>


        {{-- KATEGORI --}}
        <div class="detail-item">

            <span class="label">
                Kategori
            </span>

            <span class="value">
                {{ $pengaduan->kategori?->nama_kategori ?? '-' }}
            </span>

        </div>


        {{-- TANGGAL --}}
        <div class="detail-item">

            <span class="label">
                Tanggal Pengaduan
            </span>

            <span class="value">

                {{ $pengaduan->tgl_pengaduan?->format('d F Y, H:i') ?? '-' }}

            </span>

        </div>


        {{-- PRIORITAS --}}
        <div class="detail-item">

            <span class="label">
                Prioritas
            </span>

            <span class="value">

                {{ ucfirst($pengaduan->prioritas ?? '-') }}

            </span>

        </div>


        {{-- LOKASI --}}
        <div class="detail-item full">

            <span class="label">
                Lokasi Kejadian
            </span>

            <span class="value">
                {{ $pengaduan->lokasi_kejadian ?? '-' }}
            </span>

        </div>


        {{-- URAIAN --}}
        <div class="detail-item full">

            <span class="label">
                Uraian Pengaduan
            </span>

            <div class="description">

                {{ $pengaduan->uraian ?? '-' }}

            </div>

        </div>


        {{-- LAMPIRAN --}}
        <div class="detail-item full">

            <span class="label">
                Lampiran Pengaduan
            </span>

            @if($pengaduan->lampiran && $pengaduan->lampiran->count() > 0)

                <div class="lampiran-grid">

                    @foreach($pengaduan->lampiran as $lampiran)

                        <a
                            href="{{ asset('storage/' . $lampiran->path_file) }}"
                            target="_blank"
                            class="lampiran-item"
                        >

                            <img
                                src="{{ asset('storage/' . $lampiran->path_file) }}"
                                alt="Lampiran pengaduan"
                            >

                            <span>
                                Lihat Foto
                            </span>

                        </a>

                    @endforeach

                </div>

            @else

                <div class="empty-box">
                    Tidak ada lampiran foto.
                </div>

            @endif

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


{{-- RIWAYAT STATUS --}}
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


{{-- PETUGAS --}}
@if($pengaduan->petugas)

    <div class="detail-card">

        <div class="section-title">

            <h2>
                Petugas Penanganan
            </h2>

            <p>
                Petugas yang menangani pengaduan Anda.
            </p>

        </div>


        <div class="officer">

            @php
                $namaPetugas = $pengaduan->petugas->nama_lengkap ?? 'Petugas';
                $initialPetugas = strtoupper(substr($namaPetugas, 0, 1));
            @endphp

            <div class="officer-avatar">
                {{ $initialPetugas }}
            </div>

            <div>

                <strong>
                    {{ $namaPetugas }}
                </strong>

                <p>
                    Petugas SIPMAS
                </p>

            </div>

        </div>

    </div>

@endif


{{-- TANGGAPAN PETUGAS --}}
@if($pengaduan->tanggapan && $pengaduan->tanggapan->count() > 0)

    <div class="response-card">

        <div class="section-title">

            <h2>
                Tanggapan Petugas
            </h2>

            <p>
                Tanggapan atau informasi dari petugas mengenai pengaduan Anda.
            </p>

        </div>


        @foreach($pengaduan->tanggapan as $tanggapan)

            <div class="response-item">

                <div class="response-icon">
                    💬
                </div>

                <div class="response-content">

                    <div class="response-text">
                        {{ $tanggapan->isi_tanggapan }}
                    </div>

                    <div class="response-date">

                        {{ $tanggapan->tgl_tanggapan?->format('d F Y, H:i') ?? '-' }}

                    </div>

                </div>

            </div>

            @if(!$loop->last)

                <div class="response-divider"></div>

            @endif

        @endforeach

    </div>

@endif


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

                        <span
                            class="{{ $i <= $pengaduan->penilaian->rating ? 'star-active' : 'star-empty' }}"
                        >
                            ★
                        </span>

                    @endfor

                </div>

                <p>

                    Anda sudah memberikan penilaian

                    <strong>
                        {{ $pengaduan->penilaian->rating }}/5
                    </strong>

                </p>


                @if($pengaduan->penilaian->komentar)

                    <div class="rating-comment">

                        "{{ $pengaduan->penilaian->komentar }}"

                    </div>

                @endif

            </div>

        @else

            <div class="rating-info">

                <div class="stars">

                    <span class="star-empty">★</span>
                    <span class="star-empty">★</span>
                    <span class="star-empty">★</span>
                    <span class="star-empty">★</span>
                    <span class="star-empty">★</span>

                </div>

                <p>
                    Pengaduan telah selesai. Silakan berikan penilaian terhadap pelayanan petugas.
                </p>


                <a
                    href="{{ route('warga.penilaian.create', $pengaduan->id_pengaduan) }}"
                    class="rating-button"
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

    .back-link:hover {
        text-decoration: underline;
    }

    .page-header h1 {
        margin: 0 0 6px;
        color: #172554;
        font-size: 26px;
        font-weight: 700;
    }

    .page-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }


    /* ALERT */

    .alert-success {
        margin-bottom: 20px;
        padding: 13px 16px;
        border-radius: 9px;
        background: #dcfce7;
        border: 1px solid #bbf7d0;
        color: #166534;
        font-size: 13px;
        font-weight: 600;
    }


    /* CARD */

    .detail-card,
    .response-card,
    .rating-card {
        margin-bottom: 20px;
        padding: 22px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }


    /* DETAIL HEADER */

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


    /* STATUS */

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


    /* DETAIL GRID */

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


    /* LAMPIRAN */

    .lampiran-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .lampiran-item {
        width: 145px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        text-decoration: none;
        transition: .2s;
    }

    .lampiran-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, .10);
    }

    .lampiran-item img {
        display: block;
        width: 100%;
        height: 105px;
        object-fit: cover;
        background: #f1f5f9;
    }

    .lampiran-item span {
        display: block;
        padding: 8px 10px;
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
    }

    .empty-box {
        padding: 13px;
        border-radius: 8px;
        background: #f8fafc;
        color: #94a3b8;
        font-size: 13px;
    }


    /* DEADLINE */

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
        font-size: 14px;
    }

    .deadline-card p {
        margin: 0;
        color: #78350f;
        font-size: 13px;
    }


    /* SECTION TITLE */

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


    /* TIMELINE */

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
        color: #fff;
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


    /* PETUGAS */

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
        font-size: 16px;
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


    /* RESPONSE */

    .response-card {
        border: 1px solid #ccebdc;
        background: #fff;
    }

    .response-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 14px;
        border-radius: 9px;
        background: #eefaf5;
    }

    .response-icon {
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #d1fae5;
        font-size: 16px;
    }

    .response-content {
        flex: 1;
    }

    .response-text {
        color: #334155;
        font-size: 13px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .response-date {
        margin-top: 7px;
        color: #94a3b8;
        font-size: 11px;
    }

    .response-divider {
        height: 1px;
        margin: 12px 0;
        background: #e2e8f0;
    }


    /* RATING */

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
        font-size: 30px;
        letter-spacing: 4px;
    }

    .star-active {
        color: #f59e0b;
    }

    .star-empty {
        color: #cbd5e1;
    }

    .rating-info p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .rating-comment {
        max-width: 650px;
        margin: 14px auto 0;
        padding: 12px 15px;
        border-radius: 8px;
        background: #fff;
        color: #475569;
        font-size: 13px;
        font-style: italic;
        line-height: 1.6;
    }

    .rating-button {
        display: inline-block;
        margin-top: 14px;
        padding: 10px 18px;
        border-radius: 8px;
        background: #1e3a8a;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .rating-button:hover {
        background: #172554;
    }


    /* RESPONSIVE */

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

        .lampiran-item {
            width: 125px;
        }

    }

</style>

@endsection 