@extends('petugas.petugas')

@section('title', 'Notifikasi - SIPMAS')

@section('breadcrumb')
    Notifikasi
@endsection

@push('styles')
<style>
    .notification-page {
        padding: 28px;
    }

    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
    }

    .notification-title h1 {
        margin: 0 0 8px;
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
    }

    .notification-title p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
    }

    .btn-read-all {
        border: none;
        background: #2563eb;
        color: #ffffff;
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-read-all:hover {
        background: #1d4ed8;
    }

    .notification-tabs {
        display: flex;
        gap: 10px;
        margin-bottom: 18px;
    }

    .notification-tab {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 10px 16px;
        color: #6b7280;
        font-size: 13px;
        font-weight: 600;
    }

    .notification-tab.active {
        background: #eff6ff;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .notification-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .notification-card {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 18px 20px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        text-decoration: none;
        transition: 0.2s;
    }

    .notification-card:hover {
        border-color: #bfdbfe;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04);
    }

    .notification-card.unread {
        background: #f8fbff;
        border-left: 4px solid #2563eb;
    }

    .notification-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-content h3 {
        margin: 0 0 6px;
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
    }

    .notification-content p {
        margin: 0 0 9px;
        font-size: 13px;
        line-height: 1.6;
        color: #6b7280;
    }

    .notification-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        font-size: 12px;
        color: #9ca3af;
    }

    .ticket-number {
        font-weight: 700;
        color: #2563eb;
    }

    .unread-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #2563eb;
        position: absolute;
        top: 20px;
        right: 20px;
    }

    .empty-notification {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 60px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 55px;
        height: 55px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #f3f4f6;
        color: #9ca3af;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .empty-notification h3 {
        margin: 0 0 7px;
        color: #374151;
        font-size: 16px;
    }

    .empty-notification p {
        margin: 0;
        color: #9ca3af;
        font-size: 13px;
    }

    @media (max-width: 768px) {
        .notification-page {
            padding: 18px;
        }

        .notification-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .btn-read-all {
            width: 100%;
        }

        .notification-title h1 {
            font-size: 24px;
        }
    }
</style>
@endpush

@section('content')

@php
    $semuaNotifikasi = $notifikasi ?? collect();

    $jumlahSemua = $semuaNotifikasi->count();

    $jumlahBelumDibaca = $semuaNotifikasi->filter(function ($item) {
        return isset($item->status_baca)
            && $item->status_baca === 'belum_dibaca';
    })->count();
@endphp

<div class="notification-page">

    <div class="notification-header">

        <div class="notification-title">
            <h1>Notifikasi</h1>

            <p>
                Pengaduan baru, pengingat, dan pembaruan penanganan.
            </p>
        </div>

        @if($jumlahBelumDibaca > 0)

            <form
                action="{{ route('petugas.notifikasi.baca.semua') }}"
                method="POST"
            >
                @csrf

                <button
                    type="submit"
                    class="btn-read-all"
                >
                    ✓ Tandai semua dibaca
                </button>
            </form>

        @endif

    </div>

    <div class="notification-tabs">

        <div class="notification-tab active">
            Semua {{ $jumlahSemua }}
        </div>

        <div class="notification-tab">
            Belum dibaca {{ $jumlahBelumDibaca }}
        </div>

    </div>

    <div class="notification-list">

        @forelse($semuaNotifikasi as $item)

            @php
                $belumDibaca =
                    isset($item->status_baca)
                    && $item->status_baca === 'belum_dibaca';
            @endphp

            <div class="notification-card {{ $belumDibaca ? 'unread' : '' }}">

                <div class="notification-icon">
                    🔔
                </div>

                <div class="notification-content">

                    <h3>
                        @if(isset($item->judul_notifikasi))
                            {{ $item->judul_notifikasi }}
                        @elseif(isset($item->judul))
                            {{ $item->judul }}
                        @else
                            Pembaruan Pengaduan
                        @endif
                    </h3>

                    <p>
                        @if(isset($item->pesan))
                            {{ $item->pesan }}
                        @elseif(isset($item->isi_notifikasi))
                            {{ $item->isi_notifikasi }}
                        @else
                            Terdapat pembaruan pada pengaduan
                            {{ $item->no_tiket ?? '-' }}.
                        @endif
                    </p>

                    <div class="notification-meta">

                        @if(isset($item->no_tiket))

                            <span class="ticket-number">
                                {{ $item->no_tiket }}
                            </span>

                            <span>·</span>

                        @endif

                        @if(isset($item->tgl_kirim))

                            <span>
                                {{ \Carbon\Carbon::parse($item->tgl_kirim)->format('d M Y H:i') }}
                            </span>

                        @endif

                    </div>

                </div>

                @if($belumDibaca)
                    <span class="unread-dot"></span>
                @endif

            </div>

        @empty

            <div class="empty-notification">

                <div class="empty-icon">
                    🔔
                </div>

                <h3>
                    Belum ada notifikasi
                </h3>

                <p>
                    Notifikasi pengaduan akan muncul di halaman ini.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection