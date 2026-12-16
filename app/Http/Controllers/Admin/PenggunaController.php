<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Pengguna;

class PenggunaController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    | Menampilkan daftar pengguna.
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Pengguna::query();

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'nama_lengkap',
                    'like',
                    '%' . $search . '%'
                );

                $q->orWhere(
                    'email',
                    'like',
                    '%' . $search . '%'
                );

                $q->orWhere(
                    'nik',
                    'like',
                    '%' . $search . '%'
                );

                $q->orWhere(
                    'no_hp',
                    'like',
                    '%' . $search . '%'
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER ROLE
        |--------------------------------------------------------------------------
        */

        if ($request->filled('role')) {

            $query->where(
                'role',
                $request->role
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status_akun')) {

            $query->where(
                'status_akun',
                $request->status_akun
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $pengguna = $query
            ->orderByDesc('id_pengguna')
            ->paginate(5)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.pengguna.index',
            compact('pengguna')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    | Menampilkan form tambah pengguna.
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view(
            'admin.pengguna.create'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    | Menyimpan pengguna baru.
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate(
            [
                'nama_lengkap' => [
                    'required',
                    'string',
                    'max:255'
                ],

                'nik' => [
                    'required',
                    'string',
                    'max:30',
                    'unique:pengguna,nik'
                ],

                'email' => [
                    'required',
                    'email',
                    'max:255',
                    'unique:pengguna,email'
                ],

                'no_hp' => [
                    'required',
                    'string',
                    'max:20'
                ],

                'alamat' => [
                    'required',
                    'string'
                ],

                'role' => [
                    'required',
                    Rule::in([
                        'admin',
                        'petugas',
                        'lurah',
                        'warga'
                    ])
                ],

                'password' => [
                    'required',
                    'string',
                    'min:6',
                    'confirmed'
                ],
            ],
            [
                'nama_lengkap.required' =>
                    'Nama lengkap wajib diisi.',

                'nama_lengkap.max' =>
                    'Nama lengkap maksimal 255 karakter.',

                'nik.required' =>
                    'NIK wajib diisi.',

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

                'role.required' =>
                    'Role wajib dipilih.',

                'role.in' =>
                    'Role yang dipilih tidak valid.',

                'password.required' =>
                    'Password wajib diisi.',

                'password.min' =>
                    'Password minimal 6 karakter.',

                'password.confirmed' =>
                    'Konfirmasi password tidak cocok.',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | SIMPAN DATA
        |--------------------------------------------------------------------------
        */

        Pengguna::create([
            'nama_lengkap' =>
                $validated['nama_lengkap'],

            'nik' =>
                $validated['nik'],

            'email' =>
                $validated['email'],

            'no_hp' =>
                $validated['no_hp'],

            'alamat' =>
                $validated['alamat'],

            'kata_sandi' =>
                Hash::make(
                    $validated['password']
                ),

            'role' =>
                $validated['role'],

            'status_akun' =>
                'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('admin.pengguna.index')
            ->with(
                'success',
                'Pengguna berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    | Menampilkan form edit pengguna.
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $pengguna = Pengguna::findOrFail($id);

        return view(
            'admin.pengguna.edit',
            compact('pengguna')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    | Memperbarui data pengguna.
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {
        $pengguna = Pengguna::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate(
            [
                'nama_lengkap' => [
                    'required',
                    'string',
                    'max:255'
                ],

                'nik' => [
                    'required',
                    'string',
                    'max:30',

                    Rule::unique(
                        'pengguna',
                        'nik'
                    )->ignore(
                        $pengguna->id_pengguna,
                        'id_pengguna'
                    ),
                ],

                'email' => [
                    'required',
                    'email',
                    'max:255',

                    Rule::unique(
                        'pengguna',
                        'email'
                    )->ignore(
                        $pengguna->id_pengguna,
                        'id_pengguna'
                    ),
                ],

                'no_hp' => [
                    'required',
                    'string',
                    'max:20'
                ],

                'alamat' => [
                    'required',
                    'string'
                ],

                'role' => [
                    'required',
                    Rule::in([
                        'admin',
                        'petugas',
                        'lurah',
                        'warga'
                    ])
                ],

                'status_akun' => [
                    'required',
                    Rule::in([
                        'aktif',
                        'nonaktif'
                    ])
                ],
            ],
            [
                'nama_lengkap.required' =>
                    'Nama lengkap wajib diisi.',

                'nik.required' =>
                    'NIK wajib diisi.',

                'nik.unique' =>
                    'NIK sudah digunakan pengguna lain.',

                'email.required' =>
                    'Email wajib diisi.',

                'email.email' =>
                    'Format email tidak valid.',

                'email.unique' =>
                    'Email sudah digunakan pengguna lain.',

                'no_hp.required' =>
                    'Nomor HP wajib diisi.',

                'alamat.required' =>
                    'Alamat wajib diisi.',

                'role.required' =>
                    'Role wajib dipilih.',

                'role.in' =>
                    'Role tidak valid.',

                'status_akun.required' =>
                    'Status akun wajib dipilih.',

                'status_akun.in' =>
                    'Status akun tidak valid.',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | UPDATE DATA
        |--------------------------------------------------------------------------
        */

        $pengguna->update([
            'nama_lengkap' =>
                $validated['nama_lengkap'],

            'nik' =>
                $validated['nik'],

            'email' =>
                $validated['email'],

            'no_hp' =>
                $validated['no_hp'],

            'alamat' =>
                $validated['alamat'],

            'role' =>
                $validated['role'],

            'status_akun' =>
                $validated['status_akun'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('admin.pengguna.index')
            ->with(
                'success',
                'Data pengguna berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | RESET PASSWORD
    |--------------------------------------------------------------------------
    | Password default menjadi 12345678.
    |--------------------------------------------------------------------------
    */

    public function resetPassword($id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $passwordBaru = '12345678';

        $pengguna->update([
            'kata_sandi' =>
                Hash::make($passwordBaru)
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with(
                'success',
                'Password ' .
                $pengguna->nama_lengkap .
                ' berhasil direset menjadi: ' .
                $passwordBaru
            );
    }


    /*
    |--------------------------------------------------------------------------
    | TOGGLE STATUS
    |--------------------------------------------------------------------------
    | Mengaktifkan / menonaktifkan akun pengguna.
    |--------------------------------------------------------------------------
    */

    public function toggleStatus($id)
    {
        $pengguna = Pengguna::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | GANTI STATUS
        |--------------------------------------------------------------------------
        */

        if ($pengguna->status_akun === 'aktif') {

            $pengguna->status_akun = 'nonaktif';

        } else {

            $pengguna->status_akun = 'aktif';
        }

        $pengguna->save();

        /*
        |--------------------------------------------------------------------------
        | PESAN
        |--------------------------------------------------------------------------
        */

        $status = $pengguna->status_akun === 'aktif'
            ? 'diaktifkan'
            : 'dinonaktifkan';

        return redirect()
            ->route('admin.pengguna.index')
            ->with(
                'success',
                'Akun ' .
                $pengguna->nama_lengkap .
                ' berhasil ' .
                $status .
                '.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    | Menghapus pengguna.
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $nama = $pengguna->nama_lengkap;

        /*
        |--------------------------------------------------------------------------
        | HAPUS DATA
        |--------------------------------------------------------------------------
        */

        $pengguna->delete();

        /*
        |--------------------------------------------------------------------------
        | REDIRECT
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('admin.pengguna.index')
            ->with(
                'success',
                'Pengguna ' .
                $nama .
                ' berhasil dihapus.'
            );
    }
}