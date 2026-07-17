<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tb_barang_in')) {
            Schema::create('tb_barang_in', function (Blueprint $table) {
                $table->integer('id_brg_in', true);
                $table->string('tanggal');
                $table->string('noinv', 11);
                $table->string('supplier');
                $table->string('kode_brg', 11);
                $table->string('nama_brg');
                $table->integer('stok');
                $table->integer('jml_masuk');
                $table->string('jam');
                $table->string('petugas');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_barang_in');
    }
};