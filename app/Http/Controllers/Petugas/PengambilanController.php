<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengambilanController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data barang yang stoknya lebih dari 0 untuk pilihan di Form
        $tb_barang = DB::table('tb_barang')->where('stok', '>', 0)->get();

        // 2. Ambil riwayat pengambilan khusus untuk petugas yang sedang login saat ini
        // Menggunakan kolom 'petugas' sesuai data asli Anda (berdasarkan nama petugas yang login)
        $namaPetugas = Auth::guard('petugas')->user()->nama ?? 'Petugas';
        
        $riwayat = DB::table('tb_barang_out') // Sesuaikan nama tabel jika bukan 'tb_barang_out'
            ->where('petugas', $namaPetugas)
            ->orderBy('tanggal_out', 'desc')
            ->orderBy('no_brg_out', 'desc')
            ->get();

        return view('petugas.pengambilan.index', compact('tb_barang', 'riwayat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_brg' => 'required|exists:tb_barang,kode_brg',
            'qty' => 'required|integer|min:1',
        ]);

        $kode_brg = $request->kode_brg;
        $qty_diminta = $request->qty;
        $namaPetugas = Auth::guard('petugas')->user()->nama ?? 'Petugas';

        DB::beginTransaction();

        try {
            // 1. Cek stok riil di database tabel tb_barang
            $barang = DB::table('tb_barang')->where('kode_brg', $kode_brg)->lockForUpdate()->first();

            if (!$barang) {
                return redirect()->back()->with('error', 'Barang tidak ditemukan.');
            }

            // 2. Validasi ketersediaan stok
            if ($barang->stok < $qty_diminta) {
                return redirect()->back()->with('error', "Gagal! Stok tidak mencukupi. Sisa stok {$barang->nama_brg} saat ini adalah {$barang->stok}.");
            }

        
           // UBAH MENJADI HANYA SEPERTI INI:
            // 3. Hitung sisa stok baru dan update ke tabel tb_barang
            $stokBaru = $barang->stok - $qty_diminta;
            DB::table('tb_barang')->where('kode_brg', $kode_brg)->update([
                'stok' => $stokBaru
            ]);

            // 4. Dapatkan nomor urut terakhir untuk no_brg_out atau generate acak/increment
            $lastId = DB::table('tb_barang_out')->max('no_brg_out') ?? 150; // default awal jika kosong
            $noBrgOutBaru = $lastId + 1;

            // 5. Catat ke tabel sesuai nama kolom asli Anda
            DB::table('tb_barang_out')->insert([
                'no_brg_out'    => $noBrgOutBaru,
                'no_ajuan'      => rand(100, 999), // Di-generate acak karena pengambilan instan tanpa nomor ajuan resmi
                'tanggal_ajuan' => date('Y-m-d'),
                'tanggal_out'   => date('Y-m-d'),
                'petugas'       => $namaPetugas,
                'kode_brg'      => $kode_brg,
                'nama_brg'      => $barang->nama_brg,
                'stok'          => $stokBaru, // Menyimpan sisa stok setelah diambil
                'jml_ajuan'     => $qty_diminta,
                'jml_keluar'    => $qty_diminta,
                'admin'         => 'admin', // Default penanggung jawab sistem
                'created_at'    => now(),
                'updated_at'    => now()
            ]);

            DB::commit();
            return redirect()->route('petugas.pengambilan.index')->with('success', 'Barang berhasil diambil dan stok otomatis terpotong!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
}