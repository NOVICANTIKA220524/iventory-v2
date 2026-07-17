<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Petugas extends Authenticatable
{
    use HasFactory;

    protected $table = 'tb_petugas';
    protected $primaryKey = 'id_petugas';
    
    // Aktifkan true jika id_petugas adalah auto-incrementing int di database, false jika manual
    public $incrementing = true; 
    public $timestamps = false;

    protected $fillable = [
        'id_petugas',
        'username',
        'password',
        'nama',
        'telept_sup', // Sesuaikan jika ada kolom telepon di database
        'telepon',
        'foto'
    ];

    protected $hidden = [
        'password',
    ];
}