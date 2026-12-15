<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;
use App\Models\RtRw;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN LOGIN
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        return view('auth.login');
    }


    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required',
            'role' => 'required|in:warga,petugas,lurah,admin',
        ]);


        /*
        |--------------------------------------------------------------------------
        | CARI AKUN
        |--------------------------------------------------------------------------
        |
        | Login dapat menggunakan:
        | - Email
        | - NIK
        |
        */

        $pengguna = Pengguna::where(function ($query) use ($credentials) {

            $query->where('email', $credentials['email'])
                  ->orWhere('nik', $credentials['email']);

        })
        ->where('role', $credentials['role'])
        ->where('status_akun', 'aktif')
        ->first();


        /*
        |--------------------------------------------------------------------------
        | CEK AKUN DAN PASSWORD
        |--------------------------------------------------------------------------
        */

        if (
            !$pengguna ||
            !Hash::check(
                $credentials['password'],
                $pengguna->kata_sandi
            )
        ) {

            return back()
                ->withErrors([
                    'email' => 'Akun, password, atau role yang dipilih tidak sesuai.',
                ])
                ->withInput();

        }


        /*
        |--------------------------------------------------------------------------
        | LOGIN
        |--------------------------------------------------------------------------
        */

        Auth::login(
            $pengguna,
            $request->boolean('remember')
        );

        $request->session()->regenerate();


        /*
        |--------------------------------------------------------------------------
        | REDIRECT SESUAI ROLE
        |--------------------------------------------------------------------------
        */

        // ADMIN
        if ($pengguna->role === 'admin') {

            return redirect()->route('admin.dashboard');

        }


        // PETUGAS
        if ($pengguna->role === 'petugas') {

            return redirect()->route('petugas.dashboard');

        }


        // WARGA
        if ($pengguna->role === 'warga') {

            return redirect()->route('warga.dashboard');

        }


        // PIMPINAN / LURAH
        if ($pengguna->role === 'lurah') {

            return redirect()->route('pimpinan.dashboard');

        }


        /*
        |--------------------------------------------------------------------------
        | JIKA ROLE TIDAK DIKENALI
        |--------------------------------------------------------------------------
        */

        Auth::logout();

        return back()
            ->withErrors([
                'email' => 'Role pengguna tidak dikenali.',
            ])
            ->withInput();
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN LUPA KATA SANDI
    |--------------------------------------------------------------------------
    */

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }


    /*
    |--------------------------------------------------------------------------
    | PROSES LUPA KATA SANDI
    |--------------------------------------------------------------------------
    |
    | Untuk sementara sistem menggunakan:
    | - Email / NIK
    | - Role
    | - Password baru
    |
    | Belum menggunakan email / OTP.
    |
    */

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'role' => 'required|in:warga,petugas,lurah,admin',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required' => 'Email atau NIK wajib diisi.',
            'role.required' => 'Role wajib dipilih.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | CARI AKUN
        |--------------------------------------------------------------------------
        */

        $pengguna = Pengguna::where(function ($query) use ($request) {

            $query->where('email', $request->email)
                  ->orWhere('nik', $request->email);

        })
        ->where('role', $request->role)
        ->where('status_akun', 'aktif')
        ->first();


        /*
        |--------------------------------------------------------------------------
        | JIKA AKUN TIDAK DITEMUKAN
        |--------------------------------------------------------------------------
        */

        if (!$pengguna) {

            return back()
                ->withErrors([
                    'email' => 'Akun tidak ditemukan. Periksa kembali Email/NIK dan Role Anda.',
                ])
                ->withInput();

        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN PASSWORD BARU
        |--------------------------------------------------------------------------
        */

        $pengguna->update([
            'kata_sandi' => Hash::make($request->password),
        ]);


        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE LOGIN
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Kata sandi berhasil diubah. Silakan login menggunakan kata sandi baru.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN PENDAFTARAN WARGA
    |--------------------------------------------------------------------------
    */

    public function showRegister()
    {
        $rtRw = RtRw::orderBy('no_rw')
            ->orderBy('no_rt')
            ->get();

        return view(
            'auth.register',
            compact('rtRw')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PROSES PENDAFTARAN WARGA
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'nama_lengkap' => 'required|string|max:100',

            'nik' => [
                'required',
                'digits:16',
                'unique:pengguna,nik',
            ],

            'email' => [
                'required',
                'email',
                'max:100',
                'unique:pengguna,email',
            ],

            'no_hp' => 'required|string|max:20',

            'alamat' => 'required|string',

            'id_rt_rw' => [
                'required',
                'exists:rt_rw,id_rt_rw',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

        ], [

            'nama_lengkap.required' =>
                'Nama lengkap wajib diisi.',

            'nik.required' =>
                'NIK wajib diisi.',

            'nik.digits' =>
                'NIK harus terdiri dari 16 digit.',

            'nik.unique' =>
                'NIK sudah terdaftar.',

            'email.required' =>
                'Email wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',

            'email.unique' =>
                'Email sudah terdaftar.',

            'no_hp.required' =>
                'Nomor HP wajib diisi.',

            'alamat.required' =>
                'Alamat wajib diisi.',

            'id_rt_rw.required' =>
                'RT/RW wajib dipilih.',

            'id_rt_rw.exists' =>
                'RT/RW yang dipilih tidak tersedia.',

            'password.required' =>
                'Password wajib diisi.',

            'password.min' =>
                'Password minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak cocok.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | BUAT AKUN WARGA
        |--------------------------------------------------------------------------
        */

        Pengguna::create([

            'nama_lengkap' => $request->nama_lengkap,

            'nik' => $request->nik,

            'email' => $request->email,

            'no_hp' => $request->no_hp,

            'alamat' => $request->alamat,

            'id_rt_rw' => $request->id_rt_rw,

            'kata_sandi' => Hash::make(
                $request->password
            ),

            'role' => 'warga',

            'status_akun' => 'aktif',

        ]);


        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE LOGIN
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Pendaftaran berhasil. Silakan login menggunakan akun yang baru dibuat.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}