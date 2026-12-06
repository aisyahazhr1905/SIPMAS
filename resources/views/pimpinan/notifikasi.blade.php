@extends('layouts.pimpinan')

@section('title', 'Notifikasi - Pimpinan SIPMAS')

@section('breadcrumb', 'Notifikasi')

@section('content')

<style>

    .notification-page {
        width: 100%;
    }

    /* =====================================================
       HEADER
    ====================================================== */

    .notification-header {
        margin-bottom: 16px;
    }

    .notification-header h1 {
        margin: 0;
        color: #172b44;
        font-size: 28px;
        font-weight: 800;
        line-height: 1.2;
    }

    .notification-header p {
        margin: 5px 0 0;
        color: #71849a;
        font-size: 14px;
    }


    /* =====================================================
       TOOLBAR
    ====================================================== */

    .notification-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .notification-tabs {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .notification-tab {
        border: 1px solid #d5e0ec;
        background: #ffffff;
        color: #71849a;
        padding: 7px 16px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .notification-tab.active {
        background: #316b9f;
        border-color: #316b9f;
        color: #ffffff;
    }

    .notification-tab:hover {
        border-color: #316b9f;
    }

    .mark-all {
        color: #2d6092;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .mark-all:hover {
        text-decoration: underline;
    }


    /* =====================================================
       CARD
    ====================================================== */

    .notification-card {
        width: 100%;
        background: #ffffff;
        border: 1px solid #dce5ee;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(24, 59, 93, 0.03);
    }


    /* =====================================================
       ITEM
    ====================================================== */

    .notification-item {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 70px;
        padding: 12px 14px;
        border-bottom: 1px solid #e7edf3;
        position: relative;
        transition: background .2s ease;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item:hover {
        background: #f8fbfe;
    }

    .notification-item.unread {
        background: #f4f8fc;
    }


    /* =====================================================
       ICON
    ====================================================== */

    .notification-icon {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 18px;
        font-weight: 800;
    }

    .icon-blue {
        background: #e4f0fc;
        color: #3178b7;
    }

    .icon-green {
        background: #dcf3e7;
        color: #1d9560;
    }

    .icon-yellow {
        background: #fff0c9;
        color: #c48100;
    }

    .icon-red {
        background: #ffe0df;
        color: #d93632;
    }

    .icon-purple {
        background: #ece5fb;
        color: #7951b8;
    }


    /* =====================================================
       CONTENT
    ====================================================== */

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-title {
        margin: 0 0 3px;
        color: #243449;
        font-size: 14px;
        font-weight: 800;
    }

    .notification-description {
        margin: 0;
        color: #61758b;
        font-size: 13px;
        line-height: 1.4;
    }


    /* =====================================================
       TIME
    ====================================================== */

    .notification-time {
        align-self: flex-start;
        padding-top: 3px;
        color: #7c8da0;
        font-size: 12px;
        white-space: nowrap;
        min-width: 75px;
        text-align: right;
    }


    /* =====================================================
       UNREAD DOT
    ====================================================== */

    .unread-dot {
        width: 8px;
        height: 8px;
        background: #438bd4;
        border-radius: 50%;
        margin-left: 5px;
        flex-shrink: 0;
    }


    /* =====================================================
       RESPONSIVE
    ====================================================== */

    @media (max-width: 800px) {

        .notification-toolbar {
            align-items: flex-start;
            gap: 12px;
            flex-direction: column;
        }

        .notification-item {
            align-items: flex-start;
        }

        .notification-time {
            min-width: auto;
        }

    }

</style>


<div class="notification-page">


    <!-- =====================================================
         HEADER
    ====================================================== -->

    <div class="notification-header">

        <h1>
            Notifikasi
        </h1>

        <p>
            Pembaruan informasi dan aktivitas pengaduan untuk pimpinan.
        </p>

    </div>


    <!-- =====================================================
         TOOLBAR
    ====================================================== -->

    <div class="notification-toolbar">


        <div class="notification-tabs">

            <button
                type="button"
                class="notification-tab active"
                onclick="showAllNotifications()">

                Semua

            </button>


            <button
                type="button"
                class="notification-tab"
                onclick="showUnreadNotifications()">

                Belum dibaca (3)

            </button>

        </div>


        <a
            href="#"
            class="mark-all"
            onclick="markAllAsRead(event)">

            Tandai semua dibaca

        </a>

    </div>


    <!-- =====================================================
         DAFTAR NOTIFIKASI
    ====================================================== -->

    <div class="notification-card"
         id="notificationList">


        <!-- =================================================
             NOTIFIKASI 1
        ================================================== -->

        <div class="notification-item unread">

            <div class="notification-icon icon-blue">
                ✓
            </div>


            <div class="notification-content">

                <p class="notification-title">
                    Pengaduan baru masuk
                </p>

                <p class="notification-description">
                    SPM-2610-0042 telah diajukan oleh warga dan menunggu tindak lanjut.
                </p>

            </div>


            <div class="notification-time">
                10 menit lalu
            </div>


            <div class="unread-dot"></div>

        </div>


        <!-- =================================================
             NOTIFIKASI 2
        ================================================== -->

        <div class="notification-item unread">

            <div class="notification-icon icon-yellow">
                !
            </div>


            <div class="notification-content">

                <p class="notification-title">
                    Pengaduan membutuhkan perhatian
                </p>

                <p class="notification-description">
                    SPM-2610-0038 melewati batas waktu penyelesaian dan perlu diperhatikan.
                </p>

            </div>


            <div class="notification-time">
                2 jam lalu
            </div>


            <div class="unread-dot"></div>

        </div>


        <!-- =================================================
             NOTIFIKASI 3
        ================================================== -->

        <div class="notification-item unread">

            <div class="notification-icon icon-green">
                ✓
            </div>


            <div class="notification-content">

                <p class="notification-title">
                    Pengaduan selesai
                </p>

                <p class="notification-description">
                    SPM-2610-0036 telah selesai ditangani oleh petugas.
                </p>

            </div>


            <div class="notification-time">
                Kemarin
            </div>


            <div class="unread-dot"></div>

        </div>


        <!-- =================================================
             NOTIFIKASI 4
        ================================================== -->

        <div class="notification-item">

            <div class="notification-icon icon-purple">
                ★
            </div>


            <div class="notification-content">

                <p class="notification-title">
                    Penilaian baru diterima
                </p>

                <p class="notification-description">
                    Warga memberikan penilaian terhadap pelayanan pengaduan yang telah selesai.
                </p>

            </div>


            <div class="notification-time">
                17 Sep
            </div>

        </div>


        <!-- =================================================
             NOTIFIKASI 5
        ================================================== -->

        <div class="notification-item">

            <div class="notification-icon icon-blue">
                ↓
            </div>


            <div class="notification-content">

                <p class="notification-title">
                    Laporan berhasil diekspor
                </p>

                <p class="notification-description">
                    Laporan rekapitulasi pengaduan periode Agustus–Oktober 2026 berhasil dibuat.
                </p>

            </div>


            <div class="notification-time">
                12 Agu
            </div>

        </div>


    </div>

</div>


<script>

    function showAllNotifications() {

        const tabs = document.querySelectorAll('.notification-tab');

        tabs.forEach(function(tab) {
            tab.classList.remove('active');
        });

        tabs[0].classList.add('active');

        const items = document.querySelectorAll('.notification-item');

        items.forEach(function(item) {
            item.style.display = 'flex';
        });

    }


    function showUnreadNotifications() {

        const tabs = document.querySelectorAll('.notification-tab');

        tabs.forEach(function(tab) {
            tab.classList.remove('active');
        });

        tabs[1].classList.add('active');

        const items = document.querySelectorAll('.notification-item');

        items.forEach(function(item) {

            if (item.classList.contains('unread')) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }

        });

    }


    function markAllAsRead(event) {

        event.preventDefault();

        const items = document.querySelectorAll('.notification-item');

        items.forEach(function(item) {

            item.classList.remove('unread');

            const dot = item.querySelector('.unread-dot');

            if (dot) {
                dot.remove();
            }

        });

        const unreadButton = document.querySelectorAll('.notification-tab')[1];

        unreadButton.textContent = 'Belum dibaca (0)';

    }

</script>

@endsection