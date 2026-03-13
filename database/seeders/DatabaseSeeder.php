<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Kelas;
use App\Models\Barang;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        Kategori::insert([
            ['kode_kategori' => 'KEL01', 'nama_kategori' => 'Elektronik'],
            ['kode_kategori' => 'KFU01', 'nama_kategori' => 'Furniture'],
            ['kode_kategori' => 'KAT01', 'nama_kategori' => 'Alat Tulis'],
            ['kode_kategori' => 'KLA01', 'nama_kategori' => 'Laboratorium'],
            ['kode_kategori' => 'KOL01', 'nama_kategori' => 'Olahraga'],
        ]);

        Kelas::insert([
            ['nama_kelas' => 'XII RPL A'],
            ['nama_kelas' => 'XII RPL B'],
            ['nama_kelas' => 'XII MM A'],
            ['nama_kelas' => 'XII TKJ A'],
        ]);

        Barang::insert([
            ['kode_barang' => 'ELK001', 'nama_barang' => 'Laptop Lenovo', 'id_kategori' => 1, 'jum_total' => 10, 'jum_tersedia' => 8],
            ['kode_barang' => 'ELK002', 'nama_barang' => 'Proyektor Epson', 'id_kategori' => 1, 'jum_total' => 5, 'jum_tersedia' => 4],
            ['kode_barang' => 'FUR001', 'nama_barang' => 'Meja Siswa', 'id_kategori' => 2, 'jum_total' => 30, 'jum_tersedia' => 28],
            ['kode_barang' => 'FUR002', 'nama_barang' => 'Kursi Siswa', 'id_kategori' => 2, 'jum_total' => 40, 'jum_tersedia' => 36],
            ['kode_barang' => 'ATK001', 'nama_barang' => 'Spidol Whiteboard', 'id_kategori' => 3, 'jum_total' => 50, 'jum_tersedia' => 45],
            ['kode_barang' => 'LAB001', 'nama_barang' => 'Mikroskop', 'id_kategori' => 4, 'jum_total' => 8, 'jum_tersedia' => 7],
            ['kode_barang' => 'OLH001', 'nama_barang' => 'Bola Basket', 'id_kategori' => 5, 'jum_total' => 12, 'jum_tersedia' => 10],
        ]);

        Siswa::insert([
            ['nis' => '2401001', 'nama' => 'Andi Pratama', 'id_kelas' => 1],
            ['nis' => '2401002', 'nama' => 'Budi Santoso', 'id_kelas' => 1],
            ['nis' => '2402001', 'nama' => 'Citra Dewi', 'id_kelas' => 2],
            ['nis' => '2402002', 'nama' => 'Dina Lestari', 'id_kelas' => 2],
            ['nis' => '2403001', 'nama' => 'Eko Saputra', 'id_kelas' => 3],
            ['nis' => '2404001', 'nama' => 'Fina Maharani', 'id_kelas' => 4],
        ]);
    }
}
