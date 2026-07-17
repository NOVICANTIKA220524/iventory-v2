<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rak;

class RakController extends Controller
{
    public function index()
    {
        $dataRak = Rak::all(); 
        return view('admin.rak.index', compact('dataRak'));
    }

    // PROSES SIMPAN RAK BARU
    public function store(Request $request)
    {
        $request->validate([
            'nama_rak'   => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Rak::create([
            'nama_rak'   => $request->nama_rak,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Data Rak baru berhasil ditambahkan!');
    }

    // PROSES UPDATE RAK
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_rak'   => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $rak = Rak::findOrFail($id);
        $rak->update([
            'nama_rak'   => $request->nama_rak,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Data Rak berhasil diperbarui!');
    }

    // PROSES HAPUS RAK
    public function destroy($id)
    {
        $rak = Rak::findOrFail($id);
        $rak->delete();

        return redirect()->back()->with('success', 'Data Rak berhasil dihapus!');
    }
}