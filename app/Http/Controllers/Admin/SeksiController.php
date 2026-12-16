<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seksi;
use Illuminate\Http\Request;

class SeksiController extends Controller
{
    /**
     * Menampilkan daftar data seksi.
     */
    public function index()
    {
        $seksi = Seksi::orderBy('id_seksi', 'asc')->get();

        return view('admin.seksi.index', compact('seksi'));
    }


    /**
     * Menampilkan halaman tambah data seksi.
     */
    public function create()
    {
        return view('admin.seksi.create');
    }


    /**
     * Menyimpan data seksi baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_seksi' => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255',
        ], [
            'nama_seksi.required' => 'Nama seksi wajib diisi.',
            'nama_seksi.max' => 'Nama seksi maksimal 255 karakter.',

            'penanggung_jawab.required' => 'Penanggung jawab wajib diisi.',
            'penanggung_jawab.max' => 'Penanggung jawab maksimal 255 karakter.',
        ]);

        Seksi::create([
            'nama_seksi' => $request->nama_seksi,
            'penanggung_jawab' => $request->penanggung_jawab,
        ]);

        return redirect()
            ->route('admin.seksi.index')
            ->with('success', 'Data seksi berhasil ditambahkan.');
    }


    /**
     * Menampilkan halaman edit data seksi.
     */
    public function edit($id_seksi)
    {
        $seksi = Seksi::where('id_seksi', $id_seksi)->firstOrFail();

        return view('admin.seksi.edit', compact('seksi'));
    }


    /**
     * Memperbarui data seksi.
     */
    public function update(Request $request, $id_seksi)
    {
        $request->validate([
            'nama_seksi' => 'required|string|max:255',
            'penanggung_jawab' => 'required|string|max:255',
        ], [
            'nama_seksi.required' => 'Nama seksi wajib diisi.',
            'nama_seksi.max' => 'Nama seksi maksimal 255 karakter.',

            'penanggung_jawab.required' => 'Penanggung jawab wajib diisi.',
            'penanggung_jawab.max' => 'Penanggung jawab maksimal 255 karakter.',
        ]);

        $seksi = Seksi::where('id_seksi', $id_seksi)->firstOrFail();

        $seksi->update([
            'nama_seksi' => $request->nama_seksi,
            'penanggung_jawab' => $request->penanggung_jawab,
        ]);

        return redirect()
            ->route('admin.seksi.index')
            ->with('success', 'Data seksi berhasil diperbarui.');
    }

    /**
     * Menghapus data seksi.
     */
    public function destroy($id_seksi)
    {
        $seksi = Seksi::where('id_seksi', $id_seksi)->firstOrFail();

        $seksi->delete();

        return redirect()
            ->route('admin.seksi.index')
            ->with('success', 'Data seksi berhasil dihapus.');
    }
}