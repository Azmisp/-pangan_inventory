<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MutasiStok extends Model
{
    // Pastikan nama tabelnya sesuai dengan database Anda
    protected $table = 'mutasi_stok';

    // WAJIB mendaftarkan kolom-kolom ini agar bisa diinput oleh Controller
    protected $fillable = [
    'pangan_id', 'jenis_transaksi', 'jumlah', 'petugas'
];

    public function pangan()
    {
        return $this->belongsTo(Pangan::class, 'pangan_id');
    }
}