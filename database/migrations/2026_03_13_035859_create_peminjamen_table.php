<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_peminjaman', function (Blueprint $table) {
            $table->id('id_pinjam');
            $table->char('nis', 7)->collation('utf8mb4_unicode_ci');
            $table->unsignedBigInteger('id_barang');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali')->nullable();
            $table->enum('status_pinjam', ['DIPINJAM', 'KEMBALI'])->default('DIPINJAM');
            
            $table->foreign('nis')->references('nis')->on('tbl_siswa')->cascadeOnDelete();
            $table->foreign('id_barang')->references('id_barang')->on('tbl_barang')->cascadeOnDelete();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamen');
    }
};
