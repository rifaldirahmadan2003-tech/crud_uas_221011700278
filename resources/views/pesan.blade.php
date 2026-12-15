@extends('layouts.public')

@section('title', 'Pemesanan Merchandise')

@section('content')
<section class="container py-5">

    <!-- NOTIFIKASI BERHASIL -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- JUDUL HALAMAN -->
    <div class="text-center mb-5">
        <span class="badge bg-primary mb-3">Pemesanan</span>

        <h1 class="fw-bold display-5">Pesan Merchandise</h1>

        <p class="text-secondary">
            Isi formulir berikut untuk melakukan pemesanan merchandise.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="p-4 p-md-5 rounded-4"
                 style="background: #1f2937; border: 1px solid #374151;">

                <!-- FORM PEMESANAN -->
                <form action="{{ route('pesan.store') }}" method="POST">
                    @csrf

                    <!-- NAMA PEMESAN -->
                    <div class="mb-3">
                        <label class="form-label">Nama Pemesan</label>

                        <input type="text"
                               name="nama_pemesan"
                               class="form-control @error('nama_pemesan') is-invalid @enderror"
                               value="{{ old('nama_pemesan') }}"
                               placeholder="Masukkan nama lengkap">

                        @error('nama_pemesan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="Masukkan alamat email">

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- NOMOR WHATSAPP -->
                    <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp</label>

                        <input type="tel"
                               name="no_hp"
                               class="form-control @error('no_hp') is-invalid @enderror"
                               value="{{ old('no_hp') }}"
                               placeholder="Contoh: 081234567890">

                        @error('no_hp')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- PILIH MERCHANDISE -->
                    <div class="mb-3">
                        <label class="form-label">Pilih Merchandise</label>

                        <select name="merchandise_id"
                                class="form-select @error('merchandise_id') is-invalid @enderror">

                            <option value="">-- Pilih Merchandise --</option>

                            @foreach($merchandises as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('merchandise_id') == $item->id ? 'selected' : '' }}>

                                    {{ $item->nama_barang }}
                                    - Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    (Stok: {{ $item->stok }})

                                </option>
                            @endforeach

                        </select>

                        @error('merchandise_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- JUMLAH PESANAN -->
                    <div class="mb-3">
                        <label class="form-label">Jumlah Pesanan</label>

                        <input type="number"
                               name="jumlah"
                               class="form-control @error('jumlah') is-invalid @enderror"
                               min="1"
                               value="{{ old('jumlah') }}"
                               placeholder="Masukkan jumlah pesanan">

                        @error('jumlah')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- CATATAN -->
                    <div class="mb-4">
                        <label class="form-label">Catatan Tambahan</label>

                        <textarea name="catatan"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Tuliskan catatan jika ada">{{ old('catatan') }}</textarea>

                        @error('catatan')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- TOMBOL KIRIM -->
                    <button type="submit"
                            class="btn btn-primary w-100 py-2">

                        <i class="bi bi-send me-2"></i>
                        Kirim Pesanan

                    </button>

                </form>

            </div>
        </div>
    </div>

</section>
@endsection