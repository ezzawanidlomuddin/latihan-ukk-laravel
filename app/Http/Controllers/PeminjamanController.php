<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Models\Barang;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['siswa', 'barang'])->orderBy('tanggal_pinjam', 'desc')->get();
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $siswas = Siswa::all();
        $barangs = Barang::where('jum_tersedia', '>', 0)->get();
        return view('peminjaman.create', compact('siswas', 'barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|exists:tbl_siswa,nis',
            'id_barang' => 'required|exists:tbl_barang,id_barang',
            'tanggal_pinjam' => 'required|date',
            'status_pinjam' => 'required|in:DIPINJAM,KEMBALI',
        ]);

        $barang = Barang::find($validated['id_barang']);
        if ($barang->jum_tersedia <= 0) {
            return back()->with('error', 'Stok barang habis.');
        }

        Peminjaman::create($validated);
        
        // update stok
        if ($validated['status_pinjam'] == 'DIPINJAM') {
            $barang->decrement('jum_tersedia');
        }

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman Berhasil Ditambahkan');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $siswas = Siswa::all();
        $barangs = Barang::all();
        return view('peminjaman.edit', compact('peminjaman', 'siswas', 'barangs'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'nis' => 'required|exists:tbl_siswa,nis',
            'id_barang' => 'required|exists:tbl_barang,id_barang',
            'tanggal_pinjam' => 'required|date',
            'status_pinjam' => 'required|in:DIPINJAM,KEMBALI',
        ]);

        // Logic check if status changes from DIPINJAM to KEMBALI
        if ($peminjaman->status_pinjam == 'DIPINJAM' && $validated['status_pinjam'] == 'KEMBALI') {
            $barang = Barang::find($validated['id_barang']);
            $barang->increment('jum_tersedia');
            $peminjaman->update([
                'tanggal_kembali' => now()->toDateString() // autocalculated
            ]);
        } elseif ($peminjaman->status_pinjam == 'KEMBALI' && $validated['status_pinjam'] == 'DIPINJAM') {
            $barang = Barang::find($validated['id_barang']);
            $barang->decrement('jum_tersedia');
            $validated['tanggal_kembali'] = null; // reset to null if somehow changed back to DIPINJAM mid edit
        }

        $peminjaman->update($validated);
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman Berhasil Diupdate');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status_pinjam === 'DIPINJAM') {
            $peminjaman->barang->increment('jum_tersedia');
        }
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman Berhasil Dihapus');
    }
}
