<?php

namespace App\Http\Controllers;

use App\Models\Pangan;
use App\Models\KategoriPangan; // PENTING: Tambahkan ini agar bisa memanggil tabel kategori
use Illuminate\Http\Request;

class PanganController extends Controller
{
    // 1. READ: Tampilkan Semua Data Pangan
    // app/Http/Controllers/PanganController.php

public function index()
{
    $dataPangan = \App\Models\Pangan::all();
    // Tambahkan baris ini untuk mengirim kategori ke modal di halaman index
    $kategoris = \App\Models\KategoriPangan::all(); 
    
    return view('pangan.index', compact('dataPangan', 'kategoris')); 
}

    // 2. CREATE: Tampilkan Form Tambah Pangan
    public function create()
    {
        // Ambil semua data kategori untuk ditampilkan di dropdown
        $kategoris = KategoriPangan::all();
        
        // Kirim variabel $kategoris ke view
        return view('pangan.create', compact('kategoris'));
    }

    // 3. CREATE: Proses Simpan Data Baru ke Database
    public function store(Request $request)
{
    // 1. Validasi
    $request->validate([
        'kode_pangan'   => 'required|unique:pangan,kode_pangan',
        'nama_pangan'   => 'required|string|max:255',
        'nama_kategori' => 'required|string', // Sesuaikan dengan name di <select>
        'stok'          => 'required|integer|min:0',
        'satuan'        => 'required|string|max:50',
    ]);

    // 2. Simpan Data
    \App\Models\Pangan::create([
        'kode_pangan'   => $request->kode_pangan,
        'nama_pangan'   => $request->nama_pangan,
        'nama_kategori' => $request->nama_kategori, // Ambil dari select
        'stok'          => $request->stok,
        'satuan'        => $request->satuan,
    ]);

    return redirect()->route('pangan.index')->with('success', 'Komoditas pangan baru berhasil ditambahkan!');
}

    // 4. UPDATE: Tampilkan Form Edit Data Pangan
   public function edit($id)
{
    $pangan = Pangan::findOrFail($id);
    // Pastikan baris ini ada:
    $kategoris = \App\Models\KategoriPangan::all(); 
    
    return view('pangan.edit', compact('pangan', 'kategoris'));
}

    // 5. UPDATE: Proses Perbarui Data di Database
   public function update(Request $request, $id)
{
    $pangan = Pangan::findOrFail($id);

    // 1. Validasi dengan pesan error yang jelas
    $request->validate([
        'kode_pangan'   => 'required|unique:pangan,kode_pangan,' . $id,
        'nama_pangan'   => 'required|string|max:255',
        'nama_kategori' => 'required|string',
        'stok'          => 'required|integer|min:0',
        'satuan'        => 'required|string|max:50',
    ]);

    // 2. Debugging: Hapus baris di bawah ini jika data sudah berhasil masuk
    // dd($request->all()); 

    // 3. Update data
    $pangan->update([
        'kode_pangan'   => $request->kode_pangan,
        'nama_pangan'   => $request->nama_pangan,
        'nama_kategori' => $request->nama_kategori,
        'stok'          => $request->stok,
        'satuan'        => $request->satuan,
    ]);

    // 4. Redirect dengan pesan sukses
    return redirect()->route('pangan.index')->with('success', 'Data berhasil diperbarui!');
}

    // 6. DELETE: Hapus Data Pangan dari Database
    public function destroy($id)
    {
        $pangan = Pangan::findOrFail($id);
        $pangan->delete();

        return redirect()->route('pangan.index')->with('success', 'Komoditas pangan berhasil dihapus dari sistem!');
    }
}

