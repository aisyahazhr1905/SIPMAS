<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    /**
     * Halaman Notifikasi Warga
     */
    public function index()
    {
        $notifikasi = Notifikasi::where(
                'id_penerima',
                Auth::user()->id_pengguna
            )
            ->with('pengaduan')
            ->orderByDesc('tgl_kirim')
            ->get();

        $belumDibaca = $notifikasi
            ->where(
                'status_baca',
                'belum_dibaca'
            )
            ->count();

        return view(
            'warga.notifikasi.index',
            compact(
                'notifikasi',
                'belumDibaca'
            )
        );
    }

    /**
     * Tandai satu notifikasi sebagai sudah dibaca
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
     * Tandai semua notifikasi sebagai sudah dibaca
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
