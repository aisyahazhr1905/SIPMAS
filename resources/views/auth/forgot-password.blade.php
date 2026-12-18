<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Lupa Kata Sandi - SIPMAS</title>


    <style>

        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

            font-family:
                Arial,
                Helvetica,
                sans-serif;
        }


        body {

            min-height: 100vh;

            background: #3f7ca3;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;
        }


        .page {

            width: 100%;

            max-width: 900px;
        }


        .wrapper {

            width: 100%;

            min-height: 480px;

            display: grid;

            grid-template-columns: 1fr 1fr;

            overflow: hidden;
        }


        /* =========================
           PANEL KIRI
        ========================== */

        .left-panel {

            background:
                linear-gradient(
                    145deg,
                    #173f68,
                    #285f87
                );

            color: white;

            padding: 35px;

            display: flex;

            flex-direction: column;

            justify-content: space-between;
        }


        .brand {

            display: flex;

            align-items: center;

            gap: 8px;
        }


        .brand-icon {

            width: 27px;

            height: 27px;

            background: white;

            border-radius: 5px;

            display: flex;

            align-items: center;

            justify-content: center;

            color: #1c4d75;

            font-size: 14px;

            font-weight: bold;
        }


        .brand-name {

            font-size: 14px;

            font-weight: bold;
        }


        .brand-subtitle {

            font-size: 7px;

            opacity: 0.85;

            margin-top: 2px;
        }


        .left-content {

            max-width: 360px;
        }


        .left-content h1 {

            font-size: 25px;

            line-height: 1.18;

            margin-bottom: 16px;
        }


        .left-content p {

            font-size: 10px;

            line-height: 1.6;

            color: #e0ebf4;
        }


        .left-footer {

            display: flex;

            align-items: center;

            gap: 8px;

            font-size: 7px;

            color: #d5e3ee;
        }


        /* =========================
           PANEL KANAN
        ========================== */

        .right-panel {

            background: #f4f7fb;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 25px;
        }


        .card {

            width: 100%;

            max-width: 315px;

            background: white;

            padding: 26px 28px;

            border-radius: 5px;

            box-shadow:
                0 6px 20px
                rgba(20, 45, 70, 0.08);
        }


        /* =========================
           HEADER
        ========================== */

        .header {

            margin-bottom: 18px;
        }


        .header h2 {

            font-size: 20px;

            color: #263746;

            margin-bottom: 5px;
        }


        .header p {

            font-size: 9px;

            color: #8a97a3;

            line-height: 1.5;
        }


        /* =========================
           ERROR
        ========================== */

        .error {

            background: #fee2e2;

            color: #b91c1c;

            padding: 9px;

            border-radius: 4px;

            margin-bottom: 13px;

            font-size: 9px;

            line-height: 1.5;
        }


        /* =========================
           FORM
        ========================== */

        .form-group {

            margin-bottom: 13px;
        }


        .form-group label {

            display: block;

            color: #596773;

            font-size: 9px;

            margin-bottom: 5px;
        }


        .form-group input,
        .form-group select {

            width: 100%;

            height: 33px;

            border:
                1px solid #dce2e7;

            border-radius: 3px;

            padding: 0 9px;

            font-size: 10px;

            color: #344454;

            outline: none;

            background: white;
        }


        .form-group input:focus,
        .form-group select:focus {

            border-color: #4d83a7;
        }


        .hint {

            background: #eef5fa;

            border-left:
                3px solid #1d5687;

            padding: 8px 10px;

            margin-bottom: 13px;

            font-size: 8px;

            color: #536575;

            line-height: 1.5;
        }


        /* =========================
           BUTTON
        ========================== */

        .btn {

            width: 100%;

            height: 34px;

            border: none;

            border-radius: 3px;

            background: #1d5687;

            color: white;

            font-size: 10px;

            font-weight: bold;

            cursor: pointer;
        }


        .btn:hover {

            background: #16466f;
        }


        /* =========================
           BACK
        ========================== */

        .back {

            text-align: center;

            margin-top: 13px;

            font-size: 8px;
        }


        .back a {

            color: #24608c;

            font-weight: bold;

            text-decoration: none;
        }


        .back a:hover {

            text-decoration: underline;
        }


        /* =========================
           RESPONSIVE
        ========================== */

        @media (max-width: 750px) {

            .wrapper {

                grid-template-columns: 1fr;
            }


            .left-panel {

                min-height: 300px;
            }


            .right-panel {

                min-height: 430px;
            }

        }

    </style>

