@extends('layouts.main')
@section('title', 'Tambah Pengembalian')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Pengembalian</h3>
            </div>
            <!-- form start -->
            <form action="{{ route('pengembalian.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="id_pinjam">Data Peminjaman (Hanya yg sedang DIPINJAM) <span class="text-danger">*</span></label>
                        <select name="id_pinjam" class="form-control" id="id_pinjam" required>
                            <option value="">-- Pilih Peminjaman --</option>
                            @foreach($peminjamans as $p)
                                <option value="{{ $p->id_pinjam }}" {{ old('id_pinjam') == $p->id_pinjam ? 'selected' : '' }}>PMJ{{ str_pad($p->id_pinjam, 3, '0', STR_PAD_LEFT) }} - {{ $p->siswa->nama ?? '' }} - {{ $p->barang->nama_barang ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_dikembalikan">Tanggal Dikembalikan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_dikembalikan" class="form-control" id="tanggal_dikembalikan" value="{{ old('tanggal_dikembalikan', date('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="kondisi">Kondisi Barang <span class="text-danger">*</span></label>
                        <input type="text" name="kondisi" class="form-control" id="kondisi" placeholder="Cth: Baik, Rusak, dll" value="{{ old('kondisi', 'Baik') }}" required>
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan (Kembalikan Barang)</button>
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-default float-right">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
