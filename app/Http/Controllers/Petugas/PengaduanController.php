<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PENGADUAN MASUK
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = $this->queryPengaduan();

        // Pencarian
        if ($request->filled('keyword')) {

            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {

                $q->where(
                    'pengaduan.no_tiket',
                    'like',
                    '%' . $keyword . '%'
                );

                $q->orWhere(
                    'pengaduan.judul',
                    'like',
                    '%' . $keyword . '%'
                );

                $q->orWhere(
                    'pengguna.nama_lengkap',
                    'like',
                    '%' . $keyword . '%'
                );

            });
        }


        // Filter kategori
        if ($request->filled('kategori')) {

            $query->where(
                'pengaduan.id_kategori',
                $request->kategori
            );
        }


        // Filter prioritas
        if ($request->filled('prioritas')) {

            $query->where(
                'pengaduan.prioritas',
                $request->prioritas
            );
        }


        // Filter status
        if ($request->filled('status')) {

            $status = $request->status;

            // Tampilan "Diterima" menggunakan status "diajukan"
            if ($status === 'diterima') {

                $query->where(
                    'pengaduan.status',
                    'diajukan'
                );

            } else {

                $query->where(
                    'pengaduan.status',
                    $status
                );
            }
        }


        $pengaduan = $query
            ->orderByDesc('pengaduan.created_at')
            ->get();


        // Data kategori
        $kategori = DB::table('kategori')
            ->orderBy('nama_kategori')
            ->get();


        // Jumlah semua
        $jumlahSemua = DB::table('pengaduan')
            ->count();


        // Jumlah diterima
        $jumlahDiterima = DB::table('pengaduan')
            ->where(
                'status',
                'diajukan'
            )
            ->count();


        // Jumlah diverifikasi
        $jumlahDiverifikasi = DB::table('pengaduan')
            ->where(
                'status',
                'diverifikasi'
            )
            ->count();


        // Jumlah diproses
        $jumlahDiproses = DB::table('pengaduan')
            ->whereIn(
                'status',
                [
                    'diteruskan',
                    'diproses'
                ]
            )
            ->count();


        $jumlahMenunggu = $jumlahDiterima;


        return view(
            'petugas.pengaduan.index',
            compact(
                'pengaduan',
                'kategori',
                'jumlahSemua',
                'jumlahDiterima',
                'jumlahDiverifikasi',
                'jumlahDiproses',
                'jumlahMenunggu'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DATA PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function dataPengaduan(Request $request)
    {
        $query = $this->queryPengaduan();


        // Pencarian
        if ($request->filled('keyword')) {

            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {

                $q->where(
                    'pengaduan.no_tiket',
                    'like',
                    '%' . $keyword . '%'
                );

                $q->orWhere(
                    'pengaduan.judul',
                    'like',
                    '%' . $keyword . '%'
                );

                $q->orWhere(
                    'pengguna.nama_lengkap',
                    'like',
                    '%' . $keyword . '%'
                );

            });
        }


        // Filter status
        if ($request->filled('status')) {

            $status = $request->status;

            if ($status === 'diterima') {

                $query->where(
                    'pengaduan.status',
                    'diajukan'
                );

            } else {

                $query->where(
                    'pengaduan.status',
                    $status
                );
            }
        }


        // Filter kategori
        if ($request->filled('kategori')) {

            $query->where(
                'pengaduan.id_kategori',
                $request->kategori
            );
        }


        // Filter prioritas
        if ($request->filled('prioritas')) {

            $query->where(
                'pengaduan.prioritas',
                $request->prioritas
            );
        }


        $pengaduan = $query
            ->orderByDesc('pengaduan.created_at')
            ->paginate(10)
            ->withQueryString();


        $kategori = DB::table('kategori')
            ->orderBy('nama_kategori')
            ->get();


        return view(
            'petugas.pengaduan.data',
            compact(
                'pengaduan',
                'kategori'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $pengaduan = $this->queryPengaduan()
            ->where(
                'pengaduan.id_pengaduan',
                $id
            )
            ->first();


        if (!$pengaduan) {

            return redirect()
                ->route(
                    'petugas.pengaduan.index'
                )
                ->with(
                    'error',
                    'Data pengaduan tidak ditemukan.'
                );
        }


        // Riwayat status
        $riwayat = DB::table('riwayat_status')
            ->leftJoin(
                'pengguna',
                'riwayat_status.id_petugas',
                '=',
                'pengguna.id_pengguna'
            )
            ->where(
                'riwayat_status.id_pengaduan',
                $id
            )
            ->select(
                'riwayat_status.*',
                'pengguna.nama_lengkap'
            )
            ->orderBy(
                'riwayat_status.tgl_perubahan'
            )
            ->get();


        // Tanggapan
        $tanggapan = DB::table('tanggapan')
            ->leftJoin(
                'pengguna',
                'tanggapan.id_petugas',
                '=',
                'pengguna.id_pengguna'
            )
            ->where(
                'tanggapan.id_pengaduan',
                $id
            )
            ->select(
                'tanggapan.*',
                'pengguna.nama_lengkap'
            )
            ->orderByDesc(
                'tanggapan.tgl_tanggapan'
            )
            ->get();


        // Penerusan
        $penerusan = DB::table('penerusan')
            ->leftJoin(
                'seksi',
                'penerusan.id_seksi',
                '=',
                'seksi.id_seksi'
            )
            ->leftJoin(
                'rt_rw',
                'penerusan.id_rt_rw',
                '=',
                'rt_rw.id_rt_rw'
            )
            ->where(
                'penerusan.id_pengaduan',
                $id
            )
            ->select(
                'penerusan.*',
                'seksi.nama_seksi',
                'rt_rw.no_rt',
                'rt_rw.no_rw'
            )
            ->orderByDesc(
                'penerusan.tgl_penerusan'
            )
            ->first();


        return view(
            'petugas.pengaduan.show',
            compact(
                'pengaduan',
                'riwayat',
                'tanggapan',
                'penerusan'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM VERIFIKASI
    |--------------------------------------------------------------------------
    */

    public function formVerifikasi($id)
    {
        $pengaduan = $this->findPengaduan($id);


        if (!$pengaduan) {

            return redirect()
                ->route(
                    'petugas.pengaduan.index'
                )
                ->with(
                    'error',
                    'Pengaduan tidak ditemukan.'
                );
        }


        return view(
            'petugas.pengaduan.verifikasi',
            compact('pengaduan')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI
    |--------------------------------------------------------------------------
    */

    public function verifikasi(
        Request $request,
        $id
    ) {

        $request->validate([

            'hasil_verifikasi' => [
                'required',
                'in:valid,tidak_valid'
            ],

            'catatan_verifikasi' => [
                'nullable',
                'string'
            ],

        ]);


        $pengaduan = $this->findPengaduan($id);


        if (!$pengaduan) {

            return back()
                ->with(
                    'error',
                    'Pengaduan tidak ditemukan.'
                );
        }


        if (
            $request->hasil_verifikasi ===
            'valid'
        ) {

            $status = 'diverifikasi';

            $pesan =
                'Pengaduan berhasil diverifikasi.';

        } else {

            $status = 'ditolak';

            $pesan =
                'Pengaduan ditolak.';
        }


        DB::transaction(function () use (
            $id,
            $status,
            $request
        ) {

            DB::table('pengaduan')
                ->where(
                    'id_pengaduan',
                    $id
                )
                ->update([

                    'status' =>
                        $status,

                    'updated_at' =>
                        now(),

                ]);


            $this->simpanRiwayat(
                $id,
                $status,
                $request->catatan_verifikasi
            );


            if (
                $status ===
                'ditolak'
            ) {

                $this->buatNotifikasiWarga(
                    $id,
                    'Pengaduan Ditolak',
                    'Pengaduan Anda ditolak setelah proses verifikasi.'
                );

            } else {

                $this->buatNotifikasiWarga(
                    $id,
                    'Pengaduan Diverifikasi',
                    'Pengaduan Anda telah berhasil diverifikasi.'
                );
            }

        });


        return redirect()
            ->route(
                'petugas.pengaduan.show',
                $id
            )
            ->with(
                'success',
                $pesan
            );
    }


    /*
    |--------------------------------------------------------------------------
    | TOLAK
    |--------------------------------------------------------------------------
    */

    public function tolak(
        Request $request,
        $id
    ) {

        $request->validate([

            'alasan' => [
                'required',
                'string'
            ],

        ]);


        $pengaduan = $this->findPengaduan($id);


        if (!$pengaduan) {

            return back()
                ->with(
                    'error',
                    'Pengaduan tidak ditemukan.'
                );
        }


        DB::transaction(function () use (
            $id,
            $request
        ) {

            DB::table('pengaduan')
                ->where(
                    'id_pengaduan',
                    $id
                )
                ->update([

                    'status' =>
                        'ditolak',

                    'updated_at' =>
                        now(),

                ]);


            $this->simpanRiwayat(
                $id,
                'ditolak',
                $request->alasan
            );


            $this->buatNotifikasiWarga(
                $id,
                'Pengaduan Ditolak',
                $request->alasan
            );

        });


        return redirect()
            ->route(
                'petugas.pengaduan.show',
                $id
            )
            ->with(
                'success',
                'Pengaduan berhasil ditolak.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TERUSKAN
    |--------------------------------------------------------------------------
    */

    public function formTeruskan($id)
    {
        $pengaduan = $this->findPengaduan($id);


        if (!$pengaduan) {

            return redirect()
                ->route(
                    'petugas.pengaduan.index'
                )
                ->with(
                    'error',
                    'Pengaduan tidak ditemukan.'
                );
        }


        $rtRw = DB::table('rt_rw')
            ->orderBy('no_rw')
            ->orderBy('no_rt')
            ->get();


        $seksi = DB::table('seksi')
            ->orderBy('nama_seksi')
            ->get();


        return view(
            'petugas.pengaduan.teruskan',
            compact(
                'pengaduan',
                'rtRw',
                'seksi'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TERUSKAN
    |--------------------------------------------------------------------------
    */

    public function teruskan(
        Request $request,
        $id
    ) {

        $request->validate([

            'prioritas' => [
                'required',
                'in:rendah,sedang,tinggi'
            ],

            'id_rt_rw' => [
                'required',
                'exists:rt_rw,id_rt_rw'
            ],

            'id_seksi' => [
                'required',
                'exists:seksi,id_seksi'
            ],

            'catatan' => [
                'nullable',
                'string'
            ],

        ]);


        $pengaduan = $this->findPengaduan($id);


        if (!$pengaduan) {

            return back()
                ->with(
                    'error',
                    'Pengaduan tidak ditemukan.'
                );
        }


        DB::transaction(function () use (
            $request,
            $id
        ) {

            DB::table('pengaduan')
                ->where(
                    'id_pengaduan',
                    $id
                )
                ->update([

                    'prioritas' =>
                        $request->prioritas,

                    'status' =>
                        'diteruskan',

                    'updated_at' =>
                        now(),

                ]);


            DB::table('penerusan')
                ->insert([

                    'id_pengaduan' =>
                        $id,

                    'id_petugas' =>
                        auth()->user()->id_pengguna,

                    'id_rt_rw' =>
                        $request->id_rt_rw,

                    'id_seksi' =>
                        $request->id_seksi,

                    'catatan' =>
                        $request->catatan,

                    'tgl_penerusan' =>
                        now(),

                    'created_at' =>
                        now(),

                    'updated_at' =>
                        now(),

                ]);


            $this->simpanRiwayat(
                $id,
                'diteruskan',
                $request->catatan
            );


            $this->buatNotifikasiWarga(
                $id,
                'Pengaduan Diteruskan',
                'Pengaduan Anda telah diteruskan kepada bagian terkait.'
            );

        });


        return redirect()
            ->route(
                'petugas.pengaduan.show',
                $id
            )
            ->with(
                'success',
                'Prioritas dan penerusan berhasil disimpan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM PERBARUI
    |--------------------------------------------------------------------------
    */

    public function formPerbarui($id)
    {
        $pengaduan = $this->findPengaduan($id);


        if (!$pengaduan) {

            return redirect()
                ->route(
                    'petugas.pengaduan.index'
                )
                ->with(
                    'error',
                    'Pengaduan tidak ditemukan.'
                );
        }


        return view(
            'petugas.pengaduan.perbarui',
            compact('pengaduan')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PERBARUI STATUS & TANGGAPAN
    |--------------------------------------------------------------------------
    */

    public function perbarui(
        Request $request,
        $id
    ) {

        $request->validate([

            'status' => [
                'required',
                'in:diproses,selesai'
            ],

            'isi_tanggapan' => [
                'required',
                'string'
            ],

        ]);


        $pengaduan = $this->findPengaduan($id);


        if (!$pengaduan) {

            return back()
                ->with(
                    'error',
                    'Pengaduan tidak ditemukan.'
                );
        }


        DB::transaction(function () use (
            $request,
            $id
        ) {

            $data = [

                'status' =>
                    $request->status,

                'updated_at' =>
                    now(),

            ];


            if (
                $request->status ===
                'selesai'
            ) {

                $data['tgl_selesai'] =
                    now();
            }


            DB::table('pengaduan')
                ->where(
                    'id_pengaduan',
                    $id
                )
                ->update($data);


            DB::table('tanggapan')
                ->insert([

                    'id_pengaduan' =>
                        $id,

                    'id_petugas' =>
                        auth()->user()->id_pengguna,

                    'isi_tanggapan' =>
                        $request->isi_tanggapan,

                    'tgl_tanggapan' =>
                        now(),

                    'created_at' =>
                        now(),

                    'updated_at' =>
                        now(),

                ]);


            $this->simpanRiwayat(
                $id,
                $request->status,
                $request->isi_tanggapan
            );


            $this->buatNotifikasiWarga(
                $id,
                'Status Pengaduan Diperbarui',
                $request->isi_tanggapan
            );

        });


        return redirect()
            ->route(
                'petugas.pengaduan.show',
                $id
            )
            ->with(
                'success',
                'Status dan tanggapan berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | INPUT PENGADUAN
    |--------------------------------------------------------------------------
    |
    | DI SINI SUDAH DISESUAIKAN DENGAN DESAIN BARU:
    |
    | Nama pelapor  -> ketik manual
    | NIK           -> ketik manual
    | No. HP        -> ketik manual
    | RT/RW         -> pilih dari database
    | Kategori      -> pilih dari database
    |
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        // Ambil kategori dari database
        $kategori = DB::table('kategori')
            ->orderBy('nama_kategori')
            ->get();


        // Ambil RT/RW dari database
        $rtRw = DB::table('rt_rw')
            ->orderBy('no_rw')
            ->orderBy('no_rt')
            ->get();


        return view(
            'petugas.pengaduan.create',
            compact(
                'kategori',
                'rtRw'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN INPUT PENGADUAN
    |--------------------------------------------------------------------------
    |
    | Data pelapor diketik manual.
    |
    | Jika NIK sudah ada di tabel pengguna:
    |   -> gunakan data pengguna tersebut.
    |
    | Jika NIK belum ada:
    |   -> buat data warga baru.
    |
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'nama_pelapor' => [
                'required',
                'string',
                'max:150'
            ],

            'nik_pelapor' => [
                'required',
                'string',
                'max:30'
            ],

            'no_hp_pelapor' => [
                'required',
                'string',
                'max:30'
            ],

            'id_kategori' => [
                'required',
                'exists:kategori,id_kategori'
            ],

            'id_rt_rw' => [
                'required',
                'exists:rt_rw,id_rt_rw'
            ],

            'lokasi_kejadian' => [
                'required',
                'string',
                'max:500'
            ],

            'tgl_pengaduan' => [
                'required',
                'date'
            ],

            'judul' => [
                'required',
                'string',
                'max:150'
            ],

            'uraian' => [
                'required',
                'string'
            ],

            'sumber_pengaduan' => [
                'required',
                'in:langsung,telepon,whatsapp'
            ],

            'lampiran' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120'
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | NOMOR TIKET
        |--------------------------------------------------------------------------
        */

        $noTiket =
            'SIPMAS-' .
            now()->format('YmdHis') .
            rand(10, 99);


        /*
        |--------------------------------------------------------------------------
        | TRANSAKSI DATABASE
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $request,
            $validated,
            $noTiket
        ) {

            /*
            |--------------------------------------------------------------------------
            | CARI WARGA BERDASARKAN NIK
            |--------------------------------------------------------------------------
            */

            $warga = DB::table('pengguna')
                ->where(
                    'nik',
                    $validated['nik_pelapor']
                )
                ->first();


            /*
            |--------------------------------------------------------------------------
            | JIKA WARGA BELUM ADA
            |--------------------------------------------------------------------------
            */

            if (!$warga) {

                $idPelapor = DB::table('pengguna')
                    ->insertGetId([

                        'nama_lengkap' =>
                            $validated['nama_pelapor'],

                        'nik' =>
                            $validated['nik_pelapor'],

                        'email' =>
                            'warga.' . $validated['nik_pelapor'] . '@sipmas.local',

                        'no_hp' =>
                            $validated['no_hp_pelapor'],

                        'alamat' =>
                            $validated['lokasi_kejadian'],

                        'id_rt_rw' =>
                            $validated['id_rt_rw'],

                        'kata_sandi' =>
                            Hash::make($validated['nik_pelapor']),

                        'role' =>
                            'warga',

                        'status_akun' =>
                            'aktif',

                        'tgl_dibuat' =>
                            now(),

                        'created_at' =>
                            now(),

                        'updated_at' =>
                            now(),

                    ]);

            } else {

                /*
                |--------------------------------------------------------------------------
                | JIKA WARGA SUDAH ADA
                |--------------------------------------------------------------------------
                */

                $idPelapor =
                    $warga->id_pengguna;


                DB::table('pengguna')
                    ->where(
                        'id_pengguna',
                        $idPelapor
                    )
                    ->update([

                        'nama_lengkap' =>
                            $validated['nama_pelapor'],

                        'no_hp' =>
                            $validated['no_hp_pelapor'],

                        'id_rt_rw' =>
                            $validated['id_rt_rw'],

                        'updated_at' =>
                            now(),

                    ]);
            }


            /*
            |--------------------------------------------------------------------------
            | SIMPAN PENGADUAN
            |--------------------------------------------------------------------------
            */

            $idPengaduan =
                DB::table('pengaduan')
                    ->insertGetId([

                        'no_tiket' =>
                            $noTiket,

                        'id_pelapor' =>
                            $idPelapor,

                        'id_petugas_input' =>
                            auth()->user()->id_pengguna,

                        'id_kategori' =>
                            $validated['id_kategori'],

                        'judul' =>
                            $validated['judul'],

                        'uraian' =>
                            $validated['uraian'],

                        'lokasi_kejadian' =>
                            $validated['lokasi_kejadian'],


                        /*
                        |--------------------------------------------------------------------------
                        | langsung  = offline
                        | telepon   = online
                        | whatsapp  = online
                        |--------------------------------------------------------------------------
                        */

                        'sumber_pengaduan' =>
                            in_array(
                                $validated['sumber_pengaduan'],
                                [
                                    'telepon',
                                    'whatsapp'
                                ],
                                true
                            )
                            ? 'online'
                            : 'offline',


                        'status' =>
                            'diajukan',

                        'prioritas' =>
                            'sedang',

                        'tgl_pengaduan' =>
                            $validated['tgl_pengaduan'],

                        'batas_waktu' =>
                            now()->addDays(7),

                        'created_at' =>
                            now(),

                        'updated_at' =>
                            now(),

                    ]);


            /*
            |--------------------------------------------------------------------------
            | SIMPAN FOTO
            |--------------------------------------------------------------------------
            */

            if (
                $request->hasFile(
                    'lampiran'
                )
            ) {

                $file =
                    $request->file(
                        'lampiran'
                    );


                $path =
                    $file->store(
                        'lampiran',
                        'public'
                    );


                DB::table('lampiran')
                    ->insert([

                        'id_pengaduan' =>
                            $idPengaduan,

                        'nama_file' =>
                            $file->getClientOriginalName(),

                        'path_file' =>
                            $path,

                        'tipe_file' =>
                            $file->getClientMimeType(),

                    ]);
            }


            /*
            |--------------------------------------------------------------------------
            | SIMPAN RIWAYAT
            |--------------------------------------------------------------------------
            */

            $this->simpanRiwayat(

                $idPengaduan,

                'diajukan',

                'Pengaduan dibuat oleh petugas.'

            );

        });


        /*
        |--------------------------------------------------------------------------
        | KEMBALI
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'petugas.pengaduan.index'
            )
            ->with(
                'success',
                'Pengaduan berhasil ditambahkan dengan nomor tiket ' .
                $noTiket
            );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $pengaduan = DB::table('pengaduan')
            ->where(
                'id_pengaduan',
                $id
            )
            ->first();


        if (!$pengaduan) {

            abort(
                404,
                'Pengaduan tidak ditemukan.'
            );
        }


        $warga = DB::table('pengguna')
            ->where(
                'role',
                'warga'
            )
            ->where(
                'status_akun',
                'aktif'
            )
            ->orderBy(
                'nama_lengkap'
            )
            ->get();


        $kategori = DB::table('kategori')
            ->orderBy(
                'nama_kategori'
            )
            ->get();


        return view(
            'petugas.pengaduan.edit',
            compact(
                'pengaduan',
                'warga',
                'kategori'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE PENGADUAN
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        $id
    ) {

        $validated = $request->validate([

            'id_pelapor' => [
                'required',
                'exists:pengguna,id_pengguna'
            ],

            'id_kategori' => [
                'required',
                'exists:kategori,id_kategori'
            ],

            'judul' => [
                'required',
                'string',
                'max:150'
            ],

            'uraian' => [
                'required',
                'string'
            ],

            'lokasi_kejadian' => [
                'required',
                'string'
            ],

            'sumber_pengaduan' => [
                'required',
                'in:online,offline'
            ],

        ]);


        $pengaduan = DB::table('pengaduan')
            ->where(
                'id_pengaduan',
                $id
            )
            ->first();


        if (!$pengaduan) {

            return redirect()
                ->route(
                    'petugas.pengaduan.index'
                )
                ->with(
                    'error',
                    'Pengaduan tidak ditemukan.'
                );
        }


        DB::table('pengaduan')
            ->where(
                'id_pengaduan',
                $id
            )
            ->update([

                'id_pelapor' =>
                    $validated['id_pelapor'],

                'id_kategori' =>
                    $validated['id_kategori'],

                'judul' =>
                    $validated['judul'],

                'uraian' =>
                    $validated['uraian'],

                'lokasi_kejadian' =>
                    $validated['lokasi_kejadian'],

                'sumber_pengaduan' =>
                    $validated['sumber_pengaduan'],

                'updated_at' =>
                    now(),

            ]);


        return redirect()
            ->route(
                'petugas.pengaduan.index'
            )
            ->with(
                'success',
                'Data pengaduan berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | ARSIP
    |--------------------------------------------------------------------------
    */

    public function arsip(Request $request)
    {
        $query = $this->queryPengaduan()
            ->whereIn(
                'pengaduan.status',
                [
                    'selesai',
                    'ditolak'
                ]
            );


        // ==========================================
        // PENCARIAN
        // ==========================================

        if ($request->filled('keyword')) {

            $keyword = trim($request->keyword);

            $query->where(function ($q) use ($keyword) {

                $q->where(
                    'pengaduan.no_tiket',
                    'like',
                    '%' . $keyword . '%'
                );

                $q->orWhere(
                    'pengaduan.judul',
                    'like',
                    '%' . $keyword . '%'
                );

                $q->orWhere(
                    'pengguna.nama_lengkap',
                    'like',
                    '%' . $keyword . '%'
                );

            });
        }


        // ==========================================
        // FILTER STATUS
        // ==========================================

        if ($request->filled('status')) {

            $query->where(
                'pengaduan.status',
                $request->status
            );
        }


        // ==========================================
        // FILTER KATEGORI
        // ==========================================

        if ($request->filled('kategori')) {

            $query->where(
                'pengaduan.id_kategori',
                $request->kategori
            );
        }


        // ==========================================
        // FILTER PERIODE
        // ==========================================

        if ($request->filled('periode')) {

            $periode = explode(
                '_',
                $request->periode
            );

            if (count($periode) === 2) {

                $tanggalMulai = $periode[0] . '-01';

                $tanggalAkhir = date(
                    'Y-m-t',
                    strtotime($periode[1] . '-01')
                );

                $query->whereBetween(
                    'pengaduan.updated_at',
                    [
                        $tanggalMulai . ' 00:00:00',
                        $tanggalAkhir . ' 23:59:59'
                    ]
                );
            }
        }


        // ==========================================
        // DATA ARSIP
        // ==========================================

        $arsip = $query
            ->orderByDesc(
                'pengaduan.updated_at'
            )
            ->paginate(6)
            ->withQueryString();


        // ==========================================
        // DATA KATEGORI
        // ==========================================

        $kategori = DB::table('kategori')
            ->orderBy(
                'nama_kategori',
                'asc'
            )
            ->get();


        // ==========================================
        // KIRIM KE VIEW
        // ==========================================

        return view(
            'petugas.pengaduan.arsip',
            compact(
                'arsip',
                'kategori'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | LAPORAN
    |--------------------------------------------------------------------------
    */

    public function laporan(Request $request)
    {
        $query = $this->queryPengaduan();


        if ($request->filled('tanggal_mulai')) {

            $query->whereDate(
                'pengaduan.tgl_pengaduan',
                '>=',
                $request->tanggal_mulai
            );
        }


        if ($request->filled('tanggal_selesai')) {

            $query->whereDate(
                'pengaduan.tgl_pengaduan',
                '<=',
                $request->tanggal_selesai
            );
        }


        $data = $query
            ->orderByDesc(
                'pengaduan.tgl_pengaduan'
            )
            ->get();


        $totalPengaduan =
            $data->count();


        $totalSelesai =
            $data->where(
                'status',
                'selesai'
            )->count();


        $totalDiproses =
            $data->whereIn(
                'status',
                [
                    'diverifikasi',
                    'diproses',
                    'diteruskan'
                ]
            )->count();


        $totalDitolak =
            $data->where(
                'status',
                'ditolak'
            )->count();


        return view(
            'petugas.pengaduan.laporan',
            compact(
                'data',
                'totalPengaduan',
                'totalSelesai',
                'totalDiproses',
                'totalDitolak'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    public function notifikasi()
    {
        $notifikasi = DB::table('notifikasi')
            ->leftJoin(
                'pengaduan',
                'notifikasi.id_pengaduan',
                '=',
                'pengaduan.id_pengaduan'
            )
            ->where(
                'notifikasi.id_penerima',
                auth()->user()->id_pengguna
            )
            ->select(
                'notifikasi.*',
                'pengaduan.no_tiket',
                'pengaduan.judul'
            )
            ->orderByDesc(
                'notifikasi.tgl_kirim'
            )
            ->get();


        return view(
            'petugas.pengaduan.notifikasi',
            compact('notifikasi')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | BACA SEMUA NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    public function bacaSemuaNotifikasi()
    {
        DB::table('notifikasi')
            ->where(
                'id_penerima',
                auth()->user()->id_pengguna
            )
            ->update([

                'status_baca' =>
                    'sudah_dibaca',

                'updated_at' =>
                    now(),

            ]);


        return back()
            ->with(
                'success',
                'Semua notifikasi sudah dibaca.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | BACA SATU NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    public function bacaNotifikasi($id)
    {
        DB::table('notifikasi')
            ->where(
                'id_notifikasi',
                $id
            )
            ->where(
                'id_penerima',
                auth()->user()->id_pengguna
            )
            ->update([

                'status_baca' =>
                    'sudah_dibaca',

                'updated_at' =>
                    now(),

            ]);


        return back();
    }


    /*
    |--------------------------------------------------------------------------
    | QUERY PENGADUAN
    |--------------------------------------------------------------------------
    */

    private function queryPengaduan()
    {
        return DB::table('pengaduan')

            ->leftJoin(
                'pengguna',
                'pengaduan.id_pelapor',
                '=',
                'pengguna.id_pengguna'
            )

            ->leftJoin(
                'kategori',
                'pengaduan.id_kategori',
                '=',
                'kategori.id_kategori'
            )

            ->select(

                'pengaduan.*',

                'pengguna.nama_lengkap as nama_pelapor',

                'pengguna.nik',

                'pengguna.no_hp',

                'pengguna.alamat',

                'kategori.nama_kategori'

            );
    }


    /*
    |--------------------------------------------------------------------------
    | CARI PENGADUAN
    |--------------------------------------------------------------------------
    */

    private function findPengaduan($id)
    {
        return $this->queryPengaduan()
            ->where(
                'pengaduan.id_pengaduan',
                $id
            )
            ->first();
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN RIWAYAT STATUS
    |--------------------------------------------------------------------------
    */

    private function simpanRiwayat(
        $idPengaduan,
        $status,
        $keterangan = null
    ) {

        DB::table('riwayat_status')
            ->insert([

                'id_pengaduan' =>
                    $idPengaduan,

                'id_petugas' =>
                    auth()->user()->id_pengguna,

                'status' =>
                    $status,

                'keterangan' =>
                    $keterangan,

                'tgl_perubahan' =>
                    now(),

                'created_at' =>
                    now(),

                'updated_at' =>
                    now(),

            ]);
    }


    /*
    |--------------------------------------------------------------------------
    | BUAT NOTIFIKASI WARGA
    |--------------------------------------------------------------------------
    */

    private function buatNotifikasiWarga(
        $idPengaduan,
        $jenis,
        $pesan
    ) {

        $pengaduan =
            DB::table('pengaduan')
                ->where(
                    'id_pengaduan',
                    $idPengaduan
                )
                ->first();


        if (!$pengaduan) {
            return;
        }


        DB::table('notifikasi')
            ->insert([

                'id_penerima' =>
                    $pengaduan->id_pelapor,

                'id_pengaduan' =>
                    $idPengaduan,

                'jenis' =>
                    $jenis,

                'pesan' =>
                    $pesan,

                'status_baca' =>
                    'belum_dibaca',

                'tgl_kirim' =>
                    now(),

                'created_at' =>
                    now(),

                'updated_at' =>
                    now(),

            ]);
    }
}