@extends('layouts.admin')

@section('title', 'Edit Merchandise')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Edit Merchandise</h4>
    <p class="text-secondary mb-0">
        Perbarui informasi merchandise yang sudah tersedia.
    </p>
</div>

<div class="card p-4">

    <form action="{{ route('admin.merchandise.update', $merchandise->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Gambar Merchandise</label>

            <div class="mb-3">
                <img src="{{ asset('storage/' . $merchandise->gambar) }}"
                     alt="{{ $merchandise->nama_barang }}"
                     style="width: 130px; height: 130px; object-fit: cover; border-radius: 10px;">

                <div class="text-secondary mt-2">
                    Gambar merchandise saat ini.
                </div>
            </div>

            <input type="file"
                   name="gambar"
                   class="form-control"
                   accept="image/*">

            @error('gambar')
                <small class="text-danger">{{ $message }}</small>
            @enderror

            <small class="text-secondary">
                Kosongkan jika tidak ingin mengganti gambar.
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text"
                   name="nama_barang"
                   class="form-control"
                   value="{{ old('nama_barang', $merchandise->nama_barang) }}"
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
                   value="{{ old('event_terkait', $merchandise->event_terkait) }}"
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
                       value="{{ old('harga', $merchandise->harga) }}"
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
                       value="{{ old('stok', $merchandise->stok) }}"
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

            <button type="submit" class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i>
                Perbarui Merchandise
            </button>

        </div>

    </form>

</div>

@endsection