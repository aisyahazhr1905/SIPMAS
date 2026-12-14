@extends('layouts.warga')

@section('title', 'Notifikasi')

@section('breadcrumb', 'Notifikasi')

@section('content')

<style>
    .notifikasi-page {
        width: 100%;
    }

    /* =========================
       HEADER
    ========================= */

    .notifikasi-header {
        margin-bottom: 22px;
    }

    .notifikasi-header h1 {
        margin: 0 0 5px;
        color: #27364a;
        font-size: 26px;
        font-weight: 700;
    }

    .notifikasi-header p {
        margin: 0;
        color: #8796a6;
        font-size: 13px;
    }


    /* =========================
       SUCCESS MESSAGE
    ========================= */

    .notifikasi-alert {
        padding: 12px 15px;
        margin-bottom: 18px;

        border-radius: 8px;

        background: #ecf8f1;
        border: 1px solid #ccebd9;

        color: #267348;

        font-size: 13px;
    }


    /* =========================
       CARD
    ========================= */

    .notifikasi-card {
        width: 100%;

        background: #ffffff;

        border: 1px solid #dfe6ed;
        border-radius: 10px;

        overflow: hidden;

        box-shadow: 0 2px 8px rgba(30, 55, 80, 0.03);
    }


    /* =========================
       TOOLBAR
    ========================= */

    .notifikasi-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;

        gap: 15px;

        padding: 16px 18px;

        border-bottom: 1px solid #edf1f4;
    }


    /* =========================
       TABS
    ========================= */

    .notifikasi-tabs {
        display: flex;
        align-items: center;

        gap: 25px;
    }

    .notifikasi-tab {
        position: relative;

        display: inline-block;

        padding: 9px 2px;

        color: #8796a6;

        font-size: 13px;
        font-weight: 500;

        text-decoration: none;

        cursor: pointer;

        transition: color 0.2s ease;
    }

    .notifikasi-tab:hover {
        color: #3179b5;
    }

    .notifikasi-tab.active {
        color: #3179b5;
        font-weight: 700;
    }

    .notifikasi-tab.active::after {
        content: "";

        position: absolute;

        left: 0;
        right: 0;

        bottom: -17px;

        height: 2px;

        background: #3179b5;

        border-radius: 2px;
    }


    /* =========================
       COUNT
    ========================= */

    .notifikasi-count {
        display: inline-flex;

        align-items: center;
        justify-content: center;

        min-width: 20px;
        height: 20px;

        margin-left: 4px;
        padding: 0 5px;

        border-radius: 10px;

        background: #edf3f8;

        color: #637487;

        font-size: 10px;
        font-weight: 700;
    }


    /* =========================
       BUTTON TANDAI SEMUA
    ========================= */

    .notifikasi-mark-form {
        margin: 0;
    }

    .notifikasi-mark-button {
        border: 1px solid #d6e0e8;

        background: #ffffff;

        color: #4e6377;

        padding: 8px 13px;

        border-radius: 6px;

        font-size: 11px;
        font-weight: 600;

        cursor: pointer;

        transition: 0.2s ease;
    }

    .notifikasi-mark-button:hover {
        background: #f5f8fa;

        border-color: #c5d2dd;
    }


    /* =========================
       LIST
    ========================= */

    .notifikasi-list {
        width: 100%;
    }


    /* =========================
       ITEM
    ========================= */

    .notifikasi-item {
        display: flex;

        align-items: flex-start;

        gap: 14px;

        padding: 17px 20px;

        border-bottom: 1px solid #edf1f4;

        transition: background 0.15s ease;
    }

    .notifikasi-item:last-child {
        border-bottom: none;
    }

    .notifikasi-item:hover {
        background: #fafcfd;
    }

    .notifikasi-item.belum-dibaca {
        background: #f7fbff;
    }


    /* =========================
       ICON
    ========================= */

    .notifikasi-icon {
        flex: 0 0 38px;

        width: 38px;
        height: 38px;

        border-radius: 50%;

        background: #eaf3fb;

        color: #3179b5;

        display: flex;

        align-items: center;
        justify-content: center;

        font-size: 16px;
    }


    /* =========================
       CONTENT
    ========================= */

    .notifikasi-content {
        flex: 1;

        min-width: 0;
    }

    .notifikasi-title {
        margin-bottom: 5px;

        color: #34485c;

        font-size: 13px;
        font-weight: 700;
    }

    .notifikasi-message {
        margin-bottom: 6px;

        color: #68798a;

        font-size: 12px;

        line-height: 1.55;
    }

    .notifikasi-time {
        color: #9aa7b4;

        font-size: 11px;
    }


    /* =========================
       ACTION
    ========================= */

    .notifikasi-action {
        flex-shrink: 0;
    }

    .notifikasi-read-form {
        margin: 0;
    }

    .notifikasi-read-button {
        display: inline-block;

        padding: 7px 11px;

        border: none;

        border-radius: 6px;

        background: #edf5fb;

        color: #3179b5;

        font-size: 11px;
        font-weight: 600;

        text-decoration: none;

        cursor: pointer;

        transition: 0.2s ease;
    }

    .notifikasi-read-button:hover {
        background: #e0eef8;
    }


    /* =========================
       EMPTY
    ========================= */

    .notifikasi-empty {
        padding: 65px 20px;

        text-align: center;
    }

    .notifikasi-empty-icon {
        width: 58px;
        height: 58px;

        margin: 0 auto 14px;

        border-radius: 50%;

        background: #f1f5f8;

        color: #8d9aa7;

        display: flex;

        align-items: center;
        justify-content: center;

        font-size: 24px;
    }

    .notifikasi-empty h3 {
        margin: 0 0 5px;

        color: #536577;

        font-size: 14px;

        font-weight: 700;
    }

    .notifikasi-empty p {
        margin: 0;

        color: #9aa7b4;

        font-size: 12px;
    }


    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 700px) {

        .notifikasi-toolbar {
            align-items: flex-start;

            flex-direction: column;
        }

        .notifikasi-tab.active::after {
            bottom: -9px;
        }

        .notifikasi-item {
            padding: 15px;
        }

        .notifikasi-action {
            display: none;
        }

    }
