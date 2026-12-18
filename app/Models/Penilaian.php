<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $primaryKey = 'id_penilaian';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'id_pengaduan',
        'id_warga',
        'rating',
        'komentar',
        'tgl_penilaian',
    ];

    protected $casts = [
        'rating' => 'integer',
        'tgl_penilaian' => 'datetime',
    ];

    public function pengaduan()
    {
        return $this->belongsTo(
            Pengaduan::class,
            'id_pengaduan',
            'id_pengaduan'
        );
    }

    public function warga()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_warga',
            'id_pengguna'
        );
    }
}