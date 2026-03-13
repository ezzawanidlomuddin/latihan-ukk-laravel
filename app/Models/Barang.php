<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;
    protected $table = 'tbl_barang';
    protected $primaryKey = 'id_barang';
    protected $fillable = ['kode_barang', 'nama_barang', 'id_kategori', 'jum_total', 'jum_tersedia'];
    
    public function kategori() { return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori'); }
    public function peminjaman() { return $this->hasMany(Peminjaman::class, 'id_barang', 'id_barang'); }
}
