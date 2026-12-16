@extends('layouts.admin')

@section('title', 'Data Merchandise')
@section('page-title', 'Data Merchandise')

@push('styles')

<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css">

<style>

/* =================================
   STATISTIC CARD
================================= */

.stat-card {
    background: #1f2937;
    border: 1px solid #374151;
    border-radius: 12px;
    padding: 22px;
}

.stat-card span {
    color: #93c5fd !important;
    font-weight: 600;
}

.stat-card span i {
    color: #60a5fa;
}

.stat-card h3 {
    font-size: 26px;
    font-weight: bold;
    margin-top: 12px;
    color: #ffffff;
}

.stat-card small {
    color: #9ca3af !important;
}


/* =================================
   TABLE DESIGN
================================= */

#merchandiseTable {
    border-collapse: separate !important;
    border-spacing: 0;
    color: #f9fafb !important;
    vertical-align: middle;
    background: #1f2937 !important;
}


/* HEADER TABEL */

#merchandiseTable thead th {
    background-color: #263449 !important;
    color: #60a5fa !important;
    padding: 17px 14px !important;
    font-weight: 700 !important;
    font-size: 14px;
    border: 1px solid #475569 !important;
    white-space: nowrap;
}


/* WARNA SETIAP KOLOM */

#merchandiseTable thead th:nth-child(1) {
    color: #22d3ee !important;
}

#merchandiseTable thead th:nth-child(2) {
    color: #c4b5fd !important;
}

#merchandiseTable thead th:nth-child(3) {
    color: #60a5fa !important;
}

#merchandiseTable thead th:nth-child(4) {
    color: #fbbf24 !important;
}

#merchandiseTable thead th:nth-child(5) {
    color: #4ade80 !important;
}

#merchandiseTable thead th:nth-child(6) {
    color: #fb923c !important;
}

#merchandiseTable thead th:nth-child(7) {
    color: #f472b6 !important;
}


/* ISI TABEL */

#merchandiseTable tbody td {
    background-color: #1f2937 !important;
    color: #e5e7eb !important;
    padding: 13px !important;
    border: 1px solid #374151 !important;
    font-size: 14px;
}


/* NOMOR */

#merchandiseTable tbody td:nth-child(1) {
    color: #22d3ee !important;
    font-weight: 600;
}


/* NAMA BARANG */

#merchandiseTable tbody td:nth-child(3) {
    color: #93c5fd !important;
    font-weight: 600;
}


/* EVENT */

#merchandiseTable tbody td:nth-child(4) {
    color: #fcd34d !important;
}


/* HARGA */

#merchandiseTable tbody td:nth-child(5) {
    color: #4ade80 !important;
    font-weight: 600;
}


/* STOK */

#merchandiseTable tbody td:nth-child(6) {
    color: #fb923c !important;
    font-weight: 600;
}


/* HOVER TABEL */

#merchandiseTable tbody tr:hover td {
    background-color: #29384d !important;
    transition: 0.2s ease;
}


/* =================================
   GAMBAR MERCHANDISE
================================= */

.merch-image {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #475569;
}


/* =================================
   DATATABLES
================================= */

.dataTables_wrapper {
    color: #e5e7eb !important;
}

.dataTables_wrapper label,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dt-info {
    color: #e5e7eb !important;
    font-weight: 500;
}


/* INPUT PENCARIAN DAN JUMLAH DATA */

.dataTables_wrapper .form-control,
.dataTables_wrapper .form-select {
    background: #111827 !important;
    color: #ffffff !important;
    border: 1px solid #475569 !important;
}

.dataTables_wrapper .form-control:focus,
.dataTables_wrapper .form-select:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.2);
}

.dataTables_wrapper input::placeholder {
    color: #9ca3af !important;
}


/* =================================
   PAGINATION
================================= */

.dataTables_wrapper .page-link {
    background: #1f2937 !important;
    border-color: #374151 !important;
    color: #e5e7eb !important;
}

.dataTables_wrapper .page-link:hover {
    background: #374151 !important;
    color: #60a5fa !important;
}

.dataTables_wrapper .page-item.active .page-link {
    background: #2563eb !important;
    border-color: #2563eb !important;
    color: #ffffff !important;
}

.dataTables_wrapper .page-item.disabled .page-link {
    background: #111827 !important;
    color: #6b7280 !important;
}


/* SORTING */

#merchandiseTable thead .dt-column-order {
    opacity: 0.8;
}


/* =================================
   BUTTON AKSI
================================= */

#merchandiseTable .btn-info {
    background: #06b6d4;
    border-color: #06b6d4;
    color: #ffffff;
}

#merchandiseTable .btn-warning {
    background: #fbbf24;
    border-color: #fbbf24;
    color: #111827;
}

#merchandiseTable .btn-danger {
    background: #ef4444;
    border-color: #ef4444;
    color: #ffffff;
}

#merchandiseTable .btn:hover {
    opacity: 0.85;
}


/* =================================
   BUTTON CETAK PDF
================================= */

