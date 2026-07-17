<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tb_barang')) {
            Schema::create('tb_barang', function (Blueprint $table) {
                $table->integer('kode_brg')->primary();
                $table->string('nama_brg');
                $table->integer('stok');
                $table->string('rak');
                $table->string('supplier');

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_barang');
    }
};