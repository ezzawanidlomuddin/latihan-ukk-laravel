<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    use HasFactory;
    protected $table = 'tbl_pengembalian';
    protected $primaryKey = 'id_kembali';
    protected $fillable = ['id_pinjam', 'tanggal_dikembalikan', 'kondisi'];

    public function peminjaman() { return $this->belongsTo(Peminjaman::class, 'id_pinjam', 'id_pinjam'); }
}
