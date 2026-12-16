@extends('layouts.admin')

@section('title', 'Kelola Pengguna')

@section('content')

<style>
    .pengguna-page {
        padding: 10px 8px 30px;
    }

    .page-header {
        margin-bottom: 22px;
    }

    .breadcrumb-custom {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 6px;
    }

    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #173f63;
        margin-bottom: 4px;
    }

    .page-description {
        font-size: 15px;
        color: #6c757d;
        margin-bottom: 15px;
    }

    .btn-tambah {
        background: #2787c5;
        border: none;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-tambah:hover {
        background: #176fa8;
        color: white;
    }

    .filter-card {
        background: white;
        border-radius: 14px;
        border: 1px solid #e4e9ed;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
        padding: 20px;
        margin-bottom: 22px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: minmax(250px, 1fr) 230px auto auto;
        gap: 14px;
        align-items: end;
    }

    .form-group-custom label {
        display: block;
        font-weight: 600;
        color: #253f56;
        font-size: 14px;
        margin-bottom: 7px;
    }

    .form-control-custom,
    .form-select-custom {
        width: 100%;
        height: 45px;
        border: 1px solid #d8dee4;
        border-radius: 8px;
        padding: 0 13px;
        font-size: 14px;
        color: #34495e;
        background: white;
        outline: none;
    }

    .form-control-custom:focus,
    .form-select-custom:focus {
        border-color: #2787c5;
        box-shadow: 0 0 0 2px rgba(39,135,197,.10);
    }

    .btn-cari {
        height: 45px;
        padding: 0 20px;
        border: none;
        border-radius: 8px;
        background: #2787c5;
        color: white;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-cari:hover {
        background: #176fa8;
    }

    .btn-reset {
        height: 45px;
        padding: 0 20px;
        border-radius: 8px;
        background: #f1f4f7;
        border: 1px solid #dce2e7;
        color: #34495e;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-reset:hover {
        background: #e5e9ed;
        color: #34495e;
    }

    .data-card {
        background: white;
        border-radius: 14px;
        border: 1px solid #e4e9ed;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
        overflow: hidden;
    }

    .data-header {
        padding: 18px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e5e9ed;
    }

    .data-title {
        font-size: 18px;
        font-weight: 700;
        color: #173f63;
        margin: 0 0 3px;
    }

    .data-subtitle {
        font-size: 14px;
        color: #6c757d;
        margin: 0;
    }

    .total-data {
        font-size: 15px;
        color: #34495e;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .pengguna-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .pengguna-table thead th {
        background: #f4f8fb;
        color: #304b62;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 12px;
        padding: 13px 12px;
        border-bottom: 1px solid #dfe6eb;
        white-space: nowrap;
    }

    .pengguna-table tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf0f2;
        color: #394b59;
        vertical-align: middle;
    }

    .pengguna-table tbody tr:hover {
        background: #fafcfd;
    }

    .col-no {
        width: 55px;
        text-align: center;
    }

    .col-nama {
        min-width: 170px;
    }

    .col-nik {
        min-width: 135px;
    }

    .col-hp {
        min-width: 125px;
    }

    .col-alamat {
        min-width: 150px;
    }

    .col-role {
        min-width: 90px;
        text-align: center;
    }

    .col-status {
        min-width: 90px;
        text-align: center;
    }

    .col-aksi {
        min-width: 285px;
    }

    .nama-user {
        font-weight: 700;
        color: #173f63;
        margin-bottom: 3px;
    }

    .email-user {
        color: #7a8791;
        font-size: 12px;
    }

    .badge-custom {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-admin {
        background: #fde8e8;
        color: #c0392b;
    }

    .badge-lurah {
        background: #e6f0ff;
        color: #2765a8;
    }

    .badge-petugas {
        background: #fff1d6;
        color: #a56600;
    }

    .badge-warga {
        background: #e4f6ea;
        color: #25834c;
    }

    .badge-aktif {
        background: #dcf6e7;
        color: #23834a;
    }

    .badge-nonaktif {
        background: #fde3e3;
        color: #c0392b;
    }

    .aksi-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }

    .btn-aksi {
        border: none;
        border-radius: 7px;
        padding: 7px 10px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        cursor: pointer;
    }

    .btn-edit {
        background: #e3f1fb;
        color: #176da4;
    }

    .btn-edit:hover {
        background: #cde7f8;
        color: #176da4;
    }

    .btn-reset-password {
        background: #fff1c9;
        color: #8a5a00;
    }

    .btn-reset-password:hover {
        background: #ffe8a3;
        color: #8a5a00;
    }

    .btn-status-off {
        background: #fde1e1;
        color: #b82e2e;
    }

    .btn-status-off:hover {
        background: #f8cdcd;
        color: #b82e2e;
    }

    .btn-status-on {
        background: #ddf5e6;
        color: #247c46;
    }

    .btn-status-on:hover {
        background: #c9eed7;
        color: #247c46;
    }

    .btn-hapus {
        background: #fde1e5;
        color: #bd3041;
    }

    .btn-hapus:hover {
        background: #f8ccd2;
        color: #bd3041;
    }

    .alert-custom {
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .pagination-wrapper {
        padding: 16px 20px;
        display: flex;
        justify-content: center;
        border-top: 1px solid #edf0f2;
    }

    @media (max-width: 1000px) {
        .filter-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 650px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }

        .page-title {
            font-size: 27px;
        }

        .data-header {
            align-items: flex-start;
            gap: 10px;
            flex-direction: column;
        }
    }
</style>


<div class="pengguna-page">

    {{-- HEADER --}}
    <div class="page-header">

        <div class="breadcrumb-custom">
            🏠 &nbsp; Admin &nbsp;›&nbsp; <strong>Kelola Pengguna</strong>
        </div>

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">

            <div>
                <h1 class="page-title">
                    Kelola Pengguna
                </h1>

                <p class="page-description">
                    Kelola data pengguna dan akun yang terdaftar di sistem SIPMAS.
                </p>
            </div>

            <div>
                <a
                    href="{{ route('admin.pengguna.create') }}"
                    class="btn-tambah"
                >
                    ＋ &nbsp; Tambah Pengguna
                </a>
            </div>

        </div>

    </div>


    {{-- SUCCESS --}}
    @if(session('success'))

        <div class="alert alert-success alert-custom">
            <strong>Berhasil!</strong>
            {{ session('success') }}
        </div>

    @endif


    {{-- ERROR --}}
    @if($errors->any())

        <div class="alert alert-danger alert-custom">

            <strong>Terjadi kesalahan:</strong>

            <ul class="mb-0 mt-1">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- FILTER --}}
    <div class="filter-card">

        <form
            action="{{ route('admin.pengguna.index') }}"
            method="GET"
        >

            <div class="filter-grid">

                {{-- SEARCH --}}
                <div class="form-group-custom">

                    <label for="search">
                        Cari Pengguna
                    </label>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        class="form-control-custom"
                        value="{{ request('search') }}"
                        placeholder="Cari nama atau email..."
                    >

                </div>


                {{-- ROLE --}}
                <div class="form-group-custom">

                    <label for="role">
                        Filter Role
                    </label>

                    <select
                        id="role"
                        name="role"
                        class="form-select-custom"
                    >

                        <option value="">
                            Semua Role
                        </option>

                        <option
                            value="admin"
                            {{ request('role') == 'admin' ? 'selected' : '' }}
                        >
                            Admin
                        </option>

                        <option
                            value="lurah"
                            {{ request('role') == 'lurah' ? 'selected' : '' }}
                        >
                            Lurah
                        </option>

                        <option
                            value="petugas"
                            {{ request('role') == 'petugas' ? 'selected' : '' }}
                        >
                            Petugas
                        </option>

                        <option
                            value="warga"
                            {{ request('role') == 'warga' ? 'selected' : '' }}
                        >
                            Warga
                        </option>

                    </select>

                </div>


                {{-- CARI --}}
                <div>

                    <button
                        type="submit"
                        class="btn-cari"
                    >
                        🔍 &nbsp; Cari
                    </button>

                </div>


                {{-- RESET --}}
                <div>

                    <a
                        href="{{ route('admin.pengguna.index') }}"
                        class="btn-reset"
                    >
                        Reset
                    </a>

                </div>

            </div>

        </form>

    </div>


    {{-- DATA PENGGUNA --}}
    <div class="data-card">

        <div class="data-header">

            <div>

                <h3 class="data-title">
                    Data Pengguna
                </h3>

                <p class="data-subtitle">
                    Daftar seluruh pengguna SIPMAS
                </p>

            </div>

            <div class="total-data">

                Total:
                <strong>
                    {{ $pengguna->total() }}
                </strong>
                pengguna

            </div>

        </div>


        <div class="table-wrapper">

            <table class="pengguna-table">

                <thead>

                    <tr>

                        <th class="col-no">
                            No
                        </th>

                        <th class="col-nama">
                            Nama Pengguna
                        </th>

                        <th class="col-nik">
                            NIK
                        </th>

                        <th class="col-hp">
                            Nomor HP
                        </th>

                        <th class="col-alamat">
                            Alamat
                        </th>

                        <th class="col-role">
                            Role
                        </th>

                        <th class="col-status">
                            Status
                        </th>

                        <th class="col-aksi">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($pengguna as $index => $user)

                        <tr>

                            {{-- NO --}}
                            <td class="col-no">

                                {{ $pengguna->firstItem() + $index }}

                            </td>


                            {{-- NAMA --}}
                            <td class="col-nama">

                                <div class="nama-user">

                                    {{ $user->nama_lengkap }}

                                </div>

                                <div class="email-user">

                                    {{ $user->email }}

                                </div>

                            </td>


                            {{-- NIK --}}
                            <td class="col-nik">

                                {{ $user->nik ?? '-' }}

                            </td>


                            {{-- NOMOR HP --}}
                            <td class="col-hp">

                                {{ $user->no_hp ?? '-' }}

                            </td>


                            {{-- ALAMAT --}}
                            <td class="col-alamat">

                                {{ $user->alamat ?? '-' }}

                            </td>


                            {{-- ROLE --}}
                            <td class="col-role">

                                @if($user->role === 'admin')

                                    <span class="badge-custom badge-admin">
                                        ADMIN
                                    </span>

                                @elseif($user->role === 'lurah')

                                    <span class="badge-custom badge-lurah">
                                        LURAH
                                    </span>

                                @elseif($user->role === 'petugas')

                                    <span class="badge-custom badge-petugas">
                                        PETUGAS
                                    </span>

                                @elseif($user->role === 'warga')

                                    <span class="badge-custom badge-warga">
                                        WARGA
                                    </span>

                                @else

                                    <span class="badge-custom">
                                        {{ strtoupper($user->role) }}
                                    </span>

                                @endif

                            </td>


                            {{-- STATUS --}}
                            <td class="col-status">

                                @if($user->status_akun === 'aktif')

                                    <span class="badge-custom badge-aktif">
                                        AKTIF
                                    </span>

                                @else

                                    <span class="badge-custom badge-nonaktif">
                                        NONAKTIF
                                    </span>

                                @endif

                            </td>


                            {{-- AKSI --}}
                            <td class="col-aksi">

                                <div class="aksi-wrapper">

                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route('admin.pengguna.edit', $user->id_pengguna) }}"
                                        class="btn-aksi btn-edit"
                                    >
                                        Edit
                                    </a>


                                    {{-- RESET PASSWORD --}}
                                    <form
                                        action="{{ route('admin.pengguna.reset-password', $user->id_pengguna) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin mereset password pengguna ini?');"
                                        style="display:inline;"
                                    >

                                        @csrf

                                        <button
                                            type="submit"
                                            class="btn-aksi btn-reset-password"
                                        >
                                            Reset Password
                                        </button>

                                    </form>


                                    {{-- TOGGLE STATUS --}}
                                    <form
                                        action="{{ route('admin.pengguna.toggle-status', $user->id_pengguna) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin mengubah status akun pengguna ini?');"
                                        style="display:inline;"
                                    >

                                        @csrf

                                        <button
                                            type="submit"
                                            class="btn-aksi
                                            {{ $user->status_akun === 'aktif'
                                                ? 'btn-status-off'
                                                : 'btn-status-on' }}"
                                        >

                                            {{ $user->status_akun === 'aktif'
                                                ? 'Nonaktifkan'
                                                : 'Aktifkan' }}

                                        </button>

                                    </form>


                                    {{-- HAPUS --}}
                                    <form
                                        action="{{ route('admin.pengguna.destroy', $user->id_pengguna) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus pengguna ini? Data yang dihapus tidak dapat dikembalikan.');"
                                        style="display:inline;"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-aksi btn-hapus"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                style="text-align:center;padding:35px;"
                            >

                                <div style="font-size:35px;margin-bottom:8px;">
                                    📭
                                </div>

                                <strong>
                                    Data pengguna tidak ditemukan.
                                </strong>

                                <div
                                    style="color:#7a8791;font-size:13px;margin-top:4px;"
                                >
                                    Silakan ubah kata kunci pencarian atau filter role.

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($pengguna->hasPages())

            <div class="pagination-wrapper">

                {{ $pengguna->links() }}

            </div>

        @endif

    </div>

</div>

@endsection