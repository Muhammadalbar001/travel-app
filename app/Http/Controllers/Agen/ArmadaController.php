<?php

namespace App\Http\Controllers\Agen;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArmadaController extends Controller
{
    // Mengambil profil agen dari user yang sedang login
    private function getAgen()
    {
        return Agency::where('user_id', Auth::id())->first();
    }

    // Tampilkan daftar armada
    public function indeks()
    {
        $agen = $this->getAgen();
        $armada = Vehicle::where('agency_id', $agen->id)->latest()->get();
        
        return view('agen.armada.indeks', compact('armada'));
    }

    // Tampilkan form tambah armada
    public function tambah()
    {
        return view('agen.armada.tambah');
    }

    // Simpan data armada baru
    public function simpan(Request $request)
    {
        $request->validate([
            'license_plate' => 'required|string|max:20',
            'vehicle_type' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
        ]);

        $agen = $this->getAgen();

        Vehicle::create([
            'agency_id' => $agen->id,
            'license_plate' => strtoupper($request->license_plate),
            'vehicle_type' => $request->vehicle_type,
            'capacity' => $request->capacity,
            'status' => 'aktif',
        ]);

        return redirect('/agen/armada')->with('sukses', 'Armada baru berhasil ditambahkan!');
    }
    public function edit($id)
    {
        $agen = $this->getAgen();
        // Cari mobil berdasarkan ID, pastikan itu milik agen yang sedang login
        $mobil = Vehicle::where('agency_id', $agen->id)->findOrFail($id);

        return view('agen.armada.edit', compact('mobil'));
    }

    // Simpan pembaruan data
    public function perbarui(Request $request, $id)
    {
        $request->validate([
            'license_plate' => 'required|string|max:20',
            'vehicle_type' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:aktif,perbaikan', // Validasi status
        ]);

        $agen = $this->getAgen();
        $mobil = Vehicle::where('agency_id', $agen->id)->findOrFail($id);

        // Perbarui data ke database
        $mobil->update([
            'license_plate' => strtoupper($request->license_plate),
            'vehicle_type' => $request->vehicle_type,
            'capacity' => $request->capacity,
            'status' => $request->status,
        ]);

        return redirect('/agen/armada')->with('sukses', 'Data armada berhasil diperbarui!');
    }

    // Hapus armada
    public function hapus($id)
    {
        $agen = $this->getAgen();
        $mobil = Vehicle::where('agency_id', $agen->id)->findOrFail($id);
        $mobil->delete();

        return redirect('/agen/armada')->with('sukses', 'Armada berhasil dihapus!');
    }
}