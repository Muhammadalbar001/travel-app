<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtentikasiController extends Controller
{
    // Menampilkan halaman form login
    public function tampilMasuk()
    {
        return view('otentikasi.masuk');
    }

    // Memproses data login
    public function prosesMasuk(Request $request)
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();

            // Cek peran (role) user yang berhasil login
            $peran = Auth::user()->role;

            if ($peran === 'agen') {
                return redirect()->intended('/agen/dashboard');
            } elseif ($peran === 'penumpang') {
                return redirect()->intended('/');
            } elseif ($peran === 'supir') {
                return redirect()->intended('/supir/dashboard');
            } elseif ($peran === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Proses Logout
    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/masuk');
    }
}