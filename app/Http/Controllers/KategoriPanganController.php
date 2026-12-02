<?php

namespace App\Http\Controllers;

use App\Models\KategoriPangan;
use Illuminate\Http\Request;

class KategoriPanganController extends Controller
{
    public function index()
    {
        $kategori = KategoriPangan::all();
        // Mengarahkan ke view resources/views/kategori_pangan/index.blade.php
        return view('kategori_pangan.index', compact('kategori'));
    }

    public function create()
    {
        return view('kategori_pangan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        KategoriPangan::create($request->all());
        return redirect()->route('kategori-pangan.index')->with('success', 'Kategori berhasil ditambahkan');
    }
    
    public function destroy($id)
{
    // 1. Cari kategori berdasarkan ID
    $kategori = \App\Models\KategoriPangan::findOrFail($id);
    
    // 2. Hapus data
    $kategori->delete();
    
    // 3. Kembali ke halaman index dengan pesan sukses
    return redirect()->route('kategori-pangan.index')->with('success', 'Kategori berhasil dihapus!');
}

// app/Http/Controllers/KategoriPanganController.php

public function edit($id)
{
    // Mengambil data kategori berdasarkan ID
    $kategori = \App\Models\KategoriPangan::findOrFail($id);
    
    // Mengarahkan ke file edit.blade.php
    return view('kategori_pangan.edit', compact('kategori'));
}

public function update(Request $request, $id)
{
    // 1. Validasi Input
    $request->validate([
        'nama_kategori' => 'required|string|max:255',
    ]);

    // 2. Cari data berdasarkan ID
    $kategori = \App\Models\KategoriPangan::findOrFail($id);

    // 3. Update data
    $kategori->update([
        'nama_kategori' => $request->nama_kategori,
    ]);

    // 4. Redirect kembali ke index dengan pesan sukses
    return redirect()->route('kategori-pangan.index')->with('success', 'Kategori berhasil diperbarui!');
}

    // ... lanjutkan untuk edit(), update(), dan destroy() dengan logika serupa
}

