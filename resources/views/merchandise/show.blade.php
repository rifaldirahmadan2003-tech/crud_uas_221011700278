@extends('layouts.public')

@section('title', 'Detail Merchandise')

@section('content')
<section class="container py-5">

    <a href="{{ route('merchandise.index') }}"
       class="btn btn-outline-secondary mb-4">
        <i class="bi bi-arrow-left"></i> Kembali ke Katalog
    </a>

    <div class="row g-5 align-items-center">

        <div class="col-lg-6">
            <img src="{{ asset('storage/' . $merchandise->gambar) }}"
                 alt="{{ $merchandise->nama_barang }}"
                 class="img-fluid rounded-4 w-100"
                 style="max-height: 480px; object-fit: cover;">
        </div>

        <div class="col-lg-6">
            <span class="badge bg-primary mb-3">
                {{ $merchandise->event_terkait }}
            </span>

            <h1 class="fw-bold mb-3">
                {{ $merchandise->nama_barang }}
            </h1>

            <h2 class="text-primary fw-bold mb-4">
                Rp {{ number_format($merchandise->harga, 0, ',', '.') }}
            </h2>

            <p class="text-secondary">
                Merchandise ini tersedia untuk kebutuhan event
                {{ $merchandise->event_terkait }}.
            </p>

            <p>
                <i class="bi bi-box-seam text-primary"></i>
                Stok tersedia:
                <strong>{{ $merchandise->stok }}</strong>
            </p>

            @if($merchandise->stok > 0)
                <a href="{{ route('pesan') }}"
                   class="btn btn-primary btn-lg mt-3">
                    <i class="bi bi-cart"></i> Pesan Sekarang
                </a>
            @else
                <button class="btn btn-secondary btn-lg mt-3" disabled>
                    Stok Habis
                </button>
            @endif
        </div>

    </div>
</section>
@endsection