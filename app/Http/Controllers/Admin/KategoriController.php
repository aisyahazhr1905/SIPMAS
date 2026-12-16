<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar kategori.
     */
    public function index()
    {
        $kategoris = Kategori::with('seksi')
            ->orderBy('id_kategori', 'asc')
            ->get();

        return view('admin.datamaster.index', compact('kategoris'));
    }

    /**
     * Form tambah kategori.
     */
    public function create()
    {
        $seksis = \App\Models\Seksi::orderBy(
            'nama_seksi',
            'asc'
        )->get();

        return view(
            'admin.kategori.create',
            compact('seksis')
        );
    }

    /**
     * Simpan kategori.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'id_seksi' => 'nullable',
            'deskripsi' => 'nullable|string',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'id_seksi' => $request->id_seksi,
            'deskripsi' => $request->deskripsi,
            'status' => 'aktif',
        ]);

        return redirect()
            ->route('admin.data-master.index')
            ->with(
                'success',
                'Kategori berhasil ditambahkan.'
            );
    }

    /**
     * Form edit kategori.
     */
    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);

        $seksis = \App\Models\Seksi::orderBy(
            'nama_seksi',
            'asc'
        )->get();

        return view(
            'admin.kategori.edit',
            compact('kategori', 'seksis')
        );
    }

    /**
     * Update kategori.
     */
    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'id_seksi' => 'nullable',
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'id_seksi' => $request->id_seksi,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()
            ->route('admin.data-master.index')
            ->with(
                'success',
                'Kategori berhasil diperbarui.'
            );
    }

    /**
     * Aktif / nonaktif kategori.
     */
    public function toggleStatus($id)
    {
        $kategori = Kategori::findOrFail($id);

        if ($kategori->status === 'aktif') {
            $kategori->status = 'nonaktif';
        } else {
            $kategori->status = 'aktif';
        }

        $kategori->save();

        return redirect()
            ->route('admin.data-master.index')
            ->with(
                'success',
                'Status kategori berhasil diperbarui.'
            );
    }

    /**
     * Hapus kategori.
     */
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        $kategori->delete();

        return redirect()
            ->route('admin.data-master.index')
            ->with(
                'success',
                'Kategori berhasil dihapus.'
            );
    }
}