<?php

namespace App\Http\Controllers\Petugas;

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
     * =====================================================
     * HALAMAN LAPORAN
     * =====================================================
     */
    public function index(Request $request)
    {
        $data = $this->getDataLaporan($request);

        return view(
            'petugas.pengaduan.laporan',
            array_merge(
                $data,
                [
                    'exportPdf' => false,
                ]
            )
        );
    }


    /**
     * =====================================================
     * EXPORT PDF / EXCEL
     * =====================================================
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
        | Ambil data sesuai filter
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
                'petugas.pengaduan.laporan',
                $pdfData
            );


            $pdf->setPaper(
                'A4',
                'landscape'
            );


            $tanggal = now()->format('Y-m-d');


            return $pdf->download(
                'Laporan_SIPMAS_' .
                $tanggal .
                '.pdf'
            );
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
            ->route(
                'petugas.pengaduan.laporan'
            )
            ->with(
                'error',
                'Format laporan tidak valid.'
            );
    }


    /**
     * =====================================================
     * AMBIL DATA LAPORAN DARI DATABASE
     * =====================================================
     */
    private function getDataLaporan(
        Request $request
    ) {

        /*
        |--------------------------------------------------------------------------
        | Query utama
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
        | FILTER TANGGAL MULAI
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled(
                'dari_tanggal'
            )
        ) {

            $query->whereDate(
                'pengaduan.tgl_pengaduan',
                '>=',
                $request->dari_tanggal
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL SELESAI
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled(
                'sampai_tanggal'
            )
        ) {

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

        if (
            $request->filled(
                'kategori'
            )
        ) {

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

        if (
            $request->filled(
                'status'
            )
        ) {

            $query->where(
                'pengaduan.status',
                $request->status
            );
        }


        /*
        |--------------------------------------------------------------------------
        | JENIS LAPORAN
        |
        | Jika user memilih jenis laporan tertentu,
        | otomatis filter berdasarkan status.
        |--------------------------------------------------------------------------
        */

        $jenisLaporan =
            $request->get(
                'jenis_laporan',
                'semua'
            );


        if (
            $jenisLaporan !== 'semua' &&
            !$request->filled('status')
        ) {

            $statusJenis = [
                'diajukan',
                'diproses',
                'selesai',
                'ditolak',
            ];


            if (
                in_array(
                    $jenisLaporan,
                    $statusJenis
                )
            ) {

                $query->where(
                    'pengaduan.status',
                    $jenisLaporan
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | EKSEKUSI QUERY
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
        | Alias untuk Blade
        |--------------------------------------------------------------------------
        */

        $laporan = $pengaduan;


        /*
        |--------------------------------------------------------------------------
        | DAFTAR KATEGORI
        |--------------------------------------------------------------------------
        */

        $daftarKategori = DB::table(
            'kategori'
        )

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
        | DIAJUKAN
        |--------------------------------------------------------------------------
        */

        $diajukan = $pengaduan

            ->filter(function ($item) {

                return strtolower(
                    trim(
                        (string) (
                            $item->status
                            ?? ''
                        )
                    )
                ) === 'diajukan';
            })

            ->count();


        /*
        |--------------------------------------------------------------------------
        | DIPROSES
        |--------------------------------------------------------------------------
        */

        $diproses = $pengaduan

            ->filter(function ($item) {

                return strtolower(
                    trim(
                        (string) (
                            $item->status
                            ?? ''
                        )
                    )
                ) === 'diproses';
            })

            ->count();


        /*
        |--------------------------------------------------------------------------
        | SELESAI
        |--------------------------------------------------------------------------
        */

        $selesai = $pengaduan

            ->filter(function ($item) {

                return strtolower(
                    trim(
                        (string) (
                            $item->status
                            ?? ''
                        )
                    )
                ) === 'selesai';
            })

            ->count();


        /*
        |--------------------------------------------------------------------------
        | DITOLAK
        |--------------------------------------------------------------------------
        */

        $ditolak = $pengaduan

            ->filter(function ($item) {

                return strtolower(
                    trim(
                        (string) (
                            $item->status
                            ?? ''
                        )
                    )
                ) === 'ditolak';
            })

            ->count();


        /*
        |--------------------------------------------------------------------------
        | DITERUSKAN
        |--------------------------------------------------------------------------
        */

        $diteruskan = $pengaduan

            ->filter(function ($item) {

                return strtolower(
                    trim(
                        (string) (
                            $item->status
                            ?? ''
                        )
                    )
                ) === 'diteruskan';
            })

            ->count();


        /*
        |--------------------------------------------------------------------------
        | DIVERIFIKASI
        |--------------------------------------------------------------------------
        */

        $diverifikasi = $pengaduan

            ->filter(function ($item) {

                return strtolower(
                    trim(
                        (string) (
                            $item->status
                            ?? ''
                        )
                    )
                ) === 'diverifikasi';
            })

            ->count();


        /*
        |--------------------------------------------------------------------------
        | REKAP PER KATEGORI
        |--------------------------------------------------------------------------
        */

        $rekapKategori = $pengaduan

            ->groupBy(function ($item) {

                return $item->id_kategori
                    ?? 0;
            })

            ->map(function ($items) {

                $first =
                    $items->first();


                return (object) [

                    'id_kategori' =>
                        $first->id_kategori
                        ?? 0,

                    'nama_kategori' =>
                        $first->nama_kategori
                        ?? 'Tanpa Kategori',

                    'jumlah' =>
                        $items->count(),

                ];
            })

            ->values();


        /*
        |--------------------------------------------------------------------------
        | PERIODE
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled(
                'dari_tanggal'
            ) &&
            $request->filled(
                'sampai_tanggal'
            )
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
            $request->filled(
                'dari_tanggal'
            )
        ) {

            $periode =
                'Mulai '
                .
                date(
                    'd/m/Y',
                    strtotime(
                        $request->dari_tanggal
                    )
                );

        } elseif (
            $request->filled(
                'sampai_tanggal'
            )
        ) {

            $periode =
                'Sampai '
                .
                date(
                    'd/m/Y',
                    strtotime(
                        $request->sampai_tanggal
                    )
                );

        } else {

            $periode =
                'Semua Periode';
        }


        /*
        |--------------------------------------------------------------------------
        | RETURN SEMUA DATA KE BLADE
        |--------------------------------------------------------------------------
        */

        return [

            'laporan' =>
                $laporan,

            'pengaduan' =>
                $pengaduan,

            'daftarKategori' =>
                $daftarKategori,

            'total' =>
                $total,

            'diajukan' =>
                $diajukan,

            'diproses' =>
                $diproses,

            'selesai' =>
                $selesai,

            'ditolak' =>
                $ditolak,

            'diteruskan' =>
                $diteruskan,

            'diverifikasi' =>
                $diverifikasi,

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

            'jenisLaporan' =>
                $jenisLaporan,

        ];
    }


    /**
     * =====================================================
     * EXPORT EXCEL
     * =====================================================
     */
    private function exportExcel(
        $pengaduan,
        $periode
    ) {

        /*
        |--------------------------------------------------------------------------
        | Buat Spreadsheet
        |--------------------------------------------------------------------------
        */

        $spreadsheet =
            new Spreadsheet();


        $sheet =
            $spreadsheet
                ->getActiveSheet();


        $sheet->setTitle(
            'Laporan SIPMAS'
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
            'SIPMAS - Sistem Informasi Pengaduan Masyarakat'
        );


        $sheet->setCellValue(
            'A3',
            'Periode: ' . $periode
        );


        /*
        |--------------------------------------------------------------------------
        | HEADER TABEL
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
                !empty(
                    $item->tgl_pengaduan
                )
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
                $item->sumber_pengaduan
                    ?? $item->sumber
                    ?? '-'
            );


            $sheet->setCellValue(
                'K' . $row,
                $item->status
                    ?? '-'
            );


            $sheet->setCellValue(
                'L' . $row,
                $item->prioritas
                    ?? '-'
            );


            $row++;
        }


        /*
        |--------------------------------------------------------------------------
        | MERGE JUDUL
        |--------------------------------------------------------------------------
        */

        $sheet->mergeCells(
            'A1:L1'
        );

        $sheet->mergeCells(
            'A2:L2'
        );

        $sheet->mergeCells(
            'A3:L3'
        );


        /*
        |--------------------------------------------------------------------------
        | STYLE JUDUL
        |--------------------------------------------------------------------------
        */

        $sheet
            ->getStyle('A1:L1')
            ->getFont()
            ->setBold(true)
            ->setSize(16);


        $sheet
            ->getStyle('A2:L3')
            ->getFont()
            ->setBold(true);


        /*
        |--------------------------------------------------------------------------
        | STYLE HEADER
        |--------------------------------------------------------------------------
        */

        $sheet
            ->getStyle('A5:L5')
            ->getFont()
            ->setBold(true);


        $sheet
            ->getStyle('A5:L5')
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
            range('A', 'L')
            as $column
        ) {

            $sheet
                ->getColumnDimension(
                    $column
                )
                ->setAutoSize(true);
        }


        /*
        |--------------------------------------------------------------------------
        | WRAP TEXT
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
        | FREEZE HEADER
        |--------------------------------------------------------------------------
        */

        $sheet->freezePane(
            'A6'
        );


        /*
        |--------------------------------------------------------------------------
        | NAMA FILE
        |--------------------------------------------------------------------------
        */

        $filename =
            'Laporan_SIPMAS_' .
            now()->format(
                'Y-m-d_H-i-s'
            ) .
            '.xlsx';


        /*
        |--------------------------------------------------------------------------
        | BUAT FILE
        |--------------------------------------------------------------------------
        */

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


        /*
        |--------------------------------------------------------------------------
        | DOWNLOAD
        |--------------------------------------------------------------------------
        */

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