<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;

use App\Models\Pengaduan;

use App\Http\Controllers\AuthController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\DataMasterController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\RtRwController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\SeksiController;
use App\Http\Controllers\Admin\ProfilController;

// PETUGAS CONTROLLERS
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\PengaduanController;
use App\Http\Controllers\Petugas\LaporanController;

// WARGA CONTROLLERS
use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;
use App\Http\Controllers\Warga\PengaduanController as WargaPengaduanController;
use App\Http\Controllers\Warga\NotifikasiController as WargaNotifikasiController;
use App\Http\Controllers\Warga\PenilaianController as WargaPenilaianController;
use App\Http\Controllers\Warga\ProfilController as WargaProfilController;


/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

// BERANDA
Route::get('/', function (Request $request) {

    $totalPengaduan = '1.248';
    $pengaduanSelesai = '1.102';
    $hasilLacak = null;
    $tiketDicari = $request->query('tiket');

    if (class_exists(Pengaduan::class)) {

        $namaTabel = (new Pengaduan)->getTable();

        if (Schema::hasTable($namaTabel)) {

            $totalPengaduan = Pengaduan::count();

            $pengaduanSelesai = Pengaduan::where(
                'status',
                'selesai'
            )->count();

            if ($tiketDicari) {

                $hasilLacak = Pengaduan::where(
                    'no_tiket',
                    $tiketDicari
                )->first();
            }
        }
    }

    return view('welcome', compact(
        'totalPengaduan',
        'pengaduanSelesai',
        'hasilLacak',
        'tiketDicari'
    ));

})->name('home');


// CARA PENGADUAN
Route::get('/cara-pengaduan', function () {
    return view('cara-pengaduan');
})->name('cara-pengaduan');


// KONTAK
Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

// LOGIN
Route::get(
    '/login',
    [AuthController::class, 'showLogin']
)->name('login');

Route::post(
    '/login',
    [AuthController::class, 'login']
)->name('login.process');


// LUPA KATA SANDI
Route::get(
    '/lupa-kata-sandi',
    [AuthController::class, 'showForgotPassword']
)->name('password.request');

Route::post(
    '/lupa-kata-sandi',
    [AuthController::class, 'resetPassword']
)->name('password.update');


// PENDAFTARAN WARGA
Route::get(
    '/daftar',
    [AuthController::class, 'showRegister']
)->name('register');

Route::post(
    '/daftar',
    [AuthController::class, 'register']
)->name('register.store');


// LOGOUT
Route::post(
    '/logout',
    [AuthController::class, 'logout']
)->name('logout');


/*
|--------------------------------------------------------------------------
| WARGA
|--------------------------------------------------------------------------
*/

Route::prefix('warga')
    ->middleware(['auth', 'role:warga'])
    ->group(function () {

        // DASHBOARD
        Route::get(
            '/dashboard',
            [WargaDashboardController::class, 'index']
        )->name('warga.dashboard');


        // AJUKAN PENGADUAN
        Route::get(
            '/pengaduan/create',
            [WargaPengaduanController::class, 'create']
        )->name('warga.pengaduan.create');

        Route::post(
            '/pengaduan',
            [WargaPengaduanController::class, 'store']
        )->name('warga.pengaduan.store');


        // PENGADUAN SAYA
        Route::get(
            '/pengaduan',
            [WargaPengaduanController::class, 'index']
        )->name('warga.pengaduan.index');


        // PENILAIAN PENGADUAN
        Route::get(
            '/pengaduan/{id}/penilaian',
            [WargaPenilaianController::class, 'create']
        )->name('warga.penilaian.create');

        Route::post(
            '/pengaduan/{id}/penilaian',
            [WargaPenilaianController::class, 'store']
        )->name('warga.penilaian.store');


        // DETAIL PENGADUAN
        Route::get(
            '/pengaduan/{id}',
            [WargaPengaduanController::class, 'show']
        )->name('warga.pengaduan.show');


        // NOTIFIKASI
        Route::get(
            '/notifikasi',
            [WargaNotifikasiController::class, 'index']
        )->name('warga.notifikasi.index');

        Route::post(
            '/notifikasi/baca-semua',
            [WargaNotifikasiController::class, 'bacaSemua']
        )->name('warga.notifikasi.baca.semua');

        Route::post(
            '/notifikasi/{id}/baca',
            [WargaNotifikasiController::class, 'baca']
        )->name('warga.notifikasi.baca');


        // PROFIL WARGA
        Route::get(
            '/profil',
            [WargaProfilController::class, 'index']
        )->name('warga.profil.index');

        Route::put(
            '/profil',
            [WargaProfilController::class, 'update']
        )->name('warga.profil.update');

        Route::put(
            '/profil/password',
            [WargaProfilController::class, 'updatePassword']
        )->name('warga.profil.password');

    });


/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/

