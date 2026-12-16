<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman laporan.
     */
    public function index(Request $request)
    {
        $data = $this->getDataLaporan($request);

        return view('petugas.laporan', array_merge($data, [
            'exportPdf' => false,
        ]));
    }

    /**
     * Export laporan PDF atau Excel.
     */
    public function export(Request $request)
    {
        $request->validate([
            'format' => 'required|in:pdf,excel',
        ]);

        $data = $this->getDataLaporan($request);

        /*
        |--------------------------------------------------------------------------
        | PDF
        |--------------------------------------------------------------------------
        */

        if ($request->format === 'pdf') {

            $pdfData = array_merge($data, [
                'exportPdf' => true,
            ]);

            $tanggal = now()->format('Y-m-d');

            $pdf = Pdf::loadView(
                'petugas.laporan',
                $pdfData
            );

            $pdf->setPaper('A4', 'landscape');

            return $pdf->download(
                'Laporan_SIPMAS_' . $tanggal . '.pdf'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | EXCEL
        |--------------------------------------------------------------------------
        */

        return $this->exportExcel(
            $data['laporan'],
            $data['periode']
        );
    }

    /**
     * Mengambil data laporan.
     */
    private function getDataLaporan(Request $request)
    {
        $dariTanggal = $request->input('dari_tanggal');
        $sampaiTanggal = $request->input('sampai_tanggal');
        $kategori = $request->input('kategori');
        $status = $request->input('status');
        $jenisLaporan = $request->input(
            'jenis_laporan',
            'semua'
        );

        /*
        |--------------------------------------------------------------------------
        | QUERY
        |--------------------------------------------------------------------------
        */

        $query = DB::table('pengaduan')
            ->leftJoin(
                'kategori',
                'pengaduan.id_kategori',
                '=',
                'kategori.id_kategori'
            )
            ->leftJoin(
                'pengguna',
                'pengaduan.id_pelapor',
                '=',
                'pengguna.id_pengguna'
            )
            ->select(
                'pengaduan.*',
                'kategori.nama_kategori',
                'pengguna.nama_lengkap',
                'pengguna.nik'
            );

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL
        |--------------------------------------------------------------------------
        */

        if (!empty($dariTanggal)) {
            $query->whereDate(
                'pengaduan.tgl_pengaduan',
                '>=',
                $dariTanggal
            );
        }

        if (!empty($sampaiTanggal)) {
            $query->whereDate(
                'pengaduan.tgl_pengaduan',
                '<=',
                $sampaiTanggal
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER KATEGORI
        |--------------------------------------------------------------------------
        */

        if (!empty($kategori)) {
            $query->where(
                'pengaduan.id_kategori',
                $kategori
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */

        if (!empty($status)) {
            $query->where(
                'pengaduan.status',
                $status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER JENIS LAPORAN
        |--------------------------------------------------------------------------
        */

        if ($jenisLaporan !== 'semua') {
            $query->whereRaw(
                'LOWER(pengaduan.status) = ?',
                [strtolower($jenisLaporan)]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA
        |--------------------------------------------------------------------------
        */

        $laporan = $query
            ->orderBy(
                'pengaduan.tgl_pengaduan',
                'desc'
            )
            ->get();

        /*
        |--------------------------------------------------------------------------
        | REKAP STATUS
        |--------------------------------------------------------------------------
        */

        $total = $laporan->count();

        $diajukan = $laporan->filter(function ($item) {
            return strtolower(
                (string) $item->status
            ) === 'diajukan';
        })->count();

        $diproses = $laporan->filter(function ($item) {
            return strtolower(
                (string) $item->status
            ) === 'diproses';
        })->count();

        $selesai = $laporan->filter(function ($item) {
            return strtolower(
                (string) $item->status
            ) === 'selesai';
        })->count();

        $ditolak = $laporan->filter(function ($item) {
            return strtolower(
                (string) $item->status
            ) === 'ditolak';
        })->count();

        /*
        |--------------------------------------------------------------------------
        | REKAP KATEGORI
        |--------------------------------------------------------------------------
        */

        $rekapKategori = $laporan
            ->groupBy(function ($item) {
                return $item->nama_kategori
                    ?? 'Tanpa Kategori';
            })
            ->map(function ($items, $namaKategori) {

                return (object) [
                    'nama_kategori' => $namaKategori,
                    'jumlah' => $items->count(),
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | PERIODE
        |--------------------------------------------------------------------------
        */

        if ($dariTanggal && $sampaiTanggal) {

            $periode =
                date(
                    'd/m/Y',
                    strtotime($dariTanggal)
                )
                . ' - ' .
                date(
                    'd/m/Y',
                    strtotime($sampaiTanggal)
                );

        } elseif ($dariTanggal) {

            $periode =
                'Mulai ' .
                date(
                    'd/m/Y',
                    strtotime($dariTanggal)
                );

        } elseif ($sampaiTanggal) {

            $periode =
                'Sampai ' .
                date(
                    'd/m/Y',
                    strtotime($sampaiTanggal)
                );

        } else {

            $periode = 'Semua Periode';
        }

        /*
        |--------------------------------------------------------------------------
        | DAFTAR KATEGORI
        |--------------------------------------------------------------------------
        */

        $daftarKategori = DB::table('kategori')
            ->orderBy('nama_kategori')
            ->get();

        return [
            'laporan' => $laporan,

            'total' => $total,

            'diajukan' => $diajukan,

            'diproses' => $diproses,

            'selesai' => $selesai,

            'ditolak' => $ditolak,

            'rekapKategori' => $rekapKategori,

            'periode' => $periode,

            'daftarKategori' => $daftarKategori,

            'dariTanggal' => $dariTanggal,

            'sampaiTanggal' => $sampaiTanggal,

            'kategoriTerpilih' => $kategori,

            'statusTerpilih' => $status,

            'jenisLaporan' => $jenisLaporan,
        ];
    }

    /**
     * Export Excel.
     */
    private function exportExcel(
        $laporan,
        $periode
    ) {
        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle(
            'Laporan SIPMAS'
        );

        /*
        |--------------------------------------------------------------------------
        | JUDUL
        |--------------------------------------------------------------------------
        */

        $sheet->mergeCells('A1:L1');

        $sheet->setCellValue(
            'A1',
            'LAPORAN PENGADUAN MASYARAKAT SIPMAS'
        );

        $sheet->mergeCells('A2:L2');

        $sheet->setCellValue(
            'A2',
            'Periode: ' . $periode
        );

        /*
        |--------------------------------------------------------------------------
        | HEADER
        |--------------------------------------------------------------------------
        */

        $headers = [
            'No',
            'Nomor Tiket',
            'Tanggal',
            'Nama Pelapor',
            'NIK',
            'Kategori',
            'Judul',
            'Uraian',
            'Lokasi',
            'Sumber',
            'Status',
            'Prioritas',
        ];

        $column = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue(
                $column . '4',
                $header
            );

            $column++;
        }

        /*
        |--------------------------------------------------------------------------
        | DATA
        |--------------------------------------------------------------------------
        */

        $row = 5;

        $no = 1;

        foreach ($laporan as $item) {

            $sheet->setCellValue(
                'A' . $row,
                $no
            );

            $sheet->setCellValue(
                'B' . $row,
                $item->no_tiket ?? '-'
            );

            $sheet->setCellValue(
                'C' . $row,
                !empty($item->tgl_pengaduan)
                    ? date(
                        'd/m/Y',
                        strtotime(
                            $item->tgl_pengaduan
                        )
                    )
                    : '-'
            );

            $sheet->setCellValue(
                'D' . $row,
                $item->nama_lengkap ?? '-'
            );

            $sheet->setCellValue(
                'E' . $row,
                $item->nik ?? '-'
            );

            $sheet->setCellValue(
                'F' . $row,
                $item->nama_kategori ?? '-'
            );

            $sheet->setCellValue(
                'G' . $row,
                $item->judul ?? '-'
            );

            $sheet->setCellValue(
                'H' . $row,
                $item->uraian ?? '-'
            );

            $sheet->setCellValue(
                'I' . $row,
                $item->lokasi_kejadian ?? '-'
            );

            $sheet->setCellValue(
                'J' . $row,
                $item->sumber_pengaduan ?? '-'
            );

            $sheet->setCellValue(
                'K' . $row,
                $item->status ?? '-'
            );

            $sheet->setCellValue(
                'L' . $row,
                $item->prioritas ?? '-'
            );

            $row++;

            $no++;
        }

        /*
        |--------------------------------------------------------------------------
        | STYLE
        |--------------------------------------------------------------------------
        */

        $sheet
            ->getStyle('A1:L1')
            ->getFont()
            ->setBold(true)
            ->setSize(14);

        $sheet
            ->getStyle('A4:L4')
            ->getFont()
            ->setBold(true);

        $sheet
            ->getStyle('A4:L4')
            ->getAlignment()
            ->setHorizontal(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::
                HORIZONTAL_CENTER
            );

        /*
        |--------------------------------------------------------------------------
        | AUTO WIDTH
        |--------------------------------------------------------------------------
        */

        foreach (
            range('A', 'L')
            as $column
        ) {

            $sheet
                ->getColumnDimension($column)
                ->setAutoSize(true);
        }

        /*
        |--------------------------------------------------------------------------
        | DOWNLOAD
        |--------------------------------------------------------------------------
        */

        $tanggal = now()->format('Y-m-d');

        $filename =
            'Laporan_SIPMAS_' .
            $tanggal .
            '.xlsx';

        $writer = new Xlsx(
            $spreadsheet
        );

        ob_start();

        $writer->save(
            'php://output'
        );

        $content = ob_get_clean();

        return response(
            $content,
            200,
            [
                'Content-Type' =>
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

                'Content-Disposition' =>
                    'attachment; filename="' .
                    $filename .
                    '"',

                'Cache-Control' =>
                    'max-age=0',
            ]
        );
    }
}