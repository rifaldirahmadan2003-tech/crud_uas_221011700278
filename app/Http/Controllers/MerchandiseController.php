<?php

namespace App\Http\Controllers;

use App\Models\Merchandise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class MerchandiseController extends Controller
{
    // ==========================================
    // MENAMPILKAN SELURUH DATA MERCHANDISE
    // ==========================================

    public function index()
    {
        $merchandises = Merchandise::latest()->get();

        return view('admin.merchandise.index', compact('merchandises'));
    }


    // ==========================================
    // FORM TAMBAH MERCHANDISE
    // ==========================================

    public function create()
    {
        return view('admin.merchandise.create');
    }


    // ==========================================
    // MENYIMPAN MERCHANDISE
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_barang' => 'required|string|max:255',
            'event_terkait' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('merchandises', 'public');

        Merchandise::create($validated);

        return redirect()
            ->route('admin.merchandise.index')
            ->with('success', 'Data merchandise berhasil ditambahkan!');
    }


    // ==========================================
    // DETAIL MERCHANDISE
    // ==========================================

    public function show(string $id)
    {
        $merchandise = Merchandise::findOrFail($id);

        return view('merchandise.show', compact('merchandise'));
    }


    // ==========================================
    // FORM EDIT MERCHANDISE
    // ==========================================

    public function edit(string $id)
    {
        $merchandise = Merchandise::findOrFail($id);

        return view('admin.merchandise.edit', compact('merchandise'));
    }


    // ==========================================
    // UPDATE MERCHANDISE
    // ==========================================

    public function update(Request $request, string $id)
    {
        $merchandise = Merchandise::findOrFail($id);

        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_barang' => 'required|string|max:255',
            'event_terkait' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('gambar')) {

            if ($merchandise->gambar) {
                Storage::disk('public')->delete($merchandise->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('merchandises', 'public');
        }

        $merchandise->update($validated);

        return redirect()
            ->route('admin.merchandise.index')
            ->with('success', 'Data merchandise berhasil diperbarui!');
    }


    // ==========================================
    // HAPUS MERCHANDISE
    // ==========================================

    public function destroy(string $id)
    {
        $merchandise = Merchandise::findOrFail($id);

        if ($merchandise->gambar) {
            Storage::disk('public')->delete($merchandise->gambar);
        }

        $merchandise->delete();

        return redirect()
            ->route('admin.merchandise.index')
            ->with('success', 'Data merchandise berhasil dihapus!');
    }


    // ==========================================
    // CETAK LAPORAN MERCHANDISE PDF
    // ==========================================

    public function cetakPdf()
    {
        // Mengambil seluruh merchandise
        $merchandises = Merchandise::orderBy('id', 'asc')->get();

        // Mengubah gambar menjadi Base64
        // supaya bisa dibaca oleh DomPDF

        foreach ($merchandises as $item) {

            $item->gambar_base64 = null;

            if (
                $item->gambar &&
                Storage::disk('public')->exists($item->gambar)
            ) {

                $imageContent = Storage::disk('public')
                    ->get($item->gambar);

                $mime = Storage::disk('public')
                    ->mimeType($item->gambar);

                $item->gambar_base64 =
                    'data:' . $mime . ';base64,' .
                    base64_encode($imageContent);
            }
        }

        // Menghitung total merchandise
        $totalMerchandise = $merchandises->count();

        // Menghitung seluruh stok
        $totalStok = $merchandises->sum('stok');

        // Menghitung jumlah event unik
        $totalEvent = $merchandises
            ->pluck('event_terkait')
            ->filter()
            ->unique()
            ->count();

        // Membuat dokumen PDF
        $pdf = Pdf::loadView(
            'admin.merchandise.pdf',
            compact(
                'merchandises',
                'totalMerchandise',
                'totalStok',
                'totalEvent'
            )
        );

        // Ukuran A4 Landscape
        $pdf->setPaper('a4', 'landscape');

        // Menampilkan PDF di browser
        return $pdf->stream('Laporan-Data-Merchandise.pdf');
    }
}