Route::prefix('petugas')
    ->middleware(['auth', 'role:petugas'])
    ->group(function () {

        // DASHBOARD PETUGAS
        Route::get(
            '/dashboard',
            [PetugasDashboardController::class, 'index']
        )->name('petugas.dashboard');


        // PENGADUAN MASUK
        Route::get(
            '/pengaduan',
            [PengaduanController::class, 'index']
        )->name('petugas.pengaduan.index');


        // DATA PENGADUAN
        Route::get(
            '/pengaduan/data',
            [PengaduanController::class, 'dataPengaduan']
        )->name('petugas.pengaduan.data');

        Route::get(
            '/petugas/laporan/export',
            [LaporanController::class, 'export']
        )->name('petugas.laporan.export');


        // INPUT PENGADUAN ATAS NAMA WARGA
        Route::get(
            '/input-pengaduan',
            [PengaduanController::class, 'create']
        )->name('petugas.pengaduan.create');

        Route::post(
            '/input-pengaduan',
            [PengaduanController::class, 'store']
        )->name('petugas.pengaduan.store');


        // EDIT PENGADUAN
        Route::get(
            '/pengaduan/{id}/edit',
            [PengaduanController::class, 'edit']
        )->name('petugas.pengaduan.edit');

        Route::put(
            '/pengaduan/{id}',
            [PengaduanController::class, 'update']
        )->name('petugas.pengaduan.update');


        // VERIFIKASI PENGADUAN
        Route::get(
            '/pengaduan/{id}/verifikasi',
            [PengaduanController::class, 'formVerifikasi']
        )->name('petugas.pengaduan.form-verifikasi');

        Route::post(
            '/pengaduan/{id}/verifikasi',
            [PengaduanController::class, 'verifikasi']
        )->name('petugas.pengaduan.verifikasi');


        // TOLAK PENGADUAN
        Route::post(
            '/pengaduan/{id}/tolak',
            [PengaduanController::class, 'tolak']
        )->name('petugas.pengaduan.tolak');


        // TERUSKAN PENGADUAN
        Route::get(
            '/pengaduan/{id}/teruskan',
            [PengaduanController::class, 'formTeruskan']
        )->name('petugas.pengaduan.form-teruskan');

        Route::post(
            '/pengaduan/{id}/teruskan',
            [PengaduanController::class, 'teruskan']
        )->name('petugas.pengaduan.teruskan');


        // PERBARUI STATUS DAN TANGGAPAN
        Route::get(
            '/pengaduan/{id}/perbarui',
            [PengaduanController::class, 'formPerbarui']
        )->name('petugas.pengaduan.form-perbarui');

        Route::post(
            '/pengaduan/{id}/perbarui',
            [PengaduanController::class, 'perbarui']
        )->name('petugas.pengaduan.perbarui');


        // DETAIL PENGADUAN
        Route::get(
            '/pengaduan/{id}',
            [PengaduanController::class, 'show']
        )->name('petugas.pengaduan.show');


        // ARSIP PENGADUAN
        Route::get(
            '/arsip-pengaduan',
            [PengaduanController::class, 'arsip']
        )->name('petugas.pengaduan.arsip');


        // LAPORAN
        Route::get(
            '/laporan',
            [LaporanController::class, 'index']
        )->name('petugas.pengaduan.laporan');

        Route::get(
            '/laporan/export',
            [LaporanController::class, 'export']
        )->name('petugas.laporan.export');


        // NOTIFIKASI
        Route::get(
            '/notifikasi',
            [PengaduanController::class, 'notifikasi']
        )->name('petugas.notifikasi.index');


        // TANDAI SEMUA NOTIFIKASI
        Route::post(
            '/notifikasi/baca-semua',
            [PengaduanController::class, 'bacaSemuaNotifikasi']
        )->name('petugas.notifikasi.baca.semua');


        // TANDAI SATU NOTIFIKASI
        Route::post(
            '/notifikasi/{id}/baca',
            [PengaduanController::class, 'bacaNotifikasi']
        )->name('petugas.notifikasi.baca');

    });



