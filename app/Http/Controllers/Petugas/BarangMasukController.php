<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarangMasuk; // Memanggil model barang masuk

class BarangMasukController extends Controller
{
    public function index()
    {
        // Mengambil semua data dari tb_barang_masuk di urutkan dari yang terbaru
        $barangMasuk = BarangMasuk::all(); 

        // Melempar data ke halaman blade petugas
        return view('petugas.barang_masuk.index', compact('barangMasuk'));
    }
}