<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pangan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pangan')->unique();
            $table->string('nama_pangan');
            $table->string('nama_kategori');
            $table->integer('stok');
            $table->string('satuan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pangan');
    }
};