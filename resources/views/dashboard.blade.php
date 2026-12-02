@extends('layouts.app')
@section('title', 'Dashboard Utama')
@section('page_title', 'Dashboard Utama')

@section('content')
<div class="container-fluid p-0">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Ringkasan Inventaris</h3>
            <p class="text-muted small mb-0">Selamat datang kembali, Admin. Berikut adalah status stok pangan Anda hari ini.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('laporan.index') }}" class="btn btn-white btn-sm border fw-semibold px-3 py-2 text-decoration-none text-dark">
                <i class="bi bi-activity"></i> Lihat Log Mutasi
            </a>
            <a href="{{ route('persediaan.index') }}" class="btn btn-primary btn-sm fw-semibold px-3 py-2 text-decoration-none">
                <i class="bi bi-box-seam"></i> Kelola Persediaan
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-sm-6">
            <div class="card card-custom p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Jenis Pangan</p>
                        <h3 class="fw-bold mb-1">{{ $totalJenisPangan }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-2 rounded text-primary"><i class="bi bi-layers-fill fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6">
            <div class="card card-custom p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Stok Masuk</p>
                        <h3 class="fw-bold mb-1">+{{ $totalStokMasuk }}</h3>
                    </div>
                    <div class="bg-light p-2 rounded text-dark"><i class="bi bi-graph-up fs-5"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6">
            <div class="card card-custom p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Stok Keluar</p>
                        <h3 class="fw-bold mb-1">{{ $totalStokKeluar }}</h3>
                    </div>
                    <div class="bg-light p-2 rounded text-danger"><i class="bi bi-graph-down fs-5"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card card-custom p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 text-success p-2 rounded-circle me-2"><i class="bi bi-graph-up-arrow"></i></div>
                        <h6 class="fw-bold mb-0 text-dark">Stok Tertinggi</h6>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="table-light text-muted" style="font-size: 0.75rem; text-transform: uppercase;">
                            <tr>
                                <th>Barang</th>
                                <th>Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($stokTertinggi)
                            <tr>
                                <td class="fw-bold">{{ $stokTertinggi->nama_pangan }}</td>
                                <td class="text-success fw-bold">{{ $stokTertinggi->stok_real ?? $stokTertinggi->stok }}</td>
                                <td><span class="badge bg-success rounded-pill px-2">Tertinggi</span></td>
                            </tr>
                            @else
                            <tr>
                                <td colspan="3" class="text-center text-muted small">Data kosong</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-custom p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-danger bg-opacity-10 text-danger p-2 rounded-circle me-2"><i class="bi bi-exclamation-triangle-fill"></i></div>
                        <h6 class="fw-bold mb-0 text-dark">Stok Terendah</h6>
                    </div>
                    </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="table-light text-muted" style="font-size: 0.75rem; text-transform: uppercase;">
                            <tr>
                                <th>Barang</th>
                                <th>Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stokRendah as $pangan)
                            <tr>
                                <td class="fw-bold">{{ $pangan->nama_pangan }}</td>
                                <td class="text-danger fw-bold">{{ $pangan->stok_real ?? $pangan->stok }}</td>
                                <td><span class="badge bg-danger rounded-pill px-2">Kritis</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted small">Stok aman!</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection