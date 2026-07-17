<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'tb_sup'; 
    protected $primaryKey = 'id_sup'; 
    public $timestamps = false; 

    // Daftarkan nama kolom asli database di bawah ini
    protected $fillable = [
        'id_sup',
        'nama_sup',
        'kontak_sup',
        'alamat_sup',
        'telepon_sup'
    ];
}