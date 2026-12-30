<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;

class DataMasterController extends Controller
{
    /**
     * Menampilkan halaman Data Master.
     */
    public function index()
    {
        // Ambil semua data kategori dari database
        $kategoris = Kategori::orderBy('id_kategori', 'desc')->get();

        return view('admin.datamaster.index', [
            'kategoris' => $kategoris,
        ]);
    }
}
