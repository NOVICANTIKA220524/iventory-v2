<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tb_petugas')) {
            Schema::create('tb_petugas', function (Blueprint $table) {
                $table->integer('id_petugas', true);
                $table->string('username');
                $table->string('password');
                $table->string('nama');
                $table->string('telepon');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_petugas');
    }
};