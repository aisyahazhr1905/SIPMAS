@extends('layouts.pimpinan')

@section('title', 'Profil')

@section('content')

<div class="profile-page">

    {{-- =====================================================
        HEADER
    ====================================================== --}}

    <div class="page-header">

        <div>

            <h1>
                Profil Pimpinan
            </h1>

            <p>
                Kelola informasi profil akun pimpinan SIPMAS.
            </p>

        </div>

    </div>


    {{-- =====================================================
        PESAN BERHASIL
    ====================================================== --}}

    @if(session('success'))

        <div class="alert-success">

            <span class="alert-icon">
                ✓
            </span>

            <span>
                {{ session('success') }}
            </span>

        </div>

    @endif


    {{-- =====================================================
        ERROR
    ====================================================== --}}

    @if($errors->any())

        <div class="alert-error">

            <strong>
                Periksa kembali data berikut:
            </strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <div class="profile-layout">

        {{-- =================================================
            CARD PROFIL
        ================================================== --}}

        <div class="card profile-card">

            <div class="profile-top">

                <div class="profile-avatar">

                    {{ strtoupper(
                        substr(
                            $pengguna->nama_lengkap ?? 'P',
                            0,
                            1
                        )
                    ) }}

                </div>


                <div class="profile-name">

                    <h2>
                        {{ $pengguna->nama_lengkap ?? 'Pimpinan' }}
                    </h2>

                    <span class="role-badge">
                        PIMPINAN
                    </span>

                </div>

            </div>


            <div class="profile-divider"></div>


            <div class="profile-info">

                {{-- EMAIL --}}

                <div class="info-item">

                    <div class="info-icon">
                        ✉
                    </div>

                    <div>

                        <span>
                            Email
                        </span>

                        <strong>
                            {{ $pengguna->email ?? '-' }}
                        </strong>

                    </div>

                </div>


                {{-- NIK --}}

                <div class="info-item">

                    <div class="info-icon">
                        №
                    </div>

                    <div>

                        <span>
                            NIK
                        </span>

                        <strong>
                            {{ $pengguna->nik ?? '-' }}
                        </strong>

                    </div>

                </div>


                {{-- NOMOR HP --}}

                <div class="info-item">

                    <div class="info-icon">
                        ☎
                    </div>

                    <div>

                        <span>
                            Nomor HP
                        </span>

                        <strong>
                            {{ $pengguna->no_hp ?? '-' }}
                        </strong>

                    </div>

                </div>


                {{-- STATUS --}}

                <div class="info-item">

                    <div class="info-icon">
                        ✓
                    </div>

                    <div>

                        <span>
                            Status Akun
                        </span>

                        <strong>

                            <span class="status-active">

                                {{ ucfirst(
                                    $pengguna->status_akun ?? 'Aktif'
                                ) }}

                            </span>

                        </strong>

                    </div>

                </div>


                {{-- ALAMAT --}}

                <div class="info-item info-full">

                    <div class="info-icon">
                        ⌂
                    </div>

                    <div>

                        <span>
                            Alamat
                        </span>

                        <strong>
                            {{ $pengguna->alamat ?? '-' }}
                        </strong>

                    </div>

                </div>

            </div>

        </div>


        {{-- =================================================
            EDIT PROFIL
        ================================================== --}}

        <div class="card edit-card">

            <div class="card-title">

                <div>

                    <h2>
                        Informasi Profil
                    </h2>

                    <p>
                        Perbarui informasi akun pimpinan.
                    </p>

                </div>

            </div>


            <form
                action="{{ route('pimpinan.profil.update') }}"
                method="POST"
            >

                @csrf

                @method('PUT')


                {{-- NAMA --}}

                <div class="form-group">

                    <label>
                        Nama Lengkap
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_lengkap"
                        value="{{ old(
                            'nama_lengkap',
                            $pengguna->nama_lengkap
                        ) }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >

                </div>


                {{-- EMAIL --}}

                <div class="form-group">

                    <label>
                        Email
                        <span>*</span>
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old(
                            'email',
                            $pengguna->email
                        ) }}"
                        placeholder="Masukkan email"
                        required
                    >

                </div>


                {{-- NIK --}}

                <div class="form-group">

                    <label>
                        NIK
                    </label>

                    <input
                        type="text"
                        name="nik"
                        value="{{ old(
                            'nik',
                            $pengguna->nik
                        ) }}"
                        placeholder="Masukkan NIK"
                    >

                </div>


                {{-- NO HP --}}

                <div class="form-group">

                    <label>
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        name="no_hp"
                        value="{{ old(
                            'no_hp',
                            $pengguna->no_hp
                        ) }}"
                        placeholder="Masukkan nomor HP"
                    >

                </div>


                {{-- ALAMAT --}}

                <div class="form-group">

                    <label>
                        Alamat
                    </label>

                    <textarea
                        name="alamat"
                        rows="3"
                        placeholder="Masukkan alamat"
                    >{{ old(
                        'alamat',
                        $pengguna->alamat
                    ) }}</textarea>

                </div>


                {{-- PASSWORD --}}

                <div class="password-title">

                    <h3>
                        Ubah Kata Sandi
                    </h3>

                    <p>
                        Kosongkan jika tidak ingin mengubah kata sandi.
                    </p>

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label>
                            Kata Sandi Baru
                        </label>

                        <input
                            type="password"
                            name="kata_sandi"
                            placeholder="Minimal 6 karakter"
                        >

                    </div>


                    <div class="form-group">

                        <label>
                            Konfirmasi Kata Sandi
                        </label>

                        <input
                            type="password"
                            name="kata_sandi_confirmation"
                            placeholder="Ulangi kata sandi"
                        >

                    </div>

                </div>


                {{-- BUTTON --}}

                <div class="form-actions">

                    <button
                        type="submit"
                        class="btn-save"
                    >
                        ✓ &nbsp; Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<style>

