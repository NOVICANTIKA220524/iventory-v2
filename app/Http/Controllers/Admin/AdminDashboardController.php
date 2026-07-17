<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Petugas;     
use App\Models\Supplier;    
use App\Models\Rak;         
use App\Models\BarangMasuk; 
use App\Models\AjuanBarang; 

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Mengambil hitungan riil untuk statistik dashboard
        $jumlahPetugas     = Petugas::count(); 
        $jumlahSupplier    = Supplier::count();
        $jumlahRak         = Rak::count();
        $jumlahBarangMasuk = BarangMasuk::count();
        $jumlahBarangKeluar = AjuanBarang::where('val', 1)->count(); 

        // 2. HITUNG NOTIFIKASI: Ambil jumlah ajuan pengadaan yang statusnya MASIH PENDING (val = 0)
        $totalNotification = AjuanBarang::where('val', 0)->count();

        // 3. KIRIM SEMUA VARIABEL SEKALIGUS (Hanya ada satu return view di paling bawah)
        return view('admin.dashboard', compact(
            'jumlahPetugas',
            'jumlahSupplier',
            'jumlahRak',
            'jumlahBarangMasuk',
            'jumlahBarangKeluar',
            'totalNotification'
        ));
    }
}