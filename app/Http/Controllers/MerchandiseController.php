<?php

namespace App\Http\Controllers;

use App\Models\Merchandise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MerchandiseController extends Controller
{
    // Menampilkan seluruh data merchandise
    public function index()
    {
        $merchandises = Merchandise::latest()->get();

        return view('admin.merchandise.index', compact('merchandises'));
    }

    // Menampilkan form tambah merchandise
    public function create()
    {
        return view('admin.merchandise.create');
    }

    // Menyimpan merchandise baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_barang' => 'required|string|max:255',
            'event_terkait' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        // Upload gambar
        $validated['gambar'] = $request->file('gambar')
            ->store('merchandises', 'public');

        // Simpan data
        Merchandise::create($validated);

        return redirect()
            ->route('admin.merchandise.index')
            ->with('success', 'Data merchandise berhasil ditambahkan!');
    }

    // Menampilkan detail merchandise
    public function show(string $id)
    {
        $merchandise = Merchandise::findOrFail($id);

        return view('merchandise.show', compact('merchandise'));
    }

    // Menampilkan form edit merchandise
    public function edit(string $id)
    {
        $merchandise = Merchandise::findOrFail($id);

        return view('admin.merchandise.edit', compact('merchandise'));
    }

    // Memperbarui data merchandise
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

        // Jika ada gambar baru, hapus gambar lama
        if ($request->hasFile('gambar')) {

            if ($merchandise->gambar) {
                Storage::disk('public')->delete($merchandise->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('merchandises', 'public');
        }

        // Update data
        $merchandise->update($validated);

        return redirect()
            ->route('admin.merchandise.index')
            ->with('success', 'Data merchandise berhasil diperbarui!');
    }

    // Menghapus data merchandise
    public function destroy(string $id)
    {
        $merchandise = Merchandise::findOrFail($id);

        // Hapus file gambar
        if ($merchandise->gambar) {
            Storage::disk('public')->delete($merchandise->gambar);
        }

        // Hapus data
        $merchandise->delete();

        return redirect()
            ->route('admin.merchandise.index')
            ->with('success', 'Data merchandise berhasil dihapus!');
    }
}
