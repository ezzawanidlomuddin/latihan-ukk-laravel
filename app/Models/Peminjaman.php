<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    protected $table = 'tbl_peminjaman';
    protected $primaryKey = 'id_pinjam';
    protected $fillable = ['nis', 'id_barang', 'tanggal_pinjam', 'tanggal_kembali', 'status_pinjam'];

    public function siswa() { return $this->belongsTo(Siswa::class, 'nis', 'nis'); }
    public function barang() { return $this->belongsTo(Barang::class, 'id_barang', 'id_barang'); }
    public function pengembalian() { return $this->hasMany(Pengembalian::class, 'id_pinjam', 'id_pinjam'); }
}
