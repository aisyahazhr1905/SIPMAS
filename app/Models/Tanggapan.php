<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    protected $table = 'tanggapan';

    protected $primaryKey = 'id_tanggapan';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'id_pengaduan',
        'id_petugas',
        'isi_tanggapan',
        'tgl_tanggapan',
    ];

    protected $casts = [
        'tgl_tanggapan' => 'datetime',
    ];

    public function pengaduan()
    {
        return $this->belongsTo(
            Pengaduan::class,
            'id_pengaduan',
            'id_pengaduan'
        );
    }

    public function petugas()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_petugas',
            'id_pengguna'
        );
    }
}