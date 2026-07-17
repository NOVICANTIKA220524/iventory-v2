<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_barang', function (Blueprint $schema) {
            // Menambahkan kolom rak setelah kolom stok, tipenya string, dan boleh kosong (nullable)
            $schema->string('rak')->nullable()->after('stok');
        });
    }

    public function down(): void
    {
        Schema::table('tb_barang', function (Blueprint $schema) {
            $schema->dropColumn('rak');
        });
    }
};