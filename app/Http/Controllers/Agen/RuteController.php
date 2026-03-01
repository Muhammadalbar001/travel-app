<?php

namespace App\Http\Controllers\Agen;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Route; // Pastikan Model Route dipanggil
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RuteController extends Controller
{
    private function getAgen()
    {
        return Agency::where('user_id', Auth::id())->first();
    }

    // Tampilkan daftar rute
    public function indeks()
    {
        $agen = $this->getAgen();
        $daftarRute = Route::where('agency_id', $agen->id)
            ->orderBy('origin_city', 'asc') // Urutkan berdasarkan kota asal
            ->get();
        
        return view('agen.rute.indeks', compact('daftarRute'));
    }

    // Form tambah rute
    public function tambah()
    {
        return view('agen.rute.tambah');
    }

    // Simpan rute baru
    public function simpan(Request $request)
    {
        $request->validate([
            'origin_city' => 'required|string|max:255',
            'destination_city' => 'required|string|max:255',
            'regular_price' => 'required|numeric|min:0',
            'charter_price' => 'required|numeric|min:0',
            'departure_time' => 'required', // Format waktu
        ]);

        $agen = $this->getAgen();

        Route::create([
            'agency_id' => $agen->id,
            'origin_city' => ucwords(strtolower($request->origin_city)),
            'destination_city' => ucwords(strtolower($request->destination_city)),
            'regular_price' => $request->regular_price,
            'charter_price' => $request->charter_price,
            'departure_time' => $request->departure_time,
        ]);

        return redirect('/agen/rute')->with('sukses', 'Rute perjalanan baru berhasil ditambahkan!');
    }

    // Form edit rute
    public function edit($id)
    {
        $agen = $this->getAgen();
        $rute = Route::where('agency_id', $agen->id)->findOrFail($id);

        return view('agen.rute.edit', compact('rute'));
    }

    // Perbarui data rute
    public function perbarui(Request $request, $id)
    {
        $request->validate([
            'origin_city' => 'required|string|max:255',
            'destination_city' => 'required|string|max:255',
            'regular_price' => 'required|numeric|min:0',
            'charter_price' => 'required|numeric|min:0',
            'departure_time' => 'required',
        ]);

        $agen = $this->getAgen();
        $rute = Route::where('agency_id', $agen->id)->findOrFail($id);

        $rute->update([
            'origin_city' => ucwords(strtolower($request->origin_city)),
            'destination_city' => ucwords(strtolower($request->destination_city)),
            'regular_price' => $request->regular_price,
            'charter_price' => $request->charter_price,
            'departure_time' => $request->departure_time,
        ]);

        return redirect('/agen/rute')->with('sukses', 'Data rute dan harga berhasil diperbarui!');
    }

    // Hapus rute
    public function hapus($id)
    {
        $agen = $this->getAgen();
        $rute = Route::where('agency_id', $agen->id)->findOrFail($id);
        $rute->delete();

        return redirect('/agen/rute')->with('sukses', 'Rute perjalanan berhasil dihapus!');
    }
}