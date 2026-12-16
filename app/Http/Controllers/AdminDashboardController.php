<?php

namespace App\Http\Controllers;

use App\Models\Merchandise;
use App\Models\Pesanan;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistik merchandise
        $totalMerchandise = Merchandise::count();

        $totalStok = Merchandise::sum('stok');

        // Statistik pesanan
        $totalPesanan = Pesanan::count();

        $pesananMenunggu = Pesanan::where(
            'status',
            'Menunggu Konfirmasi'
        )->count();

        // Pesanan terbaru
        $pesananTerbaru = Pesanan::with('merchandise')
            ->latest()
            ->take(5)
            ->get();

        // Informasi stok menipis (1 sampai 5)
        $stokMenipis = Merchandise::whereBetween('stok', [1, 5])
            ->orderBy('stok', 'asc')
            ->get();

        // Informasi stok habis (0)
        $stokHabis = Merchandise::where('stok', 0)
            ->get();

        // Jumlah stok menipis dan habis
        $jumlahStokMenipis = $stokMenipis->count();

        $jumlahStokHabis = $stokHabis->count();

        return view('admin.dashboard', compact(
            'totalMerchandise',
            'totalStok',
            'totalPesanan',
            'pesananMenunggu',
            'pesananTerbaru',
            'stokMenipis',
            'stokHabis',
            'jumlahStokMenipis',
            'jumlahStokHabis'
        ));
    }
}