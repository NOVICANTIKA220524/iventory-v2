<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    // Mengunci nama tabel agar Laravel tidak mencari 'tb_peminjamans'
    protected $table = 'peminjamans'; 
    
    // Pastikan primary key juga dikunci jika namanya bukan 'id'
    protected $primaryKey = 'id_peminjaman';
}
