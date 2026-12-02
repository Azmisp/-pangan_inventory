<?php

namespace Database\Seeders;

use App\Models\Pangan;
use Illuminate\Database\Seeder;

class PanganSeeder extends Seeder
{
    public function run(): void
    {
        Pangan::create([
            'kode_pangan' => 'PNG001',
            'nama_pangan' => 'Beras Pandan Wangi',
            'nama_kategori' => 'Karbohidrat',
            'stok' => 150,
            'satuan' => 'Kg'
        ]);

        Pangan::create([
            'kode_pangan' => 'PNG002',
            'nama_pangan' => 'Minyak Goreng Bimoli',
            'nama_kategori' => 'Minyak & Lemak',
            'stok' => 85,
            'satuan' => 'Liter'
        ]);

        Pangan::create([
            'kode_pangan' => 'PNG003',
            'nama_pangan' => 'Gula Pasir Gulaku',
            'nama_kategori' => 'Pemanis',
            'stok' => 200,
            'satuan' => 'Kg'
        ]);
    }
}