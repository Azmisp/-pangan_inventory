@extends('layouts.app')

@section('title', 'Laporan Mutasi Stok')
@section('page_title', 'Laporan Mutasi Stok')

@section('content')
<div class="container-fluid p-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Audit Mutasi Stok</h3>
            <p class="text-muted small mb-0">Analisis historis pergerakan barang masuk dan keluar secara komprehensif.</p>
        </div>
        <div class="col-md-3">
    <a href="{{ route('laporan.export', ['tanggal' => request('tanggal')]) }}" 
       class="btn btn-success w-100" target="_blank">
        <i class="bi bi-file-earmark-pdf"></i> Ekspor PDF
    </a>
</div>
    </div>

<div class="card card-custom p-4 mb-4">
    <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-md-6">
            <label class="form-label small fw-bold">Pilih Tanggal Untuk Pencarian</label>
            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Cari Data</button>
        </div>
        <div class="col-md-3">
            <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
    </form>
</div>
    
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-custom p-4 border-start border-primary border-4">
                <p class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Stok Masuk</p>
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalMasuk) }} <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                    <i class="bi bi-arrow-up-circle-fill text-primary fs-3"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 border-start border-danger border-4">
                <p class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Total Stok Keluar</p>
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="fw-bold mb-0 text-dark">{{ number_format($totalKeluar) }} <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                    <i class="bi bi-arrow-down-circle-fill text-danger fs-3"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 border-start border-success border-4">
                <p class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.75rem;">Net Pergerakan</p>
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="fw-bold mb-0 text-success">{{ $netPergerakan >= 0 ? '+' : '' }}{{ number_format($netPergerakan) }} <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                    <i class="bi bi-calculator-fill text-success fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom p-4">
        <h5 class="fw-bold text-dark mb-3">Log Transaksi Terperinci</h5>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead class="table-light text-muted" style="font-size: 0.8rem; text-transform: uppercase;">
                    <tr>
                        <th>Tanggal & Waktu</th>
                        <th>ID Barang</th>
                        <th>Nama Barang</th>
                        <th class="text-center">Jenis Transaksi</th>
                        <th class="text-center">Jumlah (Qty)</th>
                        <th>Petugas Pelaksana</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logMutasi as $log)
                    <tr>
                        <td class="text-muted">{{ $log->created_at->format('Y-m-d H:i') }}</td>
                        <td class="font-monospace text-secondary small">{{ $log->pangan->kode_pangan }}</td>
                        <td class="fw-bold text-dark">{{ $log->pangan->nama_pangan }}</td>
                        <td class="text-center">
                            @if($log->jenis_transaksi == 'Masuk')
                                <span class="badge bg-success bg-opacity-10 text-success px-2.5 py-1 rounded">Masuk</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger px-2.5 py-1 rounded">Keluar</span>
                            @endif
                        </td>
                        <td class="text-center fw-bold {{ $log->jenis_transaksi == 'Masuk' ? 'text-success' : 'text-danger' }}">
                            {{ $log->jenis_transaksi == 'Masuk' ? '+' : '-' }}{{ $log->jumlah }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white font-monospace small" style="width: 24px; height: 24px; font-size: 0.7rem;">
                                    {{ strtoupper(substr($log->petugas, 0, 1)) }}
                                </div>
                                <span class="small fw-medium">{{ $log->petugas }}</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-clock-history fs-2 d-block mb-2 text-secondary"></i>
                            Belum ada riwayat transaksi mutasi stok barang.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection