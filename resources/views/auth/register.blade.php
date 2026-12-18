<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Daftar - SIPMAS</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {

            min-height: 100vh;

            background: #3f7ca3;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 25px;
        }

        .page {

            width: 100%;

            max-width: 1000px;
        }

        .wrapper {

            width: 100%;

            display: grid;

            grid-template-columns:
                0.85fr 1.15fr;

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

            min-height: 650px;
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

            font-size: 7px;

            color: #d5e3ee;
        }


        /* =========================
           PANEL KANAN
        ========================== */

        .right-panel {

            background: #f4f7fb;

            padding: 25px;
        }

        .card {

            background: white;

            padding: 28px;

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

        .form-grid {

            display: grid;

            grid-template-columns:
                1fr 1fr;

            gap: 12px;
        }

        .form-group {

            margin-bottom: 1px;
        }

        .full {

            grid-column: 1 / -1;
        }

        .form-group label {

            display: block;

            color: #596773;

            font-size: 9px;

            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {

            width: 100%;

            border: 1px solid #dce2e7;

            border-radius: 3px;

            padding: 8px 9px;

            font-size: 10px;

            color: #344454;

            outline: none;

            background: white;
        }

        .form-group input,
        .form-group select {

            height: 33px;
        }

        .form-group textarea {

            height: 60px;

            resize: vertical;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {

            border-color: #4d83a7;
        }

        .hint {

            font-size: 7px;

            color: #8a97a3;

            margin-top: 4px;
        }


        /* =========================
           ROLE INFO
        ========================== */

        .role-info {

            background: #eef5fa;

            border-left: 3px solid #1d5687;

            padding: 8px 10px;

            margin-top: -3px;

            margin-bottom: 12px;

            font-size: 8px;

            color: #536575;

            line-height: 1.5;
        }


        /* =========================
           BUTTON
        ========================== */

        .btn {

            width: 100%;

            height: 35px;

            margin-top: 16px;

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

            margin-top: 12px;

            font-size: 8px;

            color: #8b969f;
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

            .form-grid {

                grid-template-columns: 1fr;
            }

            .full {

                grid-column: auto;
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

                    Buat akun SIPMAS,<br>

                    sampaikan pengaduan<br>

                    dengan mudah.

                </h1>


                <p>

                    Buat akun untuk menggunakan
                    layanan Sistem Informasi Pengaduan
                    Masyarakat Kelurahan Sungai Bangek.

                </p>

            </div>


            <div class="left-footer">

                © SIPMAS 2026

            </div>

        </div>


        <!-- =========================
             PANEL KANAN
        ========================== -->

        <div class="right-panel">

            <div class="card">


                <div class="header">

                    <h2>
                        Daftar Akun
                    </h2>

                    <p>
                        Lengkapi data berikut untuk membuat akun SIPMAS.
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


                <form
                    action="{{ route('register.store') }}"
                    method="POST"
                >

                    @csrf


                    <div class="form-grid">


                        <!-- =========================
                             ROLE
                        ========================== -->

                        <div class="form-group full">

                            <label for="role">
                                Daftar Sebagai *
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


                        <!-- INFO ROLE -->

                        <div
                            class="role-info full"
                            id="roleInfo"
                        >
                            Pilih role terlebih dahulu.
                        </div>


                        <!-- =========================
                             NAMA
                        ========================== -->

                        <div class="form-group full">

                            <label for="nama_lengkap">
                                Nama Lengkap *
                            </label>

                            <input
                                type="text"
                                id="nama_lengkap"
                                name="nama_lengkap"
                                value="{{ old('nama_lengkap') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                            >

                        </div>


                        <!-- =========================
                             NIK
                        ========================== -->

                        <div class="form-group">

                            <label for="nik">
                                NIK *
                            </label>

                            <input
                                type="text"
                                id="nik"
                                name="nik"
                                value="{{ old('nik') }}"
                                placeholder="16 digit NIK"
                                maxlength="16"
                                inputmode="numeric"
                                required
                            >

                            <div class="hint">
                                NIK harus terdiri dari 16 digit.
                            </div>

                        </div>


                        <!-- =========================
                             NO HP
                        ========================== -->

                        <div class="form-group">

                            <label for="no_hp">
                                Nomor HP *
                            </label>

                            <input
                                type="text"
                                id="no_hp"
                                name="no_hp"
                                value="{{ old('no_hp') }}"
                                placeholder="Contoh: 081234567890"
                                required
                            >

                        </div>


                        <!-- =========================
                             EMAIL
                        ========================== -->

                        <div class="form-group full">

                            <label for="email">
                                Email *
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                required
                            >

                        </div>


                        <!-- =========================
                             ALAMAT
                        ========================== -->

                        <div class="form-group full">

                            <label for="alamat">
                                Alamat *
                            </label>

                            <textarea
                                id="alamat"
                                name="alamat"
                                placeholder="Masukkan alamat lengkap"
                                required
                            >{{ old('alamat') }}</textarea>

                        </div>


                        <!-- =========================
                             RT / RW
                        ========================== -->

                        <div
                            class="form-group full"
                            id="rtRwGroup"
                        >

                            <label for="id_rt_rw">
                                RT / RW *
                            </label>

                            <select
                                id="id_rt_rw"
                                name="id_rt_rw"
                            >

                                <option value="">
                                    Pilih RT / RW
                                </option>

                                @foreach ($rtRw as $item)

                                    <option
                                        value="{{ $item->id_rt_rw }}"
                                        {{ old('id_rt_rw') == $item->id_rt_rw ? 'selected' : '' }}
                                    >

                                        RT {{ $item->no_rt }}
                                        /
                                        RW {{ $item->no_rw }}

                                    </option>

                                @endforeach

                            </select>

                            <div class="hint">
                                RT/RW wajib dipilih untuk Masyarakat.
                            </div>

                        </div>


                        <!-- =========================
                             PASSWORD
                        ========================== -->

                        <div class="form-group">

                            <label for="password">
                                Kata Sandi *
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                required
                            >

                        </div>


                        <!-- =========================
                             KONFIRMASI PASSWORD
                        ========================== -->

                        <div class="form-group">

                            <label for="password_confirmation">
                                Konfirmasi Kata Sandi *
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Masukkan kembali"
                                required
                            >

                        </div>


                    </div>


                    <button
                        type="submit"
                        class="btn"
                    >
                        Daftar Sekarang
                    </button>


                </form>


                <div class="back">

                    Sudah punya akun?

                    <a href="{{ route('login') }}">
                        Kembali ke Login
                    </a>

                </div>


            </div>

        </div>

    </div>

</div>


<script>

    const roleSelect =
        document.getElementById('role');

    const rtRwGroup =
        document.getElementById('rtRwGroup');

    const rtRwSelect =
        document.getElementById('id_rt_rw');

    const roleInfo =
        document.getElementById('roleInfo');


    function updateRoleForm() {

        const role =
            roleSelect.value;


        /*
        |--------------------------------------------------------------------------
        | MASYARAKAT
        |--------------------------------------------------------------------------
        */

        if (role === 'warga') {

            rtRwGroup.style.display = 'block';

            rtRwSelect.required = true;

            roleInfo.innerHTML =
                'Akun Masyarakat membutuhkan data RT/RW untuk wilayah tempat tinggal.';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | PETUGAS
        |--------------------------------------------------------------------------
        */

        if (role === 'petugas') {

            rtRwGroup.style.display = 'none';

            rtRwSelect.required = false;

            rtRwSelect.value = '';

            roleInfo.innerHTML =
                'Akun Petugas tidak membutuhkan data RT/RW.';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | PIMPINAN
        |--------------------------------------------------------------------------
        */

        if (role === 'lurah') {

            rtRwGroup.style.display = 'none';

            rtRwSelect.required = false;

            rtRwSelect.value = '';

            roleInfo.innerHTML =
                'Akun Pimpinan tidak membutuhkan data RT/RW.';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        if (role === 'admin') {

            rtRwGroup.style.display = 'none';

            rtRwSelect.required = false;

            rtRwSelect.value = '';

            roleInfo.innerHTML =
                'Akun Admin tidak membutuhkan data RT/RW.';

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | BELUM MEMILIH ROLE
        |--------------------------------------------------------------------------
        */

        rtRwGroup.style.display = 'none';

        rtRwSelect.required = false;

        rtRwSelect.value = '';

        roleInfo.innerHTML =
            'Pilih role terlebih dahulu.';

    }


    roleSelect.addEventListener(
        'change',
        updateRoleForm
    );


    updateRoleForm();

</script>

</body>

</html>