/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {
        return redirect()->route('admin.pengguna.index');
    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | DATA MASTER
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/data-master',
        [DataMasterController::class, 'index']
    )->name('data-master.index');


    /*
    |--------------------------------------------------------------------------
    | KATEGORI
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/kategori',
        [KategoriController::class, 'index']
    )->name('kategori.index');

    Route::get(
        '/kategori/create',
        [KategoriController::class, 'create']
    )->name('kategori.create');

    Route::post(
        '/kategori',
        [KategoriController::class, 'store']
    )->name('kategori.store');

    Route::get(
        '/kategori/{id}/edit',
        [KategoriController::class, 'edit']
    )->name('kategori.edit');

    Route::put(
        '/kategori/{id}',
        [KategoriController::class, 'update']
    )->name('kategori.update');

    Route::patch(
        '/kategori/{id}/toggle-status',
        [KategoriController::class, 'toggleStatus']
    )->name('kategori.toggle-status');

    Route::delete(
        '/kategori/{id}',
        [KategoriController::class, 'destroy']
    )->name('kategori.destroy');


    /*
    |--------------------------------------------------------------------------
    | PENGGUNA
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/pengguna',
        [PenggunaController::class, 'index']
    )->name('pengguna.index');

    Route::get(
        '/pengguna/create',
        [PenggunaController::class, 'create']
    )->name('pengguna.create');

    Route::post(
        '/pengguna',
        [PenggunaController::class, 'store']
    )->name('pengguna.store');

    Route::get(
        '/pengguna/{id}/edit',
        [PenggunaController::class, 'edit']
    )->name('pengguna.edit');

    Route::put(
        '/pengguna/{id}',
        [PenggunaController::class, 'update']
    )->name('pengguna.update');

    Route::post(
        '/pengguna/{id}/reset-password',
        [PenggunaController::class, 'resetPassword']
    )->name('pengguna.reset-password');

    Route::post(
        '/pengguna/{id}/toggle-status',
        [PenggunaController::class, 'toggleStatus']
    )->name('pengguna.toggle-status');

    Route::delete(
        '/pengguna/{id}',
        [PenggunaController::class, 'destroy']
    )->name('pengguna.destroy');


    /*
    |--------------------------------------------------------------------------
    | RT / RW
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/rt-rw',
        [RtRwController::class, 'index']
    )->name('rt_rw.index');

    Route::get(
        '/rt-rw/create',
        [RtRwController::class, 'create']
    )->name('rt_rw.create');

    Route::post(
        '/rt-rw',
        [RtRwController::class, 'store']
    )->name('rt_rw.store');

    Route::get(
        '/rt-rw/{id}/edit',
        [RtRwController::class, 'edit']
    )->name('rt_rw.edit');

    Route::put(
        '/rt-rw/{id}',
        [RtRwController::class, 'update']
    )->name('rt_rw.update');

    Route::delete(
        '/rt-rw/{id}',
        [RtRwController::class, 'destroy']
    )->name('rt_rw.destroy');


    /*
    |--------------------------------------------------------------------------
    | SEKSI PENANGGUNG JAWAB
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/seksi',
        [SeksiController::class, 'index']
    )->name('seksi.index');

    Route::get(
        '/seksi/create',
        [SeksiController::class, 'create']
    )->name('seksi.create');

    Route::post(
        '/seksi',
        [SeksiController::class, 'store']
    )->name('seksi.store');

    Route::get(
        '/seksi/{seksi}/edit',
        [SeksiController::class, 'edit']
    )->name('seksi.edit');

    Route::put(
        '/seksi/{seksi}',
        [SeksiController::class, 'update']
    )->name('seksi.update');

    Route::delete(
        '/seksi/{seksi}',
        [SeksiController::class, 'destroy']
    )->name('seksi.destroy');


    /*
    |--------------------------------------------------------------------------
    | PROFIL ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/profil', [ProfilController::class, 'index'])
        ->name('profil.index');

    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])
        ->name('profil.password');

    Route::post('/profil/foto', [ProfilController::class, 'updateFoto'])
        ->name('profil.foto');

    /*
    |--------------------------------------------------------------------------
    | BACKUP & RESTORE
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/backup',
        [BackupController::class, 'index']
    )->name('backup.index');

    Route::post(
        '/backup',
        [BackupController::class, 'backup']
    )->name('backup.create');

    Route::get(
        '/backup/download/{filename}',
        [BackupController::class, 'download']
    )->name('backup.download');

    Route::post(
        '/backup/restore',
        [BackupController::class, 'restore']
    )->name('backup.restore');

    Route::delete(
        '/backup/{filename}',
        [BackupController::class, 'destroy']
    )->name('backup.destroy');
});

/*
|--------------------------------------------------------------------------
| PIMPINAN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard Pimpinan
    Route::get(
        '/pimpinan/dashboard',
        function () {
            return view('pimpinan.dashboard');
        }
    )->name('pimpinan.dashboard');


    // Laporan
    Route::get(
        '/pimpinan/laporan',
        [\App\Http\Controllers\Pimpinan\LaporanController::class, 'index']
    )->name('pimpinan.laporan');

    Route::get(
        '/pimpinan/laporan/export',
        [\App\Http\Controllers\Pimpinan\LaporanController::class, 'export']
    )->name('pimpinan.laporan.export');


    // Notifikasi
    Route::get(
        '/pimpinan/notifikasi',
        function () {
            return view('pimpinan.notifikasi');
        }
    )->name('pimpinan.notifikasi');


    // Profil
    Route::get(
        '/pimpinan/profil',
        [\App\Http\Controllers\Pimpinan\ProfilController::class, 'index']
    )->name('pimpinan.profil');

    Route::put(
        '/pimpinan/profil',
        [\App\Http\Controllers\Pimpinan\ProfilController::class, 'update']
    )->name('pimpinan.profil.update');


    // Ubah kata sandi
    Route::put(
        '/pimpinan/profil/password',
        [\App\Http\Controllers\Pimpinan\ProfilController::class, 'updatePassword']
    )->name('pimpinan.profil.password');


    // Ubah foto
    Route::post(
        '/pimpinan/profil/foto',
        [\App\Http\Controllers\Pimpinan\ProfilController::class, 'updateFoto']
    )->name('pimpinan.profil.foto');

});