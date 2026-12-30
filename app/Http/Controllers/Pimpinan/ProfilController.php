<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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
     * Menyimpan perubahan data profil
     */
    public function update(Request $request)
    {
        /** @var \App\Models\Pengguna $pengguna */
        $pengguna = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | VALIDASI DATA PROFIL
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
        ], [
            'nama_lengkap.required' =>
                'Nama lengkap wajib diisi.',

            'email.required' =>
                'Email wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',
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
                'Data profil berhasil diperbarui.'
            );
    }


    /**
     * Memperbarui kata sandi
     */
    public function updatePassword(Request $request)
    {
        /** @var \App\Models\Pengguna $pengguna */
        $pengguna = Auth::user();


        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'kata_sandi_lama' => [
                'required'
            ],

            'kata_sandi' => [
                'required',
                'string',
                'min:6',
                'confirmed'
            ],
        ], [
            'kata_sandi_lama.required' =>
                'Kata sandi lama wajib diisi.',

            'kata_sandi.required' =>
                'Kata sandi baru wajib diisi.',

            'kata_sandi.min' =>
                'Kata sandi baru minimal 6 karakter.',

            'kata_sandi.confirmed' =>
                'Konfirmasi kata sandi tidak cocok.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | CEK KATA SANDI LAMA
        |--------------------------------------------------------------------------
        */

        if (
            !Hash::check(
                $request->kata_sandi_lama,
                $pengguna->kata_sandi
            )
        ) {
            return back()
                ->withErrors([
                    'kata_sandi_lama' =>
                        'Kata sandi lama tidak sesuai.'
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN KATA SANDI BARU
        |--------------------------------------------------------------------------
        */

        $pengguna->kata_sandi =
            Hash::make(
                $request->kata_sandi
            );

        $pengguna->save();


        /*
        |--------------------------------------------------------------------------
        | KEMBALI
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('pimpinan.profil')
            ->with(
                'success',
                'Kata sandi berhasil diperbarui.'
            );
    }


    /**
     * Memperbarui foto profil
     */
    public function updateFoto(Request $request)
    {
        /** @var \App\Models\Pengguna $pengguna */
        $pengguna = Auth::user();


        /*
        |--------------------------------------------------------------------------
        | VALIDASI FOTO
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'foto' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ],
        ], [
            'foto.required' =>
                'Silakan pilih foto terlebih dahulu.',

            'foto.image' =>
                'File harus berupa gambar.',

            'foto.mimes' =>
                'Foto harus berformat JPG, JPEG, atau PNG.',

            'foto.max' =>
                'Ukuran foto maksimal 2 MB.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | HAPUS FOTO LAMA
        |--------------------------------------------------------------------------
        */

        if (
            !empty($pengguna->foto) &&
            Storage::disk('public')->exists(
                $pengguna->foto
            )
        ) {
            Storage::disk('public')->delete(
                $pengguna->foto
            );
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN FOTO BARU
        |--------------------------------------------------------------------------
        */

        $path = $request
            ->file('foto')
            ->store(
                'foto-profil',
                'public'
            );


        /*
        |--------------------------------------------------------------------------
        | SIMPAN PATH KE DATABASE
        |--------------------------------------------------------------------------
        */

        $pengguna->foto = $path;

        $pengguna->save();


        /*
        |--------------------------------------------------------------------------
        | KEMBALI
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('pimpinan.profil')
            ->with(
                'success',
                'Foto profil berhasil diperbarui.'
            );
    }
}