/* =========================================================
   PAGE
========================================================= */

.profile-page {
    width: 100%;
}


.page-header {
    margin-bottom: 18px;
}


.page-header h1 {
    margin: 0;

    color: #1d2f43;

    font-size: 25px;

    font-weight: 800;
}


.page-header p {
    margin: 4px 0 0;

    color: #74869a;

    font-size: 13px;
}


/* =========================================================
   LAYOUT
========================================================= */

.profile-layout {

    display: grid;

    grid-template-columns:
        330px
        minmax(0, 1fr);

    gap: 16px;

    align-items: start;
}


.card {

    background: #ffffff;

    border: 1px solid #dce5ed;

    border-radius: 13px;

    padding: 18px;
}


/* =========================================================
   PROFILE CARD
========================================================= */

.profile-card {

    min-height: 430px;
}


.profile-top {

    display: flex;

    align-items: center;

    gap: 13px;
}


.profile-avatar {

    width: 64px;

    height: 64px;

    border-radius: 50%;

    background: #397fbe;

    color: #ffffff;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 25px;

    font-weight: 800;

    flex-shrink: 0;
}


.profile-name h2 {

    margin: 0 0 7px;

    font-size: 18px;

    color: #26394d;

    line-height: 1.2;
}


.role-badge {

    display: inline-flex;

    padding: 4px 9px;

    border-radius: 5px;

    background: #e8f0f8;

    color: #3372aa;

    font-size: 10px;

    font-weight: 800;

    letter-spacing: .4px;
}


.profile-divider {

    height: 1px;

    background: #e5ebf0;

    margin: 20px 0;
}


/* =========================================================
   INFO
========================================================= */

.profile-info {

    display: flex;

    flex-direction: column;

    gap: 17px;
}


.info-item {

    display: flex;

    align-items: flex-start;

    gap: 11px;
}


.info-icon {

    width: 32px;

    height: 32px;

    border-radius: 8px;

    background: #edf4fa;

    color: #3978b1;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 15px;

    flex-shrink: 0;
}


