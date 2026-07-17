<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengambilan extends Model
{
    use HasFactory;

    // Disamakan dengan tabel query di Controller Anda
    protected $table = 'tb_barang_out';

    protected $primaryKey = 'id_brg_out'; 

    protected $fillable = [
        'no_brg_out',
        'no_ajuan',
        'tanggal_ajuan',
        'tanggal_out',
        'petugas',
        'kode_brg',
        'nama_brg',
        'stok',
        'jml_ajuan',
        'jml_keluar',
        'admin',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kode_brg', 'kode_brg');
    }
}