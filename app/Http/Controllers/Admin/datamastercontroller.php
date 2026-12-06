<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;

class DataMasterController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::latest()->get();

        return view('admin.datamaster.index', compact('kategoris'));
    }
}