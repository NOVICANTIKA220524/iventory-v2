<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tb_ajuan')) {
            Schema::create('tb_ajuan', function (Blueprint $table) {
                $table->integer('no_ajuan', true);
                $table->string('tanggal');
                $table->string('kode_brg', 11);
                $table->string('nama_brg');
                $table->integer('stok');
                $table->integer('jml_ajuan');
                $table->string('petugas');
                $table->integer('val');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_ajuan');
    }
};