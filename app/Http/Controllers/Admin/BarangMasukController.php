<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BarangMasuk; // Pastikan model ini sudah dibuat
use App\Models\Barang;      // Model master barang
use Carbon\Carbon;

class BarangMasukController extends Controller
{
    // 1. TAMPILKAN DATA & PAGINATION
    public function index()
    {
        // Ambil data barang masuk dengan pagination (10 data per halaman)
        $barangMasuk = BarangMasuk::orderBy('id_brg_in', 'DESC')->paginate(10);
        $masterBarang = Barang::all(); // Untuk pilihan dropdown di modal

        return view('admin.barang_masuk.index', compact('barangMasuk', 'masterBarang'));
    }

    // 2. TAMBAH DATA (STORE) & INCREMENT STOK
    public function store(Request $request)
{
    // 1. Hapus id_brg_in dan petugas dari aturan validasi karena tidak dikirim oleh form HTML
    $request->validate([
        'noinv'    => 'required',
        'supplier' => 'required',
        'kode_brg' => 'required',
        'jml_masuk'=> 'required|integer|min:1',
    ]);

    $barang = Barang::where('kode_brg', $request->kode_brg)->first();

    if (!$barang) {
        return redirect()->back()->with('error', 'Gagal! Kode barang tidak terdaftar di master barang.');
    }

    $namaBarangFix = $barang->nama_brg;
    $stokTerbaru   = $barang->stok + $request->jml_masuk;

    // 2. Simpan data tanpa menyertakan id_brg_in (biarkan DB menghandle auto-increment)
    BarangMasuk::create([
        'tanggal'   => Carbon::now()->toDateString(),
        'noinv'     => $request->noinv,
        'supplier'  => $request->supplier,
        'kode_brg'  => $request->kode_brg,
        'nama_brg'  => $namaBarangFix,
        'stok'      => $stokTerbaru,
        'jml_masuk' => $request->jml_masuk,
        'jam'       => Carbon::now()->toTimeString(),
        // Ambil nama dari user login saat ini, atau gunakan fallback string jika belum setup Auth
        'petugas'   => auth()->user()->name ?? 'Admin Gudang', 
    ]);

    // Tambah stok di tabel master
    $barang->increment('stok', $request->jml_masuk);

    return redirect()->back()->with('success', 'Data barang masuk berhasil ditambahkan dan stok master bertambah!');
}

    // 3. UPDATE DATA & PENYESUAIAN STOK LOGIS
    public function update(Request $request, $id)
    {
        $request->validate([
            'noinv'     => 'required',
            'supplier'  => 'required',
            'jml_masuk' => 'required|integer|min:1',
            'petugas'   => 'required',
        ]);

        $barangMasuk = BarangMasuk::findOrFail($id);
        $barang = Barang::where('kode_brg', $barangMasuk->kode_brg)->first();

        if (!$barang) {
            return redirect()->back()->with('error', 'Gagal! Master barang tidak ditemukan.');
        }

        // Hitung selisih untuk koreksi stok master
        // Misal data lama masuk 5, diubah jadi 7, berarti stok master harus +2
        // Misal data lama masuk 5, diubah jadi 3, berarti stok master harus -2
        $selisih = $request->jml_masuk - $barangMasuk->jml_masuk;

        // Pastikan pengurangan tidak membuat stok master menjadi minus
        if (($barang->stok + $selisih) < 0) {
            return redirect()->back()->with('error', 'Gagal! Perubahan jumlah membuat stok master menjadi minus.');
        }

        // Update stok master barang
        $barang->stok += $selisih;
        $barang->save();

        // Update data transaksi barang masuk
        $barangMasuk->update([
            'noinv'     => $request->noinv,
            'supplier'  => $request->supplier,
            'jml_masuk' => $request->jml_masuk,
            'stok'      => $barang->stok, // Catat kondisi stok terbaru
            'petugas'   => $request->petugas,
        ]);

        return redirect()->back()->with('success', 'Data barang masuk dan kuantitas stok berhasil diperbarui!');
    }

    // 4. HAPUS DATA (DESTROY) & DECREMENT STOK
    public function destroy($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $barang = Barang::where('kode_brg', $barangMasuk->kode_brg)->first();

        if ($barang) {
            // Balikkan stok: kurangi stok master karena nota masuk ini dihapus/dibatalkan
            if ($barang->stok >= $barangMasuk->jml_masuk) {
                $barang->decrement('stok', $barangMasuk->jml_masuk);
            } else {
                // Jika stok master sudah terlanjur berkurang karena dipakai, set ke 0 atau berikan warning
                $barang->update(['stok' => 0]);
            }
        }

        $barangMasuk->delete();

        return redirect()->back()->with('success', 'Data transaksi barang masuk dihapus dan stok master disesuaikan!');
    }
}