<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Merchandise;
use Illuminate\Http\Request;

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
            'jumlah.required' => 'Jumlah pesanan wajib diisi.',
            'jumlah.min' => 'Jumlah pesanan minimal 1.',
        ]);

        $merchandise = Merchandise::findOrFail(
            $validated['merchandise_id']
        );

        if ($validated['jumlah'] > $merchandise->stok) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah' => 'Jumlah pesanan melebihi stok yang tersedia.',
                ]);
        }

        Pesanan::create($validated);

        return redirect()->route('pesan')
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
        ]);

        $pesanan = Pesanan::findOrFail($id);

        $pesanan->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }

    // =====================================
    // MENGHAPUS PESANAN
    // =====================================

    public function destroy(string $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $pesanan->delete();

        return redirect()->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus!');
    }
}