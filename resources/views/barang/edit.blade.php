@extends('layouts.main')
@section('title', 'Edit Barang')

@section('topbar')
<div class="topbar">
    <h1><i class="fas fa-boxes"></i> Data Barang</h1>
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
                <h4 class="card-title"><i class="fas fa-edit"></i> Edit Barang</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form action="{{ route('barang.update', $barang->id_barang) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="kode_barang" class="form-label">Kode Barang</label>
                            <input type="text" name="kode_barang" class="form-control" id="kode_barang" value="{{ $barang->kode_barang }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" id="nama_barang" value="{{ $barang->nama_barang }}" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="id_kategori" class="form-label">Kategori</label>
                            <select name="id_kategori" id="id_kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategories as $k)
                                    <option value="{{ $k->id_kategori }}" {{ $barang->id_kategori == $k->id_kategori ? 'selected' : '' }}>
                                        {{ $k->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-4">
                            <label for="jum_total" class="form-label">Jumlah Total Baru (Tidak boleh kurang dari stok yang sedang dipinjam)</label>
                            <input type="number" name="jum_total" class="form-control" id="jum_total" value="{{ $barang->jum_total }}" min="0" required>
                            <small class="text-muted d-block mt-1">Stok yang sedang dipinjam saat ini: {{ $dipinjam_count }}</small>
                            <small class="text-danger d-block">Perhatian! Stok tersedia akan ikut menyesuaikan jika jumlah total diubah.</small>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('barang.index') }}" class="btn btn-secondary me-2"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
