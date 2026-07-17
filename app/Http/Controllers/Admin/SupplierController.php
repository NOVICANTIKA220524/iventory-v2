<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Supplier; 

class SupplierController extends Controller
{
    // 1. Tampilkan Semua Data Supplier
    public function index()
    {
        $data_supplier = Supplier::all();
        return view('admin.supplier.index', compact('data_supplier'));
    }

    // 2. Simpan Supplier Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_sup'    => 'required|string|max:100',
            'telepon_sup' => 'required|string|max:15',
            'alamat_sup'  => 'required|string',
        ]);

        Supplier::create([
            'nama_sup'    => $request->nama_sup,
            'kontak_sup'  => $request->nama_sup, // Sementara disamakan atau buat input baru jika perlu
            'telepon_sup' => $request->telepon_sup,
            'alamat_sup'  => $request->alamat_sup,
        ]);

        return redirect()->route('admin.supplier.index')->with('success', 'Supplier baru berhasil ditambahkan!');
    }

    // 3. Update Data Supplier
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_sup'    => 'required|string|max:100',
            'telepon_sup' => 'required|string|max:15',
            'alamat_sup'  => 'required|string',
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update([
            'nama_sup'    => $request->nama_sup,
            'telepon_sup' => $request->telepon_sup,
            'alamat_sup'  => $request->alamat_sup,
        ]);

        return redirect()->route('admin.supplier.index')->with('success', 'Data supplier berhasil diperbarui!');
    }

    // 4. Hapus Supplier
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('admin.supplier.index')->with('success', 'Data supplier berhasil dihapus!');
    }
}