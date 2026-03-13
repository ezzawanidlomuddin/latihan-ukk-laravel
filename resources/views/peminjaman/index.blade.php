@extends('layouts.main')
@section('title', 'Data Peminjaman')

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

@push('styles')
<link rel="stylesheet" href="{{ asset('template/dist/assets/extensions/simple-datatables/style.css') }}" />
<link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/table-datatable.css') }}" />
@endpush

@section('content')
<section class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title"><i class="fas fa-list"></i> Daftar Peminjaman</h5>
                <div>
                    <button id="btnExportPDF" class="btn btn-danger btn-sm me-2">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </button>
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle"></i> Tambah Peminjaman
                    </a>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                
                <div class="mb-3 d-flex flex-wrap align-items-center gap-2">
                    <label for="filterStatus" class="form-label mb-0 fw-bold d-flex align-items-center">
                        <i class="fas fa-filter text-primary me-2"></i> Filter:
                    </label>
                    <select class="form-select" id="filterStatus" style="width: auto; min-width: 150px; border-radius: 8px; border-color: #cbd5e1; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
                        <option value="">Semua Status</option>
                        <option value="DIPINJAM">Dipinjam</option>
                        <option value="KEMBALI">Dikembalikan</option>
                    </select>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="table1">
                        <thead class="table-light">
                        <tr>
                            <th><i class="fas fa-hashtag"></i> No</th>
                            <th><i class="fas fa-user"></i> Siswa</th>
                            <th><i class="fas fa-tools"></i> Barang</th>
                            <th><i class="fas fa-calendar-alt"></i> Tgl Pinjam</th>
                            <th><i class="fas fa-calendar-check"></i> Tgl Kembali</th>
                            <th><i class="fas fa-info-circle"></i> Status</th>
                            <th><i class="fas fa-cog"></i> Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($peminjamans as $index => $p)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $p->siswa->nama ?? '-' }}</td>
                                <td>{{ $p->barang->nama_barang ?? '-' }}</td>
                                <td>{{ date('d-m-Y', strtotime($p->tanggal_pinjam)) }}</td>
                                <td>{{ date('d-m-Y', strtotime($p->tanggal_kembali)) }}</td>
                                <td>
                                    <span class="badge {{ $p->status_pinjam == 'DIPINJAM' ? 'bg-warning' : 'bg-success' }}">
                                        {{ $p->status_pinjam }}
                                    </span>
                                </td>
                                <td>
                                    @if($p->status_pinjam == 'DIPINJAM')
                                    <form action="{{ route('peminjaman.kembali', $p->id_pinjam) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin barang ini sudah dikembalikan?')">
                                        @csrf
                                        <button class="btn btn-success btn-sm"><i class="fas fa-check"></i> Kembali</button>
                                    </form>
                                    @endif
                                    <form action="{{ route('peminjaman.destroy', $p->id_pinjam) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
            pdfTitle: "Data Peminjaman",
            pdfFilename: "data-peminjaman.pdf",
            filterId: "filterStatus",
            filterColIndex: 5
        });
    }
</script>
@endpush