</style>


<div class="notifikasi-page">

    {{-- =========================
         HEADER
    ========================= --}}

    <div class="notifikasi-header">

        <h1>
            Notifikasi
        </h1>

        <p>
            Informasi terbaru mengenai pengaduan Anda.
        </p>

    </div>


    {{-- =========================
         SUCCESS MESSAGE
    ========================= --}}

    @if(session('success'))

        <div class="notifikasi-alert">
            {{ session('success') }}
        </div>

    @endif


    {{-- =========================
         CARD
    ========================= --}}

    <div class="notifikasi-card">


        {{-- =========================
             TOOLBAR
        ========================= --}}

        <div class="notifikasi-toolbar">


            {{-- TABS --}}

            <div class="notifikasi-tabs">

                {{-- SEMUA --}}

                <a
                    href="{{ route('warga.notifikasi.index', ['filter' => 'semua']) }}"
                    class="notifikasi-tab {{ $filter === 'semua' ? 'active' : '' }}"
                >
                    Semua
                </a>


                {{-- BELUM DIBACA --}}

                <a
                    href="{{ route('warga.notifikasi.index', ['filter' => 'belum_dibaca']) }}"
                    class="notifikasi-tab {{ $filter === 'belum_dibaca' ? 'active' : '' }}"
                >
                    Belum dibaca

                    <span class="notifikasi-count">
                        {{ $belumDibaca }}
                    </span>

                </a>

            </div>


            {{-- =========================
                 TANDAI SEMUA
            ========================= --}}

            @if($belumDibaca > 0)

                <form
                    action="{{ route('warga.notifikasi.baca.semua') }}"
                    method="POST"
                    class="notifikasi-mark-form"
                >

                    @csrf

                    <button
                        type="submit"
                        class="notifikasi-mark-button"
                    >
                        ✓ Tandai semua dibaca
                    </button>

                </form>

            @endif

        </div>


        {{-- =========================
             LIST NOTIFIKASI
        ========================= --}}

        <div class="notifikasi-list">

            @forelse($notifikasi as $item)


                <div
                    class="notifikasi-item {{ $item->status_baca === 'belum_dibaca' ? 'belum-dibaca' : '' }}"
                >


                    {{-- ICON --}}

                    <div class="notifikasi-icon">
                        🔔
                    </div>


                    {{-- CONTENT --}}

                    <div class="notifikasi-content">


                        {{-- JENIS --}}

                        <div class="notifikasi-title">

                            @if($item->jenis)

                                {{ ucfirst(str_replace('_', ' ', $item->jenis)) }}

                            @else

                                Notifikasi Pengaduan

                            @endif

                        </div>


                        {{-- PESAN --}}

                        <div class="notifikasi-message">

                            {{ $item->pesan ?? 'Ada informasi terbaru mengenai pengaduan Anda.' }}

                        </div>


                        {{-- WAKTU --}}

                        <div class="notifikasi-time">

                            @if($item->tgl_kirim)

                                {{ $item->tgl_kirim->format('d M Y, H:i') }}

                            @else

                                -

                            @endif

                        </div>


                    </div>


                    {{-- =========================
                         TOMBOL LIHAT
                    ========================= --}}

                    @if($item->id_pengaduan)

                        <div class="notifikasi-action">

                            @if($item->status_baca === 'belum_dibaca')


                                {{-- BELUM DIBACA
                                     POST UNTUK MENANDAI DIBACA --}}

                                <form
                                    action="{{ route('warga.notifikasi.baca', $item->id_notifikasi) }}"
                                    method="POST"
                                    class="notifikasi-read-form"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="notifikasi-read-button"
                                    >
                                        Lihat
                                    </button>

                                </form>


                            @else


                                {{-- SUDAH DIBACA --}}

                                <a
                                    href="{{ route('warga.pengaduan.show', $item->id_pengaduan) }}"
                                    class="notifikasi-read-button"
                                >
                                    Lihat
                                </a>


                            @endif

                        </div>

                    @endif


                </div>

            @empty


                {{-- =========================
                     BELUM ADA NOTIFIKASI
                ========================= --}}

                <div class="notifikasi-empty">

                    <div class="notifikasi-empty-icon">
                        🔔
                    </div>

                    <h3>
                        Belum ada notifikasi
                    </h3>

                    <p>
                        Notifikasi mengenai pengaduan Anda akan muncul di sini.
                    </p>

                </div>


            @endforelse

        </div>

    </div>

</div>

@endsection