<?php

use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AuthController;


/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\DataMasterController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\RtRwController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\SeksiController;


/*
|--------------------------------------------------------------------------
| PETUGAS CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\PengaduanController;


/*
|--------------------------------------------------------------------------
| WARGA CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;


/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get(
    '/login',
    [AuthController::class, 'showLogin']
)->name('login');

Route::post(
    '/login',
    [AuthController::class, 'login']
)->name('login.process');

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

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD WARGA
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [WargaDashboardController::class, 'index']
        )->name('warga.dashboard');

    });


/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/

Route::prefix('petugas')
    ->middleware(['auth', 'role:petugas'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD PETUGAS
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [PetugasDashboardController::class, 'index']
        )->name('petugas.dashboard');


        /*
        |--------------------------------------------------------------------------
        | PENGADUAN MASUK
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pengaduan',
            [PengaduanController::class, 'index']
        )->name('petugas.pengaduan.index');


        /*
        |--------------------------------------------------------------------------
        | DATA PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pengaduan/data',
            [PengaduanController::class, 'dataPengaduan']
        )->name('petugas.pengaduan.data');


        /*
        |--------------------------------------------------------------------------
        | INPUT PENGADUAN ATAS NAMA WARGA
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/input-pengaduan',
            [PengaduanController::class, 'create']
        )->name('petugas.pengaduan.create');

        Route::post(
            '/input-pengaduan',
            [PengaduanController::class, 'store']
        )->name('petugas.pengaduan.store');


        /*
        |--------------------------------------------------------------------------
        | EDIT PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pengaduan/{id}/edit',
            [PengaduanController::class, 'edit']
        )->name('petugas.pengaduan.edit');

        Route::put(
            '/pengaduan/{id}',
            [PengaduanController::class, 'update']
        )->name('petugas.pengaduan.update');


        /*
        |--------------------------------------------------------------------------
        | DETAIL PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pengaduan/{id}',
            [PengaduanController::class, 'show']
        )->name('petugas.pengaduan.show');


        /*
        |--------------------------------------------------------------------------
        | VERIFIKASI PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pengaduan/{id}/verifikasi',
            [PengaduanController::class, 'formVerifikasi']
        )->name('petugas.pengaduan.form-verifikasi');

        Route::post(
            '/pengaduan/{id}/verifikasi',
            [PengaduanController::class, 'verifikasi']
        )->name('petugas.pengaduan.verifikasi');


        /*
        |--------------------------------------------------------------------------
        | TOLAK PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/pengaduan/{id}/tolak',
            [PengaduanController::class, 'tolak']
        )->name('petugas.pengaduan.tolak');


        /*
        |--------------------------------------------------------------------------
        | TERUSKAN PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pengaduan/{id}/teruskan',
            [PengaduanController::class, 'formTeruskan']
        )->name('petugas.pengaduan.form-teruskan');

        Route::post(
            '/pengaduan/{id}/teruskan',
            [PengaduanController::class, 'teruskan']
        )->name('petugas.pengaduan.teruskan');


        /*
        |--------------------------------------------------------------------------
        | PERBARUI STATUS & TANGGAPAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/pengaduan/{id}/perbarui',
            [PengaduanController::class, 'formPerbarui']
        )->name('petugas.pengaduan.form-perbarui');

        Route::post(
            '/pengaduan/{id}/perbarui',
            [PengaduanController::class, 'perbarui']
        )->name('petugas.pengaduan.perbarui');


        /*
        |--------------------------------------------------------------------------
        | ARSIP PENGADUAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/arsip-pengaduan',
            [PengaduanController::class, 'arsip']
        )->name('petugas.pengaduan.arsip');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/laporan',
            [PengaduanController::class, 'laporan']
        )->name('petugas.pengaduan.laporan');


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/notifikasi',
            [PengaduanController::class, 'notifikasi']
        )->name('petugas.notifikasi.index');


        /*
        |--------------------------------------------------------------------------
        | TANDAI SEMUA NOTIFIKASI SUDAH DIBACA
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/notifikasi/baca-semua',
            [PengaduanController::class, 'bacaSemuaNotifikasi']
        )->name('petugas.notifikasi.baca.semua');


        /*
        |--------------------------------------------------------------------------
        | TANDAI SATU NOTIFIKASI SUDAH DIBACA
        |--------------------------------------------------------------------------
        */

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
        | DASHBOARD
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

        Route::get('/data-master', [DataMasterController::class, 'index'])
            ->name('data-master.index');


        /*
        |--------------------------------------------------------------------------
        | PENGGUNA
        |--------------------------------------------------------------------------
        */

        Route::get('/pengguna', [\App\Http\Controllers\Admin\PenggunaController::class, 'index'])
            ->name('pengguna.index');

        Route::get('/pengguna/create', [\App\Http\Controllers\Admin\PenggunaController::class, 'create'])
            ->name('pengguna.create');

        Route::post('/pengguna', [\App\Http\Controllers\Admin\PenggunaController::class, 'store'])
            ->name('pengguna.store');

        Route::get('/pengguna/{id}/edit', [\App\Http\Controllers\Admin\PenggunaController::class, 'edit'])
            ->name('pengguna.edit');

        Route::put('/pengguna/{id}', [\App\Http\Controllers\Admin\PenggunaController::class, 'update'])
            ->name('pengguna.update');

        Route::post('/pengguna/{id}/reset-password', [\App\Http\Controllers\Admin\PenggunaController::class, 'resetPassword'])
            ->name('pengguna.reset-password');

        Route::post('/pengguna/{id}/toggle-status', [\App\Http\Controllers\Admin\PenggunaController::class, 'toggleStatus'])
            ->name('pengguna.toggle-status');

        Route::delete('/pengguna/{id}', [\App\Http\Controllers\Admin\PenggunaController::class, 'destroy'])
            ->name('pengguna.destroy');


        /*
        |--------------------------------------------------------------------------
        | KATEGORI
        |--------------------------------------------------------------------------
        */

        Route::resource('kategori', KategoriController::class)
            ->names([
                'index'   => 'kategori.index',
                'create'  => 'kategori.create',
                'store'   => 'kategori.store',
                'show'    => 'kategori.show',
                'edit'    => 'kategori.edit',
                'update'  => 'kategori.update',
                'destroy' => 'kategori.destroy',
            ]);


        /*
        |--------------------------------------------------------------------------
        | RT / RW
        |--------------------------------------------------------------------------
        */

        Route::get('/rt-rw', function () {
            return view('admin.data-master.rt-rw');
        })->name('rt_rw.index');


        /*
        |--------------------------------------------------------------------------
        | SEKSI
        |--------------------------------------------------------------------------
        */

        Route::get('/seksi', function () {
            return view('admin.data-master.seksi');
        })->name('seksi.index');

        /*
        |--------------------------------------------------------------------------
        | PROFIL ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/profil', function () {
            return view('admin.profil.index');
        })->name('profil.index');


        /*
        |--------------------------------------------------------------------------
        | BACKUP & RESTORE
        |--------------------------------------------------------------------------
        */

        Route::get('/backup', [\App\Http\Controllers\Admin\BackupController::class, 'index'])
            ->name('backup.index');

        Route::post('/backup/create', [\App\Http\Controllers\Admin\BackupController::class, 'create'])
            ->name('backup.create');

        Route::post('/backup/restore', [\App\Http\Controllers\Admin\BackupController::class, 'restore'])
            ->name('backup.restore');

        Route::get('/backup/download/{id}', [\App\Http\Controllers\Admin\BackupController::class, 'download'])
            ->name('backup.download');



    });

// ===============================
// PIMPINAN
// ===============================

Route::middleware(['auth'])->group(function () {

    Route::get('/pimpinan/dashboard', function () {
        return view('pimpinan.dashboard');
    })->name('pimpinan.dashboard');

    Route::get('/pimpinan/laporan', function () {
        return view('pimpinan.laporan');
    })->name('pimpinan.laporan');

    Route::get('/pimpinan/notifikasi', function () {
        return view('pimpinan.notifikasi');
    })->middleware('auth')->name('pimpinan.notifikasi');

});