<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    /**
     * Menampilkan daftar notifikasi warga.
     */
    public function index(Request $request)
    {
        $idWarga = Auth::user()->id_pengguna;

        // Hitung jumlah notifikasi yang belum dibaca
        $belumDibaca = Notifikasi::where(
            'id_penerima',
            $idWarga
        )
        ->where(
            'status_baca',
            'belum_dibaca'
        )
        ->count();

        // Query utama notifikasi
        $query = Notifikasi::where(
            'id_penerima',
            $idWarga
        )
        ->with('pengaduan')
        ->orderByDesc('tgl_kirim');

        // Filter "Belum dibaca"
        if ($request->get('filter') === 'belum_dibaca') {
            $query->where(
                'status_baca',
                'belum_dibaca'
            );
        }

        $notifikasi = $query->get();

        // Filter yang sedang aktif
        $filter = $request->get('filter', 'semua');

        return view(
            'warga.notifikasi.index',
            compact(
                'notifikasi',
                'belumDibaca',
                'filter'
            )
        );
    }


    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function baca($id)
    {
        $notifikasi = Notifikasi::where(
            'id_penerima',
            Auth::user()->id_pengguna
        )
        ->findOrFail($id);

        $notifikasi->update([
            'status_baca' => 'sudah_dibaca',
        ]);

        // Jika notifikasi berkaitan dengan pengaduan,
        // arahkan ke detail pengaduan.
        if ($notifikasi->id_pengaduan) {
            return redirect()->route(
                'warga.pengaduan.show',
                $notifikasi->id_pengaduan
            );
        }

        return redirect()->route(
            'warga.notifikasi.index'
        );
    }


    /**
     * Menandai semua notifikasi sebagai sudah dibaca.
     */
    public function bacaSemua()
    {
        Notifikasi::where(
            'id_penerima',
            Auth::user()->id_pengguna
        )
        ->where(
            'status_baca',
            'belum_dibaca'
        )
        ->update([
            'status_baca' => 'sudah_dibaca',
        ]);

        return redirect()
            ->route('warga.notifikasi.index')
            ->with(
                'success',
                'Semua notifikasi sudah ditandai dibaca.'
            );
    }
}