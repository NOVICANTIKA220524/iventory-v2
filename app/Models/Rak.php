<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rak extends Model
{
    use HasFactory;

    protected $table = 'tb_rak'; 
    protected $primaryKey = 'id_rak'; 
    public $timestamps = false; 

    // TAMBAHKAN FILLABLE AGAR PROSES INPUT/EDIT TIDAK DIBLOKIR
    protected $fillable = [
        'nama_rak',
        'keterangan',
    ];
}