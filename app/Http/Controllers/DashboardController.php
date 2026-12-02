<?php

namespace App\Http\Controllers;

use App\Models\Pangan;
use App\Models\MutasiStok;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total Jenis Pangan
        $totalJenisPangan = Pangan::count();

        // 2. Total Stok Masuk & Keluar
        $totalStokMasuk = MutasiStok::where('jenis_transaksi', 'Masuk')->sum('jumlah');
        $totalStokKeluar = MutasiStok::where('jenis_transaksi', 'Keluar')->sum('jumlah');

        // 3. Stok Tertinggi
        // 1. Ambil semua data pangan
$panganData = Pangan::all()->map(function ($pangan) {
    $masuk = MutasiStok::where('pangan_id', $pangan->id)->where('jenis_transaksi', 'Masuk')->sum('jumlah');
    $keluar = MutasiStok::where('pangan_id', $pangan->id)->where('jenis_transaksi', 'Keluar')->sum('jumlah');
    
    // Hitung stok aktual
    $pangan->stok_real = $pangan->stok + $masuk - $keluar;
    return $pangan;
});

// 2. Cari stok tertinggi dari hasil kalkulasi di atas
$stokTertinggi = $panganData->sortByDesc('stok_real')->first();

// 3. Cari stok terendah (kritis)
$stokRendah = $panganData->filter(function ($pangan) {
    return $pangan->stok_real < 10;
});

        // 4. Stok Rendah
        $stokRendah = Pangan::where('stok', '<', 10)->get();

        return view('dashboard', compact(
            'totalJenisPangan', 
            'totalStokMasuk', 
            'totalStokKeluar', 
            'stokTertinggi',
            'stokRendah'
        ));
    }
}