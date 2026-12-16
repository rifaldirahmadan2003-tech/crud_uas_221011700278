@extends('layouts.admin')

@section('title', 'Laporan Pesanan')
@section('page-title', 'Laporan Pesanan')

@section('content')

<style>
    .report-card {
        background: #1f2937;
        border: 1px solid #374151;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .report-label {
        color: #9ca3af;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .report-value {
        color: #fff;
        font-size: 25px;
        font-weight: 700;
    }

    .report-table {
        background: #1f2937;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #374151;
    }

    .report-table table {
        margin-bottom: 0;
        color: #fff;
    }

    .report-table thead th {
        background: #111827;
        color: #d1d5db;
        padding: 14px;
        white-space: nowrap;
    }

    .report-table tbody td {
        padding: 14px;
        vertical-align: middle;
        border-color: #374151;
    }

    .filter-card {
        background: #1f2937;
        border: 1px solid #374151;
        border-radius: 12px;
        padding: 20px;
    }
</style>

{{-- FILTER TANGGAL --}}
<div class="filter-card mb-4">
    <h5 class="text-white mb-3">
        <i class="bi bi-funnel me-2"></i>Filter Laporan
    </h5>

    <form action="{{ route('admin.laporan.index') }}" method="GET">
        <div class="row align-items-end g-3">
            <div class="col-md-4">
                <label class="text-white mb-2">Tanggal Awal</label>
                <input type="date"
                       name="tanggal_awal"
                       class="form-control"
                       value="{{ request('tanggal_awal') }}">
            </div>

            <div class="col-md-4">
                <label class="text-white mb-2">Tanggal Akhir</label>
                <input type="date"
                       name="tanggal_akhir"
                       class="form-control"
                       value="{{ request('tanggal_akhir') }}">
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i> Tampilkan
                </button>

                <a href="{{ route('admin.laporan.index') }}"
                   class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>

{{-- RINGKASAN LAPORAN --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="report-card">
            <div class="report-label">
                <i class="bi bi-receipt me-2"></i>Total Pesanan
            </div>
            <div class="report-value">
                {{ number_format($totalPesanan, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="report-card">
            <div class="report-label">
                <i class="bi bi-box-seam me-2"></i>Total Item Dipesan
            </div>
            <div class="report-value">
                {{ number_format($totalItem, 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="report-card">
            <div class="report-label">
                <i class="bi bi-cash-stack me-2"></i>Estimasi Nilai Pesanan
            </div>
            <div class="report-value">
                Rp {{ number_format($totalNilaiPesanan, 0, ',', '.') }}
            </div>
        </div>
    </div>

</div>

{{-- TOMBOL PDF --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="text-white mb-0">Detail Data Pesanan</h5>

    <form action="{{ route('admin.laporan.pdf') }}" method="GET">
        <input type="hidden" name="tanggal_awal"
               value="{{ request('tanggal_awal') }}">

        <input type="hidden" name="tanggal_akhir"
               value="{{ request('tanggal_akhir') }}">

        <button type="submit" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf me-2"></i>
            Cetak PDF
        </button>
    </form>
</div>

{{-- TABEL PESANAN --}}
<div class="report-table">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Pemesan</th>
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
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->created_at->format('d/m/Y') }}
                        </td>

                        <td>{{ $item->nama_pemesan }}</td>

                        <td>
                            {{ $item->merchandise->nama_barang ?? '-' }}
                        </td>

                        <td>{{ number_format($item->jumlah, 0, ',', '.') }}</td>

                        <td>
                            Rp {{ number_format($item->merchandise->harga ?? 0, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format(($item->merchandise->harga ?? 0) * $item->jumlah, 0, ',', '.') }}
                        </td>

                        <td>
                            @if ($item->status == 'Selesai')
                                <span class="badge bg-success">Selesai</span>
                            @elseif ($item->status == 'Diproses')
                                <span class="badge bg-primary">Diproses</span>
                            @elseif ($item->status == 'Dibatalkan')
                                <span class="badge bg-danger">Dibatalkan</span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    {{ $item->status }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">
                            Belum ada data pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection