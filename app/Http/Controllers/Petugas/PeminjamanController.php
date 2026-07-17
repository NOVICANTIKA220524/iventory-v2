<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data barang yang stoknya lebih dari 0 untuk dipinjam
        $tb_barang = DB::table('tb_barang')->where('stok', '>', 0)->get();

        // 2. Ambil semua data riwayat peminjaman khusus untuk petugas yang sedang login
        $namaPetugas = Auth::guard('petugas')->user()->nama ?? 'Petugas';
        $peminjamans = DB::table('peminjamans')
            ->where('petugas', $namaPetugas)
            ->orderBy('status', 'asc') // 'Dipinjam' akan muncul di atas, 'Dikembalikan' di bawah
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        return view('petugas.peminjaman.index', compact('tb_barang', 'peminjamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_brg' => 'required|exists:tb_barang,kode_brg',
            'jml_pinjam' => 'required|integer|min:1',
            'peminjam' => 'required|string|max:255',
        ]);

        $kode_brg = $request->kode_brg;
        $qty_pinjam = $request->jml_pinjam;
        $namaPetugas = Auth::guard('petugas')->user()->nama ?? 'Petugas';

        DB::beginTransaction();

        try {
            // 1. Ambil data barang & kunci untuk update aman
            $barang = DB::table('tb_barang')->where('kode_brg', $kode_brg)->lockForUpdate()->first();

            // 2. Validasi kecukupan stok fisik gudang
            if ($barang->stok < $qty_pinjam) {
                return redirect()->back()->with('error', "Gagal! Stok barang tidak mencukupi untuk dipinjam. Sisa stok: {$barang->stok}.");
            }

            // 3. Potong stok barang di tabel tb_barang
            DB::table('tb_barang')->where('kode_brg', $kode_brg)->update([
                'stok' => $barang->stok - $qty_pinjam,
                'updated_at' => now()
            ]);

            // 4. Generate nomor urut peminjaman otomatis (Contoh: PJM-001)
            $lastId = DB::table('peminjamans')->max('id_peminjaman') ?? 0;
            $noPeminjaman = 'PJM-' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);

            // 5. Masukkan ke tabel peminjamans
            DB::table('peminjamans')->insert([
                'no_peminjaman'  => $noPeminjaman,
                'petugas'        => $namaPetugas,
                'peminjam'       => $request->peminjam, // Divisi atau nama orang yang meminjam
                'kode_brg'       => $kode_brg,
                'nama_brg'       => $barang->nama_brg,
                'jml_pinjam'     => $qty_pinjam,
                'tanggal_pinjam' => date('Y-m-d'),
                'status'         => 'Dipinjam',
                'created_at'     => now(),
                'updated_at'     => now()
            ]);

            DB::commit();
            return redirect()->route('petugas.peminjaman.index')->with('success', "Peminjaman {$noPeminjaman} berhasil diproses, stok berkurang!");

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function kembalikan($id)
    {
        DB::beginTransaction();

        try {
            // 1. Ambil data peminjaman berdasarkan ID
            $pjm = DB::table('peminjamans')->where('id_peminjaman', $id)->first();

            if (!$pjm || $pjm->status == 'Dikembalikan') {
                return redirect()->back()->with('error', 'Data peminjaman tidak valid atau sudah dikembalikan.');
            }

            // 2. Kembalikan jumlah stok ke tabel tb_barang semula
            $barang = DB::table('tb_barang')->where('kode_brg', $pjm->kode_brg)->first();
            if ($barang) {
                DB::table('tb_barang')->where('kode_brg', $pjm->kode_brg)->update([
                    'stok' => $barang->stok + $pjm->jml_pinjam,
                    'updated_at' => now()
                ]);
            }

            // 3. Update status peminjaman menjadi dikembalikan
            DB::table('peminjamans')->where('id_peminjaman', $id)->update([
                'status' => 'Dikembalikan',
                'tanggal_kembali' => date('Y-m-d'),
                'updated_at' => now()
            ]);

            DB::commit();
            return redirect()->route('petugas.peminjaman.index')->with('success', 'Barang pinjaman telah berhasil dikembalikan ke gudang, stok bertambah!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }
}