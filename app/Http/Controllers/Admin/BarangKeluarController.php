<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarangKeluar;
use App\Models\Barang; // Panggil model Barang untuk manipulasi stok
use Carbon\Carbon;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');

        $query = BarangKeluar::query();

        if ($request->filled('bulan')) { $query->whereMonth('tanggal_out', $bulan); }
        if ($request->filled('tahun')) { $query->whereYear('tanggal_out', $tahun); }

        $barangKeluar = $query->orderBy('no_brg_out', 'DESC')->paginate(10)->withQueryString();

        $daftarTahun = BarangKeluar::selectRaw('YEAR(tanggal_out) as tahun')
                                    ->distinct()
                                    ->orderBy('tahun', 'desc')
                                    ->pluck('tahun');

        // Ambil semua master barang untuk pilihan dropdown di modal tambah data
        $masterBarang = Barang::all();

        return view('admin.barang_keluar.index', compact('barangKeluar', 'daftarTahun', 'bulan', 'tahun', 'masterBarang'));
    }

    // 1. Logika Simpan Data Barang Keluar Manual
    public function store(Request $request)
    {
        $request->validate([
            'no_brg_out'   => 'required|unique:tb_barang_out,no_brg_out',
            'kode_brg'     => 'required',
            'jml_keluar'   => 'required|integer|min:1',
            'petugas'      => 'required|string|max:100',
        ]);

        // Cari master barang berdasarkan kode_brg untuk mengambil nama dan memotong stok
        $barang = Barang::where('kode_brg', $request->kode_brg)->first();

        if (!$barang) {
            return redirect()->back()->with('error', 'Gagal! Kode barang tidak terdaftar di master barang.');
        }

        // Cek kecukupan stok gudang
        if ($barang->stok < $request->jml_keluar) {
            return redirect()->back()->with('error', 'Gagal! Stok di gudang tidak mencukupi untuk jumlah yang dikeluarkan.');
        }

        // Potong stok di master barang
        $barang->decrement('stok', $request->jml_keluar);

        // Simpan data ke tb_barang_out
        BarangKeluar::create([
            'no_brg_out'    => $request->no_brg_out,
            'no_ajuan'      => $request->no_ajuan ?? '-', // Opsional jika input manual tanpa ajuan
            'tanggal_ajuan' => Carbon::now()->toDateString(),
            'tanggal_out'   => Carbon::now()->toDateString(),
            'petugas'       => $request->petugas,
            'kode_brg'      => $barang->kode_brg,
            'nama_brg'      => $barang->nama_brg, // Sesuaikan dengan nama kolom di tb_barang Anda
            'stok'          => $barang->stok, // Sisa stok setelah dipotong
            'jml_ajuan'     => $request->jml_keluar, 
            'jml_keluar'    => $request->jml_keluar,
            'admin'         => 'admin', // Atur statis atau ambil dari Auth::user()->nama jika pakai login
        ]);

        return redirect()->route('admin.barang_keluar.index')->with('success', 'Data pengeluaran barang berhasil ditambahkan dan stok gudang dipotong!');
    }

    // 2. Logika Hapus Riwayat Barang Keluar
    public function destroy($id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);
        $barangKeluar->delete();

        return redirect()->route('admin.barang_keluar.index')->with('success', 'Riwayat data barang keluar berhasil dihapus dari sistem!');
    }

    public function cetakLaporan(Request $request)
    {
        $bulan = $request->get('bulan');
        $tahun = $request->get('tahun');

        $query = BarangKeluar::query();

        if ($request->filled('bulan')) { $query->whereMonth('tanggal_out', $bulan); }
        if ($request->filled('tahun')) { $query->whereYear('tanggal_out', $tahun); }

        $dataLaporan = $query->orderBy('tanggal_out', 'ASC')->get();

        return view('admin.barang_keluar.cetak', compact('dataLaporan', 'bulan', 'tahun'));
    }
}