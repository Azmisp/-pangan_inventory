@extends('layouts.app')

@section('title', 'Tambah Pangan')

@section('content')
<div class="card p-4 shadow-sm border-0 bg-white" style="max-width: 600px;">
    <div class="mb-4">
        <h4 class="fw-bold text-dark mb-1">Tambah Komoditas Pangan</h4>
        <p class="text-muted small">Masukkan detail informasi barang pangan baru ke dalam sistem</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pangan.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Kode Pangan</label>
            <input type="text" name="kode_pangan" class="form-control" placeholder="Contoh: PNG004" required value="{{ old('kode_pangan') }}">
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Nama Pangan</label>
            <input type="text" name="nama_pangan" class="form-control" placeholder="Contoh: Telur Ayam" required value="{{ old('nama_pangan') }}">
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">Kategori</label>
            <select name="nama_kategori" class="form-select" required>
                <option value="" disabled selected>-- Pilih Kategori --</option>
                <option value="Karbohidrat">Karbohidrat</option>
                <option value="Protein">Protein</option>
                <option value="Minyak & Lemak">Minyak & Lemak</option>
                <option value="Pemanis">Pemanis</option>
                <option value="Bumbu Dapur">Bumbu Dapur</option>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-bold text-secondary">Stok Awal</label>
                <input type="number" name="stok" class="form-control" placeholder="0" required value="{{ old('stok') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label small fw-bold text-secondary">Satuan</label>
                <input type="text" name="satuan" class="form-control" placeholder="Contoh: Kg, Liter, Rak" required value="{{ old('satuan') }}">
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary fw-semibold px-4">Simpan Data</button>
            <a href="{{ route('pangan.index') }}" class="btn btn-light fw-semibold px-4">Batal</a>
        </div>
    </form>
</div>
@endsection