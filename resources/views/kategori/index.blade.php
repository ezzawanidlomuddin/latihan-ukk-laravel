@extends('layouts.main')
@section('title', 'Data Kategori')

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

@push('styles')
<link rel="stylesheet" href="{{ asset('template/dist/assets/extensions/simple-datatables/style.css') }}" />
<link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/table-datatable.css') }}" />
@endpush

@section('content')
<section class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title"><i class="fas fa-list"></i> Daftar Kategori</h5>
                <div>
                    <button id="btnExportPDF" class="btn btn-danger btn-sm me-2">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </button>
                    <a href="{{ route('kategori.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle"></i> Tambah Kategori
                    </a>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="table1">
                        <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-hashtag"></i> No</th>
                            <th><i class="fas fa-barcode"></i> Kode Kategori</th>
                            <th><i class="fas fa-tag"></i> Nama Kategori</th>
                            <th><i class="fas fa-cog"></i> Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($kategories as $index => $kategori)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $kategori->kode_kategori }}</strong></td>
                                <td>{{ $kategori->nama_kategori }}</td>
                                <td>
                                    <a href="{{ route('kategori.edit', $kategori->id_kategori) }}" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('kategori.destroy', $kategori->id_kategori) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('template/dist/assets/extensions/jspdf/jspdf.umd.min.js') }}"></script>
<script src="{{ asset('template/dist/assets/extensions/jspdf/jspdf.plugin.autotable.min.js') }}"></script>
<script src="{{ asset('template/dist/assets/extensions/simple-datatables/umd/simple-datatables.js') }}"></script>
<script src="{{ asset('js/datatable-setup.js') }}"></script>
<script>
    if(typeof initMyDataTable !== 'undefined') {
        initMyDataTable({
            tableId: "table1",
            pdfBtnId: "btnExportPDF",
            pdfTitle: "Data Kategori",
            pdfFilename: "data-kategori.pdf"
        });
    }
</script>
@endpush
