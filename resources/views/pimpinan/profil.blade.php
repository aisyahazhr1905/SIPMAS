@extends('layouts.pimpinan')

@section('title', 'Profil')

@section('content')

<div class="profil-page">

    {{-- HEADER HALAMAN --}}
    <div class="profil-page-header">
        <div>
            <h1>Profil</h1>
            <p>Kelola data akun dan kata sandi Anda.</p>
        </div>
    </div>


    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="profil-page-alert-success">
            <span class="profil-page-alert-icon">✓</span>

            <span>
                {{ session('success') }}
            </span>
        </div>
    @endif


    {{-- ALERT ERROR --}}
    @if($errors->any())
        <div class="profil-page-alert-error">

            <strong>
                Periksa kembali data berikut:
            </strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- LAYOUT PROFIL --}}
    <div class="profil-page-layout">

        {{-- CARD PROFIL KIRI --}}
        <div class="profil-page-card profil-page-user-card">

            {{-- FOTO / LOGO --}}
            <div class="profil-page-logo">

                <div class="profil-page-logo-box">

                    @if(!empty($pengguna->foto))
                        <img
                            src="{{ asset('storage/' . $pengguna->foto) }}"
                            alt="Foto Profil"
                        >
                    @else
                        {{ strtoupper(substr($pengguna->nama_lengkap ?? 'P', 0, 1)) }}
                    @endif

                </div>

            </div>


            {{-- NAMA PENGGUNA --}}
            <h2 class="profil-page-user-name">
                {{ $pengguna->nama_lengkap ?? 'Bapak/Ibu Lurah' }}
            </h2>


            {{-- JABATAN --}}
            <p class="profil-page-user-position">
                Pimpinan Kelurahan
            </p>


            {{-- ROLE --}}
            <span class="profil-page-role-badge">
                PIMPINAN
            </span>


            {{-- UBAH FOTO --}}
            <form
                action="{{ route('pimpinan.profil.foto') }}"
                method="POST"
                enctype="multipart/form-data"
                id="formFoto"
            >
                @csrf

                <input
                    type="file"
                    name="foto"
                    id="inputFoto"
                    accept=".jpg,.jpeg,.png"
                    hidden
                    onchange="document.getElementById('formFoto').submit();"
                >

                <button
                    type="button"
                    class="profil-page-photo-button"
                    onclick="document.getElementById('inputFoto').click();"
                >
                    <span class="profil-page-upload-icon">
                        ↥
                    </span>

                    Ubah foto
                </button>

            </form>

        </div>


        {{-- BAGIAN KANAN --}}
        <div class="profil-page-right">

            {{-- DATA AKUN --}}
            <div class="profil-page-card profil-page-account-card">

                <div class="profil-page-card-title">
                    <h2>Data akun</h2>
                </div>


                <form
                    action="{{ route('pimpinan.profil.update') }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')


                    <div class="profil-page-account-grid">

                        {{-- NAMA LENGKAP --}}
                        <div class="profil-page-form-group">

                            <label for="nama_lengkap">
                                Nama lengkap
                                <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="nama_lengkap"
                                name="nama_lengkap"
                                value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}"
                                placeholder="Masukkan nama lengkap"
                                required
                            >

                        </div>


                        {{-- EMAIL --}}
                        <div class="profil-page-form-group">

                            <label for="email">
                                Email
                                <span>*</span>
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $pengguna->email) }}"
                                placeholder="Masukkan email"
                                required
                            >

                        </div>


                        {{-- NO HP --}}
                        <div class="profil-page-form-group">

                            <label for="no_hp">
                                No. HP
                            </label>

                            <input
                                type="text"
                                id="no_hp"
                                name="no_hp"
                                value="{{ old('no_hp', $pengguna->no_hp) }}"
                                placeholder="Masukkan nomor HP"
                            >

                        </div>


                        {{-- NIP / ID PEGAWAI --}}
                        <div class="profil-page-form-group">

                            <label for="nik">
                                NIP / ID pegawai
                            </label>

                            <input
                                type="text"
                                id="nik"
                                name="nik"
                                value="{{ old('nik', $pengguna->nik) }}"
                                placeholder="Masukkan NIP / ID pegawai"
                            >

                        </div>

                    </div>


                    {{-- BUTTON --}}
                    <div class="profil-page-account-actions">

                        <button
                            type="button"
                            class="profil-page-cancel-button"
                            onclick="window.location.reload()"
                        >
                            Batal
                        </button>


                        <button
                            type="submit"
                            class="profil-page-save-button"
                        >
                            <span>✓</span>
                            Simpan Profil
                        </button>

                    </div>

                </form>

            </div>


            {{-- UBAH KATA SANDI --}}
            <div class="profil-page-card profil-page-password-card">

                <div class="profil-page-card-title">
                    <h2>Ubah kata sandi</h2>
                </div>


                <form
                    action="{{ route('pimpinan.profil.password') }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')


                    <div class="profil-page-password-grid">

                        {{-- PASSWORD LAMA --}}
                        <div class="profil-page-form-group">

                            <label for="kata_sandi_lama">
                                Kata sandi lama
                            </label>

                            <div class="profil-page-password-wrapper">

                                <span class="profil-page-password-icon">
                                    🔒
                                </span>

                                <input
                                    type="password"
                                    id="kata_sandi_lama"
                                    name="kata_sandi_lama"
                                    placeholder="Masukkan kata sandi lama"
                                    required
                                >

                            </div>

                        </div>


                        {{-- PASSWORD BARU --}}
                        <div class="profil-page-form-group">

                            <label for="kata_sandi">
                                Kata sandi baru
                            </label>

                            <div class="profil-page-password-wrapper">

                                <span class="profil-page-password-icon">
                                    🔒
                                </span>

                                <input
                                    type="password"
                                    id="kata_sandi"
                                    name="kata_sandi"
                                    placeholder="Masukkan kata sandi baru"
                                    required
                                >

                            </div>

                        </div>


                        {{-- KONFIRMASI PASSWORD --}}
                        <div class="profil-page-form-group">

                            <label for="kata_sandi_confirmation">
                                Ulangi kata sandi baru
                            </label>

                            <div class="profil-page-password-wrapper">

                                <span class="profil-page-password-icon">
                                    🔒
                                </span>

                                <input
                                    type="password"
                                    id="kata_sandi_confirmation"
                                    name="kata_sandi_confirmation"
                                    placeholder="Ulangi kata sandi baru"
                                    required
                                >

                            </div>

                        </div>

                    </div>


                    {{-- PASSWORD FOOTER --}}
                    <div class="profil-page-password-bottom">

                        <p>
                            Minimal 6 karakter.
                        </p>


                        <button
                            type="submit"
                            class="profil-page-password-button"
                        >
                            <span>🔒</span>
                            Perbarui Kata Sandi
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


