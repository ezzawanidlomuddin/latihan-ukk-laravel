@extends('layouts.main')
@section('title', 'Edit Peminjaman')

@section('topbar')
<div class="topbar">
    <h1><i class="fas fa-hand-holding"></i> Data Peminjaman</h1>
    <div class="user-info">
        <span class="me-3"><i class="fas fa-user-circle me-2"></i> Admin</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</div>
@endsection

@section('content')
<section class="row">
    <div class="col-12 col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="fas fa-edit"></i> Edit Peminjaman</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form action="{{ route('peminjaman.update', $peminjaman->id_pinjam) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="nis" class="form-label">Siswa</label>
                            <select name="nis" id="nis" class="form-select" required>
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($siswas as $s)
                                    <option value="{{ $s->nis }}" {{ $peminjaman->nis == $s->nis ? 'selected' : '' }}>
                                        {{ $s->nis }} - {{ $s->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="id_barang" class="form-label">Barang</label>
                            <select name="id_barang" id="id_barang" class="form-select" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->id_barang }}" {{ $peminjaman->id_barang == $b->id_barang ? 'selected' : '' }}>
                                        {{ $b->kode_barang }} - {{ $b->nama_barang }} (Tersedia: {{ $b->jum_tersedia }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Perhatian: Mengubah barang akan mengembalikan stok barang lama dan mengurangi stok barang baru.</small>
                        </div>
                        <div class="form-group mb-3">
                            <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" class="form-control" id="tanggal_pinjam" value="{{ $peminjaman->tanggal_pinjam }}" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                            <input type="date" name="tanggal_kembali" class="form-control" id="tanggal_kembali" value="{{ $peminjaman->tanggal_kembali }}" required>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary me-2"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Peminjaman</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
