<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lampiran extends Model
{
    protected $table = 'lampiran';

    protected $primaryKey = 'id_lampiran';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'id_pengaduan',
        'nama_file',
        'path_file',
        'tipe_file',
    ];

    public function pengaduan()
    {
        return $this->belongsTo(
            Pengaduan::class,
            'id_pengaduan',
            'id_pengaduan'
        );
    }
}