<style>

/* HALAMAN PROFIL */

.profil-page {
    width: 100%;
}


/* HEADER */

.profil-page-header {
    margin-bottom: 14px;
}

.profil-page-header h1 {
    margin: 0;
    color: #1d2f43;
    font-size: 27px;
    font-weight: 800;
    line-height: 1.2;
}

.profil-page-header p {
    margin: 4px 0 0;
    color: #7b8997;
    font-size: 13px;
}


/* LAYOUT */

.profil-page-layout {
    width: 100%;
    display: grid;
    grid-template-columns: 238px minmax(0, 1fr);
    gap: 16px;
    align-items: start;
}


/* CARD */

.profil-page-card {
    background: #ffffff;
    border: 1px solid #dfe6ec;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(30, 55, 80, 0.03);
}


/* CARD PROFIL KIRI */

.profil-page-user-card {
    min-height: 258px;
    padding: 22px 18px;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;

    text-align: center;
}


/* LOGO / FOTO */

.profil-page-logo {
    width: 82px;
    height: 82px;
    margin-bottom: 11px;

    display: flex;
    align-items: center;
    justify-content: center;
}

.profil-page-logo-box {
    width: 82px;
    height: 82px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;
    background: #4388cf;
    color: #ffffff;

    font-size: 28px;
    font-weight: 800;

    overflow: hidden;
}

.profil-page-logo-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}


/* NAMA */

.profil-page-user-name {
    margin: 0;
    color: #26394d;
    font-size: 17px;
    font-weight: 800;
}


/* JABATAN */

.profil-page-user-position {
    margin: 4px 0 8px;
    color: #7f8d9a;
    font-size: 12px;
}


/* BADGE PIMPINAN */

.profil-page-role-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 4px 11px;
    border-radius: 12px;

    background: #4388cf;
    color: #ffffff;

    font-size: 9px;
    font-weight: 800;
    letter-spacing: .5px;
}


/* BUTTON UBAH FOTO */

.profil-page-photo-button {
    margin-top: 15px;

    height: 36px;
    padding: 0 16px;

    border: 1px solid #cbd7e1;
    border-radius: 8px;

    background: #ffffff;
    color: #3d6688;

    font-family: inherit;
    font-size: 12px;
    font-weight: 700;

    cursor: pointer;
}

.profil-page-photo-button:hover {
    background: #f5f8fb;
}

.profil-page-upload-icon {
    margin-right: 5px;
    font-size: 15px;
}


/* BAGIAN KANAN */

.profil-page-right {
    display: flex;
    flex-direction: column;
    gap: 16px;
}


/* JUDUL CARD */

.profil-page-card-title {
    margin-bottom: 12px;
}

.profil-page-card-title h2 {
    margin: 0;
    color: #26394d;
    font-size: 16px;
    font-weight: 800;
}


/* DATA AKUN */

.profil-page-account-card {
    padding: 16px;
}

.profil-page-account-grid {
    display: grid;

    grid-template-columns: 1fr 1fr;

    column-gap: 15px;
    row-gap: 9px;
}


/* FORM */

