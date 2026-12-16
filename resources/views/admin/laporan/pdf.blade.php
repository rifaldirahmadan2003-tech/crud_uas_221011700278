<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Laporan Pesanan Merchandise Maternal Disaster</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #222;
        }

        /* =================================
           HEADER / KOP LAPORAN
        ================================= */

        .header {
            width: 100%;
            border-bottom: 2px solid #333;
            padding-bottom: 14px;
            margin-bottom: 22px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
        }

        .header-table td {
            border: none;
            vertical-align: middle;
        }

        .logo-left,
        .logo-right {
            width: 100px;
            text-align: center;
        }

        .logo-left img,
        .logo-right img {
            width: 75px;
            height: 75px;
        }

        .header-title {
            text-align: center;
        }

        .header-title h2 {
            margin: 0 0 7px;
            font-size: 17px;
            font-weight: bold;
        }

        .header-title p {
            margin: 4px 0;
            font-size: 10px;
        }

        /* =================================
           JUDUL LAPORAN
        ================================= */

        .report-title {
            text-align: center;
            margin-bottom: 20px;
        }

        .report-title h3 {
            font-size: 14px;
            margin-bottom: 8px;
        }

        .report-title p {
            font-size: 10px;
        }

        /* =================================
           RINGKASAN
        ================================= */

        .summary {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            width: 33.33%;
        }

        .summary strong {
            display: block;
            font-size: 15px;
            margin-top: 5px;
        }

        /* =================================
           TABEL DATA
        ================================= */

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table th {
            background: #263238;
            color: white;
            padding: 9px 6px;
            border: 1px solid #333;
            font-size: 9px;
        }

        .data-table td {
            padding: 8px 6px;
            border: 1px solid #ccc;
            font-size: 9px;
            word-wrap: break-word;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* =================================
           TOTAL
        ================================= */

        .total {
            font-weight: bold;
            background: #eee;
        }

        /* =================================
           FOOTER
        ================================= */

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
        }

    </style>
</head>

<body>

    {{-- =================================
         HEADER DENGAN DUA LOGO
    ================================== --}}

    <div class="header">

        <table class="header-table">

            <tr>

                {{-- LOGO UNIVERSITAS PAMULANG --}}

                <td class="logo-left">

                    <img
                        src="{{ public_path('images/unpam.png') }}"
                        style="width: 75px; height: 75px; object-fit: contain;"
                        alt="Logo Universitas Pamulang"
                    >

                </td>


                {{-- JUDUL HEADER --}}

                <td class="header-title">

                    <h2>MERCHANDISE MATERNAL DISASTER</h2>

                    <p>
                        Laporan Pengelolaan Pesanan Merchandise
                    </p>

                    <p>
                        Dokumen Laporan Sistem Informasi Merchandise
                    </p>

                </td>


                {{-- LOGO MATERNAL DISASTER --}}

                <td class="logo-right">

                    <img
                        src="{{ public_path('images/logo.png') }}"
                        alt="Logo Maternal Disaster"
                    >

                </td>

            </tr>

        </table>

    </div>


    {{-- =================================
         JUDUL LAPORAN
    ================================== --}}

    <div class="report-title">

        <h3>LAPORAN DATA PESANAN</h3>

        <p>
            Periode:

            {{ request('tanggal_awal')
                ? \Carbon\Carbon::parse(request('tanggal_awal'))->format('d/m/Y')
                : 'Semua Tanggal'
            }}

            -

            {{ request('tanggal_akhir')
                ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d/m/Y')
                : 'Semua Tanggal'
            }}
        </p>

    </div>


    {{-- =================================
         RINGKASAN DATA
    ================================== --}}

    <table class="summary">

        <tr>

            <td>
                Total Pesanan

                <strong>
                    {{ number_format($totalPesanan, 0, ',', '.') }}
                </strong>
            </td>


            <td>
                Total Item

                <strong>
                    {{ number_format($totalItem, 0, ',', '.') }}
                </strong>
            </td>


            <td>
                Estimasi Nilai Pesanan

                <strong>
                    Rp {{ number_format($totalNilaiPesanan, 0, ',', '.') }}
                </strong>
            </td>

        </tr>

    </table>


    {{-- =================================
         TABEL PESANAN
    ================================== --}}

    <table class="data-table">

        <thead>

            <tr>

                <th>No</th>

                <th>Tanggal</th>

                <th>Nama Pemesan</th>

                <th>Email</th>

                <th>Merchandise</th>

                <th>Jumlah</th>

                <th>Harga Satuan</th>

                <th>Total Harga</th>

                <th>Status</th>

            </tr>

        </thead>


        <tbody>

            @forelse ($pesanan as $item)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>


                    <td>
                        {{ $item->created_at->format('d/m/Y') }}
                    </td>


                    <td>
                        {{ $item->nama_pemesan }}
                    </td>


                    <td>
                        {{ $item->email }}
                    </td>


                    <td>
                        {{ $item->merchandise->nama_barang ?? '-' }}
                    </td>


                    <td class="text-center">
                        {{ number_format($item->jumlah, 0, ',', '.') }}
                    </td>


                    <td class="text-right">
                        Rp {{ number_format($item->merchandise->harga ?? 0, 0, ',', '.') }}
                    </td>


                    <td class="text-right">
                        Rp {{ number_format(($item->merchandise->harga ?? 0) * $item->jumlah, 0, ',', '.') }}
                    </td>


                    <td>
                        {{ $item->status }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="9" class="text-center">
                        Belum ada data pesanan.
                    </td>

                </tr>

            @endforelse

        </tbody>


        {{-- TOTAL KESELURUHAN --}}

        <tfoot>

            <tr class="total">

                <td colspan="5" class="text-right">
                    TOTAL
                </td>


                <td class="text-center">
                    {{ number_format($totalItem, 0, ',', '.') }}
                </td>


                <td></td>


                <td class="text-right">
                    Rp {{ number_format($totalNilaiPesanan, 0, ',', '.') }}
                </td>


                <td></td>

            </tr>

        </tfoot>

    </table>


    {{-- =================================
         FOOTER
    ================================== --}}

    <div class="footer">

        Dicetak pada:
        {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}

    </div>

</body>
</html>