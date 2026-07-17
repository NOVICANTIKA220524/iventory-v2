<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tb_rak')) {
            Schema::create('tb_rak', function (Blueprint $table) {
                $table->integer('id_rak', true);
                $table->string('nama_rak');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_rak');
    }
};