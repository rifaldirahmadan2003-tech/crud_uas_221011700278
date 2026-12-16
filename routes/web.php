<?php

use Illuminate\Support\Facades\Route;
use App\Models\Merchandise;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MerchandiseController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\LaporanController;


// ==================================================
// HALAMAN PUBLIC / WEBSITE
// ==================================================

// HOME
Route::get('/', function () {
    $merchandises = Merchandise::latest()
        ->take(4)
        ->get();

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


// HALAMAN PEMESANAN
Route::get('/pesan', function () {
    $merchandises = Merchandise::where('stok', '>', 0)->get();

    return view('pesan', compact('merchandises'));
})->name('pesan');


// SIMPAN PEMESANAN
Route::post('/pesan', [PesananController::class, 'store'])
    ->name('pesan.store');


// ==================================================
// AUTHENTICATION
// ==================================================

// HALAMAN LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');


// PROSES LOGIN
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');


// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==================================================
// ADMIN AREA
// ==================================================

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ------------------------------------------
        // DASHBOARD ADMIN
        // ------------------------------------------

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        // ------------------------------------------
        // CRUD MERCHANDISE
        // ------------------------------------------

        // CETAK PDF MERCHANDISE
        Route::get('/merchandise/pdf', [
            MerchandiseController::class,
            'cetakPdf'
        ])->name('merchandise.pdf');

        // RESOURCE MERCHANDISE
        Route::resource('merchandise', MerchandiseController::class)
            ->names('merchandise');


        // ------------------------------------------
        // MANAJEMEN PESANAN
        // ------------------------------------------

        Route::get('/pesanan', [PesananController::class, 'index'])
            ->name('pesanan.index');

        Route::put('/pesanan/{id}/status', [PesananController::class, 'updateStatus'])
            ->name('pesanan.updateStatus');

        Route::delete('/pesanan/{id}', [PesananController::class, 'destroy'])
            ->name('pesanan.destroy');


        // ------------------------------------------
        // LAPORAN DAN CETAK PDF
        // ------------------------------------------

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/cetak-pdf', [LaporanController::class, 'cetakPdf'])
            ->name('laporan.pdf');

    });