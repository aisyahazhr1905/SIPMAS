<?php

namespace App\Http\Controllers\warga;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    /**
     * Menampilkan halaman form penilaian.
     */
    public function create(Request $request, $id)
    {
        // Ambil data warga yang sedang login
        $warga = $request->user();

        // Cari pengaduan milik warga yang statusnya sudah selesai
        $pengaduan = Pengaduan::where(
                'id_pelapor',
                $warga->id_pengguna
            )
            ->where('status', 'selesai')
            ->with('kategori')
            ->findOrFail($id);

        // Jika pengaduan sudah pernah dinilai,
        // kembali ke halaman detail pengaduan
        if ($pengaduan->penilaian) {
            return redirect()
                ->route('warga.pengaduan.show', $id)
                ->with(
                    'success',
                    'Pengaduan ini sudah dinilai.'
                );
        }

        // Kirim pengaduan DAN warga ke halaman form
        return view(
            'warga.penilaian.create',
            compact('pengaduan', 'warga')
        );
    }


    /**
     * Menyimpan penilaian warga.
     */
    public function store(Request $request, $id)
    {
        // Ambil data warga yang sedang login
        $warga = $request->user();

        // Validasi input penilaian
        $request->validate(
            [
                'rating' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:5',
                ],

                'komentar' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ],
            [
                'rating.required' => 'Silakan pilih rating.',
                'rating.integer' => 'Rating harus berupa angka.',
                'rating.min' => 'Rating minimal 1.',
                'rating.max' => 'Rating maksimal 5.',
                'komentar.max' => 'Komentar maksimal 1000 karakter.',
            ]
        );

        // Cari pengaduan milik warga yang sedang login
        // dan statusnya sudah selesai
        $pengaduan = Pengaduan::where(
                'id_pelapor',
                $warga->id_pengguna
            )
            ->where('status', 'selesai')
            ->findOrFail($id);

        // Cegah warga memberikan penilaian lebih dari satu kali
        if ($pengaduan->penilaian) {
            return redirect()
                ->route('warga.pengaduan.show', $id)
                ->with(
                    'success',
                    'Pengaduan ini sudah dinilai.'
                );
        }

        // Simpan penilaian ke database
        Penilaian::create([
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'id_warga' => $warga->id_pengguna,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
            'tgl_penilaian' => now(),
        ]);

        // Kembali ke detail pengaduan
        return redirect()
            ->route('warga.pengaduan.show', $id)
            ->with(
                'success',
                'Terima kasih. Penilaian Anda berhasil disimpan.'
            );
    }
}