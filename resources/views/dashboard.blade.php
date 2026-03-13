@extends('layouts.main')

@section('title', 'Dashboard - UKK Peminjaman')

@push('styles')
<style>
    .timeline { position: relative; padding: 20px 0; }
    .timeline-item { display: flex; position: relative; }
    .timeline-item::before { content: ''; position: absolute; left: 11px; top: 30px; width: 2px; height: calc(100% + 20px); background-color: #e0e0e0; }
    .timeline-item:last-child::before { display: none; }
    .timeline-point { min-width: 24px; width: 24px; height: 24px; border-radius: 50%; margin-right: 20px; position: relative; z-index: 1; border: 3px solid white; box-shadow: 0 0 0 2px #e0e0e0; }
    .timeline-content { flex: 1; padding-top: 2px; }
</style>
<link rel="stylesheet" href="{{ asset('template/dist/assets/extensions/simple-datatables/style.css') }}" />
<link rel="stylesheet" href="{{ asset('template/dist/assets/compiled/css/table-datatable.css') }}" />
@endpush

@section('content')
<div class="topbar">
    <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
    <div class="user-info">
        <span class="me-3"><i class="fas fa-user-circle me-2"></i> Admin</span>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>
</div>

<section class="row mt-3">
    <div class="col-12 col-lg-12">
        <div class="row">
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon purple mb-2">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Total Siswa</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalSiswa }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon blue mb-2">
                                    <i class="fas fa-tools"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Total Barang</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalBarang }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon orange mb-2">
                                    <i class="fas fa-clipboard-list"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Total Peminjaman</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalPeminjaman }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon red mb-2">
                                    <i class="fas fa-hand-holding"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Sedang Dipinjam</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalDipinjam ?? 0 }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon green mb-2">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Sudah Dikembalikan</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalDikembalikan }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon pink mb-2">
                                    <i class="fas fa-chalkboard"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Total Kelas</h6>
                                <h1 class="font-extrabold mb-0"> {{ $totalKelas ?? 0 }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-8">
                <!-- CHART PLACEHOLDER (You can copy JS chart script below if needed) -->
                 <div class="card h-100 mb-0 d-flex">
                 	<div class="card-header">
                 		<h5><i class="fas fa-chart-bar"></i> Info Chart Stats</h5>
                 	</div>
                 	<div class="card-body d-flex flex-column flex-grow-1 align-items-center justify-content-center text-muted">
                 		(Grafik Dinamis di Integrasikan di Blade Section)
                 	</div>
                 </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-timeline"></i> Riwayat Aktivitas</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            @foreach ($recentTransactions as $item)
                                <div class="timeline-item mb-4">
                                    <div class="timeline-point bg-{{ ($item->status_pinjam === 'DIPINJAM') ? 'warning' : 'success' }}"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">
                                            {{ $item->status_pinjam === 'DIPINJAM' ? 'Peminjaman' : 'Pengembalian' }} - <strong>{{ $item->siswa->nama ?? 'N/A' }}</strong>
                                        </h6>
                                        <p class="text-muted mb-1">
                                            <small><i class="fas fa-box"></i> {{ $item->barang->nama_barang ?? 'N/A' }}</small>
                                        </p>
                                        <p class="text-muted mb-0">
                                            <small><i class="fas fa-clock"></i> {{ date('d/m/Y H:i', strtotime($item->tanggal_pinjam)) }}</small>
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header border-transparent">
                        <h5 class="card-title"><i class="fas fa-history"></i> Peminjaman Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <button id="dummyPdfBtn" class="d-none"></button>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped" id="table1">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="fas fa-hashtag"></i> No</th>
                                        <th><i class="fas fa-id-card"></i> ID Pinjam</th>
                                        <th><i class="fas fa-user"></i> Siswa</th>
                                        <th><i class="fas fa-tools"></i> Barang</th>
                                        <th><i class="fas fa-info-circle"></i> Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentTransactions as $index => $transaction)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><a href="{{ route('peminjaman.index') }}">PMJ{{ str_pad($transaction->id_pinjam, 3, '0', STR_PAD_LEFT) }}</a></td>
                                            <td>{{ $transaction->siswa->nama ?? 'N/A' }}</td>
                                            <td>{{ $transaction->barang->nama_barang ?? 'N/A' }}</td>
                                            <td>
                                                @if($transaction->status_pinjam == 'DIPINJAM')
                                                    <span class="badge bg-warning"><i class="fas fa-clock"></i> DIPINJAM</span>
                                                @else
                                                    <span class="badge bg-success"><i class="fas fa-check"></i> KEMBALI</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center">Belum ada transaksi</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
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
            pdfBtnId: "dummyPdfBtn",
            pdfTitle: "Peminjaman Terbaru",
            pdfFilename: "peminjaman-terbaru.pdf"
        });
    }
</script>
@endpush
