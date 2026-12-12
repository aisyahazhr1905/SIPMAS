<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $primaryKey = 'id_notifikasi';

    protected $fillable = [
        'id_penerima',
        'id_pengaduan',
        'jenis',
        'pesan',
        'status_baca',
        'tgl_kirim',
    ];

    protected $casts = [
        'tgl_kirim' => 'datetime',
    ];

    public function penerima()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_penerima',
            'id_pengguna'
        );
    }

    public function pengaduan()
    {
        return $this->belongsTo(
            Pengaduan::class,
            'id_pengaduan',
            'id_pengaduan'
        );
    }
}
