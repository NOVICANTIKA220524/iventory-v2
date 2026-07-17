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
        // TAMBAHKAN PENGECEKAN INI: Hanya buat jika tabel tb_admin BELUM ADA
        if (!Schema::hasTable('tb_admin')) {
            Schema::create('tb_admin', function (Blueprint $table) {
                $table->integer('id_admin', true);
                $table->string('username');
                $table->string('password');
                $table->string('nama');
                $table->string('telepon');
                $table->string('foto');
            });
        }
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_admin');
    }
};
