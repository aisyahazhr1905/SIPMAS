<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    /**
     * Menampilkan halaman profil warga.
     */
    public function index(Request $request)
    {
        $warga = $request->user();

        return view(
            'warga.profil.index',
            compact('warga')
        );
    }


    /**
     * Memperbarui informasi pribadi warga.
     */
    public function update(Request $request)
    {
        $warga = $request->user();

        $validated = $request->validate(
            [
                'nama_lengkap' => 'required|string|max:100',

                'email' => [
                    'required',
                    'email',
                    'max:100',
                    Rule::unique('pengguna', 'email')
                        ->ignore(
                            $warga->id_pengguna,
                            'id_pengguna'
                        ),
                ],

                'no_hp' => 'nullable|string|max:20',

                'alamat' => 'nullable|string|max:500',
            ],
            [
                'nama_lengkap.required' =>
                    'Nama lengkap wajib diisi.',

                'nama_lengkap.max' =>
                    'Nama lengkap maksimal 100 karakter.',

                'email.required' =>
                    'Email wajib diisi.',

                'email.email' =>
                    'Format email tidak valid.',

                'email.max' =>
                    'Email maksimal 100 karakter.',

                'email.unique' =>
                    'Email sudah digunakan.',

                'no_hp.max' =>
                    'Nomor HP maksimal 20 karakter.',

                'alamat.max' =>
                    'Alamat maksimal 500 karakter.',
            ]
        );

        $warga->update($validated);

        return redirect()
            ->route('warga.profil.index')
            ->with(
                'success',
                'Profil berhasil diperbarui.'
            );
    }


    /**
     * Memperbarui password warga.
     */
    public function updatePassword(Request $request)
    {
        $warga = $request->user();

        $request->validate(
            [
                'password_lama' =>
                    'required|string',

                'password_baru' =>
                    'required|string|min:8|confirmed',
            ],
            [
                'password_lama.required' =>
                    'Password lama wajib diisi.',

                'password_baru.required' =>
                    'Password baru wajib diisi.',

                'password_baru.min' =>
                    'Password baru minimal 8 karakter.',

                'password_baru.confirmed' =>
                    'Konfirmasi password tidak cocok.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | CEK PASSWORD LAMA
        |--------------------------------------------------------------------------
        |
        | Database SIPMAS menggunakan kolom kata_sandi.
        |
        */

        if (
            !Hash::check(
                $request->password_lama,
                $warga->kata_sandi
            )
        ) {
            return back()
                ->withErrors([
                    'password_lama' =>
                        'Password lama tidak sesuai.',
                ])
                ->withInput();
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN PASSWORD BARU
        |--------------------------------------------------------------------------
        */

        $warga->update([
            'kata_sandi' =>
                Hash::make(
                    $request->password_baru
                ),
        ]);


        return redirect()
            ->route('warga.profil.index')
            ->with(
                'success',
                'Password berhasil diperbarui.'
            );
    }
}