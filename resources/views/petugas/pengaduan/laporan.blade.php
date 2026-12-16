@if(isset($exportPdf) && $exportPdf)

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan SIPMAS</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 18px;
        }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
        }

        .header h2 {
            margin: 4px 0;
            font-size: 13px;
        }

        .header p {
            margin: 3px 0;
            font-size: 10px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .summary td {
            border: 1px solid #999;
            padding: 7px;
            text-align: center;
        }

        .summary-number {
            display: block;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: #1d4ed8;
            color: white;
            border: 1px solid #222;
            padding: 5px;
            text-align: center;
        }

        .table td {
            border: 1px solid #999;
            padding: 4px;
            vertical-align: top;
        }

        .center {
            text-align: center;
        }

        .rekap-title {
            margin-top: 18px;
            margin-bottom: 7px;
            font-size: 12px;
            font-weight: bold;
        }

        .rekap {
            width: 45%;
            border-collapse: collapse;
        }

        .rekap th {
            background: #e5e7eb;
            border: 1px solid #999;
            padding: 5px;
        }

        .rekap td {
            border: 1px solid #999;
            padding: 5px;
        }

        .footer {
            margin-top: 15px;
            text-align: right;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <div class="header">

        <h1>LAPORAN PENGADUAN MASYARAKAT</h1>

        <h2>
            SISTEM INFORMASI PENGADUAN MASYARAKAT
        </h2>

        <p>
            SIPMAS
        </p>

        <p>
            Periode: {{ $periode }}
        </p>

    </div>


    <table class="summary">

        <tr>

            <td>
                <span class="summary-number">
                    {{ $total }}
                </span>
                Total Pengaduan
            </td>

            <td>
                <span class="summary-number">
                    {{ $diajukan }}
                </span>
                Diajukan
            </td>

            <td>
                <span class="summary-number">
                    {{ $diproses }}
                </span>
                Diproses
            </td>

            <td>
                <span class="summary-number">
                    {{ $selesai }}
                </span>
                Selesai
            </td>

            <td>
                <span class="summary-number">
                    {{ $ditolak }}
                </span>
                Ditolak
            </td>

        </tr>

    </table>


    <table class="table">

        <thead>

            <tr>

                <th width="3%">No</th>
                <th width="8%">Nomor Tiket</th>
                <th width="7%">Tanggal</th>
                <th width="10%">Nama Pelapor</th>
                <th width="9%">NIK</th>
                <th width="9%">Kategori</th>
                <th width="11%">Judul</th>
                <th width="17%">Uraian</th>
                <th width="10%">Lokasi</th>
                <th width="8%">Status</th>
                <th width="8%">Prioritas</th>

            </tr>

        </thead>

        <tbody>

            @forelse($laporan as $item)

                <tr>

                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->no_tiket ?? '-' }}
                    </td>

                    <td class="center">

                        @if(!empty($item->tgl_pengaduan))

                            {{ date(
                                'd/m/Y',
                                strtotime($item->tgl_pengaduan)
                            ) }}

                        @else

                            -

                        @endif

                    </td>

                    <td>
                        {{ $item->nama_lengkap ?? '-' }}
                    </td>

                    <td>
                        {{ $item->nik ?? '-' }}
                    </td>

                    <td>
                        {{ $item->nama_kategori ?? '-' }}
                    </td>

                    <td>
                        {{ $item->judul ?? '-' }}
                    </td>

                    <td>
                        {{ $item->uraian ?? '-' }}
                    </td>

                    <td>
                        {{ $item->lokasi_kejadian ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $item->status ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $item->prioritas ?? '-' }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="11"
                        class="center"
                    >
                        Tidak ada data pengaduan.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>


    <div class="rekap-title">
        Rekap Pengaduan Per Kategori
    </div>

    <table class="rekap">

        <thead>

            <tr>

                <th width="15%">No</th>
                <th>Kategori</th>
                <th width="25%">Jumlah</th>

            </tr>

        </thead>

        <tbody>

            @forelse($rekapKategori as $item)

                <tr>

                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item->nama_kategori }}
                    </td>

                    <td class="center">
                        {{ $item->jumlah }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="3"
                        class="center"
                    >
                        Tidak ada data.
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>


    <div class="footer">

        Dicetak pada:
        {{ now()->format('d/m/Y H:i') }}

    </div>

</body>
</html>


@else

@extends('layouts.petugas.petugas')

@section('content')

<div class="p-6">

    {{-- HEADER --}}

    <div class="mb-6">

        <h1 class="text-2xl font-bold text-gray-800">
            Laporan Pengaduan
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola, lihat dan ekspor laporan pengaduan masyarakat.
        </p>

    </div>


    {{-- FORM FILTER DAN EXPORT --}}

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

        <form
            action="{{ route('petugas.laporan.export') }}"
            method="GET"
        >

            {{-- FILTER --}}

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

                {{-- DARI TANGGAL --}}

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Dari Tanggal
                    </label>

                    <input
                        type="date"
                        name="dari_tanggal"
                        value="{{ $dariTanggal ?? '' }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500"
                    >

                </div>


                {{-- SAMPAI TANGGAL --}}

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Sampai Tanggal
                    </label>

                    <input
                        type="date"
                        name="sampai_tanggal"
                        value="{{ $sampaiTanggal ?? '' }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500"
                    >

                </div>


                {{-- KATEGORI --}}

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Kategori
                    </label>

                    <select
                        name="kategori"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500"
                    >

                        <option value="">
                            Semua Kategori
                        </option>

                        @foreach($daftarKategori as $kategori)

                            <option
                                value="{{ $kategori->id_kategori }}"
                                {{ ($kategoriTerpilih ?? '') == $kategori->id_kategori ? 'selected' : '' }}
                            >
                                {{ $kategori->nama_kategori }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- STATUS --}}

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option
                            value="diajukan"
                            {{ ($statusTerpilih ?? '') == 'diajukan' ? 'selected' : '' }}
                        >
                            Diajukan
                        </option>

                        <option
                            value="diproses"
                            {{ ($statusTerpilih ?? '') == 'diproses' ? 'selected' : '' }}
                        >
                            Diproses
                        </option>

                        <option
                            value="selesai"
                            {{ ($statusTerpilih ?? '') == 'selesai' ? 'selected' : '' }}
                        >
                            Selesai
                        </option>

                        <option
                            value="ditolak"
                            {{ ($statusTerpilih ?? '') == 'ditolak' ? 'selected' : '' }}
                        >
                            Ditolak
                        </option>

                    </select>

                </div>

            </div>


            {{-- JENIS LAPORAN --}}

            <div class="mt-5">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jenis Laporan
                </label>

                <select
                    name="jenis_laporan"
                    class="w-full md:w-1/2 rounded-lg border border-gray-300 px-3 py-2.5"
                >

                    <option
                        value="semua"
                        {{ ($jenisLaporan ?? 'semua') == 'semua' ? 'selected' : '' }}
                    >
                        Semua Pengaduan
                    </option>

                    <option
                        value="diajukan"
                        {{ ($jenisLaporan ?? '') == 'diajukan' ? 'selected' : '' }}
                    >
                        Pengaduan Diajukan
                    </option>

                    <option
                        value="diproses"
                        {{ ($jenisLaporan ?? '') == 'diproses' ? 'selected' : '' }}
                    >
                        Pengaduan Diproses
                    </option>

                    <option
                        value="selesai"
                        {{ ($jenisLaporan ?? '') == 'selesai' ? 'selected' : '' }}
                    >
                        Pengaduan Selesai
                    </option>

                    <option
                        value="ditolak"
                        {{ ($jenisLaporan ?? '') == 'ditolak' ? 'selected' : '' }}
                    >
                        Pengaduan Ditolak
                    </option>

                </select>

            </div>


            {{-- FORMAT EXPORT --}}

            <div class="mt-6">

                <label class="block text-sm font-medium text-gray-700 mb-3">
                    Format Laporan
                </label>


                <div class="flex flex-wrap gap-4">

                    {{-- PDF --}}

                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="format"
                            value="pdf"
                            checked
                            class="peer sr-only"
                        >

                        <div class="w-52 rounded-xl border-2 border-gray-200 bg-white p-4 transition peer-checked:border-red-500 peer-checked:bg-red-50">

                            <div class="flex items-center gap-3">

                                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-red-100">

                                    <span class="font-bold text-red-600">
                                        PDF
                                    </span>

                                </div>

                                <div>

                                    <p class="font-semibold text-gray-800">
                                        PDF
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        Download dokumen PDF
                                    </p>

                                </div>

                            </div>

                        </div>

                    </label>


                    {{-- EXCEL --}}

                    <label class="cursor-pointer">

                        <input
                            type="radio"
                            name="format"
                            value="excel"
                            class="peer sr-only"
                        >

                        <div class="w-52 rounded-xl border-2 border-gray-200 bg-white p-4 transition peer-checked:border-green-500 peer-checked:bg-green-50">

                            <div class="flex items-center gap-3">

                                <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-green-100">

                                    <span class="font-bold text-green-600">
                                        XLS
                                    </span>

                                </div>

                                <div>

                                    <p class="font-semibold text-gray-800">
                                        Excel
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        Download file Excel
                                    </p>

                                </div>

                            </div>

                        </div>

                    </label>

                </div>

            </div>


            {{-- BUTTON --}}

            <div class="flex flex-wrap gap-3 mt-6">

                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white hover:bg-blue-700"
                >

                    <span>
                        Ekspor Laporan
                    </span>

                </button>


                <a
                    href="{{ route('petugas.pengaduan.laporan') }}"
                    class="inline-flex items-center rounded-lg bg-gray-100 px-5 py-2.5 font-semibold text-gray-700 hover:bg-gray-200"
                >
                    Reset
                </a>

            </div>

        </form>

    </div>


    {{-- RINGKASAN --}}

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">

        {{-- TOTAL --}}

        <div class="bg-white rounded-xl border border-gray-200 p-5">

            <p class="text-sm text-gray-500">
                Total Pengaduan
            </p>

            <p class="mt-1 text-2xl font-bold text-gray-800">
                {{ $total }}
            </p>

        </div>


        {{-- DIAJUKAN --}}

        <div class="bg-white rounded-xl border border-gray-200 p-5">

            <p class="text-sm text-gray-500">
                Diajukan
            </p>

            <p class="mt-1 text-2xl font-bold text-blue-600">
                {{ $diajukan }}
            </p>

        </div>


        {{-- DIPROSES --}}

        <div class="bg-white rounded-xl border border-gray-200 p-5">

            <p class="text-sm text-gray-500">
                Diproses
            </p>

            <p class="mt-1 text-2xl font-bold text-yellow-600">
                {{ $diproses }}
            </p>

        </div>


        {{-- SELESAI --}}

        <div class="bg-white rounded-xl border border-gray-200 p-5">

            <p class="text-sm text-gray-500">
                Selesai
            </p>

            <p class="mt-1 text-2xl font-bold text-green-600">
                {{ $selesai }}
            </p>

        </div>


        {{-- DITOLAK --}}

        <div class="bg-white rounded-xl border border-gray-200 p-5">

            <p class="text-sm text-gray-500">
                Ditolak
            </p>

            <p class="mt-1 text-2xl font-bold text-red-600">
                {{ $ditolak }}
            </p>

        </div>

    </div>


    {{-- PRATINJAU LAPORAN --}}

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-6">

        <div class="border-b border-gray-200 p-5">

            <h2 class="text-lg font-semibold text-gray-800">
                Pratinjau Laporan
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Periode: {{ $periode }}
            </p>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-4 py-3 text-left">
                            No
                        </th>

                        <th class="px-4 py-3 text-left">
                            Nomor Tiket
                        </th>

                        <th class="px-4 py-3 text-left">
                            Tanggal
                        </th>

                        <th class="px-4 py-3 text-left">
                            Nama Pelapor
                        </th>

                        <th class="px-4 py-3 text-left">
                            Kategori
                        </th>

                        <th class="px-4 py-3 text-left">
                            Judul
                        </th>

                        <th class="px-4 py-3 text-left">
                            Status
                        </th>

                        <th class="px-4 py-3 text-left">
                            Prioritas
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse($laporan as $item)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-3 font-medium">
                                {{ $item->no_tiket ?? '-' }}
                            </td>

                            <td class="px-4 py-3">

                                @if(!empty($item->tgl_pengaduan))

                                    {{ date(
                                        'd/m/Y',
                                        strtotime($item->tgl_pengaduan)
                                    ) }}

                                @else

                                    -

                                @endif

                            </td>

                            <td class="px-4 py-3">
                                {{ $item->nama_lengkap ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->nama_kategori ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->judul ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->status ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->prioritas ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="px-4 py-10 text-center text-gray-500"
                            >
                                Belum ada data pengaduan.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- REKAP KATEGORI --}}

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">

        <div class="border-b border-gray-200 p-5">

            <h2 class="text-lg font-semibold text-gray-800">
                Rekap Pengaduan Per Kategori
            </h2>

        </div>


        <div class="p-5 overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-4 py-3 text-left">
                            No
                        </th>

                        <th class="px-4 py-3 text-left">
                            Kategori
                        </th>

                        <th class="px-4 py-3 text-left">
                            Jumlah
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($rekapKategori as $item)

                        <tr class="border-b border-gray-100">

                            <td class="px-4 py-3">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->nama_kategori }}
                            </td>

                            <td class="px-4 py-3 font-semibold">
                                {{ $item->jumlah }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="3"
                                class="px-4 py-8 text-center text-gray-500"
                            >
                                Belum ada data kategori.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

@endif