.info-item span {

    display: block;

    color: #8191a2;

    font-size: 11px;

    margin-bottom: 3px;
}


.info-item strong {

    display: block;

    color: #304357;

    font-size: 13px;

    font-weight: 600;

    word-break: break-word;
}


.status-active {

    color: #22824e !important;

    background: #ddf2e5;

    padding: 4px 9px;

    border-radius: 10px;

    display: inline-block !important;

    font-size: 10px !important;

}


/* =========================================================
   EDIT CARD
========================================================= */

.edit-card {

    min-height: 430px;
}


.card-title {

    margin-bottom: 18px;

    padding-bottom: 13px;

    border-bottom: 1px solid #e4eaf0;
}


.card-title h2 {

    margin: 0;

    color: #26394d;

    font-size: 17px;
}


.card-title p {

    margin: 4px 0 0;

    color: #8191a2;

    font-size: 12px;
}


/* =========================================================
   FORM
========================================================= */

.form-group {

    margin-bottom: 14px;
}


.form-group label {

    display: block;

    margin-bottom: 6px;

    color: #34475b;

    font-size: 12px;

    font-weight: 700;
}


.form-group label span {

    color: #d33b35;
}


.form-group input,
.form-group textarea {

    width: 100%;

    border: 1px solid #ccd8e3;

    border-radius: 8px;

    background: #ffffff;

    color: #33475b;

    font-family: inherit;

    font-size: 13px;

    outline: none;

    transition: .15s;
}


.form-group input {

    height: 37px;

    padding: 0 11px;
}


.form-group textarea {

    padding: 9px 11px;

    resize: vertical;

    min-height: 75px;
}


.form-group input:focus,
.form-group textarea:focus {

    border-color: #397bb8;

    box-shadow:
        0 0 0 2px
        rgba(57,123,184,.08);
}


.form-group input::placeholder,
.form-group textarea::placeholder {

    color: #a2afbc;
}


/* =========================================================
   PASSWORD
========================================================= */

.password-title {

    margin-top: 20px;

    margin-bottom: 13px;

    padding-top: 16px;

    border-top: 1px solid #e5ebf0;
}


.password-title h3 {

    margin: 0;

    color: #34475b;

    font-size: 14px;
}


.password-title p {

    margin: 3px 0 0;

    color: #8191a2;

    font-size: 11px;
}


.form-row {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 12px;
}


/* =========================================================
   BUTTON
========================================================= */

.form-actions {

    display: flex;

    justify-content: flex-end;

    margin-top: 5px;
}


.btn-save {

    height: 37px;

    padding: 0 18px;

    border: none;

    border-radius: 8px;

    background: #2e659b;

    color: #ffffff;

    font-size: 12px;

    font-weight: 700;

    cursor: pointer;

    transition: .15s;
}


.btn-save:hover {

    background: #255783;

}


/* =========================================================
   ALERT
========================================================= */

.alert-success {

    display: flex;

    align-items: center;

    gap: 9px;

    padding: 11px 13px;

    margin-bottom: 15px;

    border-radius: 8px;

    border: 1px solid #ccebd8;

    background: #effaf3;

    color: #257447;

    font-size: 12px;
}


.alert-icon {

    width: 22px;

    height: 22px;

    border-radius: 50%;

    background: #35a66a;

    color: #ffffff;

    display: flex;

    align-items: center;

    justify-content: center;

    font-weight: 800;
}


.alert-error {

    margin-bottom: 15px;

    padding: 12px 14px;

    border-radius: 8px;

    background: #fff1f0;

    border: 1px solid #f2d0cd;

    color: #b5322d;

    font-size: 12px;
}


.alert-error ul {

    margin: 7px 0 0;

    padding-left: 20px;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 900px) {

    .profile-layout {

        grid-template-columns: 1fr;

    }

}


@media (max-width: 600px) {

    .form-row {

        grid-template-columns: 1fr;

    }

}

</style>

@endsection