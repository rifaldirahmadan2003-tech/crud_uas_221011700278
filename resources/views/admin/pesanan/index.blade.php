@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Manajemen Pesanan</h3>
            <p class="text-muted">Kelola pesanan merchandise pelanggan.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Pemesan</th>
                            <th>Kontak</th>
                            <th>Merchandise</th>
                            <th>Jumlah</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pesanans as $pesanan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $pesanan->nama_pemesan }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $pesanan->email }}
                                    </small>
                                </td>

                                <td>{{ $pesanan->no_hp }}</td>

                                <td>
                                    {{ $pesanan->merchandise->nama_barang ?? 'Produk tidak tersedia' }}
                                </td>

                                <td>{{ $pesanan->jumlah }}</td>

                                <td>
                                    {{ $pesanan->created_at->format('d-m-Y') }}
                                </td>

                                <td>
                                    @if($pesanan->status == 'Menunggu Konfirmasi')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu Konfirmasi
                                        </span>
                                    @elseif($pesanan->status == 'Diproses')
                                        <span class="badge bg-primary">
                                            Diproses
                                        </span>
                                    @elseif($pesanan->status == 'Selesai')
                                        <span class="badge bg-success">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <form action="{{ route('admin.pesanan.updateStatus', $pesanan->id) }}"
                                          method="POST"
                                          class="mb-2">
                                        @csrf
                                        @method('PUT')

                                        <select name="status"
                                                class="form-select form-select-sm mb-2">

                                            <option value="Menunggu Konfirmasi"
                                                {{ $pesanan->status == 'Menunggu Konfirmasi' ? 'selected' : '' }}>
                                                Menunggu Konfirmasi
                                            </option>

                                            <option value="Diproses"
                                                {{ $pesanan->status == 'Diproses' ? 'selected' : '' }}>
                                                Diproses
                                            </option>

                                            <option value="Selesai"
                                                {{ $pesanan->status == 'Selesai' ? 'selected' : '' }}>
                                                Selesai
                                            </option>

                                            <option value="Dibatalkan"
                                                {{ $pesanan->status == 'Dibatalkan' ? 'selected' : '' }}>
                                                Dibatalkan
                                            </option>

                                        </select>

                                        <button type="submit"
                                                class="btn btn-sm btn-primary w-100">
                                            Simpan Status
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.pesanan.destroy', $pesanan->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger w-100">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-inbox display-4 text-muted"></i>
                                    <p class="mt-3 mb-0">
                                        Belum ada pesanan yang masuk.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection