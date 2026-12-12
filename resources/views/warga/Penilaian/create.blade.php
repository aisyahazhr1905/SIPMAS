<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Beri Penilaian - SIPMAS</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --navy: #0d2f4a;
            --blue: #397dbd;
            --blue-dark: #2f70ad;
            --bg: #f4f7fb;
            --text: #20384d;
            --muted: #8295a7;
            --line: #e3eaf0;
            --green: #15966a;
        }

        body {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system,
                BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 123px;
            background: var(--navy);
            color: #fff;
            display: flex;
            flex-direction: column;
            padding: 14px 9px 12px;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 2px 5px 14px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .brand-logo {
            width: 25px;
            height: 25px;
            border-radius: 7px;
            background: #fff;
            display: grid;
            place-items: center;
            color: var(--navy);
            font-size: 13px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 10px;
            font-weight: 800;
            line-height: 1;
        }

        .brand-sub {
            font-size: 5px;
            color: #aac0d1;
            margin-top: 3px;
            white-space: nowrap;
        }

        .menu {
            padding-top: 13px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #b9cad7;
            text-decoration: none;
            padding: 9px 7px;
            border-radius: 6px;
            font-size: 7.5px;
            margin-bottom: 3px;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--blue-dark);
            color: #fff;
        }

        .icon {
            width: 12px;
            text-align: center;
            font-size: 10px;
        }

        .badge {
            margin-left: auto;
            min-width: 12px;
            height: 12px;
            padding: 0 3px;
            border-radius: 8px;
            background: #ee6a73;
            color: #fff;
            font-size: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .profile-bottom {
            margin-top: auto;
            padding: 9px 5px 0;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .profile-row {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .avatar {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #3f78a6;
            display: grid;
            place-items: center;
            font-size: 6.5px;
            font-weight: 700;
        }

        .profile-name {
            font-size: 7px;
            font-weight: 700;
            color: #fff;
        }

        .profile-role {
            font-size: 5.5px;
            color: #8fa8bb;
            margin-top: 2px;
        }

        .logout {
            display: block;
            margin-top: 8px;
            color: #8fa8bb;
            text-decoration: none;
            font-size: 6.5px;
        }

        .main {
            margin-left: 123px;
            min-height: 100vh;
        }

        .topbar {
            height: 58px;
            background: #fff;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 17px;
        }

        .crumb {
            font-size: 7px;
            color: #91a0ad;
            margin-bottom: 3px;
        }

        .page-title {
            font-size: 17px;
            line-height: 1;
            font-weight: 750;
            color: #1c344a;
        }

        .top-search {
            width: 155px;
            height: 27px;
            border: 1px solid #dce5ed;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 0 9px;
            color: #a2b0bc;
            background: #fbfcfe;
        }

        .top-search span {
            font-size: 8px;
        }

        .top-search input {
            border: 0;
            outline: 0;
            width: 100%;
            background: transparent;
            font-size: 7px;
            color: #526b80;
        }

        .content {
            padding: 17px 18px 28px;
        }

        .back {
            display: inline-block;
            margin-bottom: 12px;
            color: #397dbd;
            text-decoration: none;
            font-size: 7.5px;
            font-weight: 650;
        }

        .card {
            max-width: 650px;
            background: #fff;
            border: 1px solid #dfe7ee;
            border-radius: 8px;
            padding: 18px;
        }

        .ticket {
            font-size: 8px;
            font-weight: 800;
            color: #3675a9;
        }

        .complaint-title {
            font-size: 15px;
            color: #243b51;
            margin-top: 7px;
        }

        .category {
            font-size: 7px;
            color: #8a9aa8;
            margin-top: 5px;
        }

        .divider {
            height: 1px;
            background: var(--line);
            margin: 16px 0;
        }

        .question {
            font-size: 10px;
            font-weight: 750;
            color: #344a5e;
            margin-bottom: 6px;
        }

        .sub-question {
            font-size: 7px;
            color: #8b9ba9;
            margin-bottom: 12px;
        }

        .stars {
            display: flex;
            justify-content: center;
            gap: 7px;
            margin: 10px 0 18px;
            direction: rtl;
        }

        .stars input {
            display: none;
        }

        .stars label {
            font-size: 28px;
            color: #d8e0e7;
            cursor: pointer;
            transition: .15s;
        }

        .stars label:hover,
        .stars label:hover ~ label,
        .stars input:checked ~ label {
            color: #f4b740;
        }

        .rating-info {
            text-align: center;
            font-size: 7px;
            color: #7f919f;
            min-height: 14px;
            margin-top: -8px;
            margin-bottom: 14px;
        }

        .field-label {
            display: block;
            font-size: 7px;
            font-weight: 700;
            color: #52687a;
            margin-bottom: 6px;
        }

        textarea {
            width: 100%;
            min-height: 95px;
            resize: vertical;
            border: 1px solid #dce5ed;
            border-radius: 6px;
            padding: 9px;
            outline: none;
            font-family: inherit;
            font-size: 7.5px;
            color: #526b80;
        }

        textarea:focus {
            border-color: #397dbd;
        }

        .counter {
            text-align: right;
            font-size: 6px;
            color: #9aa8b4;
            margin-top: 4px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 7px;
            margin-top: 15px;
        }

        .btn {
            border: 0;
            border-radius: 5px;
            padding: 8px 14px;
            font-size: 7px;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-cancel {
            background: #edf2f6;
            color: #657b8d;
        }

        .btn-submit {
            background: var(--green);
            color: #fff;
        }

        .error {
            background: #ffe7e7;
            color: #c84f57;
            border: 1px solid #f4caca;
            border-radius: 6px;
            padding: 9px 10px;
            font-size: 7px;
            margin-bottom: 12px;
        }

        .error ul {
            padding-left: 15px;
        }

        @media(max-width:760px) {
            .sidebar {
                width: 108px;
            }

            .main {
                margin-left: 108px;
            }

            .top-search {
                width: 130px;
            }
        }

        @media(max-width:520px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }

            .profile-bottom {
                margin-top: 10px;
            }

            .topbar {
                height: auto;
                padding: 11px;
                gap: 8px;
            }

            .content {
                padding: 10px;
            }

            .top-search {
                width: 125px;
            }
        }
    </style>
</head>

<body>

@php
    $initials = collect(
        preg_split('/\s+/', trim($warga->nama_lengkap ?? 'Warga'))
    )
    ->filter()
    ->take(2)
    ->map(fn($word) => strtoupper(substr($word, 0, 1)))
    ->implode('');
@endphp

<aside class="sidebar">

    <div class="brand">
        <div class="brand-logo">◉</div>

        <div>
            <div class="brand-name">SIPMAS</div>
            <div class="brand-sub">Kelurahan Sungai Bangek</div>
        </div>
    </div>

    <nav class="menu">

        <a href="{{ route('dashboard') }}">
            <span class="icon">⌂</span>
            Beranda
        </a>

        <a href="{{ route('warga.pengaduan.create') }}">
            <span class="icon">✎</span>
            Ajukan Pengaduan
        </a>

        <a href="{{ route('warga.pengaduan.index') }}" class="active">
            <span class="icon">◫</span>
            Pengaduan Saya
        </a>

        <a href="{{ route('warga.notifikasi.index') }}">
            <span class="icon">♧</span>
            Notifikasi
        </a>

    </nav>

    <div class="profile-bottom">

        <div class="profile-row">
            <div class="avatar">
                {{ $initials ?: 'WR' }}
            </div>

            <div>
                <div class="profile-name">
                    {{ $warga->nama_lengkap }}
                </div>

                <div class="profile-role">
                    Warga
                </div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button
                type="submit"
                class="logout"
                style="background:none;border:0;padding:0;cursor:pointer;"
            >
                ↪ Keluar
            </button>
        </form>

    </div>

</aside>

<main class="main">

    <header class="topbar">

        <div>
            <div class="crumb">
                Warga / Pengaduan Saya / Penilaian
            </div>

            <div class="page-title">
                Beri Penilaian
            </div>
        </div>

        <label class="top-search">
            <span>⌕</span>

            <input
                type="search"
                placeholder="Cari nomor tiket / judul..."
                aria-label="Cari nomor tiket atau judul"
            >
        </label>

    </header>

    <section class="content">

        <a
            href="{{ route('warga.pengaduan.show', $pengaduan->id_pengaduan) }}"
            class="back"
        >
            ← Kembali ke Detail Pengaduan
        </a>

        @if($errors->any())
            <div class="error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">

            <div class="ticket">
                {{ $pengaduan->no_tiket }}
            </div>

            <div class="complaint-title">
                {{ $pengaduan->judul }}
            </div>

            <div class="category">
                Kategori:
                {{ $pengaduan->kategori?->nama_kategori ?? '-' }}
            </div>

            <div class="divider"></div>

            <div class="question">
                Bagaimana hasil penanganan pengaduan Anda?
            </div>

            <div class="sub-question">
                Berikan penilaian dari 1 sampai 5 bintang.
            </div>

            <form
                action="{{ route('warga.penilaian.store', $pengaduan->id_pengaduan) }}"
                method="POST"
            >

                @csrf

                <div class="stars">

                    <input
                        type="radio"
                        name="rating"
                        id="star5"
                        value="5"
                        {{ old('rating') == 5 ? 'checked' : '' }}
                    >
                    <label for="star5" title="Sangat puas">★</label>

                    <input
                        type="radio"
                        name="rating"
                        id="star4"
                        value="4"
                        {{ old('rating') == 4 ? 'checked' : '' }}
                    >
                    <label for="star4" title="Puas">★</label>

                    <input
                        type="radio"
                        name="rating"
                        id="star3"
                        value="3"
                        {{ old('rating') == 3 ? 'checked' : '' }}
                    >
                    <label for="star3" title="Cukup">★</label>

                    <input
                        type="radio"
                        name="rating"
                        id="star2"
                        value="2"
                        {{ old('rating') == 2 ? 'checked' : '' }}
                    >
                    <label for="star2" title="Kurang puas">★</label>

                    <input
                        type="radio"
                        name="rating"
                        id="star1"
                        value="1"
                        {{ old('rating') == 1 ? 'checked' : '' }}
                    >
                    <label for="star1" title="Tidak puas">★</label>

                </div>

                <div class="rating-info" id="ratingInfo">
                    Pilih jumlah bintang
                </div>

                <label class="field-label" for="komentar">
                    Komentar
                </label>

                <textarea
                    name="komentar"
                    id="komentar"
                    maxlength="1000"
                    placeholder="Tuliskan pengalaman atau saran Anda..."
                >{{ old('komentar') }}</textarea>

                <div class="counter">
                    <span id="counter">0</span>/1000
                </div>

                <div class="actions">

                    <a
                        href="{{ route('warga.pengaduan.show', $pengaduan->id_pengaduan) }}"
                        class="btn btn-cancel"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn btn-submit"
                    >
                        Kirim Penilaian
                    </button>

                </div>

            </form>

        </div>

    </section>

</main>

<script>
    const komentar = document.getElementById('komentar');
    const counter = document.getElementById('counter');

    komentar.addEventListener('input', function () {
        counter.textContent = this.value.length;
    });

    counter.textContent = komentar.value.length;

    const ratingInputs = document.querySelectorAll('input[name="rating"]');
    const ratingInfo = document.getElementById('ratingInfo');

    const ratingText = {
        1: 'Tidak puas',
        2: 'Kurang puas',
        3: 'Cukup puas',
        4: 'Puas',
        5: 'Sangat puas'
    };

    ratingInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            ratingInfo.textContent = ratingText[this.value];
        });
    });

    const selectedRating = document.querySelector(
        'input[name="rating"]:checked'
    );

    if (selectedRating) {
        ratingInfo.textContent = ratingText[selectedRating.value];
    }
</script>

</body>
</html>