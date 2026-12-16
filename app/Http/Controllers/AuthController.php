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
    | LOGIN
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        return view('auth.login');
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required',
            'role' => 'required|in:warga,petugas,lurah,admin',
        ]);


        $pengguna = Pengguna::where(function ($query) use ($credentials) {

            $query->where('email', $credentials['email'])
                ->orWhere('nik', $credentials['email']);

        })
        ->where('role', $credentials['role'])
        ->where('status_akun', 'aktif')
        ->first();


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


        Auth::login(
            $pengguna,
            $request->boolean('remember')
        );

        $request->session()->regenerate();


        if ($pengguna->role === 'admin') {

            return redirect()->route('admin.dashboard');

        }


        if ($pengguna->role === 'petugas') {

            return redirect()->route('petugas.dashboard');

        }

        
        if ($pengguna->role === 'warga') {

            return redirect()->route('warga.dashboard');

        }


        if ($pengguna->role === 'lurah') {

            return redirect()->route('pimpinan.dashboard');

        }


        Auth::logout();

        return back()
            ->withErrors([
                'email' => 'Role pengguna tidak dikenali.',
            ])
            ->withInput();
    }


    /*
    |--------------------------------------------------------------------------
    | LUPA KATA SANDI
    |--------------------------------------------------------------------------
    */

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }


    public function resetPassword(Request $request)
    {
        $request->validate([

            'email' => 'required|string',

            'role' => [
                'required',
                'in:warga,petugas,lurah,admin',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

        ], [

            'email.required' =>
                'Email atau NIK wajib diisi.',

            'role.required' =>
                'Role wajib dipilih.',

            'role.in' =>
                'Role yang dipilih tidak valid.',

            'password.required' =>
                'Password baru wajib diisi.',

            'password.min' =>
                'Password minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak cocok.',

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
        | AKUN TIDAK DITEMUKAN
        |--------------------------------------------------------------------------
        */

        if (!$pengguna) {

            return back()
                ->withErrors([
                    'email' =>
                        'Akun tidak ditemukan. Periksa kembali Email/NIK dan Role Anda.',
                ])
                ->withInput();
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE PASSWORD
        |--------------------------------------------------------------------------
        */

        $pengguna->update([

            'kata_sandi' => Hash::make(
                $request->password
            ),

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
    | REGISTER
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


    public function register(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'nama_lengkap' => [
                'required',
                'string',
                'max:100',
            ],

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

            'no_hp' => [
                'required',
                'string',
                'max:20',
            ],

            'alamat' => [
                'required',
                'string',
            ],

            'id_rt_rw' => [
                'nullable',
                'exists:rt_rw,id_rt_rw',
            ],

            'role' => [
                'required',
                'in:warga,petugas,lurah,admin',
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

            'id_rt_rw.exists' =>
                'RT/RW yang dipilih tidak tersedia.',

            'role.required' =>
                'Role wajib dipilih.',

            'role.in' =>
                'Role yang dipilih tidak valid.',

            'password.required' =>
                'Password wajib diisi.',

            'password.min' =>
                'Password minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password tidak cocok.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | KHUSUS MASYARAKAT
        |--------------------------------------------------------------------------
        |
        | Jika role warga, RT/RW wajib ada.
        |
        */

        if ($request->role === 'warga' && !$request->id_rt_rw) {

            return back()
                ->withErrors([
                    'id_rt_rw' =>
                        'RT/RW wajib dipilih untuk akun Masyarakat.',
                ])
                ->withInput();
        }


        /*
        |--------------------------------------------------------------------------
        | ADMIN / PETUGAS / PIMPINAN
        |--------------------------------------------------------------------------
        |
        | Untuk role selain warga, RT/RW tidak diperlukan.
        |
        */

        $idRtRw = null;

        if ($request->role === 'warga') {

            $idRtRw = $request->id_rt_rw;

        }


        /*
        |--------------------------------------------------------------------------
        | BUAT AKUN
        |--------------------------------------------------------------------------
        */

        Pengguna::create([

            'nama_lengkap' =>
                $request->nama_lengkap,

            'nik' =>
                $request->nik,

            'email' =>
                $request->email,

            'no_hp' =>
                $request->no_hp,

            'alamat' =>
                $request->alamat,

            'id_rt_rw' =>
                $idRtRw,

            'kata_sandi' =>
                Hash::make(
                    $request->password
                ),

            'role' =>
                $request->role,

            'status_akun' =>
                'aktif',

        ]);


        /*
        |--------------------------------------------------------------------------
        | SELESAI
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