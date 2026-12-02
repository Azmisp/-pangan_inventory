<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('mutasi_stok', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke id di tabel pangan. Jika barang didelete, mutasinya ikut terhapus
        $table->foreignId('pangan_id')->constrained('pangan')->onDelete('cascade');
        $table->enum('jenis_transaksi', ['Masuk', 'Keluar']);
        $table->integer('jumlah');
        $table->string('petugas'); // Mencatat nama admin yang sedang login
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_stoks');
    }
};
