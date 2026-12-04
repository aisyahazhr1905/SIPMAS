@extends('petugas.petugas')

@section('title', 'Arsip Pengaduan - SIPMAS')

@section('breadcrumb')
    <strong>Arsip Pengaduan</strong>
@endsection

@push('styles')
<style>
    /* =========================================================
       ARSIP PENGADUAN
       Tampilan mengikuti desain SIPMAS Petugas
    ========================================================= */

    .arsip-page {
        width: 100%;
    }

    .arsip-heading {
        margin-bottom: 20px;
    }

    .arsip-heading h1 {
        margin: 0 0 4px;
        color: #243b53;
        font-size: 28px;
        font-weight: 700;
        line-height: 1.25;
    }

    .arsip-heading p {
        margin: 0;
        color: #7890a6;
        font-size: 14px;
    }

    /* FILTER */

    .arsip-filter-card {
        background: #ffffff;
        border: 1px solid #dfe7ef;
        border-radius: 9px;
        padding: 14px;
        margin-bottom: 14px;
    }

    .arsip-filter {
        display: grid;
        grid-template-columns: minmax(280px, 1fr) 180px 180px 180px;
        gap: 10px;
    }

    .arsip-input,
    .arsip-select {
        width: 100%;
        height: 44px;
        border: 1px solid #d7e1ea;
        border-radius: 7px;
        background: #ffffff;
        color: #334e68;
        font-size: 13px;
        padding: 0 14px;
        outline: none;
    }

    .arsip-input {
        padding-left: 38px;
    }

    .arsip-input-wrap {
        position: relative;
    }

    .arsip-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #8ca0b3;
        font-size: 14px;
        pointer-events: none;
    }

    .arsip-input:focus,
    .arsip-select:focus {
        border-color: #3b7db5;
        box-shadow: 0 0 0 2px rgba(59, 125, 181, 0.08);
    }

    /* TABLE CARD */

    .arsip-table-card {
        background: #ffffff;
        border: 1px solid #dfe7ef;
        border-radius: 9px;
        overflow: hidden;
    }

    .arsip-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .arsip-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .arsip-table thead th {
        height: 44px;
        padding: 0 12px;
        background: #f8fafc;
        border-bottom: 1px solid #dfe7ef;
        color: #71859a;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .3px;
        white-space: nowrap;
    }

    .arsip-table tbody td {
        height: 48px;
        padding: 0 12px;
        border-bottom: 1px solid #e5ebf1;
        color: #334e68;
        font-size: 13px;
        vertical-align: middle;
        white-space: nowrap;
    }

    .arsip-table tbody tr:last-child td {
        border-bottom: none;
    }

    .arsip-table tbody tr:hover {
        background: #fbfdff;
    }

    .arsip-ticket {
        color: #2e6ea5;
        font-weight: 700;
    }

    .arsip-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 61px;
        padding: 5px 10px;
        border-radius: 14px;
        font-size: 11px;
        font-weight: 700;
    }

    .arsip-status.selesai {
        background: #d9f2e3;
        color: #258057;
    }

    .arsip-status.ditolak {
        background: #ffdede;
        color: #d24e55;
    }

    .arsip-rating {
        color: #e5a51b;
        font-size: 14px;
        letter-spacing: 1px;
    }

    .arsip-rating-empty {
        color: #8fa0af;
        font-size: 13px;
    }

    .arsip-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 29px;
        min-width: 53px;
        padding: 0 12px;
        border: 1px solid #b9cee0;
        border-radius: 6px;
        background: #ffffff;
        color: #2f6595;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .arsip-view:hover {
        background: #eef5fb;
        border-color: #8fb1cf;
    }

    /* EMPTY */

    .arsip-empty {
        text-align: center;
        padding: 45px 20px !important;
        color: #8a9bac !important;
    }

    /* FOOTER TABLE */

    .arsip-table-footer {
        min-height: 54px;
        padding: 0 12px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 6px;
        border-top: 1px solid #e5ebf1;
        background: #ffffff;
    }

    .arsip-total {
        margin-right: 8px;
        color: #8294a6;
        font-size: 12px;
    }

    .arsip-page-btn {
        width: 30px;
        height: 30px;
        border: 1px solid #cbd8e4;
        border-radius: 6px;
        background: #ffffff;
        color: #71859a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        text-decoration: none;
    }

    .arsip-page-btn:hover {
        background: #f2f7fb;
    }

    .arsip-page-btn.active {
        background: #356fa4;
        border-color: #356fa4;
        color: #ffffff;
    }

    /* INFO */

    .arsip-info {
        margin-top: 12px;
        min-height: 40px;
        padding: 10px 14px;
        border: 1px solid #c7def5;
        background: #edf6ff;
        border-radius: 7px;
        color: #2d6ca5;
        font-size: 12px;
        display: flex;
        align-items: center;
    }

    .arsip-info-icon {
        margin-right: 7px;
        font-size: 14px;
    }

    .arsip-info strong {
        font-weight: 700;
    }

    /* RESPONSIVE */

    @media (max-width: 1100px) {
        .arsip-filter {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 700px) {
        .arsip-heading h1 {
            font-size: 24px;
        }

        .arsip-filter {
            grid-template-columns: 1fr;
        }

        .arsip-table-footer {
            justify-content: center;
            flex-wrap: wrap;
            padding: 10px;
        }
    }
</style>
@endpush


@section('content')

<div class="arsip-page">

    {{-- JUDUL --}}

    <div class="arsip-heading">

        <h1>
            Arsip Pengaduan
        </h1>

        <p>
            Pengaduan yang sudah selesai atau ditolak. Hanya dapat dilihat.
        </p>

    </div>


    {{-- FILTER --}}

    <div class="arsip-filter-card">

        <div class="arsip-filter">

            {{-- SEARCH --}}

            <div class="arsip-input-wrap">

                <span class="arsip-input-icon">
                    ⌕
                </span>

                <input
                    type="text"
                    class="arsip-input"
                    placeholder="Cari arsip berdasarkan tiket atau judul..."
                    id="arsipSearch"
                >

            </div>


            {{-- PERIODE --}}

            <select class="arsip-select" id="arsipPeriode">

                <option value="">
                    Agt - Okt 2026
                </option>

                <option value="2026">
                    Tahun 2026
                </option>

                <option value="2025">
                    Tahun 2025
                </option>

            </select>


            {{-- KATEGORI --}}

            <select class="arsip-select" id="arsipKategori">

                <option value="">
                    Semua kategori
                </option>

                @if(isset($kategori))

                    @foreach($kategori as $itemKategori)

                        <option value="{{ $itemKategori->id_kategori }}">
                            {{ $itemKategori->nama_kategori }}
                        </option>

                    @endforeach

                @endif

            </select>


            {{-- STATUS --}}

            <select class="arsip-select" id="arsipStatus">

                <option value="">
                    Selesai & Ditolak
                </option>

                <option value="selesai">
                    Selesai
                </option>

                <option value="ditolak">
                    Ditolak
                </option>

            </select>

        </div>

    </div>


    {{-- TABLE --}}

    <div class="arsip-table-card">

        <div class="arsip-table-wrapper">

            <table class="arsip-table">

                <thead>

                    <tr>

                        <th>
                            Tiket
                        </th>

                        <th>
                            Judul
                        </th>

                        <th>
                            Kategori
                        </th>

                        <th>
                            Ditutup
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Penilaian
                        </th>

                        <th>
                        </th>

                    </tr>

                </thead>


                <tbody id="arsipTableBody">

                    @php
                        $dataArsip = $arsip ?? collect();
                    @endphp


                    @forelse($dataArsip as $item)

                        <tr class="arsip-row">

                            {{-- TIKET --}}

                            <td>

                                <span class="arsip-ticket">

                                    {{ $item->no_tiket ?? '-' }}

                                </span>

                            </td>


                            {{-- JUDUL --}}

                            <td>

                                {{ \Illuminate\Support\Str::limit($item->judul ?? '-', 38) }}

                            </td>


                            {{-- KATEGORI --}}

                            <td>

                                {{ $item->nama_kategori ?? '-' }}

                            </td>


                            {{-- DITUTUP --}}

                            <td>

                                @php
                                    $tanggalTutup =
                                        $item->tanggal_selesai
                                        ?? $item->updated_at
                                        ?? $item->created_at;
                                @endphp

                                @if($tanggalTutup)

                                    {{ \Carbon\Carbon::parse($tanggalTutup)->format('d M') }}

                                @else

                                    -

                                @endif

                            </td>


                            {{-- STATUS --}}

                            <td>

                                @if(($item->status ?? '') === 'selesai')

                                    <span class="arsip-status selesai">
                                        Selesai
                                    </span>

                                @elseif(($item->status ?? '') === 'ditolak')

                                    <span class="arsip-status ditolak">
                                        Ditolak
                                    </span>

                                @else

                                    <span class="arsip-status">
                                        {{ ucfirst($item->status ?? '-') }}
                                    </span>

                                @endif

                            </td>


                            {{-- PENILAIAN --}}

                            <td>

                                @php
                                    $rating = $item->rating
                                        ?? $item->penilaian
                                        ?? null;
                                @endphp

                                @if($rating)

                                    <span class="arsip-rating">

                                        @for($i = 1; $i <= 5; $i++)

                                            @if($i <= (int) $rating)
                                                ★
                                            @else
                                                ☆
                                            @endif

                                        @endfor

                                    </span>

                                @else

                                    <span class="arsip-rating-empty">
                                        —
                                    </span>

                                @endif

                            </td>


                            {{-- AKSI --}}

                            <td>

                                @if(Route::has('petugas.pengaduan.show'))

                                    <a
                                        href="{{ route('petugas.pengaduan.show', $item->id_pengaduan) }}"
                                        class="arsip-view"
                                    >
                                        Lihat
                                    </a>

                                @else

                                    <a
                                        href="{{ route('petugas.pengaduan.index') }}"
                                        class="arsip-view"
                                    >
                                        Lihat
                                    </a>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="arsip-empty"
                            >
                                Belum ada pengaduan selesai atau ditolak.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}

        <div class="arsip-table-footer">

            <span class="arsip-total">

                Menampilkan
                {{ $dataArsip->count() }}
                pengaduan

            </span>


            <a
                href="#"
                class="arsip-page-btn"
            >
                ‹
            </a>


            <a
                href="#"
                class="arsip-page-btn active"
            >
                1
            </a>


            <a
                href="#"
                class="arsip-page-btn"
            >
                2
            </a>


            <a
                href="#"
                class="arsip-page-btn"
            >
                3
            </a>


            <a
                href="#"
                class="arsip-page-btn"
            >
                4
            </a>


            <a
                href="#"
                class="arsip-page-btn"
            >
                ›
            </a>

        </div>

    </div>


    {{-- INFO --}}

    <div class="arsip-info">

        <span class="arsip-info-icon">
            ⓘ
        </span>

        <span>
            Klik <strong>Lihat</strong> untuk membuka
            <strong>Detail Arsip</strong>:
            isi pengaduan, riwayat status, tanggapan,
            dan penilaian warga (hanya dibaca).
        </span>

    </div>

