@extends('layouts.admin')

@section('title', 'Tambah Merchandise')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Tambah Merchandise</h4>
    <p class="text-secondary mb-0">
        Tambahkan data merchandise baru ke dalam katalog.
    </p>
</div>

<div class="card p-4">

    <form action="{{ route('admin.merchandise.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Gambar Merchandise</label>
            <input type="file"
                   name="gambar"
                   class="form-control"
                   accept="image/*"
                   required>

            @error('gambar')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            <small class="text-secondary">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text"
                   name="nama_barang"
                   class="form-control"
                   value="{{ old('nama_barang') }}"
                   placeholder="Contoh: Kaos Maternal Disaster"
                   required>

            @error('nama_barang')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Event Terkait</label>
            <input type="text"
                   name="event_terkait"
                   class="form-control"
                   value="{{ old('event_terkait') }}"
                   placeholder="Contoh: Maternal Disaster 2026"
                   required>

            @error('event_terkait')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Harga Merchandise (Rp)</label>
                <input type="number"
                       name="harga"
                       class="form-control"
                       value="{{ old('harga') }}"
                       placeholder="Contoh: 150000"
                       min="0"
                       step="0.01"
                       required>

                @error('harga')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Stok Merchandise</label>
                <input type="number"
                       name="stok"
                       class="form-control"
                       value="{{ old('stok') }}"
                       placeholder="Contoh: 50"
                       min="0"
                       step="1"
                       required>

                @error('stok')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <hr class="border-secondary">

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('admin.merchandise.index') }}"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Simpan Merchandise
            </button>

        </div>

    </form>

</div>

@endsection