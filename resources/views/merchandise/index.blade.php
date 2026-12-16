@extends('layouts.public')

@section('title', 'Merchandise - Katalog Produk')

@section('content')
<section class="container py-5">

    {{-- HEADER KATALOG --}}
    <div class="text-center mb-5">
        <span class="badge bg-primary mb-3">Katalog Produk</span>

        <h1 class="fw-bold display-5">
            Temukan Merchandise Favoritmu
        </h1>

        <p class="text-secondary">
            Jelajahi berbagai merchandise menarik untuk event pilihanmu.
        </p>
    </div>

    {{-- DAFTAR MERCHANDISE --}}
    <div class="row g-4">

        @forelse($merchandises as $item)

            <div class="col-md-6 col-lg-3">

                <div class="card h-100 border-0 shadow-sm"
                     style="background: #1f2937; color: #f9fafb; border-radius: 12px; overflow: hidden;">

                    {{-- GAMBAR MERCHANDISE --}}
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->gambar) }}"
                        class="card-img-top"
                        alt="{{ $item->nama_barang }}"
                        style="width: 100%; height: 220px; object-fit: cover;"
                        loading="lazy"
                    >

                    {{-- INFORMASI PRODUK --}}
                    <div class="card-body d-flex flex-column">

                        <small class="text-primary mb-2 fw-semibold">
                            {{ $item->event_terkait }}
                        </small>

                        <h5 class="fw-bold mb-3">
                            {{ $item->nama_barang }}
                        </h5>

                        <h5 class="text-primary fw-bold mb-3">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </h5>

                        <p class="text-secondary mb-3">
                            Stok tersedia: {{ $item->stok }}
                        </p>

                        {{-- TOMBOL DETAIL --}}
                        <a href="{{ route('merchandise.show', $item->id) }}"
                           class="btn btn-outline-primary mt-auto">
                            Lihat Detail
                        </a>

                    </div>
                </div>

            </div>

        @empty

            <div class="col-12 text-center py-5">

                <i class="bi bi-box-seam display-3 text-secondary"></i>

                <h4 class="mt-3">
                    Belum Ada Merchandise
                </h4>

                <p class="text-secondary">
                    Produk merchandise belum tersedia saat ini.
                </p>

            </div>

        @endforelse

    </div>

</section>
@endsection