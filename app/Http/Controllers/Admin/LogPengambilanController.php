<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogPengambilanController extends Controller
{
    public function index()
    {
        // Mengambil data dari tabel pengambilan barang / ATK mandiri
        // Sesuaikan 'tb_barang_out' dengan nama tabel pengambilan Anda yang sebenarnya
        $logPengambilan = DB::table('tb_barang_out')
            ->orderBy('no_brg_out', 'desc') // atau pakai kolom tanggal/id utama sebagai urutan
            ->get();

        return view('admin.log_pengambilan.index', compact('logPengambilan'));
    }
}