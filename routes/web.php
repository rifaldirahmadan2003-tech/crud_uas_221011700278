<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MerchandiseController;
use App\Http\Controllers\PesananController;
use App\Models\Merchandise;

// =====================================
// HALAMAN PUBLIK
// =====================================

// HOME
Route::get('/', function () {
    $merchandises = Merchandise::latest()->take(4)->get();

    return view('home', compact('merchandises'));
})->name('home');

// TENTANG KAMI
Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

// KATALOG MERCHANDISE
Route::get('/merchandise', function () {
    $merchandises = Merchandise::latest()->get();

    return view('merchandise.index', compact('merchandises'));
})->name('merchandise.index');

// DETAIL MERCHANDISE
Route::get('/merchandise/{id}', [MerchandiseController::class, 'show'])
    ->name('merchandise.show');


// =====================================
// HALAMAN PEMESANAN
// =====================================

// MENAMPILKAN FORM PEMESANAN
Route::get('/pesan', function () {
    $merchandises = Merchandise::where('stok', '>', 0)->get();

    return view('pesan', compact('merchandises'));
})->name('pesan');

// MENYIMPAN DATA PEMESANAN
Route::post('/pesan', [PesananController::class, 'store'])
    ->name('pesan.store');


// =====================================
// HALAMAN ADMIN - CRUD MERCHANDISE
// =====================================

Route::resource('/admin/merchandise', MerchandiseController::class)
    ->names('admin.merchandise');


// =====================================
// HALAMAN ADMIN - MANAJEMEN PESANAN
// =====================================

// MENAMPILKAN DAFTAR PESANAN
Route::get('/admin/pesanan', [PesananController::class, 'index'])
    ->name('admin.pesanan.index');

// MEMPERBARUI STATUS PESANAN
Route::put('/admin/pesanan/{id}/status', [PesananController::class, 'updateStatus'])
    ->name('admin.pesanan.updateStatus');

// MENGHAPUS PESANAN
Route::delete('/admin/pesanan/{id}', [PesananController::class, 'destroy'])
    ->name('admin.pesanan.destroy');