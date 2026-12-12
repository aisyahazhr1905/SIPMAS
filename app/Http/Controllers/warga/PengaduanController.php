<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Lampiran;
use App\Models\Pengaduan;
use App\Models\RtRw;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    /**
     * Form Ajukan Pengaduan
     */
    public function create(Request $request)
    {
        return view('warga.pengaduan.create', [
            'warga' => $request->user(),
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
            'rtRws' => RtRw::orderBy('no_rw')
                ->orderBy('no_rt')
                ->get(),
        ]);
    }

    /**
     * Simpan Pengaduan Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => [
                'required',
                'string',
                'max:150',
            ],

            'id_kategori' => [
                'required',
                'integer',
                'exists:kategori,id_kategori',
            ],

            'id_rt_rw' => [
                'nullable',
                'integer',
                'exists:rt_rw,id_rt_rw',
            ],

            'lokasi_kejadian' => [
                'required',
                'string',
                'max:1000',
            ],

            'uraian' => [
                'required',
                'string',
                'min:10',
                'max:1000',
            ],

            'lampiran' => [
                'nullable',
                'array',
                'max:3',
            ],

            'lampiran.*' => [
                'file',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'judul.required' =>
                'Judul pengaduan wajib diisi.',

            'id_kategori.required' =>
                'Kategori wajib dipilih.',

            'id_kategori.exists' =>
                'Kategori tidak ditemukan.',

            'id_rt_rw.exists' =>
                'RT / RW tidak ditemukan.',

            'lokasi_kejadian.required' =>
                'Lokasi kejadian wajib diisi.',

            'uraian.required' =>
                'Uraian pengaduan wajib diisi.',

            'uraian.min' =>
                'Uraian pengaduan minimal 10 karakter.',

            'uraian.max' =>
                'Uraian pengaduan maksimal 1000 karakter.',

            'lampiran.max' =>
                'Maksimal 3 foto yang dapat dilampirkan.',

            'lampiran.*.image' =>
                'Lampiran harus berupa gambar.',

            'lampiran.*.mimes' =>
                'Foto harus berformat JPG, JPEG, atau PNG.',

            'lampiran.*.max' =>
                'Ukuran setiap foto maksimal 2 MB.',
        ]);

        $pengaduan = DB::transaction(function () use (
            $request,
            $validated
        ) {
            $pengaduan = Pengaduan::create([
                'no_tiket' =>
                    $this->generateTicketNumber(),

                'id_pelapor' =>
                    $request->user()->id_pengguna,

                'id_petugas_input' =>
                    null,

                'id_kategori' =>
                    $validated['id_kategori'],

                'judul' =>
                    $validated['judul'],

                'uraian' =>
                    $validated['uraian'],

                'lokasi_kejadian' =>
                    $validated['lokasi_kejadian'],

                'sumber_pengaduan' =>
                    'online',

                'status' =>
                    'diajukan',

                'prioritas' =>
                    'sedang',

                'tgl_pengaduan' =>
                    now(),
            ]);

            /*
             * SIMPAN LAMPIRAN
             */
            if ($request->hasFile('lampiran')) {
                foreach ($request->file('lampiran') as $file) {

                    $path = $file->store(
                        'pengaduan',
                        'public'
                    );

                    Lampiran::create([
                        'id_pengaduan' =>
                            $pengaduan->id_pengaduan,

                        'nama_file' =>
                            $file->getClientOriginalName(),

                        'path_file' =>
                            $path,

                        'tipe_file' =>
                            $file->getMimeType(),
                    ]);
                }
            }

            return $pengaduan;
        });

        return redirect()
            ->route('warga.dashboard')
            ->with(
                'success',
                'Pengaduan berhasil dikirim. Nomor tiket Anda: '
                . $pengaduan->no_tiket
            );
    }

    /**
     * Pengaduan Saya
     */
    public function index(Request $request)
    {
        $warga = $request->user();

        $query = Pengaduan::query()
            ->where(
                'id_pelapor',
                $warga->id_pengguna
            )
            ->with('kategori')
            ->orderByDesc('tgl_pengaduan');

        /*
         * PENCARIAN
         */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where(
                    'no_tiket',
                    'like',
                    '%' . $search . '%'
                )
                ->orWhere(
                    'judul',
                    'like',
                    '%' . $search . '%'
                );
            });
        }

        /*
         * FILTER STATUS
         */
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        $pengaduan = $query->paginate(10)->withQueryString();

        return view(
            'warga.pengaduan.index',
            compact(
                'warga',
                'pengaduan'
            )
        );
    }

    /**
     * Detail Pengaduan
     */
    public function show(Request $request, $id)
    {
        $warga = $request->user();

        $pengaduan = Pengaduan::with([
            'kategori',
            'petugas',
            'lampiran',
            'riwayatStatus',
            'tanggapan',
            'penilaian',
        ])
            ->where('id_pelapor', $warga->id_pengguna)
            ->findOrFail($id);

        return view('warga.pengaduan.show', compact('pengaduan'));
    }
    /**
     * Generate nomor tiket unik
     */
    private function generateTicketNumber(): string
    {
        do {
            $number =
                'SIPMAS-'
                . now()->format('YmdHis')
                . strtoupper(Str::random(3));

        } while (
            Pengaduan::where(
                'no_tiket',
                $number
            )->exists()
        );

        return $number;
    }
}