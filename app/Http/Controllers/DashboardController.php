<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalBarang = Barang::sum('jum_total');
        $totalPeminjaman = Peminjaman::count();
        $totalDikembalikan = Peminjaman::where('status_pinjam', 'KEMBALI')->count();

        // Data for recent transactions table matching old PHP's dashboard summary view
        $recentTransactions = Peminjaman::with(['siswa', 'barang'])
            ->orderBy('tanggal_pinjam', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalSiswa', 'totalBarang', 'totalPeminjaman', 'totalDikembalikan', 'recentTransactions'
        ));
    }
}
