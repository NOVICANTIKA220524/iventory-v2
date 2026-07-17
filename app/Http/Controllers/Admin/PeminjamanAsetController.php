<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanAsetController extends Controller
{
    public function index()
    {
        // Memaksa query menggunakan nama tabel 'tb_peminjaman' tanpa tambahan 's'
        $peminjaman = DB::table('peminjamans')
            ->orderBy('status', 'asc') 
            ->orderBy('id_peminjaman', 'desc')
            ->get();

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function kembalikan($id_peminjaman)
    {
        try {
            // Cari data berdasarkan ID Primary Key Anda
            $pinjam = DB::table('peminjamans')->where('id_peminjaman', $id_peminjaman)->first();

            if (!$pinjam) {
                return redirect()->back()->with('error', 'Data peminjaman tidak ditemukan.');
            }

            if ($pinjam->status == 'Kembali') {
                return redirect()->back()->with('error', 'Barang ini sudah dikembalikan sebelumnya.');
            }

            // Ambil data barang untuk menambah stoknya kembali
            $barang = DB::table('tb_barang')->where('kode_brg', $pinjam->kode_brg)->first();

            if ($barang) {
                // Stok Baru = Stok Saat ini + Jumlah yang dikembalikan (jml_pinjam)
                $stokKembali = $barang->stok + $pinjam->jml_pinjam;

                DB::table('tb_barang')->where('kode_brg', $pinjam->kode_brg)->update([
                    'stok' => $stokKembali
                ]);
            }

            // Update status dan tanggal_kembali (sesuai nama kolom Anda)
            DB::table('peminjamans')->where('id_peminjaman', $id_peminjaman)->update([
                'status' => 'Kembali',
                'tanggal_kembali' => date('Y-m-d')
            ]);

            return redirect()->route('admin.peminjaman.index')->with('success', 'Konfirmasi berhasil! Barang telah diterima kembali dan stok diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }
}