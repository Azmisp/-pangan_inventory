@extends('layouts.app')

@section('title', 'Daftar Pangan')
@section('page_title', 'Master Data Pangan')

@section('content')
<div class="container-fluid p-0">

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-3"><i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}</div>
    @endif

    <div class="card card-custom p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Katalog Master Pangan</h4>
                <p class="text-muted small mb-0">Kelola informasi komoditas, ambang batas stok, dan kategori pangan.</p>
            </div>
            {{-- Tombol Tambah di sini --}}
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPangan">
                <i class="bi bi-plus-lg me-1"></i> Tambah Komoditas
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead class="table-light text-muted" style="font-size: 0.8rem; text-transform: uppercase;">
                    <tr>
                        <th>SKU / Kode</th>
                        <th>Nama Komoditas</th>
                        <th>Kategori</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Satuan</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dataPangan as $item)
                    <tr>
                        <td class="font-monospace text-muted">{{ $item->kode_pangan }}</td>
                        <td class="fw-bold text-dark">{{ $item->nama_pangan }}</td>
                        <td><span class="badge bg-secondary bg-opacity-10 text-dark px-2 py-1">{{ $item->nama_kategori }}</span></td>
                        <td class="fw-bold text-center">{{ $item->stok }}</td>
                        <td class="text-muted font-monospace text-center">{{ $item->satuan }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <button type="button" class="btn btn-sm btn-outline-info px-2 py-1" onclick="showDetail('{{ $item->kode_pangan }}', '{{ $item->nama_pangan }}', '{{ $item->nama_kategori }}', '{{ $item->stok }}', '{{ $item->satuan }}')">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="{{ route('pangan.edit', $item->id) }}" class="btn btn-sm btn-outline-primary px-2 py-1"><i class="bi bi-pencil-square"></i></a>
                                <form action="{{ route('pangan.destroy', $item->id) }}" method="POST" class="mb-0" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1"><i class="bi bi-trash3-fill"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetailPangan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header"><h5 class="modal-title fw-bold">Detail Komoditas</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p><strong>Kode:</strong> <span id="detKode"></span></p>
                <p><strong>Nama:</strong> <span id="detNama"></span></p>
                <p><strong>Kategori:</strong> <span id="detKategori"></span></p>
                <p><strong>Stok:</strong> <span id="detStok"></span> <span id="detSatuan"></span></p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahPangan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('pangan.store') }}" method="POST" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Komoditas Pangan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label small fw-bold">Kode Pangan</label><input type="text" name="kode_pangan" class="form-control" required></div>
                <div class="mb-3"><label class="form-label small fw-bold">Nama Pangan</label><input type="text" name="nama_pangan" class="form-control" required></div>
                <div class="mb-3"><label class="form-label small fw-bold">Kategori</label>
                    <select name="nama_kategori" class="form-select" required>
                        @foreach($kategoris as $kat) <option value="{{ $kat->nama_kategori }}">{{ $kat->nama_kategori }}</option> @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-6 mb-3"><label class="form-label small fw-bold">Stok Awal</label><input type="number" name="stok" class="form-control" value="0" required></div>
                    <div class="col-6 mb-3"><label class="form-label small fw-bold">Satuan</label><input type="text" name="satuan" class="form-control" required></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan Data</button></div>
        </form>
    </div>
</div>

<script>
    function showDetail(kode, nama, kategori, stok, satuan) {
        document.getElementById('detKode').innerText = kode;
        document.getElementById('detNama').innerText = nama;
        document.getElementById('detKategori').innerText = kategori;
        document.getElementById('detStok').innerText = stok;
        document.getElementById('detSatuan').innerText = satuan;
        new bootstrap.Modal(document.getElementById('modalDetailPangan')).show();
    }
</script>
@endsection