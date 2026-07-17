<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Petugas; // Pastikan nama Model Petugas Anda sesuai
use Illuminate\Support\Facades\File;

class PetugasProfilController extends Controller
{
    public function index()
    {
        // Mengambil data petugas yang sedang login
        $petugas = Auth::guard('petugas')->user();
        return view('petugas.profil.index', compact('petugas'));
    }

    public function update(Request $request)
    {
        $petugasId = Auth::guard('petugas')->user()->id_petugas; // Sesuaikan primary key tabel petugas Anda
        $petugas = Petugas::findOrFail($petugasId);

        $request->validate([
            'nama'    => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'foto'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $petugas->nama = $request->nama;
        $petugas->telepon = $request->telepon;

        // Logika Upload Foto
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada di folder
            if ($petugas->foto && File::exists(public_path('img/petugas/' . $petugas->foto))) {
                File::delete(public_path('img/petugas/' . $petugas->foto));
            }

            // Nama file baru yang unik
            $namaFoto = 'petugas_' . time() . '.' . $request->foto->extension();
            // Pindahkan ke folder public/img/petugas/
            $request->foto->move(public_path('img/petugas'), $namaFoto);
            
            $petugas->foto = $namaFoto;
        }

        $petugas->save();

        return redirect()->back()->with('success', 'Profil dan foto berhasil diperbarui!');
    }
}