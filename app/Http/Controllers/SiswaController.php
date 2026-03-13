<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Siswa::with('kelas')->get();
        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        return view('siswa.create', compact('kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|max:7|unique:tbl_siswa,nis',
            'nama' => 'required|max:100',
            'id_kelas' => 'required|exists:tbl_kelas,id_kelas',
        ]);

        Siswa::create($validated);
        return redirect()->route('siswa.index')->with('success', 'Siswa Berhasil Ditambahkan');
    }

    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::all();
        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nama' => 'required|max:100',
            'id_kelas' => 'required|exists:tbl_kelas,id_kelas',
        ]);

        $siswa->update($validated);
        return redirect()->route('siswa.index')->with('success', 'Siswa Berhasil Diupdate');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->peminjaman()->count() > 0) {
            return redirect()->route('siswa.index')->with('error', 'Siswa masih memiliki riwayat transaksi');
        }
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Siswa Berhasil Dihapus');
    }
}
