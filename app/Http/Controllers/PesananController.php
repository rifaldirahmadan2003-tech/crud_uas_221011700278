<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Merchandise;
use Barryvdh\DomPDF\Facade\Pdf;

class PesananController extends Controller
{
    // =====================================
    // MENYIMPAN PESANAN DARI PENGUNJUNG
    // =====================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'merchandise_id' => 'required|exists:merchandises,id',
            'jumlah' => 'required|integer|min:1',
            'catatan' => 'nullable|string',
        ], [
            'nama_pemesan.required' => 'Nama pemesan wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'merchandise_id.required' => 'Silakan pilih merchandise.',
            'merchandise_id.exists' => 'Merchandise yang dipilih tidak tersedia.',
            'jumlah.required' => 'Jumlah pesanan wajib diisi.',
            'jumlah.integer' => 'Jumlah pesanan harus berupa angka bulat.',
            'jumlah.min' => 'Jumlah pesanan minimal 1.',
        ]);

        $merchandise = Merchandise::findOrFail(
            $validated['merchandise_id']
        );

        // CEK KETERSEDIAAN STOK

        if ($validated['jumlah'] > $merchandise->stok) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah' => 'Jumlah pesanan melebihi stok yang tersedia.',
                ]);
        }

        // SIMPAN PESANAN

        Pesanan::create($validated);

        return redirect()
            ->route('pesan')
            ->with('success', 'Pesanan berhasil dikirim! Silakan tunggu konfirmasi.');
    }


    // =====================================
    // MENAMPILKAN DAFTAR PESANAN ADMIN
    // =====================================

    public function index()
    {
        $pesanans = Pesanan::with('merchandise')
            ->latest()
            ->get();

        return view('admin.pesanan.index', compact('pesanans'));
    }


    // =====================================
    // MEMPERBARUI STATUS PESANAN
    // =====================================

    public function updateStatus(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu Konfirmasi,Diproses,Selesai,Dibatalkan',
        ], [
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in' => 'Status pesanan tidak valid.',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.pesanan.index')
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }


    // =====================================
    // MENGHAPUS PESANAN
    // =====================================

    public function destroy(string $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $pesanan->delete();

        return redirect()
            ->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus!');
    }


    // =====================================
    // CETAK LAPORAN PESANAN PDF
    // =====================================

    public function cetakPdf(Request $request)
    {
        // VALIDASI FILTER TANGGAL

        $validated = $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_awal',
        ], [
            'tanggal_awal.date' => 'Format tanggal awal tidak valid.',
            'tanggal_akhir.date' => 'Format tanggal akhir tidak valid.',
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);


        // MENGAMBIL DATA PESANAN

        $query = Pesanan::with('merchandise');


        // FILTER TANGGAL AWAL

        if (!empty($validated['tanggal_awal'])) {

            $query->whereDate(
                'created_at',
                '>=',
                $validated['tanggal_awal']
            );

        }


        // FILTER TANGGAL AKHIR

        if (!empty($validated['tanggal_akhir'])) {

            $query->whereDate(
                'created_at',
                '<=',
                $validated['tanggal_akhir']
            );

        }


        // URUTKAN DATA PESANAN

        $pesanan = $query
            ->latest()
            ->get();


        // =====================================
        // MENGHITUNG TOTAL PESANAN
        // =====================================

        $totalPesanan = $pesanan->count();


        // =====================================
        // MENGHITUNG TOTAL ITEM
        // =====================================

        $totalItem = $pesanan->sum('jumlah');


        // =====================================
        // MENGHITUNG TOTAL NILAI PESANAN
        // =====================================

        $totalNilaiPesanan = $pesanan->sum(function ($item) {

            $harga = $item->merchandise->harga ?? 0;

            return $harga * $item->jumlah;

        });


        // =====================================
        // MEMBUAT DOKUMEN PDF
        // =====================================

        $pdf = Pdf::loadView(
            'admin.pesanan.pdf',
            compact(
                'pesanan',
                'totalPesanan',
                'totalItem',
                'totalNilaiPesanan'
            )
        );


        // FORMAT KERTAS A4 LANDSCAPE

        $pdf->setPaper('a4', 'landscape');


        // TAMPILKAN PDF DI BROWSER
        // TIDAK LANGSUNG DOWNLOAD

        return $pdf->stream(
            'Laporan-Pesanan-Maternal-Disaster.pdf'
        );
    }
}