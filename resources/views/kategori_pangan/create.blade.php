@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page_title', 'Master Data Kategori')

@section('content')
<div class="container-fluid p-0">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom p-4">
                <div class="mb-4">
                    <h4 class="fw-bold text-dark mb-1">Tambah Kategori Baru</h4>
                    <p class="text-muted small mb-0">Masukkan nama kategori untuk mengelompokkan komoditas pangan.</p>
                </div>

                <form action="{{ route('kategori-pangan.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kategori" class="form-control @error('nama_kategori') is-invalid @enderror" 
                               placeholder="Contoh: Sayuran, Produk Hewani" value="{{ old('nama_kategori') }}" required autofocus>
                        @error('nama_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('kategori-pangan.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection