<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AjuanBarang; 
use App\Models\Barang;      
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ValidasiAjuanController extends Controller
{
    // 1. Tampilkan Semua Data Ajuan Petugas
    public function index()
    {
        $ajuanBarang = AjuanBarang::orderBy('no_ajuan', 'DESC')->get();
        return view('admin.validasi.index', compact('ajuanBarang'));
    }

    // 2. Logika Proses Validasi (SINKRON DENGAN STRUKTUR TABEL BARANG MASUK ANDA)
    public function validasi(Request $request, $no_ajuan)
    {
        $request->validate([
            'status' => 'required|in:1,2', // 1 = Setuju, 2 = Tolak
        ]);

        DB::beginTransaction();

        try {
            $ajuan = AjuanBarang::findOrFail($no_ajuan);
            
            // Cari master barang berdasarkan kode_brg
            $barang = Barang::where('kode_brg', $ajuan->kode_brg)->first();

            if (!$barang) {
                return redirect()->back()->with('error', 'Data master barang dengan kode ini tidak ditemukan!');
            }

            // JIKA ADMIN MEMILIH DISETUJUI (Status = 1)
            if ($request->status == 1) {
                
                // A. Tambahkan stok master barang
                $barang->increment('stok', $ajuan->jml_ajuan);

                // B. Catat ke Riwayat Barang Masuk menggunakan nama kolom asli database Anda
                $namaTabelMasuk = \Schema::hasTable('tb_barang_masuk') ? 'tb_barang_masuk' : 'barang_masuks';

                if (\Schema::hasTable($namaTabelMasuk)) {
                    // Ambil nama admin yang sedang login untuk kolom petugas, jika tidak ada pakai fallback text
                    $namaPetugas = Auth::user() ? Auth::user()->name : 'Admin (Sistem)';

                    DB::table($namaTabelMasuk)->insert([
                        'tanggal'   => now()->format('Y-m-d'), // Menyesuaikan format data: 2020-09-19
                        'noinv'     => $ajuan->no_ajuan,       // Menyimpan No Ajuan ke kolom noinv sebagai referensi
                        'supplier'  => 'Pengadaan Internal',   // Default supplier untuk pengadaan lewat petugas
                        'kode_brg'  => $ajuan->kode_brg,       // Menyesuaikan kolom kode_brg
                        'nama_brg'  => $barang->nama_brg,      // Menyesuaikan kolom nama_brg
                        'stok'      => $barang->stok,          // Stok terbaru setelah ditambahkan
                        'jml_masuk' => $ajuan->jml_ajuan,      // Menyesuaikan kolom jml_masuk (Isi 30, tercatat 30)
                        'jam'       => now()->format('h:i a'), // Menyesuaikan format data: 10:11 am
                        'petugas'   => $namaPetugas,           // Menyesuaikan kolom petugas
                        'created_at'=> now(),
                        'updated_at'=> now()
                    ]);
                }
            }

            // C. Update status validasi di tabel ajuan (kolom 'val')
            $ajuan->update([
                'val' => $request->status
            ]);

            DB::commit();

            $pesan = $request->status == 1 
                ? 'Ajuan pengadaan barang berhasil disetujui! Stok master bertambah dan tercatat di riwayat barang masuk.' 
                : 'Ajuan pengadaan barang telah ditolak!';

            return redirect()->route('admin.validasi.index')->with('success', $pesan);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat validasi: ' . $e->getMessage());
        }
    }
}