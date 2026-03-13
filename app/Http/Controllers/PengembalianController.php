<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalians = Pengembalian::with('peminjaman.siswa', 'peminjaman.barang')->orderBy('tanggal_dikembalikan', 'desc')->get();
        return view('pengembalian.index', compact('pengembalians'));
    }

    public function create()
    {
        // Only get active loans (DIPINJAM)
        $peminjamans = Peminjaman::with('siswa', 'barang')->where('status_pinjam', 'DIPINJAM')->get();
        return view('pengembalian.create', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pinjam' => 'required|exists:tbl_peminjaman,id_pinjam|unique:tbl_pengembalian,id_pinjam',
            'tanggal_dikembalikan' => 'required|date',
            'kondisi' => 'required|max:50',
        ]);

        Pengembalian::create($validated);
        
        // update peminjaman status and stock
        $peminjaman = Peminjaman::find($validated['id_pinjam']);
        $peminjaman->update([
            'status_pinjam' => 'KEMBALI',
            'tanggal_kembali' => $validated['tanggal_dikembalikan']
        ]);
        $peminjaman->barang->increment('jum_tersedia');

        return redirect()->route('pengembalian.index')->with('success', 'Barang berhasil dikembalikan');
    }

    public function edit(Pengembalian $pengembalian)
    {
        $peminjamans = Peminjaman::with('siswa', 'barang')->get();
        return view('pengembalian.edit', compact('pengembalian', 'peminjamans'));
    }

    public function update(Request $request, Pengembalian $pengembalian)
    {
        $validated = $request->validate([
            'tanggal_dikembalikan' => 'required|date',
            'kondisi' => 'required|max:50',
        ]);
        
        $pengembalian->update($validated);
        // Also sync the return date on the peminjaman record
        $pengembalian->peminjaman->update(['tanggal_kembali' => $validated['tanggal_dikembalikan']]);

        return redirect()->route('pengembalian.index')->with('success', 'Data Pengembalian Berhasil Diupdate');
    }

    public function destroy(Pengembalian $pengembalian)
    {
        // Cancel return means it goes back to DIPINJAM
        $peminjaman = $pengembalian->peminjaman;
        $peminjaman->update(['status_pinjam' => 'DIPINJAM', 'tanggal_kembali' => null]);
        $peminjaman->barang->decrement('jum_tersedia');
        
        $pengembalian->delete();
        return redirect()->route('pengembalian.index')->with('success', 'Data Pengembalian Berhasil Dihapus (Status meminjam dikembalikan)');
    }
}
