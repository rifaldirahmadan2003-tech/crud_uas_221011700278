@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@push('styles')
<style>

/* =========================================
   DASHBOARD PREMIUM DARK THEME
========================================= */

/* KARTU STATISTIK */

.container-fluid .card {
    background: #1f2937 !important;
    border: 1px solid #374151 !important;
    border-radius: 10px;
    color: #e5e7eb;
}

.container-fluid .card .text-secondary {
    color: #9ca3af !important;
}

.container-fluid .card h2 {
    color: #ffffff !important;
    font-size: 28px;
    font-weight: 700;
}

/* =========================================
   INFORMASI PERSEDIAAN
========================================= */

.container-fluid h5 {
    color: #f9fafb;
}

.container-fluid h6 {
    font-weight: 700;
}

/* CARD STOK */

.stock-card {
    background: #1f2937 !important;
    border: 1px solid #374151 !important;
    border-radius: 10px;
    padding: 16px;
    height: 100%;
}

/* =========================================
   TABEL DASHBOARD
========================================= */

.dashboard-table {
    width: 100%;
    border-collapse: collapse !important;
    border-spacing: 0;
    background: #1f2937 !important;
    color: #e5e7eb !important;
    vertical-align: middle;
    margin-bottom: 0 !important;
}

/* HEADER TABEL */

.dashboard-table thead th {
    background: #263449 !important;
    color: #93c5fd !important;
    border: 1px solid #3b4a60 !important;
    padding: 14px 12px !important;
    font-size: 14px;
    font-weight: 700;
    white-space: nowrap;
}

/* WARNA HEADER BERDASARKAN KOLOM */

.dashboard-table thead th:nth-child(1) {
    color: #22d3ee !important;
}

.dashboard-table thead th:nth-child(2) {
    color: #93c5fd !important;
}

.dashboard-table thead th:nth-child(3) {
    color: #fbbf24 !important;
}

.dashboard-table thead th:nth-child(4) {
    color: #4ade80 !important;
}

.dashboard-table thead th:nth-child(5) {
    color: #c4b5fd !important;
}

.dashboard-table thead th:nth-child(6) {
    color: #fb923c !important;
}

/* ISI TABEL */

.dashboard-table tbody td {
    background: #1f2937 !important;
    color: #e5e7eb !important;
    border: 1px solid #374151 !important;
    padding: 12px !important;
    font-size: 14px;
}

/* NOMOR */

.dashboard-table tbody td:first-child {
    color: #94a3b8 !important;
}

/* NAMA MERCHANDISE */

.dashboard-table tbody td:nth-child(2) {
    color: #e2e8f0 !important;
    font-weight: 500;
}

/* HOVER TABEL */

.dashboard-table tbody tr:hover td {
    background: #29384d !important;
    transition: 0.2s ease;
}

/* =========================================
   WARNA STOK
========================================= */

/* STOK MENIPIS */

.stock-low {
    color: #fbbf24 !important;
    font-weight: 700;
}

/* STOK HABIS */

.stock-empty {
    color: #f87171 !important;
    font-weight: 700;
}

/* =========================================
   BADGE STATUS
========================================= */

.dashboard-table .badge {
    padding: 6px 10px;
    font-size: 11px;
    font-weight: 700;
    border-radius: 6px;
}

/* =========================================
   TABEL KOSONG
========================================= */

.dashboard-table .empty-row {
    color: #94a3b8 !important;
    background: #1f2937 !important;
    text-align: center;
    padding: 18px !important;
}

.dashboard-table .empty-row i {
    margin-right: 5px;
}

/* =========================================
   CARD PESANAN TERBARU
========================================= */

.order-card {
    background: #1f2937 !important;
    border: 1px solid #374151 !important;
    border-radius: 10px;
}

.order-card h5 {
    color: #f9fafb !important;
}

/* =========================================
   TOMBOL LIHAT SEMUA
========================================= */

