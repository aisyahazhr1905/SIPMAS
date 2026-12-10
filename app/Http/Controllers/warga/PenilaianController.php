<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function create(Request $request, $id)
    {
        $warga = $request->user();

        $pengaduan = Pengaduan::where('id_pelapor', $warga->id_pengguna)
            ->where('status', 'selesai')
            ->with('kategori')
            ->findOrFail($id);

        if ($pengaduan->penilaian) {
            return redirect()
                ->route('warga.pengaduan.show', $id)
                ->with('success', 'Pengaduan ini sudah dinilai.');
        }

        return view('warga.penilaian.create', compact('pengaduan'));
    }

    public function store(Request $request, $id)
    {
        $warga = $request->user();

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'Silakan berikan penilaian.',
            'rating.min' => 'Rating minimal 1.',
            'rating.max' => 'Rating maksimal 5.',
            'komentar.max' => 'Komentar maksimal 1000 karakter.',
        ]);

        $pengaduan = Pengaduan::where('id_pelapor', $warga->id_pengguna)
            ->where('status', 'selesai')
            ->findOrFail($id);

        if ($pengaduan->penilaian) {
            return redirect()
                ->route('warga.pengaduan.show', $id)
                ->with('success', 'Pengaduan ini sudah dinilai.');
        }

        Penilaian::create([
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'id_warga' => $warga->id_pengguna,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
            'tgl_penilaian' => now(),
        ]);

        return redirect()
            ->route('warga.pengaduan.show', $id)
            ->with('success', 'Terima kasih. Penilaian Anda berhasil disimpan.');
    }
}