</head>


<body>

<div class="page">

    <div class="wrapper">


        <!-- =========================
             PANEL KIRI
        ========================== -->

        <div class="left-panel">


            <div class="brand">

                <div class="brand-icon">
                    S
                </div>

                <div>

                    <div class="brand-name">
                        SIPMAS
                    </div>

                    <div class="brand-subtitle">
                        Sistem Informasi Pengaduan Masyarakat
                    </div>

                </div>

            </div>


            <div class="left-content">

                <h1>

                    Atur kembali<br>

                    kata sandi akun<br>

                    SIPMAS Anda.

                </h1>


                <p>

                    Masukkan Email atau NIK yang
                    terdaftar, pilih role akun,
                    lalu buat kata sandi baru.

                </p>

            </div>


            <div class="left-footer">

                <span>
                    © SIPMAS 2026
                </span>

                <span>
                    •
                </span>

                <span>
                    Keamanan akun
                </span>

            </div>


        </div>


        <!-- =========================
             PANEL KANAN
        ========================== -->

        <div class="right-panel">

            <div class="card">


                <div class="header">

                    <h2>
                        Lupa Kata Sandi?
                    </h2>

                    <p>

                        Masukkan data akun Anda
                        untuk membuat kata sandi baru.

                    </p>

                </div>


                @if ($errors->any())

                    <div class="error">

                        @foreach ($errors->all() as $error)

                            <div>
                                {{ $error }}
                            </div>

                        @endforeach

                    </div>

                @endif


                <div class="hint">

                    Fitur ini dapat digunakan untuk
                    Masyarakat, Petugas, Pimpinan,
                    dan Admin.

                </div>


                <form
                    action="{{ route('password.update') }}"
                    method="POST"
                >

                    @csrf


                    <!-- EMAIL / NIK -->

                    <div class="form-group">

                        <label for="email">
                            Email / NIK
                        </label>

                        <input
                            type="text"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email atau NIK"
                            required
                        >

                    </div>


                    <!-- ROLE -->

                    <div class="form-group">

                        <label for="role">
                            Role
                        </label>

                        <select
                            id="role"
                            name="role"
                            required
                        >

                            <option value="">
                                Pilih role
                            </option>


                            <option
                                value="warga"
                                {{ old('role') === 'warga' ? 'selected' : '' }}
                            >
                                Masyarakat
                            </option>


                            <option
                                value="petugas"
                                {{ old('role') === 'petugas' ? 'selected' : '' }}
                            >
                                Petugas
                            </option>


                            <option
                                value="lurah"
                                {{ old('role') === 'lurah' ? 'selected' : '' }}
                            >
                                Pimpinan
                            </option>


                            <option
                                value="admin"
                                {{ old('role') === 'admin' ? 'selected' : '' }}
                            >
                                Admin
                            </option>

                        </select>

                    </div>


                    <!-- PASSWORD BARU -->

                    <div class="form-group">

                        <label for="password">
                            Kata Sandi Baru
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            required
                        >

                    </div>


                    <!-- KONFIRMASI -->

                    <div class="form-group">

                        <label for="password_confirmation">
                            Konfirmasi Kata Sandi
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Masukkan kembali kata sandi"
                            required
                        >

                    </div>


                    <button
                        type="submit"
                        class="btn"
                    >
                        Ubah Kata Sandi
                    </button>


                </form>


                <div class="back">

                    <a href="{{ route('login') }}">
                        ← Kembali ke halaman login
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>