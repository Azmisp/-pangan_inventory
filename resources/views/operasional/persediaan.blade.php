@extends('layouts.app')

@section('title', 'Manajemen Persediaan')
@section('page_title', 'Manajemen Persediaan')

@section('content')
<div class="container-fluid p-0">

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-3"><i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}</div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <button type="button" class="card card-custom p-4 w-100 text-start align-items-center d-flex flex-row gap-3 border-0 btn-action shadow-sm" data-bs-toggle="modal" data-bs-target="#modalBarangMasuk">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle"><i class="bi bi-plus-circle fs-4"></i></div>
                <div>
                    <h6 class="fw-bold text-dark mb-0">Catat Barang Masuk</h6>
                    <small class="text-muted">Catat stok masuk dari supplier</small>
                </div>
            </button>
        </div>
        <div class="col-md-4">
            <button type="button" class="card card-custom p-4 w-100 text-start align-items-center d-flex flex-row gap-3 border-0 btn-action shadow-sm" data-bs-toggle="modal" data-bs-target="#modalBarangKeluar">
                <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle"><i class="bi bi-dash-circle fs-4"></i></div>
                <div>
                    <h6 class="fw-bold text-dark mb-0">Catat Barang Keluar</h6>
                    <small class="text-muted">Catat stok keluar untuk distribusi</small>
                </div>
            </button>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 d-flex flex-row align-items-center gap-3 bg-info bg-opacity-10 border-0">
                <div class="text-info p-3 rounded-circle bg-white shadow-sm"><i class="bi bi-info-circle-fill fs-4"></i></div>
                <div>
                    <p class="text-muted small mb-0 fw-medium">Item Stok Tidak Tersedia</p>
                    <h4 class="fw-bold text-dark mb-0">{{ $stokRendahCount }} <span class="fs-6 fw-normal text-muted">Barang</span></h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-1">Stok Barang Saat Ini</h5>
                <p class="text-muted small mb-0">Daftar seluruh komoditas pangan yang tersedia di gudang utama.</p>
            </div>
            <span class="badge bg-light text-muted border py-2 px-3 rounded-pill" style="font-size: 0.8rem;">Menampilkan data stok real-time</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead class="table-light text-muted" style="font-size: 0.8rem; text-transform: uppercase;">
                    <tr>
                        <th>SKU / ID</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th class="text-center">Stok Saat Ini</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dataPangan as $item)
                    <tr>
                        <td class="text-muted font-monospace">{{ $item->kode_pangan }}</td>
                        <td class="fw-bold text-dark">{{ $item->nama_pangan }}</td>
                        <td>{{ $item->nama_kategori }}</td>
                        <td class="text-center fw-bold fs-5">{{ $item->stok }} <span class="text-muted fs-6 font-monospace fw-normal">{{ $item->satuan }}</span></td>
                        <td>
                            @if($item->stok == 0)
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1 rounded-pill">Tidak Tersedia</span>
                            @elseif($item->stok < 10)
                                <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-1 rounded-pill">Rendah</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-1 rounded-pill">Tersedia</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBarangMasuk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-plus-circle-fill me-2"></i>Pencatatan Barang Masuk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('persediaan.mutasi') }}" method="POST">
                @csrf
                <input type="hidden" name="jenis_transaksi" value="Masuk">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Pilih Komoditas Pangan</label>
                        <select name="pangan_id" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Barang --</option>
                            @foreach($dataPangan as $item)
                                <option value="{{ $item->id }}">{{ $item->kode_pangan }} - {{ $item->nama_pangan }} (Stok: {{ $item->stok }} {{ $item->satuan }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Jumlah Unit Diterima (Masuk)</label>
                        <input type="number" name="jumlah" class="form-control" placeholder="Masukkan jumlah unit masuk" min="1" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold">Konfirmasi Masuk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBarangKeluar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger"><i class="bi bi-dash-circle-fill me-2"></i>Pencatatan Barang Keluar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('persediaan.mutasi') }}" method="POST">
                @csrf
                <input type="hidden" name="jenis_transaksi" value="Keluar">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Pilih Komoditas Pangan</label>
                        <select name="pangan_id" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Barang --</option>
                            @foreach($dataPangan as $item)
                                <option value="{{ $item->id }}">{{ $item->kode_pangan }} - {{ $item->nama_pangan }} (Stok: {{ $item->stok }} {{ $item->satuan }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Jumlah Unit Didistribusikan (Keluar)</label>
                        <input type="number" name="jumlah" class="form-control" placeholder="Masukkan jumlah unit keluar" min="1" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm px-4 fw-semibold">Konfirmasi Keluar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMasuk" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('persediaan.mutasi') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="jenis_transaksi" value="Masuk">
            <div class="modal-body">
                <select name="pangan_id" class="form-select" required>
                    @foreach($dataPangan as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_pangan }} (Stok: {{ $item->stok }})</option>
                    @endforeach
                </select>
                <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalKeluar" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('persediaan.mutasi') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="jenis_transaksi" value="Keluar">
            <div class="modal-body">
                <select name="pangan_id" class="form-select" required>
                    @foreach($dataPangan as $item)
                        <option value="{{ $item->id }}">{{ $item->nama_pangan }} (Stok: {{ $item->stok }})</option>
                    @endforeach
                </select>
                <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-danger">Simpan</button></div>
        </form>
    </div>
</div>
</div>

<style>
    .btn-action { transition: transform 0.2s, box-shadow 0.2s; background: white; }
    .btn-action:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.08)!important; cursor: pointer; }
</style>
@endsection