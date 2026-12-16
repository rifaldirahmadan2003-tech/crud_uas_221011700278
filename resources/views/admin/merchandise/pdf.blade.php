<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Merchandise</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 30px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #000;
        }

        /* HEADER LAPORAN */

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            font-size: 20px;
            font-weight: bold;
            margin: 0 0 10px;
        }

        .header h4 {
            font-size: 13px;
            font-weight: normal;
            margin: 0 0 8px;
        }

        .header p {
            font-size: 10px;
            margin: 0;
        }

        /* TABEL */

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        thead {
            display: table-header-group;
        }

        th {
            background-color: #eeeeee;
            border: 1px solid #000;
            padding: 10px 6px;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
        }

        td {
            border: 1px solid #000;
            padding: 8px 7px;
            font-size: 10px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        tr {
            page-break-inside: avoid;
        }

        /* UKURAN KOLOM */

        .col-no {
            width: 5%;
        }

        .col-gambar {
            width: 12%;
        }

        .col-nama {
            width: 20%;
        }

        .col-event {
            width: 32%;
        }

        .col-harga {
            width: 19%;
        }

        .col-stok {
            width: 12%;
        }

        /* GAMBAR MERCHANDISE */

        .gambar {
            width: 65px;
            height: 65px;
        }

        .center {
            text-align: center;
        }

        /* RINGKASAN */

        .summary {
            margin-top: 20px;
            width: 45%;
        }

        .summary td {
            border: none;
            padding: 4px 5px;
            font-size: 11px;
        }

        .summary-label {
            font-weight: bold;
            width: 55%;
        }

        /* FOOTER */

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
            color: #555;
        }
    </style>
</head>

<body>

    {{-- HEADER --}}

    <div class="header">

        <h2>LAPORAN DATA MERCHANDISE</h2>

        <h4>UNIVERSITAS PAMULANG</h4>

        <p>
            Tanggal Cetak:
            {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}
        </p>

    </div>


    {{-- TABEL DATA MERCHANDISE --}}

    <table>

        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-gambar">Image</th>
                <th class="col-nama">Nama Barang</th>
                <th class="col-event">Event Terkait</th>
                <th class="col-harga">Harga</th>
                <th class="col-stok">Stok</th>
            </tr>
        </thead>

        <tbody>

            @forelse($merchandises as $item)

                <tr>

                    {{-- NOMOR --}}

                    <td class="center">
                        {{ $loop->iteration }}
                    </td>


                    {{-- FOTO MERCHANDISE --}}

                    <td class="center">

                        @if($item->gambar_base64)

                            <img
                                src="{{ $item->gambar_base64 }}"
                                class="gambar"
                                alt="Foto Merchandise"
                            >

                        @else

                            Tidak ada gambar

                        @endif

                    </td>


                    {{-- NAMA BARANG --}}

                    <td>
                        {{ $item->nama_barang }}
                    </td>


                    {{-- EVENT TERKAIT --}}

                    <td>
                        {{ $item->event_terkait }}
                    </td>


                    {{-- HARGA --}}

                    <td>
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </td>


                    {{-- STOK --}}

                    <td class="center">
                        {{ number_format($item->stok) }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="center">
                        Belum ada data merchandise.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    {{-- RINGKASAN DATA --}}

    <table class="summary">

        <tr>
            <td class="summary-label">
                Total Merchandise
            </td>

            <td>
                : {{ number_format($totalMerchandise) }} jenis
            </td>
        </tr>

        <tr>
            <td class="summary-label">
                Total Stok
            </td>

            <td>
                : {{ number_format($totalStok) }} barang
            </td>
        </tr>

        <tr>
            <td class="summary-label">
                Total Event
            </td>

            <td>
                : {{ number_format($totalEvent) }} event
            </td>
        </tr>

    </table>


    {{-- FOOTER --}}

    <div class="footer">
        Dokumen Laporan Data Merchandise - Universitas Pamulang
    </div>

</body>
</html>