<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::all();
        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('kelas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|max:50|unique:tbl_kelas,nama_kelas',
        ]);

        Kelas::create($validated);
        return redirect()->route('kelas.index')->with('success', 'Kelas Berhasil Ditambahkan');
    }

    public function edit(Kelas $kela) // Laravel singularizes 'kelas' to 'kela' by default
    {
        return view('kelas.edit', compact('kela'));
    }

    public function update(Request $request, Kelas $kela)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|max:50|unique:tbl_kelas,nama_kelas,' . $kela->id_kelas . ',id_kelas',
        ]);

        $kela->update($validated);
        return redirect()->route('kelas.index')->with('success', 'Kelas Berhasil Diupdate');
    }

    public function destroy(Kelas $kela)
    {
        if ($kela->siswa()->count() > 0) {
            return redirect()->route('kelas.index')->with('error', 'Gagal dihapus: Masih ada Siswa di Kelas ini');
        }
        $kela->delete();
        return redirect()->route('kelas.index')->with('success', 'Kelas Berhasil Dihapus');
    }
}
