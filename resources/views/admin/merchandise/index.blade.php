@extends('layouts.admin')

@section('title', 'Data Merchandise')
@section('page-title', 'Data Merchandise')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css">

<style>
    .stat-card {
        background: #1f2937;
        border: 1px solid #374151;
        border-radius: 12px;
        padding: 22px;
    }

    .stat-card h3 {
        font-size: 26px;
        font-weight: bold;
        margin-top: 12px;
    }

    .table {
        color: #f9fafb;
        vertical-align: middle;
    }

    .table thead th {
        background: #111827;
        color: #d1d5db;
        padding: 15px;
    }

    .table td {
        background: #1f2937;
        color: #f9fafb;
        padding: 13px;
    }

    .table-bordered > :not(caption) > * > * {
        border-color: #374151;
    }

    .merch-image {
        width: 55px;
        height: 55px;
        object-fit: cover;
        border-radius: 8px;
    }

    .dataTables_wrapper {
        color: #f9fafb;
    }

    .dataTables_wrapper .form-control,
    .dataTables_wrapper .form-select {
        background: #111827;
        color: white;
        border-color: #374151;
    }

    .dataTables_wrapper .page-link {
        background: #1f2937;
        border-color: #374151;
        color: white;
    }
</style>
@endpush

@section('content')

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="stat-card">
            <span class="text-muted">
                <i class="bi bi-box-seam me-2"></i>Total Merchandise
            </span>
            <h3>{{ $merchandises->count() }}</h3>
            <small class="text-muted">Jumlah jenis barang</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <span class="text-muted">
                <i class="bi bi-boxes me-2"></i>Total Stok
            </span>
            <h3>{{ number_format($merchandises->sum('stok')) }}</h3>
            <small class="text-muted">Jumlah seluruh stok barang</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <span class="text-muted">
                <i class="bi bi-calendar-event me-2"></i>Total Event
            </span>
            <h3>{{ $merchandises->pluck('event_terkait')->unique()->count() }}</h3>
            <small class="text-muted">Event terkait merchandise</small>
        </div>
    </div>

</div>

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h5 class="mb-1">Daftar Merchandise</h5>
            <small class="text-muted">Kelola seluruh data merchandise event</small>
        </div>

        <a href="{{ route('admin.merchandise.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Merchandise
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">

        <table id="merchandiseTable" class="table table-bordered table-hover w-100">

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

            <tbody>
                @foreach($merchandises as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <img
                            src="{{ asset('storage/' . $item->gambar) }}"
                            class="merch-image"
                            alt="{{ $item->nama_barang }}"
                        >
                    </td>

                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->event_terkait }}</td>

                    <td>
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </td>

                    <td>{{ number_format($item->stok) }}</td>

                    <td>
                        <div class="d-flex gap-1">

                            <a href="{{ route('admin.merchandise.show', $item->id) }}"
                               class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ route('admin.merchandise.edit', $item->id) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('admin.merchandise.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus merchandise ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger">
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