<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    protected $primaryKey = 'id_riwayat_status';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'id_pengaduan',
        'id_petugas',
        'status',
        'keterangan',
        'tgl_perubahan',
    ];

    protected $casts = [
        'tgl_perubahan' => 'datetime',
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
