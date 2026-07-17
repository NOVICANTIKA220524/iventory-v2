<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // 1. Nama tabel riyel di database
    protected $table = 'tb_barang'; 

    // 2. Pengaturan Primary Key khusus menggunakan kode_brg (bukan id angka)
    protected $primaryKey = 'kode_brg'; 
    protected $keyType = 'string';
    public $timestamps = false; 

    // 3. Properti fillable yang sudah mencakup kolom rak, keterangan, dan supplier
    protected $fillable = [
        'kode_brg',
        'nama_brg',
        'stok',
        'keterangan',
        'rak', 
        'supplier',
    ];

    /**
     * Relasi ke model Rak
     * Mengikat kolom 'rak' di tb_barang dengan primary key 'id_rak' di model Rak
     */
    public function relasiRak()
    {
        return $this->belongsTo(Rak::class, 'rak', 'id_rak');
    }

    /**
     * Relasi ke model Supplier
     * Mengikat kolom 'supplier' di tb_barang dengan primary key 'id_sup' di model Supplier
     */
    public function relasiSupplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier', 'id_sup');
    }
}