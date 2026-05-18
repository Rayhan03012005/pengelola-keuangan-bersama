<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function dashboard()
    {
        $totalBarang   = Barang::count();
        $totalKategori = Barang::distinct('kategori')->count('kategori');
        $stokHabis     = Barang::where('stok', '<=', 5)->count();
        $barangHariIni = Barang::whereDate('created_at', now()->toDateString())->count();

        $barangs = Barang::latest()->paginate(10);

        return view('dashboard', compact(
            'totalBarang',
            'totalKategori',
            'stokHabis',
            'barangHariIni',
            'barangs'
        ));
    }

    public function index()
    {
        $barangs = Barang::latest()->paginate(10);
        return view('pendaftaran.index', compact('barangs'));   // ← Diubah
    }

    public function create()
    {
        return view('pendaftaran.create');   // ← Diubah
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required|string|max:255',
            'satuan'      => 'required|string|max:50',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('gambar', 'public');
        }

        Barang::create([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori'    => $request->kategori,
            'satuan'      => $request->satuan,
            'stok'        => $request->stok,
            'harga'       => $request->harga,
            'gambar'      => $path,
        ]);

        return redirect()->route('barang.index')
                        ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('pendaftaran.edit', compact('barang'));   // ← Diubah
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs,kode_barang,' . $barang->id . ',id',
            'nama_barang' => 'required|string|max:255',
            'kategori'    => 'required|string|max:255',
            'satuan'      => 'required|string|max:50',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $barang->gambar;
        if ($request->hasFile('gambar')) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            $path = $request->file('gambar')->store('gambar', 'public');
        }

        $barang->update([
            'kode_barang' => $request->kode_barang,
            'nama_barang' => $request->nama_barang,
            'kategori'    => $request->kategori,
            'satuan'      => $request->satuan,
            'stok'        => $request->stok,
            'harga'       => $request->harga,
            'gambar'      => $path,
        ]);

        return redirect()->route('barang.index')
                        ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->gambar) {
            Storage::disk('public')->delete($barang->gambar);
        }
        $barang->delete();

        return redirect()->route('barang.index')
                        ->with('success', 'Barang berhasil dihapus.');
    }
}