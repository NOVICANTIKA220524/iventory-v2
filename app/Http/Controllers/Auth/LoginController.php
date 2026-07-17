<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // 1. Menampilkan Form Login Admin
    public function showAdminLoginForm()
    {
        return view('admin.login');
    }

    // 2. Memproses Login Admin
    // 2. Memproses Login Admin
    public function adminLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        // UBAH DI SINI: Tambahkan ->with('error', ...) sebelum ->withInput()
        return back()->withErrors([
            'username' => 'Username atau password Admin salah.',
        ])->with('error', 'Username atau password Admin salah.')->withInput($request->only('username'));
    }
    // 3. Menampilkan Form Login Petugas
    public function showPetugasLoginForm()
    {
        return view('petugas.login');
    }

    // 4. Memproses Login Petugas
    public function petugasLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::guard('petugas')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('petugas.dashboard'));
        }

        // UBAH DI SINI JUGA: Tambahkan ->with('error', ...) sebelum ->withInput()
        return back()->withErrors([
            'username' => 'Username atau password Petugas salah.',
        ])->with('error', 'Username atau password Petugas salah.')->withInput($request->only('username'));
    }

    // 5. Proses Logout Global
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}