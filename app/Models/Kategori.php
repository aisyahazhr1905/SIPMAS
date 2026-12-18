<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';

    protected $primaryKey = 'id_kategori';

    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'nama_kategori',
        'id_seksi',
        'deskripsi',
        'status',
    ];

    public function seksi()
    {
        return $this->belongsTo(
            Seksi::class,
            'id_seksi',
            'id_seksi'
        );
    }
}