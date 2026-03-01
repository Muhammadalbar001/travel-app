<?php

namespace App\Http\Controllers\Agen;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SupirController extends Controller
{
    private function getAgen()
    {
        return Agency::where('user_id', Auth::id())->first();
    }

    // Tampilkan daftar supir
    public function indeks()
    {
        $agen = $this->getAgen();
        // Ambil data supir beserta relasi data user-nya (nama, email, hp)
        $daftarSupir = Driver::with('user')->where('agency_id', $agen->id)->latest()->get();
        
        return view('agen.supir.indeks', compact('daftarSupir'));
    }

    // Form tambah supir
    public function tambah()
    {
        return view('agen.supir.tambah');
    }

    // Simpan supir baru
    public function simpan(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone' => 'required|string|max:20',
            'license_number' => 'required|string|max:50',
        ]);

        $agen = $this->getAgen();

        // 1. Buat Akun User untuk Supir
        $userSupir = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'supir',
        ]);

        // 2. Buat Profil Supir yang terikat dengan Akun di atas dan Agen ini
        Driver::create([
            'agency_id' => $agen->id,
            'user_id' => $userSupir->id,
            'license_number' => strtoupper($request->license_number),
            'status' => 'tersedia',
        ]);

        return redirect('/agen/supir')->with('sukses', 'Akun Supir baru berhasil ditambahkan!');
    }

    // Form edit supir
    public function edit($id)
    {
        $agen = $this->getAgen();
        $supir = Driver::with('user')->where('agency_id', $agen->id)->findOrFail($id);

        return view('agen.supir.edit', compact('supir'));
    }

    // Perbarui data supir
    public function perbarui(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'license_number' => 'required|string|max:50', 
        'status' => 'required|in:tersedia,jalan,libur',
    ]);

    $agen = $this->getAgen();
    $supir = Driver::where('agency_id', $agen->id)->findOrFail($id);

    // 1. Update Tabel Drivers (SIM & Status)
    $supir->update([
        'license_number' => strtoupper($request->license_number),
        'status' => $request->status,
    ]);

    // 2. Update Tabel Users (Nama & Phone)
    $user = User::findOrFail($supir->user_id);
    $user->name = $request->name;
    $user->phone = $request->phone;
    $user->save();

    return redirect('/agen/supir')->with('sukses', 'Seluruh data supir berhasil diperbarui!');
}

    // Hapus supir
    public function hapus($id)
    {
        $agen = $this->getAgen();
        $supir = Driver::where('agency_id', $agen->id)->findOrFail($id);
        
        // Karena di migration kita pakai cascadeOnDelete, menghapus User 
        // akan otomatis menghapus profil Supir di tabel drivers juga.
        $userSupir = User::findOrFail($supir->user_id);
        $userSupir->delete();

        return redirect('/agen/supir')->with('sukses', 'Supir beserta akunnya berhasil dihapus!');
    }
}