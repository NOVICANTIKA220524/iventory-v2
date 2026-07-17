<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Rak;       
use App\Models\Supplier;  

class BarangController extends Controller
{
    public function index()
    {
        $data_barang = Barang::all();
        $data_rak = Rak::all();         
        $data_supplier = Supplier::all(); 

        return view('admin.barang.index', compact('data_barang', 'data_rak', 'data_supplier'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_brg'   => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'keterangan'  => 'nullable|string',
            'rak'         => 'required',
            'supplier'    => 'required',
        ]);

        $lastBarang = Barang::orderByRaw('LENGTH(kode_brg) DESC')
                            ->orderBy('kode_brg', 'DESC')
                            ->first();
        
        if (!$lastBarang) {
            $kode_brg = 'BRG-001';
        } else {
            $subKode = substr($lastBarang->kode_brg, 4); 
            $noUrut  = (int)$subKode + 1;
            $kode_brg = 'BRG-' . sprintf("%03s", $noUrut); 
        }

        Barang::create([
            'kode_brg'   => $kode_brg, 
            'nama_brg'   => $request->nama_brg,
            'stok'        => $request->stok,
            'keterangan'  => $request->keterangan,
            'rak'         => $request->rak,
            'supplier'    => $request->supplier,
        ]);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan dengan kode ' . $kode_brg);
    }

    public function update(Request $request, $kode_brg)
    {
        // Menambahkan validasi rak dan supplier pada proses update
        $request->validate([
            'nama_brg'   => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'keterangan'  => 'nullable|string',
            'rak'         => 'required',
            'supplier'    => 'required',
        ]);

        $barang = Barang::where('kode_brg', $kode_brg)->firstOrFail();
        
        // Memasukkan input rak dan supplier baru ke dalam array update
        $barang->update([
            'nama_brg'   => $request->nama_brg,
            'stok'        => $request->stok,
            'keterangan'  => $request->keterangan,
            'rak'         => $request->rak,
            'supplier'    => $request->supplier,
        ]);

        return redirect()->route('admin.barang.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy($kode_brg)
    {
        $barang = Barang::where('kode_brg', $kode_brg)->firstOrFail();
        $barang->delete();

        return redirect()->route('admin.barang.index')->with('success', 'Data barang berhasil dihapus!');
    }
}