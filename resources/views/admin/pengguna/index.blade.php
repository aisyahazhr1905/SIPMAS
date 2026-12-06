@extends('layouts.admin')

@section('title', 'Kelola Pengguna & Hak Akses')

@section('breadcrumb', 'Kelola Pengguna & Hak Akses')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 18px;
        gap: 20px;
    }

    .page-header h1 {
        margin: 0;
        color: #1f344d;
        font-size: 30px;
        font-weight: 800;
    }

    .page-header p {
        margin: 5px 0 0;
        color: #6d8298;
        font-size: 15px;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: #2f6fa8;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 12px 18px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-primary:hover {
        background: #245b8d;
    }

    .filter-box {
        display: flex;
        gap: 10px;
        margin-bottom: 14px;
    }

    .search-input {
        flex: 1;
        height: 46px;
        border: 1px solid #cbd8e5;
        border-radius: 9px;
        padding: 0 15px;
        font-size: 14px;
        color: #24384d;
        background: #fff;
        outline: none;
    }

    .search-input:focus {
        border-color: #2f6fa8;
        box-shadow: 0 0 0 3px rgba(47, 111, 168, .10);
    }

    .role-filter {
        width: 180px;
        height: 46px;
        border: 1px solid #cbd8e5;
        border-radius: 9px;
        padding: 0 13px;
        background: white;
        color: #24384d;
        font-size: 14px;
        outline: none;
    }

    .table-card {
        background: white;
        border: 1px solid #d7e1eb;
        border-radius: 12px;
        overflow: hidden;
    }

    .user-table {
        width: 100%;
        border-collapse: collapse;
    }

    .user-table thead {
        background: #f4f7fa;
    }

    .user-table th {
        text-align: left;
        padding: 13px 15px;
        color: #71859a;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .7px;
        border-bottom: 1px solid #dce5ed;
    }

    .user-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e4ebf1;
        color: #30465d;
        font-size: 14px;
        vertical-align: middle;
    }

    .user-table tbody tr:last-child td {
        border-bottom: none;
    }

    .user-table tbody tr:hover {
        background: #fafcfe;
    }

    .user-name {
        font-weight: 700;
        color: #243b53;
    }

    .user-phone {
        display: block;
        margin-top: 3px;
        color: #8294a7;
        font-size: 12px;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-admin {
        background: #eadcf9;
        color: #713db3;
    }

    .badge-petugas {
        background: #dcecff;
        color: #2465a0;
    }

    .badge-lurah {
        background: #fff0d0;
        color: #a66a00;
    }

    .badge-warga {
        background: #dff3e8;
        color: #19804a;
    }

    .badge-aktif {
        background: #dff3e8;
        color: #19804a;
    }

    .badge-nonaktif {
        background: #f8dddd;
        color: #bd4646;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 7px 13px;
        border-radius: 8px;
        border: 1px solid transparent;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-edit {
        background: white;
        color: #245b8d;
        border-color: #b9cde0;
    }

    .btn-edit:hover {
        background: #f1f6fa;
    }

    .btn-reset {
        background: #e8eef4;
        color: #245b8d;
    }

    .btn-reset:hover {
        background: #dce6ef;
    }

    .btn-disable {
        background: #e8eef4;
        color: #245b8d;
    }

    .btn-disable:hover {
        background: #dce6ef;
    }

    .btn-enable {
        background: #15965f;
        color: white;
    }

    .btn-enable:hover {
        background: #117d4f;
    }

    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 15px;
        border-top: 1px solid #e4ebf1;
        color: #7890a5;
        font-size: 13px;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: flex-end;
        margin-top: 12px;
    }

    .pagination-wrapper nav {
        display: flex;
        justify-content: flex-end;
    }

    .alert {
        padding: 12px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .alert-success {
        background: #e2f5e9;
        color: #197344;
        border: 1px solid #c4e8d2;
    }

    .alert-error {
        background: #fbe4e4;
        color: #b33c3c;
        border: 1px solid #f1caca;
    }

    /* MODAL */

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(20, 43, 65, .62);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal {
        width: 100%;
        max-width: 540px;
        max-height: 90vh;
        overflow-y: auto;
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,.25);
    }

    .modal-header {
        padding: 20px 22px 8px;
    }

    .modal-header h2 {
        margin: 0;
        color: #24384d;
        font-size: 22px;
        font-weight: 800;
    }

    .modal-header p {
        margin: 5px 0 0;
        color: #75899d;
        font-size: 13px;
    }

    .modal-body {
        padding: 10px 22px 18px;
    }

    .modal-form-group {
        margin-bottom: 15px;
    }

    .modal-form-group label {
        display: block;
        margin-bottom: 7px;
        color: #30445a;
        font-size: 13px;
        font-weight: 700;
    }

    .required {
        color: #d44747;
    }

    .modal-input,
    .modal-select,
    .modal-textarea {
        width: 100%;
        border: 1px solid #cbd8e5;
        border-radius: 8px;
        padding: 11px 12px;
        font-size: 14px;
        color: #263b50;
        background: white;
        outline: none;
        box-sizing: border-box;
    }

    .modal-input:focus,
    .modal-select:focus,
    .modal-textarea:focus {
        border-color: #2f6fa8;
        box-shadow: 0 0 0 3px rgba(47,111,168,.10);
    }

    .modal-textarea {
        resize: vertical;
        min-height: 80px;
    }

    .modal-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .password-info {
        display: flex;
        gap: 8px;
        align-items: flex-start;
        padding: 10px 12px;
        margin-top: 5px;
        background: #e6f1ff;
        border: 1px solid #b7d3f2;
        border-radius: 8px;
        color: #2c6097;
        font-size: 12px;
        line-height: 1.4;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 14px 22px 18px;
        border-top: 1px solid #e5ebf1;
    }

    .btn-cancel {
        border: none;
        background: #e8eef4;
        color: #315a7d;
        border-radius: 8px;
        padding: 10px 18px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-save {
        border: none;
        background: #2d6497;
        color: white;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-save:hover {
        background: #24547e;
    }

    @media (max-width: 900px) {
        .page-header {
            flex-direction: column;
        }

        .filter-box {
            flex-direction: column;
        }

        .role-filter {
            width: 100%;
        }

        .table-card {
            overflow-x: auto;
        }

        .user-table {
            min-width: 900px;
        }
    }

    @media (max-width: 600px) {
        .modal-grid {
            grid-template-columns: 1fr;
        }
    }
</style>


{{-- ALERT --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif


{{-- HEADER --}}
<div class="page-header">

    <div>
        <h1>Kelola Pengguna & Hak Akses</h1>
        <p>Tambah, ubah, nonaktifkan akun, dan atur peran.</p>
    </div>

    <button
        type="button"
        class="btn-primary"
        onclick="openTambahPengguna()"
    >
        ⊕ Tambah Pengguna
    </button>

</div>


{{-- SEARCH --}}
<div class="filter-box">

    <input
        type="text"
        id="searchUser"
        class="search-input"
        placeholder="⌕  Cari nama atau email..."
        onkeyup="filterUsers()"
    >

    <select
        id="roleFilter"
        class="role-filter"
        onchange="filterUsers()"
    >
        <option value="">Semua peran</option>
        <option value="admin">Admin</option>
        <option value="petugas">Petugas</option>
        <option value="lurah">Lurah</option>
        <option value="warga">Warga</option>
    </select>

</div>


{{-- TABLE --}}
<div class="table-card">

    <table class="user-table">

        <thead>
            <tr>
                <th>NAMA</th>
                <th>EMAIL</th>
                <th>PERAN</th>
                <th>STATUS</th>
                <th>AKSI</th>
            </tr>
        </thead>

        <tbody id="userTableBody">

            @forelse($pengguna as $user)

                <tr
                    class="user-row"
                    data-name="{{ strtolower($user->nama_lengkap) }}"
                    data-email="{{ strtolower($user->email) }}"
                    data-role="{{ strtolower($user->role) }}"
                >

                    <td>
                        <div class="user-name">
                            {{ $user->nama_lengkap }}
                        </div>

                        @if(!empty($user->no_hp))
                            <span class="user-phone">
                                {{ $user->no_hp }}
                            </span>
                        @endif
                    </td>


                    <td>
                        {{ $user->email }}
                    </td>


                    <td>

                        @if($user->role === 'admin')

                            <span class="badge badge-admin">
                                Admin
                            </span>

                        @elseif($user->role === 'petugas')

                            <span class="badge badge-petugas">
                                Petugas
                            </span>

                        @elseif($user->role === 'lurah')

                            <span class="badge badge-lurah">
                                Lurah
                            </span>

                        @else

                            <span class="badge badge-warga">
                                Warga
                            </span>

                        @endif

                    </td>


                    <td>

                        @if($user->status_akun === 'aktif')

                            <span class="badge badge-aktif">
                                Aktif
                            </span>

                        @else

                            <span class="badge badge-nonaktif">
                                Nonaktif
                            </span>

                        @endif

                    </td>


                    <td>

                        <div class="action-group">

                            {{-- UBAH --}}
                            <a
                                href="{{ route('admin.pengguna.edit', $user->id_pengguna) }}"
                                class="btn-action btn-edit"
                            >
                                Ubah
                            </a>


                            {{-- RESET PASSWORD --}}
                            <form
                                action="{{ route('admin.pengguna.reset-password', $user->id_pengguna) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin mereset password pengguna ini?')"
                                style="display:inline;"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="btn-action btn-reset"
                                >
                                    Reset sandi
                                </button>

                            </form>


                            {{-- AKTIF / NONAKTIF --}}
                            <form
                                action="{{ route('admin.pengguna.toggle-status', $user->id_pengguna) }}"
                                method="POST"
                                onsubmit="
                                    return confirm(
                                        '{{ $user->status_akun === 'aktif'
                                            ? 'Yakin ingin menonaktifkan akun ini?'
                                            : 'Yakin ingin mengaktifkan akun ini?' }}'
                                    )
                                "
                                style="display:inline;"
                            >

                                @csrf

                                @method('PATCH')

                                @if($user->status_akun === 'aktif')

                                    <button
                                        type="submit"
                                        class="btn-action btn-disable"
                                    >
                                        Nonaktifkan
                                    </button>

                                @else

                                    <button
                                        type="submit"
                                        class="btn-action btn-enable"
                                    >
                                        Aktifkan
                                    </button>

                                @endif

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td
                        colspan="5"
                        style="text-align:center; padding:30px; color:#7b8ea1;"
                    >
                        Belum ada data pengguna.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    <div class="table-footer">

        <span id="totalUsersText">
            Menampilkan {{ $pengguna->count() }} pengguna
        </span>

    </div>

</div>


{{-- MODAL TAMBAH PENGGUNA --}}
<div
    id="modalTambahPengguna"
    class="modal-overlay"
    onclick="closeModalOutside(event)"
>

    <div class="modal">

        <div class="modal-header">

            <h2>Tambah Pengguna</h2>

            <p>
                Akun baru dapat langsung masuk dengan kata sandi sementara.
            </p>

        </div>


        <form
            action="{{ route('admin.pengguna.store') }}"
            method="POST"
        >

            @csrf


            <div class="modal-body">

                <div class="modal-form-group">

                    <label>
                        Nama Lengkap
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_lengkap"
                        class="modal-input"
                        placeholder="Contoh: Rudi Hartono"
                        required
                    >

                </div>


                <div class="modal-form-group">

                    <label>
                        Email
                        <span class="required">*</span>
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="modal-input"
                        placeholder="Contoh: rudi@sungaibangek.id"
                        required
                    >

                </div>


                <div class="modal-grid">

                    <div class="modal-form-group">

                        <label>
                            NIK
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="nik"
                            class="modal-input"
                            placeholder="Masukkan NIK"
                            required
                        >

                    </div>


                    <div class="modal-form-group">

                        <label>
                            No. HP
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="no_hp"
                            class="modal-input"
                            placeholder="08xxxxxxxxxx"
                            required
                        >

                    </div>

                </div>


                <div class="modal-grid">

                    <div class="modal-form-group">

                        <label>
                            Peran
                            <span class="required">*</span>
                        </label>

                        <select
                            name="role"
                            class="modal-select"
                            required
                        >
                            <option value="">Pilih peran</option>
                            <option value="admin">Admin</option>
                            <option value="petugas">Petugas</option>
                            <option value="lurah">Lurah</option>
                            <option value="warga">Warga</option>
                        </select>

                    </div>


                    <div class="modal-form-group">

                        <label>
                            Kata Sandi Sementara
                            <span class="required">*</span>
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="modal-input"
                            placeholder="Minimal 6 karakter"
                            required
                        >

                    </div>

                </div>


                <div class="modal-form-group">

                    <label>
                        Konfirmasi Kata Sandi
                        <span class="required">*</span>
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="modal-input"
                        placeholder="Ulangi kata sandi"
                        required
                    >

                </div>


                <div class="modal-form-group">

                    <label>
                        Alamat
                        <span class="required">*</span>
                    </label>

                    <textarea
                        name="alamat"
                        class="modal-textarea"
                        placeholder="Masukkan alamat pengguna"
                        required
                    ></textarea>

                </div>


                <div class="password-info">
                    🛡
                    <span>
                        Pengguna wajib mengganti kata sandi setelah masuk pertama kali.
                    </span>
                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-cancel"
                    onclick="closeTambahPengguna()"
                >
                    Batal
                </button>

                <button
                    type="submit"
                    class="btn-save"
                >
                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>


<script>

    function openTambahPengguna() {
        document
            .getElementById('modalTambahPengguna')
            .classList.add('show');
    }


    function closeTambahPengguna() {
        document
            .getElementById('modalTambahPengguna')
            .classList.remove('show');
    }


    function closeModalOutside(event) {

        if (event.target.id === 'modalTambahPengguna') {
            closeTambahPengguna();
        }

    }


    function filterUsers() {

        const search =
            document
                .getElementById('searchUser')
                .value
                .toLowerCase();

        const role =
            document
                .getElementById('roleFilter')
                .value
                .toLowerCase();

        const rows =
            document.querySelectorAll('.user-row');

        let total = 0;

        rows.forEach(function(row) {

            const name =
                row.dataset.name || '';

            const email =
                row.dataset.email || '';

            const userRole =
                row.dataset.role || '';

            const matchSearch =
                name.includes(search) ||
                email.includes(search);

            const matchRole =
                role === '' ||
                userRole === role;

            if (matchSearch && matchRole) {

                row.style.display = '';

                total++;

            } else {

                row.style.display = 'none';

            }

        });

        document
            .getElementById('totalUsersText')
            .innerText =
            'Menampilkan ' + total + ' pengguna';

    }


    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {
            closeTambahPengguna();
        }

    });

</script>

@endsection