<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'tb_admin'; 
    protected $primaryKey = 'id_admin';

    // TAMBAHKAN BARIS INI UNTUK MENONAKTIFKAN TIMESTAMPS AUTOMATIS
    public $timestamps = false; 

    protected $fillable = [
        'username',
        'password',
        'nama',
        'telepon',
        'foto',
    ];

    protected $hidden = [
        'password',
    ];
}