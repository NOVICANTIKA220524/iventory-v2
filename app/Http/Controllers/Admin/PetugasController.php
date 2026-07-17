<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Petugas; 
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    // 1. Tampilkan Semua Data Petugas
    public function index()
    {
        // Ubah nama variabel menjadi $data_petugas agar sesuai dengan pemanggilan di Blade
        $data_petugas = Petugas::all();
        return view('admin.petugas.index', compact('data_petugas'));
    }

    // 2. Simpan Petugas Baru
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:tb_petugas,username|max:50', // Diarahkan ke tb_petugas
            'password' => 'required|string|min:5',
            'nama'     => 'required|string|max:100',
            'telepon'  => 'nullable|string|max:15',
        ]);

        Petugas::create([
            'username' => $request->username,
            'password' => Hash::make($request->password), 
            'nama'     => $request->nama,
            'telepon'  => $request->telepon,
        ]);

        return redirect()->route('admin.petugas.index')->with('success', 'Petugas baru berhasil didaftarkan!');
    }

    // 3. Update Data Petugas
    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:tb_petugas,username,' . $id . ',id_petugas', // Diarahkan ke tb_petugas
            'nama'     => 'required|string|max:100',
            'telepon'  => 'nullable|string|max:15',
        ]);

        $petugas = Petugas::findOrFail($id);
        
        $dataUpdate = [
            'username' => $request->username,
            'nama'     => $request->nama,
            'telepon'  => $request->telepon,
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($request->password);
        }

        $petugas->update($dataUpdate);

        return redirect()->route('admin.petugas.index')->with('success', 'Data petugas berhasil diperbarui!');
    }

    // 4. Hapus Petugas
    public function destroy($id)
    {
        $petugas = Petugas::findOrFail($id);
        $petugas->delete();

        return redirect()->route('admin.petugas.index')->with('success', 'Akun petugas berhasil dihapus!');
    }
}