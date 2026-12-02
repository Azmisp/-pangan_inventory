@extends('layouts.app')

@section('title', 'Daftar Kategori')
@section('page_title', 'Master Data Kategori')

@section('content')
<div class="container-fluid p-0">

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-3"><i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}</div>
    @endif

    <div class="card card-custom p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Daftar Kategori Pangan</h4>
                <p class="text-muted small mb-0">Kelola pengelompokan komoditas pangan untuk inventaris.</p>
            </div>
        </div>

        <div class="table-responsive">
            {{-- Menambahkan class table-sm agar lebih ringkas/rapat --}}
            <table class="table table-hover table-sm align-middle mb-0" style="font-size: 0.9rem;">
                <thead class="table-light text-muted" style="font-size: 0.8rem; text-transform: uppercase;">
                    <tr>
                        {{-- Diberikan lebar fix 60px agar No dan Nama lebih dekat --}}
                        <th class="ps-3" style="width: 60px;">No</th>
                        <th>Nama Kategori</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $index => $item)
                    <tr>
                        <td class="text-muted ps-3">{{ $index + 1 }}</td>
                        <td class="fw-bold text-dark">{{ $item->nama_kategori }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <button type="button" class="btn btn-sm btn-outline-info px-2 py-1" 
                                    style="border-radius: 6px;" 
                                    onclick="showDetail('{{ $item->nama_kategori }}', '{{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}')">
                                    <i class="bi bi-eye-fill"></i>
                                </button>

                                <a href="{{ route('kategori-pangan.edit', $item->id) }}" class="btn btn-sm btn-outline-primary px-2 py-1" style="border-radius: 6px;">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('kategori-pangan.destroy', $item->id) }}" method="POST" class="mb-0" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="border-radius: 6px;">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-3">Belum ada kategori terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <a href="{{ route('kategori-pangan.create') }}" class="btn btn-primary btn-sm px-3 py-2">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
            </a>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Detail Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="text-muted small">Nama Kategori</label>
                    <p class="fw-bold text-dark mb-0" id="detNama"></p>
                </div>
                <div>
                    <label class="text-muted small">Dibuat Pada</label>
                    <p class="fw-bold text-dark mb-0" id="detTanggal"></p>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function showDetail(nama, tanggal) {
        document.getElementById('detNama').innerText = nama;
        document.getElementById('detTanggal').innerText = tanggal;
        new bootstrap.Modal(document.getElementById('modalDetail')).show();
    }
</script>
@endsection