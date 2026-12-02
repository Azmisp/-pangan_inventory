<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pangan extends Model
{
    protected $table = 'pangan'; // Sesuaikan nama tabel Anda
    protected $fillable = ['kode_pangan', 'nama_pangan', 'nama_kategori', 'stok', 'satuan'];

    // Relasi: Satu barang pangan bisa memiliki banyak catatan riwayat mutasi
    public function mutasi()
    {
        return $this->hasMany(MutasiStok::class, 'pangan_id');
    }
}