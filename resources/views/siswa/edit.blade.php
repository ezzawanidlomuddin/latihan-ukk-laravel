@extends('layouts.main')
@section('title', 'Edit Siswa')

@section('topbar')
<div class="topbar">
    <h1><i class="fas fa-user-graduate"></i> Data Siswa</h1>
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
                <h4 class="card-title"><i class="fas fa-edit"></i> Edit Siswa</h4>
            </div>
            <div class="card-content">
                <div class="card-body">
                    <form action="{{ route('siswa.update', $siswa->nis) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-3">
                            <label for="nis" class="form-label">NIS</label>
                            <input type="text" name="nis" class="form-control" id="nis" value="{{ $siswa->nis }}" readonly>
                            <small class="text-muted">NIS tidak bisa diubah.</small>
                        </div>
                        <div class="form-group mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" id="nama" value="{{ $siswa->nama }}" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="id_kelas" class="form-label">Kelas</label>
                            <select name="id_kelas" id="id_kelas" class="form-select" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id_kelas }}" {{ $siswa->id_kelas == $k->id_kelas ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('siswa.index') }}" class="btn btn-secondary me-2"><i class="fas fa-arrow-left"></i> Kembali</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
