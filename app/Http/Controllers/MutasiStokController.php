<?php

namespace App\Http\Controllers;

use App\Models\Pangan;
use App\Models\MutasiStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class MutasiStokController extends Controller
{
    // 1. Halaman Manajemen Persediaan (Update Stok Masuk / Keluar)
    public function persediaan()
    {
        $dataPangan = Pangan::all();
        // Hitung total item yang stoknya kritis (misal di bawah 10) untuk info panel atas
        $stokRendahCount = Pangan::where('stok', '<', 10)->count();
        
        return view('operasional.persediaan', compact('dataPangan', 'stokRendahCount'));
    }

   public function prosesMutasi(Request $request)
{
    $request->validate([
        'pangan_id' => 'required',
        'jenis_transaksi' => 'required|in:Masuk,Keluar',
        'jumlah' => 'required|integer|min:1',
    ]);

    $pangan = \App\Models\Pangan::find($request->pangan_id);
    
    if ($request->jenis_transaksi === 'Keluar' && $pangan->stok < $request->jumlah) {
        return redirect()->back()->with('error', 'Stok tidak cukup!');
    }

    // Update stok
    if ($request->jenis_transaksi === 'Masuk') {
        $pangan->increment('stok', $request->jumlah);
    } else {
        $pangan->decrement('stok', $request->jumlah);
    }

    // Simpan log
    \App\Models\MutasiStok::create([
        'pangan_id' => $request->pangan_id,
        'jenis_transaksi' => $request->jenis_transaksi,
        'jumlah' => $request->jumlah,
        'petugas' => auth()->user() ? auth()->user()->name : 'Admin',
    ]);

    return redirect()->back()->with('success', 'Berhasil mencatat barang ' . $request->jenis_transaksi);


    // 2. Cari data pangan berdasarkan ID
    $pangan = Pangan::find($request->pangan_id);
    
    if (!$pangan) {
        return redirect()->back()->with('error', 'Gagal! Komoditas pangan tidak ditemukan.');
    }

    // 3. Jika transaksi Keluar, pastikan stok di gudang cukup
    if ($request->jenis_transaksi == 'Keluar' && $pangan->stok < $request->jumlah) {
        return redirect()->back()->with('error', 'Gagal! Sisa stok ' . $pangan->nama_pangan . ' tidak mencukupi untuk dikurangi.');
    }

    // 4. Jalankan kalkulasi matematika otomatis pada tabel pangan
    if ($request->jenis_transaksi == 'Masuk') {
        $pangan->increment('stok', (int)$request->jumlah);
    } else {
        $pangan->decrement('stok', (int)$request->jumlah);
    }

    // 5. Ambil nama petugas yang sedang login (jika auth belum siap, gunakan fallback 'Admin Gudang')
    $namaPetugas = auth()->check() ? auth()->user()->name : 'Admin Gudang';

    // 6. Catat riwayat auditnya ke tabel mutasi_stok
    MutasiStok::create([
        'pangan_id' => $request->pangan_id,
        'jenis_transaksi' => $request->jenis_transaksi,
        'jumlah' => $request->jumlah,
        'petugas' => $namaPetugas
    ]);

    return redirect()->back()->with('success', 'Stok komoditas ' . $pangan->nama_pangan . ' berhasil diperbarui (' . $request->jenis_transaksi . ')!');
}

    // 3. Halaman Audit Laporan Riwayat Mutasi Keseluruhan
    public function laporan(Request $request)
   {
    // Gunakan query builder agar bisa difilter
    $query = MutasiStok::with('pangan');

    // TAMBAHKAN INI: Filter pencarian tanggal spesifik
    if ($request->filled('tanggal')) {
        $query->whereDate('created_at', $request->tanggal);
    }

    $logMutasi = $query->latest()->get();
    
    // Statistik dihitung dari data yang terfilter (sehingga angkanya ikut berubah saat difilter)
    $totalMasuk = $logMutasi->where('jenis_transaksi', 'Masuk')->sum('jumlah');
    $totalKeluar = $logMutasi->where('jenis_transaksi', 'Keluar')->sum('jumlah');
    $netPergerakan = $totalMasuk - $totalKeluar;

    return view('operasional.laporan', compact('logMutasi', 'totalMasuk', 'totalKeluar', 'netPergerakan'));
}

public function exportPdf(Request $request)
{
    // Mengambil data dengan filter yang sama seperti di index
    $query = MutasiStok::query();
    
    if ($request->has('tanggal') && $request->tanggal != '') {
        $query->whereDate('created_at', $request->tanggal);
    }

    $logMutasi = $query->get();
    
    // Load view untuk PDF
    $pdf = Pdf::loadView('laporan.pdf', compact('logMutasi'));
    
    // Download file
    return $pdf->download('laporan-mutasi-stok-' . date('Y-m-d') . '.pdf');
}

}