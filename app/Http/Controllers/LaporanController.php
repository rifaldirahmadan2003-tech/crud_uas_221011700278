<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // Menampilkan halaman laporan
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ]);

        $query = Pesanan::with('merchandise')->latest();

        // Filter tanggal awal
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('created_at', '>=', $request->tanggal_awal);
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        $pesanan = $query->get();

        // Statistik laporan
        $totalPesanan = $pesanan->count();

        $totalItem = $pesanan->sum('jumlah');

        // Menghitung nilai seluruh pesanan
        $totalNilaiPesanan = $pesanan->sum(function ($item) {
            return ($item->merchandise->harga ?? 0) * $item->jumlah;
        });

        return view('admin.laporan.index', compact(
            'pesanan',
            'totalPesanan',
            'totalItem',
            'totalNilaiPesanan'
        ));
    }

    // Mencetak laporan PDF
    public function cetakPdf(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ]);

        $query = Pesanan::with('merchandise')->latest();

        if ($request->filled('tanggal_awal')) {
            $query->whereDate('created_at', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        $pesanan = $query->get();

        $totalPesanan = $pesanan->count();

        $totalItem = $pesanan->sum('jumlah');

        $totalNilaiPesanan = $pesanan->sum(function ($item) {
            return ($item->merchandise->harga ?? 0) * $item->jumlah;
        });

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'pesanan',
            'totalPesanan',
            'totalItem',
            'totalNilaiPesanan'
        ));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('Laporan-Pesanan-Maternal-Disaster.pdf');
    }
}