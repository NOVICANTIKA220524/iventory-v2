<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tb_sup')) {
            Schema::create('tb_sup', function (Blueprint $table) {
                $table->integer('id_sup', true);
                $table->string('nama_sup');
                $table->string('kontak_sup');
                $table->text('alamat_sup');
                $table->string('telepon_sup');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_sup');
    }
};