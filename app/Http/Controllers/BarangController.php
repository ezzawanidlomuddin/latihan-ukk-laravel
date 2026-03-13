<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with('kategori')->get();
        return view('barang.index', compact('barangs'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('barang.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'nullable|max:10|unique:tbl_barang,kode_barang',
            'nama_barang' => 'required|max:100',
            'id_kategori' => 'required|exists:tbl_kategori,id_kategori',
            'jum_total' => 'required|integer|min:0',
        ]);
        
        $validated['jum_tersedia'] = $validated['jum_total']; // initially available equals total
        Barang::create($validated);
        return redirect()->route('barang.index')->with('success', 'Barang Berhasil Ditambahkan');
    }

    public function edit(Barang $barang)
    {
        $kategori = Kategori::all();
        return view('barang.edit', compact('barang', 'kategori'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|max:100',
            'id_kategori' => 'required|exists:tbl_kategori,id_kategori',
            'jum_total' => 'required|integer|min:0',
            'jum_tersedia' => 'required|integer|min:0|lte:jum_total',
        ]);

        $barang->update($validated);
        return redirect()->route('barang.index')->with('success', 'Barang Berhasil Diupdate');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->peminjaman()->count() > 0) {
            return redirect()->route('barang.index')->with('error', 'Gagal: Barang ini memiliki riwayat peminjaman.');
        }
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang Berhasil Dihapus');
    }
}
