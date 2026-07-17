<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AjuanBarang extends Model
{
    use HasFactory;

    protected $table = 'tb_ajuan'; 
    protected $primaryKey = 'no_ajuan'; 
    
    public $incrementing = false; 
    protected $keyType = 'int'; // Diubah ke int karena no_ajuan digenerate menggunakan increment angka urut
    
    public $timestamps = false; // Mematikan fitur created_at dan updated_at otomatis Laravel

    protected $fillable = [
        'no_ajuan',
        'tanggal',
        'kode_brg',
        'nama_brg',
        'stok',
        'jml_ajuan',
        'petugas',
        'val'
    ];
}