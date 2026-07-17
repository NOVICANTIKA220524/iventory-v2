<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $table = 'tb_admin';
    protected $primaryKey = 'id_admin';
    public $timestamps = false;

    // Tentukan kolom yang digunakan sebagai password di tabel lama Anda
    protected $hidden = [
        'password',
    ];
}