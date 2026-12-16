<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class LaporanController extends Controller
{
    /**
     * =========================================================
     * HALAMAN LAPORAN PIMPINAN
     * =========================================================
     */
    public function index(Request $request)
    {
        $data = $this->getDataLaporan($request);

        return view(
            'pimpinan.laporan',
            array_merge($data, [
                'exportPdf' => false,
            ])
        );
    }


    /**
     * =========================================================
     * EXPORT PDF / EXCEL
     * =========================================================
     */
    public function export(Request $request)
    {
        $format = strtolower(
            trim(
                $request->get('format', 'pdf')
            )
        );

        /*
        |--------------------------------------------------------------------------
        | Ambil data berdasarkan filter
        |--------------------------------------------------------------------------
        */
        $data = $this->getDataLaporan($request);


        /*
        |--------------------------------------------------------------------------
        | EXPORT PDF
        |--------------------------------------------------------------------------
        */
        if ($format === 'pdf') {

            $pdfData = array_merge(
                $data,
                [
                    'exportPdf' => true,
                ]
            );

            $pdf = Pdf::loadView(
                'pimpinan.laporan',
                $pdfData
            );

            $pdf->setPaper(
                'A4',
                'landscape'
            );

            $filename =
                'Laporan_Pimpinan_SIPMAS_' .
                now()->format('Y-m-d_H-i-s') .
                '.pdf';

            return $pdf->download($filename);
        }


        /*
        |--------------------------------------------------------------------------
        | EXPORT EXCEL
        |--------------------------------------------------------------------------
        */
        if ($format === 'excel') {

            return $this->exportExcel(
                $data['pengaduan'],
                $data['periode']
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FORMAT TIDAK VALID
        |--------------------------------------------------------------------------
        */
        return redirect()
            ->route('pimpinan.laporan')
            ->with(
                'error',
                'Format laporan tidak valid.'
            );
    }


    /**
     * =========================================================
     * AMBIL DATA DARI DATABASE
     * =========================================================
     */
    private function getDataLaporan(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | QUERY PENGADUAN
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
        | FILTER DARI TANGGAL
        |--------------------------------------------------------------------------
        */
        if ($request->filled('dari_tanggal')) {

            $query->whereDate(
                'pengaduan.tgl_pengaduan',
                '>=',
                $request->dari_tanggal
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER SAMPAI TANGGAL
        |--------------------------------------------------------------------------
        */
        if ($request->filled('sampai_tanggal')) {

            $query->whereDate(
                'pengaduan.tgl_pengaduan',
                '<=',
                $request->sampai_tanggal
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER KATEGORI
        |--------------------------------------------------------------------------
        */
        if ($request->filled('kategori')) {

            $query->where(
                'pengaduan.id_kategori',
                $request->kategori
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */
        if ($request->filled('status')) {

            $query->where(
                'pengaduan.status',
                $request->status
            );
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA
        |--------------------------------------------------------------------------
        */
        $pengaduan = $query

            ->orderBy(
                'pengaduan.tgl_pengaduan',
                'desc'
            )

            ->get();


        /*
        |--------------------------------------------------------------------------
        | DAFTAR KATEGORI
        |--------------------------------------------------------------------------
        */
        $daftarKategori = DB::table('kategori')
            ->orderBy(
                'nama_kategori',
                'asc'
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | TOTAL
        |--------------------------------------------------------------------------
        */
        $total = $pengaduan->count();


        /*
        |--------------------------------------------------------------------------
        | HITUNG STATUS
        |--------------------------------------------------------------------------
        */
        $dihitungStatus = function ($data, $status) {

            return $data
                ->filter(function ($item) use ($status) {

                    return strtolower(
                        trim(
                            (string) (
                                $item->status ?? ''
                            )
                        )
                    ) === strtolower($status);

                })
                ->count();
        };


        $diterima = $dihitungStatus(
            $pengaduan,
            'diterima'
        );

        $diajukan = $dihitungStatus(
            $pengaduan,
            'diajukan'
        );

        $diverifikasi = $dihitungStatus(
            $pengaduan,
            'diverifikasi'
        );

        $diproses = $dihitungStatus(
            $pengaduan,
            'diproses'
        );

        $selesai = $dihitungStatus(
            $pengaduan,
            'selesai'
        );

        $ditolak = $dihitungStatus(
            $pengaduan,
            'ditolak'
        );

        $diteruskan = $dihitungStatus(
            $pengaduan,
            'diteruskan'
        );


        /*
        |--------------------------------------------------------------------------
        | REKAP PER KATEGORI
        |--------------------------------------------------------------------------
        */
        $rekapKategori = $pengaduan

            ->groupBy(function ($item) {

                return $item->id_kategori ?? 0;
            })

            ->map(function ($items) {

                $first = $items->first();

                return (object) [

                    'id_kategori' =>
                        $first->id_kategori ?? 0,

                    'nama_kategori' =>
                        $first->nama_kategori
                        ?? 'Tanpa Kategori',

                    'masuk' =>
                        $items->count(),

                    'selesai' =>
                        $items
                            ->filter(function ($item) {

                                return strtolower(
                                    trim(
                                        (string) (
                                            $item->status ?? ''
                                        )
                                    )
                                ) === 'selesai';
                            })
                            ->count(),

                    'ditolak' =>
                        $items
                            ->filter(function ($item) {

                                return strtolower(
                                    trim(
                                        (string) (
                                            $item->status ?? ''
                                        )
                                    )
                                ) === 'ditolak';
                            })
                            ->count(),

                ];
            })

            ->values();


        /*
        |--------------------------------------------------------------------------
        | PERIODE
        |--------------------------------------------------------------------------
        */
        if (
            $request->filled('dari_tanggal') &&
            $request->filled('sampai_tanggal')
        ) {

            $periode =
                date(
                    'd/m/Y',
                    strtotime(
                        $request->dari_tanggal
                    )
                )
                .
                ' - '
                .
                date(
                    'd/m/Y',
                    strtotime(
                        $request->sampai_tanggal
                    )
                );

        } elseif (
            $request->filled('dari_tanggal')
        ) {

            $periode =
                'Mulai ' .
                date(
                    'd/m/Y',
                    strtotime(
                        $request->dari_tanggal
                    )
                );

        } elseif (
            $request->filled('sampai_tanggal')
        ) {

            $periode =
                'Sampai ' .
                date(
                    'd/m/Y',
                    strtotime(
                        $request->sampai_tanggal
                    )
                );

        } else {

            $periode = 'Semua Periode';
        }


        /*
        |--------------------------------------------------------------------------
        | RETURN
        |--------------------------------------------------------------------------
        */
        return [

            'pengaduan' =>
                $pengaduan,

            'laporan' =>
                $pengaduan,

            'daftarKategori' =>
                $daftarKategori,

            'total' =>
                $total,

            'diterima' =>
                $diterima,

            'diajukan' =>
                $diajukan,

            'diverifikasi' =>
                $diverifikasi,

            'diproses' =>
                $diproses,

            'selesai' =>
                $selesai,

            'ditolak' =>
                $ditolak,

            'diteruskan' =>
                $diteruskan,

            'rekapKategori' =>
                $rekapKategori,

            'periode' =>
                $periode,

            'dariTanggal' =>
                $request->dari_tanggal,

            'sampaiTanggal' =>
                $request->sampai_tanggal,

            'kategoriTerpilih' =>
                $request->kategori,

            'statusTerpilih' =>
                $request->status,

        ];
    }


    /**
     * =========================================================
     * EXPORT EXCEL
     * =========================================================
     */
    private function exportExcel(
        $pengaduan,
        $periode
    ) {

        $spreadsheet =
            new Spreadsheet();

        $sheet =
            $spreadsheet->getActiveSheet();

        $sheet->setTitle(
            'Laporan Pimpinan'
        );


        /*
        |--------------------------------------------------------------------------
        | JUDUL
        |--------------------------------------------------------------------------
        */
        $sheet->setCellValue(
            'A1',
            'LAPORAN PENGADUAN MASYARAKAT'
        );

        $sheet->setCellValue(
            'A2',
            'SIPMAS - Laporan Pimpinan'
        );

        $sheet->setCellValue(
            'A3',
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
            'Status',
            'Prioritas',

        ];


        $row = 5;


        foreach (
            $headers
            as $column => $header
        ) {

            $columnLetter =
                Coordinate::stringFromColumnIndex(
                    $column + 1
                );

            $sheet->setCellValue(
                $columnLetter . $row,
                $header
            );
        }


        /*
        |--------------------------------------------------------------------------
        | DATA
        |--------------------------------------------------------------------------
        */
        $row = 6;


        foreach (
            $pengaduan
            as $index => $item
        ) {

            $sheet->setCellValue(
                'A' . $row,
                $index + 1
            );

            $sheet->setCellValue(
                'B' . $row,
                $item->no_tiket
                    ?? $item->nomor_tiket
                    ?? '-'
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
                $item->nama_lengkap
                    ?? '-'
            );

            $sheet->setCellValue(
                'E' . $row,
                $item->nik
                    ?? '-'
            );

            $sheet->setCellValue(
                'F' . $row,
                $item->nama_kategori
                    ?? '-'
            );

            $sheet->setCellValue(
                'G' . $row,
                $item->judul
                    ?? '-'
            );

            $sheet->setCellValue(
                'H' . $row,
                $item->uraian
                    ?? '-'
            );

            $sheet->setCellValue(
                'I' . $row,
                $item->lokasi_kejadian
                    ?? $item->lokasi
                    ?? '-'
            );

            $sheet->setCellValue(
                'J' . $row,
                $item->status
                    ?? '-'
            );

            $sheet->setCellValue(
                'K' . $row,
                $item->prioritas
                    ?? '-'
            );

            $row++;
        }


        /*
        |--------------------------------------------------------------------------
        | MERGE
        |--------------------------------------------------------------------------
        */
        $sheet->mergeCells('A1:K1');
        $sheet->mergeCells('A2:K2');
        $sheet->mergeCells('A3:K3');


        /*
        |--------------------------------------------------------------------------
        | STYLE
        |--------------------------------------------------------------------------
        */
        $sheet
            ->getStyle('A1:K1')
            ->getFont()
            ->setBold(true)
            ->setSize(16);


        $sheet
            ->getStyle('A2:K3')
            ->getFont()
            ->setBold(true);


        $sheet
            ->getStyle('A5:K5')
            ->getFont()
            ->setBold(true);


        $sheet
            ->getStyle('A5:K5')
            ->getAlignment()
            ->setHorizontal(
                Alignment::HORIZONTAL_CENTER
            );


        /*
        |--------------------------------------------------------------------------
        | AUTO SIZE
        |--------------------------------------------------------------------------
        */
        foreach (
            range('A', 'K')
            as $column
        ) {

            $sheet
                ->getColumnDimension($column)
                ->setAutoSize(true);
        }


        /*
        |--------------------------------------------------------------------------
        | WRAP URAIAN
        |--------------------------------------------------------------------------
        */
        if ($row > 6) {

            $sheet
                ->getStyle(
                    'H6:H' . ($row - 1)
                )
                ->getAlignment()
                ->setWrapText(true);
        }


        /*
        |--------------------------------------------------------------------------
        | FREEZE
        |--------------------------------------------------------------------------
        */
        $sheet->freezePane('A6');


        /*
        |--------------------------------------------------------------------------
        | FILE
        |--------------------------------------------------------------------------
        */
        $filename =
            'Laporan_Pimpinan_SIPMAS_' .
            now()->format(
                'Y-m-d_H-i-s'
            ) .
            '.xlsx';


        $writer =
            new Xlsx(
                $spreadsheet
            );


        ob_start();

        $writer->save(
            'php://output'
        );

        $content =
            ob_get_clean();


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