.btn-cetak-pdf {
    background: #dc3545;
    color: #ffffff;
    border: none;
    padding: 10px 16px;
    border-radius: 7px;
    font-weight: 600;
    transition: 0.2s ease;
}

.btn-cetak-pdf:hover {
    background: #bb2d3b;
    color: #ffffff;
    transform: translateY(-1px);
}

</style>

@endpush


@section('content')


{{-- =================================
     STATISTIK MERCHANDISE
================================= --}}

<div class="row g-3 mb-4">

    {{-- TOTAL MERCHANDISE --}}

    <div class="col-md-4">

        <div class="stat-card">

            <span>
                <i class="bi bi-box-seam me-2"></i>
                Total Merchandise
            </span>

            <h3>{{ $merchandises->count() }}</h3>

            <small>Jumlah jenis barang</small>

        </div>

    </div>


    {{-- TOTAL STOK --}}

    <div class="col-md-4">

        <div class="stat-card">

            <span>
                <i class="bi bi-boxes me-2"></i>
                Total Stok
            </span>

            <h3>
                {{ number_format($merchandises->sum('stok')) }}
            </h3>

            <small>Jumlah seluruh stok barang</small>

        </div>

    </div>


    {{-- TOTAL EVENT --}}

    <div class="col-md-4">

        <div class="stat-card">

            <span>
                <i class="bi bi-calendar-event me-2"></i>
                Total Event
            </span>

            <h3>
                {{ $merchandises->pluck('event_terkait')->unique()->count() }}
            </h3>

            <small>Event terkait merchandise</small>

        </div>

    </div>

</div>



{{-- =================================
     DAFTAR MERCHANDISE
================================= --}}

<div class="content-card">


    {{-- HEADER DAFTAR MERCHANDISE --}}

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>

            <h5 class="mb-1">
                Daftar Merchandise
            </h5>

            <small class="text-muted">
                Kelola seluruh data merchandise event
            </small>

        </div>


        {{-- TOMBOL CETAK DAN TAMBAH --}}

        <div class="d-flex gap-2 flex-wrap">


            {{-- CETAK PDF --}}

            <a href="{{ route('admin.merchandise.pdf') }}"
               target="_blank"
               class="btn btn-cetak-pdf">

                <i class="bi bi-file-earmark-pdf me-1"></i>

                Cetak PDF

            </a>


            {{-- TAMBAH MERCHANDISE --}}

            <a href="{{ route('admin.merchandise.create') }}"
               class="btn btn-primary">

                <i class="bi bi-plus-circle me-1"></i>

                Tambah Merchandise

            </a>

        </div>

    </div>



    {{-- =================================
         NOTIFIKASI SUCCESS
    ================================= --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif



    {{-- =================================
         TABEL DATA MERCHANDISE
    ================================= --}}

    <div class="table-responsive">

        <table id="merchandiseTable"
               class="table table-bordered table-hover w-100">


            {{-- HEADER TABEL --}}

            <thead>

                <tr>

                    <th>No</th>

                    <th>Gambar</th>

                    <th>Nama Barang</th>

                    <th>Event Terkait</th>

                    <th>Harga</th>

                    <th>Stok</th>

                    <th>Aksi</th>

                </tr>

            </thead>



            {{-- ISI TABEL --}}

            <tbody>

                @foreach($merchandises as $item)

                    <tr>


                        {{-- NOMOR --}}

                        <td>
                            {{ $loop->iteration }}
                        </td>



                        {{-- GAMBAR --}}

                        <td>

                            <img
                                src="{{ asset('storage/' . $item->gambar) }}"
                                class="merch-image"
                                alt="{{ $item->nama_barang }}"
                            >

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

                        <td>
                            {{ number_format($item->stok) }}
                        </td>



                        {{-- AKSI --}}

                        <td>

                            <div class="d-flex gap-1">


                                {{-- DETAIL --}}

                                <a href="{{ route('admin.merchandise.show', $item->id) }}"
                                   class="btn btn-sm btn-info"
                                   title="Lihat Detail">

                                    <i class="bi bi-eye"></i>

                                </a>



                                {{-- EDIT --}}

                                <a href="{{ route('admin.merchandise.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning"
                                   title="Edit Merchandise">

                                    <i class="bi bi-pencil"></i>

                                </a>



                                {{-- HAPUS --}}

                                <form action="{{ route('admin.merchandise.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus merchandise ini?')">

                                    @csrf

                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Hapus Merchandise">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>


                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>


@endsection



{{-- =================================
     JAVASCRIPT DATATABLES
================================= --}}

@push('scripts')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

<script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.min.js"></script>

<script>

    $(document).ready(function () {

        $('#merchandiseTable').DataTable({

            pageLength: 5,

            lengthMenu: [5, 10, 25, 50],

            language: {

                search: "Cari:",

                lengthMenu: "Tampilkan _MENU_ data",

                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",

                infoEmpty: "Tidak ada data",

                zeroRecords: "Data tidak ditemukan",

                paginate: {

                    first: "Pertama",

                    last: "Terakhir",

                    next: "Berikutnya",

                    previous: "Sebelumnya"

                }

            }

        });

    });

</script>

@endpush