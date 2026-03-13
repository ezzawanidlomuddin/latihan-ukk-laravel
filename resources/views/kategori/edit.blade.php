@extends('layouts.main')
@section('title', 'Edit Kategori')

@section('topbar')
<div class="topbar">
    <h1><i class="fas fa-tags"></i> Data Kategori</h1>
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
                <h4 class="card-title"><i class="fas fa-edit"></i> Edit Kategori</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="kode_kategori" class="form-label">Kode Kategori</label>
                            <input type="text" name="kode_kategori" class="form-control" id="kode_kategori" value="{{ $kategori->kode_kategori }}" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="nama_kategori" class="form-label">Nama Kategori</label>
                            <input type="text" name="nama_kategori" class="form-control" id="nama_kategori" value="{{ $kategori->nama_kategori }}" required>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('kategori.index') }}" class="btn btn-secondary me-2"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
