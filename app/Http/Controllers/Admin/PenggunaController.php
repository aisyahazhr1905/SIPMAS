<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;

class PenggunaController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Pengguna::query();


        // SEARCH

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'nama_lengkap',
                    'like',
                    '%' . $search . '%'
                )

                ->orWhere(
                    'email',
                    'like',
                    '%' . $search . '%'
                );

            });
        }


        // FILTER ROLE

        if ($request->filled('role')) {

            $query->where(
                'role',
                $request->role
            );
        }


        // PAGINATION

        $pengguna = $query
            ->orderByDesc('id_pengguna')
            ->paginate(5)
            ->withQueryString();


        return view(
            'admin.pengguna.index',
            compact('pengguna')
        );
    }



    /*
    |--------------------------------------------------------------------------
    | CREATE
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
    */

    public function store(Request $request)
    {

        $request->validate([

            'nama_lengkap' =>
                'required|string|max:255',

            'nik' =>
                'required|string|max:30',

            'email' =>
                'required|email|unique:pengguna,email',

            'no_hp' =>
                'required|string|max:20',

            'alamat' =>
                'required|string',

            'role' =>
                'required|in:admin,petugas,lurah,warga',

            'password' =>
                'required|min:6|confirmed',

        ]);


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

            'kata_sandi' =>
                Hash::make($request->password),

            'role' =>
                $request->role,

            'status_akun' =>
                'aktif',

        ]);


        return redirect()

            ->route(
                'admin.pengguna.index'
            )

            ->with(
                'success',
                'Pengguna berhasil ditambahkan.'
            );
    }



    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {

        $pengguna =
            Pengguna::findOrFail($id);


        return view(
            'admin.pengguna.edit',
            compact('pengguna')
        );
    }



    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {

        $pengguna =
            Pengguna::findOrFail($id);


        $request->validate([

            'nama_lengkap' =>
                'required|string|max:255',

            'nik' =>
                'required|string|max:30',

            'email' =>
                'required|email|unique:pengguna,email,' .
                $id .
                ',id_pengguna',

            'no_hp' =>
                'required|string|max:20',

            'alamat' =>
                'required|string',

            'role' =>
                'required|in:admin,petugas,lurah,warga',

            'status_akun' =>
                'required|in:aktif,nonaktif',

        ]);


        $pengguna->update([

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

            'role' =>
                $request->role,

            'status_akun' =>
                $request->status_akun,

        ]);


        return redirect()

            ->route(
                'admin.pengguna.index'
            )

            ->with(
                'success',
                'Data pengguna berhasil diperbarui.'
            );
    }



    /*
    |--------------------------------------------------------------------------
    | RESET PASSWORD
    |--------------------------------------------------------------------------
    */

    public function resetPassword($id)
    {

        $pengguna =
            Pengguna::findOrFail($id);


        $passwordBaru =
            '12345678';


        $pengguna->update([

            'kata_sandi' =>
                Hash::make($passwordBaru),

        ]);


        return redirect()

            ->route(
                'admin.pengguna.index'
            )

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
    */

    public function toggleStatus($id)
    {

        $pengguna =
            Pengguna::findOrFail($id);


        if (
            $pengguna->status_akun === 'aktif'
        ) {

            $pengguna->status_akun =
                'nonaktif';

        } else {

            $pengguna->status_akun =
                'aktif';
        }


        $pengguna->save();


        $status =
            $pengguna->status_akun === 'aktif'
            ? 'diaktifkan'
            : 'dinonaktifkan';


        return redirect()

            ->route(
                'admin.pengguna.index'
            )

            ->with(
                'success',
                'Akun ' .
                $pengguna->nama_lengkap .
                ' berhasil ' .
                $status .
                '.'
            );
    }

}