</div>


{{-- SEARCH SEDERHANA --}}

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput =
        document.getElementById('arsipSearch');

    const statusSelect =
        document.getElementById('arsipStatus');

    const kategoriSelect =
        document.getElementById('arsipKategori');

    const rows =
        document.querySelectorAll('.arsip-row');


    function filterArsip() {

        const keyword =
            searchInput
                ? searchInput.value.toLowerCase().trim()
                : '';

        const status =
            statusSelect
                ? statusSelect.value.toLowerCase()
                : '';

        const kategori =
            kategoriSelect
                ? kategoriSelect.value.toLowerCase()
                : '';


        rows.forEach(function (row) {

            const text =
                row.innerText.toLowerCase();

            const statusText =
                row.children[4]
                    ? row.children[4].innerText.toLowerCase()
                    : '';

            const kategoriText =
                row.children[2]
                    ? row.children[2].innerText.toLowerCase()
                    : '';


            const cocokKeyword =
                keyword === '' ||
                text.includes(keyword);


            const cocokStatus =
                status === '' ||
                statusText.includes(status);


            const cocokKategori =
                kategori === '' ||
                kategoriText.includes(kategori);


            if (
                cocokKeyword &&
                cocokStatus &&
                cocokKategori
            ) {

                row.style.display = '';

            } else {

                row.style.display = 'none';

            }

        });

    }


    if (searchInput) {

        searchInput.addEventListener(
            'input',
            filterArsip
        );

    }


    if (statusSelect) {

        statusSelect.addEventListener(
            'change',
            filterArsip
        );

    }


    if (kategoriSelect) {

        kategoriSelect.addEventListener(
            'change',
            filterArsip
        );

    }

});

</script>

@endpush

@endsection