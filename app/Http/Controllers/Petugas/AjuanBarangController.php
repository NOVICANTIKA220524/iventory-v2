<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AjuanBarang;
use App\Models\Barang; // PENTING: Panggil model Barang di sini

class AjuanBarangController extends Controller
{
    public function index()
    {
        // 1. Mengambil data ajuan rill milik petugas yang sedang login saja
        $ajuanBarang = AjuanBarang::where('petugas', auth()->user()->nama)
                                  ->orderBy('no_ajuan', 'DESC')
                                  ->get();
        
        // 2. SOLUSI ERROR: Ambil data master barang agar dropdown di blade tidak kosong/eror
        $barang = Barang::all(); 
        
        // 3. Kirim kedua data tersebut ke file blade petugas
        return view('petugas.ajuan.index', compact('ajuanBarang', 'barang'));
    }

    // Fungsi menyimpan data ajuan baru saat petugas klik tombol "Kirim Ajuan"
    public function store(Request $request)
    {
        $request->validate([
            'kode_brg' => 'required',
            'jml_ajuan' => 'required|numeric|min:1',
        ]);

        $barang = Barang::where('kode_brg', $request->kode_brg)->firstOrFail();

        AjuanBarang::create([
            'tanggal' => now()->format('Y-m-d'),
            'kode_brg' => $barang->kode_brg,
            'nama_brg' => $barang->nama_brg,
            'stok' => $barang->stok,
            'jml_ajuan' => $request->jml_ajuan,
            'petugas' => auth()->user()->nama,
            'val' => 0 // Set 0 secara default (artinya Status Pending)
        ]);

        return redirect()->back()->with('success', 'Ajuan pengadaan barang berhasil dikirim ke Admin!');
    }
}