.btn-outline-light {
    border-color: #64748b !important;
    color: #e2e8f0 !important;
}

.btn-outline-light:hover {
    background: #2563eb !important;
    border-color: #2563eb !important;
    color: #ffffff !important;
}

/* =========================================
   INFORMASI DASHBOARD
========================================= */

.container-fluid > p {
    color: #94a3b8 !important;
}

/* RESPONSIVE */

@media (max-width: 768px) {

    .dashboard-table {
        min-width: 550px;
    }

    .container-fluid .card h2 {
        font-size: 24px;
    }

}

</style>
@endpush


@section('content')

<div class="container-fluid">

    <p class="text-secondary mb-4">
        Selamat datang di Admin Merchandise Maternal Disaster.
    </p>


    {{-- =====================================
         STATISTIK DASHBOARD
    ====================================== --}}

    <div class="row g-3 mb-4">

        {{-- TOTAL MERCHANDISE --}}

        <div class="col-md-3">
            <div class="card shadow-sm p-3 h-100">

                <div class="d-flex justify-content-between">

                    <span class="text-secondary">
                        Total Merchandise
                    </span>

                    <i class="bi bi-box-seam fs-4 text-primary"></i>

                </div>

                <h2 class="fw-bold mt-2">
                    {{ $totalMerchandise }}
                </h2>

                <small class="text-secondary">
                    Jenis merchandise
                </small>

            </div>
        </div>


        {{-- TOTAL STOK --}}

        <div class="col-md-3">
            <div class="card shadow-sm p-3 h-100">

                <div class="d-flex justify-content-between">

                    <span class="text-secondary">
                        Total Stok
                    </span>

                    <i class="bi bi-boxes fs-4 text-info"></i>

                </div>

                <h2 class="fw-bold mt-2">
                    {{ $totalStok }}
                </h2>

                <small class="text-secondary">
                    Seluruh persediaan
                </small>

            </div>
        </div>


        {{-- TOTAL PESANAN --}}

        <div class="col-md-3">
            <div class="card shadow-sm p-3 h-100">

                <div class="d-flex justify-content-between">

                    <span class="text-secondary">
                        Total Pesanan
                    </span>

                    <i class="bi bi-cart-check fs-4 text-success"></i>

                </div>

                <h2 class="fw-bold mt-2">
                    {{ $totalPesanan }}
                </h2>

                <small class="text-secondary">
                    Seluruh pesanan masuk
                </small>

            </div>
        </div>


        {{-- MENUNGGU KONFIRMASI --}}

        <div class="col-md-3">
            <div class="card shadow-sm p-3 h-100">

                <div class="d-flex justify-content-between">

                    <span class="text-secondary">
                        Menunggu Konfirmasi
                    </span>

                    <i class="bi bi-clock-history fs-4 text-warning"></i>

                </div>

                <h2 class="fw-bold mt-2">
                    {{ $pesananMenunggu }}
                </h2>

                <small class="text-secondary">
                    Pesanan belum diproses
                </small>

            </div>
        </div>

    </div>



    {{-- =====================================
         INFORMASI PERSEDIAAN MERCHANDISE
    ====================================== --}}

    <h5 class="fw-bold mb-3">

        <i class="bi bi-exclamation-triangle me-2"></i>

        Informasi Persediaan Merchandise

    </h5>


    <div class="row g-3 mb-4">


        {{-- =================================
             STOK MENIPIS
        ================================== --}}

        <div class="col-md-6">

            <div class="card stock-card">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <h6 class="fw-bold mb-0 text-warning">

                        <i class="bi bi-exclamation-circle me-2"></i>

                        Stok Menipis

                    </h6>

                    <span class="badge bg-warning text-dark">

                        {{ $jumlahStokMenipis }} Produk

                    </span>

                </div>


                <div class="table-responsive">

                    <table class="table dashboard-table align-middle mb-0">

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>Nama Merchandise</th>

                                <th>Stok</th>

                                <th>Status</th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($stokMenipis as $barang)

                                <tr>

                                    {{-- NOMOR --}}

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>


                                    {{-- NAMA MERCHANDISE --}}

                                    <td>
                                        {{ $barang->nama_barang }}
                                    </td>


                                    {{-- STOK --}}

                                    <td>

                                        <span class="stock-low">
                                            {{ $barang->stok }}
                                        </span>

                                    </td>


                                    {{-- STATUS --}}

                                    <td>

                                        <span class="badge bg-warning text-dark">
                                            Menipis
                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="empty-row">

                                        <i class="bi bi-check-circle text-success"></i>

                                        Tidak ada stok yang menipis.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>



        {{-- =================================
             STOK HABIS
        ================================== --}}

        <div class="col-md-6">

            <div class="card stock-card">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <h6 class="fw-bold mb-0 text-danger">

                        <i class="bi bi-x-circle me-2"></i>

                        Stok Habis

                    </h6>

                    <span class="badge bg-danger">

                        {{ $jumlahStokHabis }} Produk

                    </span>

                </div>


                <div class="table-responsive">

                    <table class="table dashboard-table align-middle mb-0">

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>Nama Merchandise</th>

                                <th>Stok</th>

                                <th>Status</th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($stokHabis as $barang)

                                <tr>

                                    {{-- NOMOR --}}

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>


                                    {{-- NAMA MERCHANDISE --}}

                                    <td>
                                        {{ $barang->nama_barang }}
                                    </td>


                                    {{-- STOK --}}

                                    <td>

                                        <span class="stock-empty">
                                            {{ $barang->stok }}
                                        </span>

                                    </td>


                                    {{-- STATUS --}}

                                    <td>

                                        <span class="badge bg-danger">
                                            Habis
                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4" class="empty-row">

                                        <i class="bi bi-check-circle text-success"></i>

                                        Tidak ada stok yang habis.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


    </div>



    {{-- =====================================
         PESANAN TERBARU
    ====================================== --}}

    <div class="card order-card shadow-sm p-3">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h5 class="fw-bold mb-0">

                <i class="bi bi-cart-check me-2"></i>

                Pesanan Terbaru

            </h5>


            <a href="{{ route('admin.pesanan.index') }}"
               class="btn btn-sm btn-outline-light">

                Lihat Semua

            </a>

        </div>


        <div class="table-responsive">

            <table class="table dashboard-table align-middle mb-0">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Nama Pemesan</th>

                        <th>Merchandise</th>

                        <th>Jumlah</th>

                        <th>Status</th>

                        <th>Tanggal</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse ($pesananTerbaru as $pesanan)

                        <tr>

                            {{-- NOMOR --}}

                            <td>
                                {{ $loop->iteration }}
                            </td>


                            {{-- NAMA PEMESAN --}}

                            <td>
                                {{ $pesanan->nama_pemesan }}
                            </td>


                            {{-- MERCHANDISE --}}

                            <td>
                                {{ $pesanan->merchandise->nama_barang ?? '-' }}
                            </td>


                            {{-- JUMLAH --}}

                            <td>
                                {{ $pesanan->jumlah }}
                            </td>


                            {{-- STATUS PESANAN --}}

                            <td>

                                @if ($pesanan->status == 'Menunggu Konfirmasi')

                                    <span class="badge bg-warning text-dark">
                                        {{ $pesanan->status }}
                                    </span>

                                @elseif ($pesanan->status == 'Diproses')

                                    <span class="badge bg-primary">
                                        {{ $pesanan->status }}
                                    </span>

                                @elseif ($pesanan->status == 'Selesai')

                                    <span class="badge bg-success">
                                        {{ $pesanan->status }}
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        {{ $pesanan->status }}
                                    </span>

                                @endif

                            </td>


                            {{-- TANGGAL --}}

                            <td>
                                {{ $pesanan->created_at->format('d-m-Y') }}
                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="6" class="empty-row">

                                Belum ada pesanan.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


</div>

@endsection