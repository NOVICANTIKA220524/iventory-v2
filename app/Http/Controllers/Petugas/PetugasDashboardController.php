<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Import model yang dibutuhkan oleh petugas
use App\Models\BarangMasuk;
use App\Models\AjuanBarang;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        // Mengambil data dasar untuk dashboard petugas
        $jumlahBarangMasuk = BarangMasuk::count();
        $jumlahAjuan       = AjuanBarang::count();
        
        // Menghitung ajuan milik petugas ini yang sudah divalidasi (val = 1)
        $ajuanDisetujui   = AjuanBarang::where('val', 1)->count();

        // Kirim data ke view milik petugas
        return view('petugas.dashboard', compact(
            'jumlahBarangMasuk',
            'jumlahAjuan',
            'ajuanDisetujui'
        ));
    }
}