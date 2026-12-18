<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';

    protected $primaryKey = 'id_pengaduan';

    protected $fillable = [
        'no_tiket',
        'id_pelapor',
        'id_petugas_input',
        'id_kategori',
        'judul',
        'uraian',
        'lokasi_kejadian',
        'sumber_pengaduan',
        'status',
        'prioritas',
        'tgl_pengaduan',
        'batas_waktu',
        'tgl_selesai',
    ];

    protected $casts = [
        'tgl_pengaduan' => 'datetime',
        'batas_waktu' => 'datetime',
        'tgl_selesai' => 'datetime',
    ];

    public function kategori()
    {
        return $this->belongsTo(
            Kategori::class,
            'id_kategori',
            'id_kategori'
        );
    }

    public function pelapor()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pelapor',
            'id_pengguna'
        );
    }

    public function petugas()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_petugas_input',
            'id_pengguna'
        );
    }

    public function lampiran()
    {
        return $this->hasMany(
            Lampiran::class,
            'id_pengaduan',
            'id_pengaduan'
        );
    }

    public function riwayatStatus()
    {
        return $this->hasMany(
            RiwayatStatus::class,
            'id_pengaduan',
            'id_pengaduan'
        );
    }

    public function tanggapan()
    {
        return $this->hasMany(
            Tanggapan::class,
            'id_pengaduan',
            'id_pengaduan'
        );
    }

    public function penilaian()
    {
        return $this->hasOne(
            Penilaian::class,
            'id_pengaduan',
            'id_pengaduan'
        );
    }
}
