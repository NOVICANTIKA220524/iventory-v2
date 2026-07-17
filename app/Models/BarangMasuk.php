<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'tb_barang_in';
    protected $primaryKey = 'id_brg_in'; 
    
    // TAMBAHKAN DUA BARIS INI JIKA DATABASE MENGGUNAKAN AUTO INCREMENT
    public $incrementing = true;
    protected $keyType = 'int';

    public $timestamps = false; 

    protected $fillable = [
        'tanggal',
        'noinv',
        'supplier',
        'kode_brg',
        'nama_brg',
        'stok',
        'jml_masuk',
        'jam',
        'petugas'
    ];
}