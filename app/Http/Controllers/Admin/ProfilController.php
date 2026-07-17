<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // Model yang sudah terhubung ke tb_admin

class ProfilController extends Controller
{
    // Tampilkan halaman profil admin
    public function index()
    {
        $admin = Auth::user(); 
        return view('admin.profil.index', compact('admin'));
    }

    // Proses simpan perubahan data profil
    public function update(Request $request)
{
    $admin = User::findOrFail(Auth::id());

    $request->validate([
        'nama'     => 'required|string|max:255',
        'username' => 'required|string|unique:tb_admin,username,' . $admin->id_admin . ',id_admin',
        'telepon'  => 'required|string|max:15',
        'foto'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $data = [
        'nama'     => $request->nama,
        'username' => $request->username,
        'telepon'  => $request->telepon,
    ];

    if ($request->hasFile('foto')) {
        // Hapus foto lama jika bukan default
        if ($admin->foto && $admin->foto != 'default.jpg' && file_exists(public_path('img/' . $admin->foto))) {
            unlink(public_path('img/' . $admin->foto));
        }

        $namaFoto = time() . '_' . $request->file('foto')->getClientOriginalName();
        $request->file('foto')->move(public_path('img'), $namaFoto);
        $data['foto'] = $namaFoto;
    }

    // Eksekusi update langsung ke database
    $admin->update($data);

    return redirect()->back()->with('success', 'Profil dan foto admin berhasil diperbarui!');
}
}