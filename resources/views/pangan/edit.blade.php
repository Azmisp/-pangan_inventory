@extends('layouts.app')

@section('title', 'Edit Komoditas Pangan')
@section('page_title', 'Ubah Data Pangan')

@section('content')
<div class="container-fluid p-0" style="max-width: 600px;">

    <div class="mb-3">
        <a href="{{ route('pangan.index') }}" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left"></i> Kembali ke Katalog</a>
    </div>

    <div class="card card-custom p-4 shadow-sm">
        <h5 class="fw-bold text-dark mb-1">Form Edit Komoditas</h5>
        <p class="text-muted small mb-4">Ubah detail spesifikasi logistik pangan terpilih di bawah ini.</p>

        <form action="{{ route('pangan.update', $pangan->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Kode Pangan / SKU</label>
                <input type="text" name="kode_pangan" class="form-control" value="{{ old('kode_pangan', $pangan->kode_pangan) }}" required>
                @error('kode_pangan') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Nama Komoditas Pangan</label>
                <input type="text" name="nama_pangan" class="form-control" value="{{ old('nama_pangan', $pangan->nama_pangan) }}" required>
            </div>

            <div class="mb-3">
               <label class="form-label small fw-bold text-secondary">Kategori Kelompok Pangan</label>
<select name="nama_kategori" class="form-select" required>
    <option value="" disabled>-- Pilih Kategori --</option>
    
    @foreach($kategoris as $kategori)
        <option value="{{ $kategori->nama_kategori }}" 
            {{ $pangan->nama_kategori == $kategori->nama_kategori ? 'selected' : '' }}>
            {{ $kategori->nama_kategori }}
        </option>
    @endforeach
</select>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6">
                    <label class="form-label small fw-bold text-secondary">Stok Saat Ini</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', $pangan->stok) }}" min="0" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-bold text-secondary">Satuan Ukuran</label>
                    <input type="text" name="satuan" class="form-control" value="{{ old('satuan', $pangan->satuan) }}" placeholder="Kg / Pcs / Liter" required>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('pangan.index') }}" class="btn btn-light btn-sm px-3">Batal</a>
                <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection