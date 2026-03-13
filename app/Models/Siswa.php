<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;
    protected $table = 'tbl_siswa';
    protected $primaryKey = 'nis';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['nis', 'nama', 'id_kelas'];
    
    public function kelas() { return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas'); }
    public function peminjaman() { return $this->hasMany(Peminjaman::class, 'nis', 'nis'); }
}
