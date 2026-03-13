@extends('layouts.main')
@section('title', 'Edit Pengembalian')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Form Edit Pengembalian (KMB{{ str_pad($pengembalian->id_kembali, 3, '0', STR_PAD_LEFT) }})</h3>
            </div>
            <!-- form start -->
            <form action="{{ route('pengembalian.update', $pengembalian->id_kembali) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label>Peminjaman Terkait</label>
                        <input type="text" class="form-control" value="PMJ{{ str_pad($pengembalian->id_pinjam, 3, '0', STR_PAD_LEFT) }} - {{ $pengembalian->peminjaman->siswa->nama ?? '' }} - {{ $pengembalian->peminjaman->barang->nama_barang ?? '' }}" disabled>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_dikembalikan">Tanggal Dikembalikan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_dikembalikan" class="form-control" id="tanggal_dikembalikan" value="{{ old('tanggal_dikembalikan', $pengembalian->tanggal_dikembalikan) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="kondisi">Kondisi Barang <span class="text-danger">*</span></label>
                        <input type="text" name="kondisi" class="form-control" id="kondisi" placeholder="Cth: Baik, Rusak, dll" value="{{ old('kondisi', $pengembalian->kondisi) }}" required>
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">Update</button>
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-default float-right">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
