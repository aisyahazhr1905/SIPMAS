@extends('layouts.admin')

@section('title', 'Backup & Restore Data - Admin SIPMAS')

@section('breadcrumb', 'Backup & Restore')

@section('content')

<style>
    .backup-page {
        width: 100%;
    }

    .page-header {
        margin-bottom: 18px;
    }

    .page-header h1 {
        margin: 0;
        color: #183b5d;
        font-size: 27px;
        font-weight: 800;
    }

    .page-header p {
        margin: 4px 0 0;
        color: #71879b;
        font-size: 13px;
    }

    .alert {
        padding: 11px 14px;
        border-radius: 8px;
        margin-bottom: 14px;
        font-size: 13px;
    }

    .alert-success {
        background: #dff5e8;
        border: 1px solid #b9e7cb;
        color: #19713d;
    }

    .alert-error {
        background: #fde4e4;
        border: 1px solid #f3bcbc;
        color: #a12626;
    }

    .backup-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 14px;
    }

    .backup-card {
        background: #ffffff;
        border: 1px solid #d8e2ec;
        border-radius: 13px;
        padding: 16px;
    }

    .card-title {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
    }

    .card-title h2 {
        margin: 0;
        color: #26384a;
        font-size: 17px;
        font-weight: 800;
    }

    .card-description {
        margin: 0 0 10px;
        color: #60778d;
        font-size: 13px;
    }

    .backup-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 15px;
        border: none;
        border-radius: 8px;
        background: #2d6da5;
        color: #ffffff;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .backup-button:hover {
        background: #245b8c;
    }

    .restore-button {
        margin-top: 8px;
        background: #d83a2e;
    }

    .restore-button:hover {
        background: #bb3026;
    }

    .backup-option {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 10px;
        color: #33485c;
        font-size: 13px;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 31px;
        height: 18px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        inset: 0;
        background: #20a060;
        border-radius: 20px;
    }

    .slider:before {
        content: "";
        position: absolute;
        width: 14px;
        height: 14px;
        left: 15px;
        top: 2px;
        background: white;
        border-radius: 50%;
    }

    .restore-upload {
        border: 1px dashed #9db9d4;
        border-radius: 11px;
        min-height: 57px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        cursor: pointer;
        background: #fbfdff;
        color: #2e628f;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .restore-upload:hover {
        background: #f4f9fd;
    }

    .restore-upload input {
        display: none;
    }

    .restore-upload small {
        color: #8194a8;
        font-weight: 400;
    }

    .warning-box {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 7px 10px;
        background: #fff5dc;
        border: 1px solid #f1c86a;
        border-radius: 8px;
        color: #97610a;
        font-size: 12px;
        line-height: 1.35;
        margin-bottom: 8px;
    }

    .history-card {
        background: #ffffff;
        border: 1px solid #d8e2ec;
        border-radius: 13px;
        padding: 12px 13px 10px;
    }

    .history-title {
        margin: 0 0 8px;
        color: #26384a;
        font-size: 16px;
        font-weight: 800;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #dbe4ed;
        border-radius: 10px;
    }

    .backup-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .backup-table thead {
        background: #f1f5f9;
    }

    .backup-table th {
        padding: 9px;
        text-align: left;
        color: #657b90;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .4px;
        border-bottom: 1px solid #dbe4ed;
    }

    .backup-table td {
        padding: 9px;
        color: #34495e;
        font-size: 12px;
        border-bottom: 1px solid #e4ebf1;
        white-space: nowrap;
    }

    .backup-table tbody tr:last-child td {
        border-bottom: none;
    }

    .status-success {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 12px;
        background: #d9f3e3;
        color: #198754;
        font-size: 11px;
        font-weight: 800;
    }

    .download-button {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 7px;
        background: #edf3f8;
        color: #2d628e;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
    }

    .download-button:hover {
        background: #dfeaf3;
    }

    .delete-button {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border: none;
        border-radius: 7px;
        background: #fde5e5;
        color: #b52d2d;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .delete-button:hover {
        background: #f8cccc;
    }

    .empty-history {
        padding: 25px;
        text-align: center;
        color: #8295a7;
        font-size: 13px;
    }

    @media (max-width: 850px) {
        .backup-grid {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="backup-page">

    {{-- ALERT BERHASIL --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ALERT ERROR --}}
    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif


    {{-- HEADER --}}
    <div class="page-header">
        <h1>Backup & Restore Data</h1>

        <p>
            Cadangkan dan pulihkan seluruh data SIPMAS.
        </p>
    </div>


    {{-- BACKUP & RESTORE --}}
    <div class="backup-grid">

        {{-- BACKUP --}}
        <div class="backup-card">

            <div class="card-title">
                <span>▣</span>
                <h2>Backup data</h2>
            </div>

            <p class="card-description">
                Buat cadangan seluruh basis data SIPMAS.
            </p>

            <form
                action="{{ route('admin.backup.create') }}"
                method="POST"
            >
                @csrf

                <button
                    type="submit"
                    class="backup-button"
                >
                    ↓ Backup Sekarang
                </button>
            </form>

            <div class="backup-option">

                <label class="switch">
                    <input
                        type="checkbox"
                        checked
                        disabled
                    >

                    <span class="slider"></span>
                </label>

                <span>
                    Backup otomatis setiap hari pukul 02.00 WIB
                </span>

            </div>

        </div>


        {{-- RESTORE --}}
        <div class="backup-card">

            <div class="card-title">
                <span>⟳</span>
                <h2>Restore data</h2>
            </div>

            <form
                action="{{ route('admin.backup.restore') }}"
                method="POST"
                enctype="multipart/form-data"
            >

                @csrf

                <label class="restore-upload">

                    <input
                        type="file"
                        name="backup_file"
                        accept=".sql,.txt"
                        required
                        onchange="showBackupFile(this)"
                    >

                    <span id="backup-file-name">
                        ↑<br>
                        Pilih berkas backup
                        <small>(.sql / .txt)</small>
                    </span>

                </label>


                <div class="warning-box">

                    <span>⚠</span>

                    <span>
                        Data saat ini dapat tertimpa oleh isi berkas backup.
                    </span>

                </div>


                <button
                    type="submit"
                    class="backup-button restore-button"
                    onclick="return confirm('Apakah Anda yakin ingin melakukan restore data? Data saat ini dapat tertimpa.')"
                >
                    ⟳ Restore Data
                </button>

            </form>

        </div>

    </div>


    {{-- RIWAYAT BACKUP --}}
    <div class="history-card">

        <h2 class="history-title">
            Riwayat Backup
        </h2>

        <div class="table-wrapper">

            <table class="backup-table">

                <thead>

                    <tr>
                        <th>NO</th>
                        <th>WAKTU</th>
                        <th>NAMA BERKAS</th>
                        <th>UKURAN</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($files as $index => $file)

                        <tr>

                            <td>
                                {{ $index + 1 }}
                            </td>

                            <td>
                                {{ date('d M Y, H:i', $file->getMTime()) }}
                            </td>

                            <td>
                                {{ $file->getFilename() }}
                            </td>

                            <td>
                                {{ number_format($file->getSize() / 1024, 2) }} KB
                            </td>

                            <td>
                                <span class="status-success">
                                    Berhasil
                                </span>
                            </td>

                            <td>

                                <a
                                    href="{{ route('admin.backup.download', ['filename' => $file->getFilename()]) }}"
                                    class="download-button"
                                >
                                    ↓ Unduh
                                </a>


                                <form
                                    action="{{ route('admin.backup.destroy', ['filename' => $file->getFilename()]) }}"
                                    method="POST"
                                    style="display:inline;"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="delete-button"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus file backup ini?')"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="empty-history"
                            >
                                Belum ada file backup.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<script>
    function showBackupFile(input) {

        const fileName =
            document.getElementById('backup-file-name');

        if (input.files && input.files.length > 0) {

            fileName.innerHTML =
                '✓<br>' +
                input.files[0].name;

        } else {

            fileName.innerHTML =
                '↑<br>' +
                'Pilih berkas backup ' +
                '<small>(.sql / .txt)</small>';
        }
    }
</script>

@endsection