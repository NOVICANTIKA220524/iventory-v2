<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'tb_barang_out';
    protected $primaryKey = 'no_brg_out';
    public $timestamps = false;

    protected $fillable = [
        'no_brg_out', 'no_ajuan', 'tanggal_ajuan', 'tanggal_out', 
        'petugas', 'kode_brg', 'nama_brg', 'stok', 'jml_ajuan', 'jml_keluar', 'admin'
    ];

    // Relasi ke tabel tb_ajuan (Menggabungkan data keluar dengan data ajuan asal)
    public function ajuan()
    {
        return $this->belongsTo(AjuanBarang::class, 'no_ajuan', 'no_ajuan');
    }
}