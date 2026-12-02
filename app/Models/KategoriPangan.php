<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriPangan extends Model
{
    use HasFactory;

    protected $table = 'kategori_pangans';
   protected $fillable = ['nama_kategori'];

    // Opsional: Relasi ke tabel Pangan (Jika 1 kategori punya banyak pangan)
    public function pangan()
    {
        return $this->hasMany(Pangan::class, 'kategori_id');
    }
}
