<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tb_barang_out')) {
            Schema::create('tb_barang_out', function (Blueprint $table) {
                $table->integer('no_brg_out')->primary();
                $table->integer('no_ajuan');
                $table->string('tanggal_ajuan');
                $table->string('tanggal_out');
                $table->string('petugas');
                $table->string('kode_brg', 11);
                $table->string('nama_brg');
                $table->integer('stok');
                $table->integer('jml_ajuan');
                $table->integer('jml_keluar');
                $table->string('admin');
                
                // Menambahkan kolom created_at dan updated_at bawaan Laravel
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_barang_out');
    }
};