<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    /**
     * Menampilkan profil pimpinan
     */
    public function index()
    {
        /** @var \App\Models\Pengguna $pengguna */
        $pengguna = Auth::user();

        return view(
            'pimpinan.profil',
            compact('pengguna')
        );
    }


    /**
     * Menyimpan perubahan profil
     */
    public function update(Request $request)
    {
        /** @var \App\Models\Pengguna $pengguna */
        $pengguna = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'nama_lengkap' => [
                'required',
                'string',
                'max:100'
            ],

            'email' => [
                'required',
                'email',
                'max:100'
            ],

            'nik' => [
                'nullable',
                'string',
                'max:30'
            ],

            'no_hp' => [
                'nullable',
                'string',
                'max:20'
            ],

            'alamat' => [
                'nullable',
                'string',
                'max:500'
            ],

            'kata_sandi' => [
                'nullable',
                'string',
                'min:6',
                'confirmed'
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | UPDATE DATA PROFIL
        |--------------------------------------------------------------------------
        */

        $pengguna->nama_lengkap =
            $request->nama_lengkap;

        $pengguna->email =
            $request->email;

        $pengguna->nik =
            $request->nik;

        $pengguna->no_hp =
            $request->no_hp;

        $pengguna->alamat =
            $request->alamat;


        /*
        |--------------------------------------------------------------------------
        | UPDATE PASSWORD JIKA DIISI
        |--------------------------------------------------------------------------
        */

        if ($request->filled('kata_sandi')) {

            $pengguna->kata_sandi =
                Hash::make(
                    $request->kata_sandi
                );
        }


        $pengguna->save();


        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE PROFIL
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('pimpinan.profil')
            ->with(
                'success',
                'Profil berhasil diperbarui.'
            );
    }
}