.profil-page-form-group {
    margin: 0;
}

.profil-page-form-group label {
    display: block;

    margin-bottom: 5px;

    color: #34475b;
    font-size: 12px;
    font-weight: 700;
}

.profil-page-form-group label span {
    color: #d33b35;
}

.profil-page-form-group input {
    width: 100%;
    height: 38px;

    padding: 0 11px;

    border: 1px solid #cdd8e2;
    border-radius: 8px;

    background: #ffffff;
    color: #33475b;

    font-family: inherit;
    font-size: 13px;

    outline: none;

    transition: border-color .15s, box-shadow .15s;

    box-sizing: border-box;
}

.profil-page-form-group input:focus {
    border-color: #397bb8;

    box-shadow:
        0 0 0 2px
        rgba(57, 123, 184, .08);
}

.profil-page-form-group input::placeholder {
    color: #a3afba;
}


/* BUTTON DATA AKUN */

.profil-page-account-actions {
    display: flex;
    justify-content: flex-end;

    gap: 10px;
    margin-top: 12px;
}

.profil-page-cancel-button {
    height: 36px;
    padding: 0 15px;

    border: none;
    border-radius: 8px;

    background: #edf2f6;
    color: #58718a;

    font-family: inherit;
    font-size: 12px;
    font-weight: 700;

    cursor: pointer;
}

.profil-page-cancel-button:hover {
    background: #e3eaf0;
}

.profil-page-save-button {
    height: 36px;
    padding: 0 16px;

    border: none;
    border-radius: 8px;

    background: #2e659b;
    color: #ffffff;

    font-family: inherit;
    font-size: 12px;
    font-weight: 700;

    cursor: pointer;
}

.profil-page-save-button:hover {
    background: #255783;
}

.profil-page-save-button span {
    margin-right: 5px;
}


/* PASSWORD CARD */

.profil-page-password-card {
    padding: 16px;
}

.profil-page-password-grid {
    display: grid;

    grid-template-columns:
        1fr
        1fr
        1fr;

    gap: 12px;
}


/* PASSWORD INPUT */

.profil-page-password-wrapper {
    position: relative;
}

.profil-page-password-wrapper input {
    padding-left: 35px;
}

.profil-page-password-icon {
    position: absolute;

    left: 11px;
    top: 50%;

    transform: translateY(-50%);

    z-index: 2;

    font-size: 12px;
    opacity: .55;
}


/* PASSWORD FOOTER */

.profil-page-password-bottom {
    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 15px;
    margin-top: 10px;
}

.profil-page-password-bottom p {
    margin: 0;

    color: #8b98a4;
    font-size: 11px;
}

.profil-page-password-button {
    height: 36px;
    padding: 0 15px;

    border: 1px solid #cbd7e1;
    border-radius: 8px;

    background: #ffffff;
    color: #3d6688;

    font-family: inherit;
    font-size: 12px;
    font-weight: 700;

    cursor: pointer;
    white-space: nowrap;
}

.profil-page-password-button:hover {
    background: #f5f8fb;
}

.profil-page-password-button span {
    margin-right: 5px;
}


/* SUCCESS ALERT */

.profil-page-alert-success {
    display: flex;
    align-items: center;
    gap: 9px;

    padding: 10px 13px;
    margin-bottom: 14px;

    border-radius: 8px;
    border: 1px solid #ccebd8;

    background: #effaf3;
    color: #257447;

    font-size: 12px;
}

.profil-page-alert-icon {
    width: 21px;
    height: 21px;

    border-radius: 50%;

    background: #35a66a;
    color: #ffffff;

    display: flex;
    align-items: center;
    justify-content: center;

    font-weight: 800;
}


/* ERROR ALERT */

.profil-page-alert-error {
    margin-bottom: 14px;

    padding: 11px 13px;

    border-radius: 8px;

    background: #fff1f0;
    border: 1px solid #f2d0cd;

    color: #b5322d;

    font-size: 12px;
}

.profil-page-alert-error ul {
    margin: 6px 0 0;
    padding-left: 20px;
}


/* RESPONSIVE */

@media (max-width: 1000px) {

    .profil-page-layout {
        grid-template-columns: 220px minmax(0, 1fr);
    }

}

@media (max-width: 850px) {

    .profil-page-layout {
        grid-template-columns: 1fr;
    }

    .profil-page-user-card {
        min-height: auto;
    }

}

@media (max-width: 700px) {

    .profil-page-account-grid {
        grid-template-columns: 1fr;
    }

    .profil-page-password-grid {
        grid-template-columns: 1fr;
    }

    .profil-page-password-bottom {
        align-items: flex-start;
        flex-direction: column;
    }

}

@media (max-width: 500px) {

    .profil-page-account-card,
    .profil-page-password-card {
        padding: 14px;
    }

    .profil-page-account-actions {
        flex-wrap: wrap;
    }

    .profil-page-cancel-button,
    .profil-page-save-button {
        flex: 1;
    }

}

</style>

@endsection