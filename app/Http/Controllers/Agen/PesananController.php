<?php

namespace App\Http\Controllers\Agen;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Agency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
        $agen = Agency::where('user_id', Auth::id())->first();
        
        // Ambil booking yang rutenya milik agen ini
        $daftarPesanan = Booking::with(['user', 'route'])
            ->whereHas('route', function($query) use ($agen) {
                $query->where('agency_id', $agen->id);
            })
            ->latest()
            ->get();

        return view('agen.pesanan.index', compact('daftarPesanan'));
    }

    public function konfirmasi($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update([
            'status' => 'confirmed',
            'payment_status' => 'paid'
        ]);

        return redirect()->back()->with('sukses', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function hapus($id)
    {
        Booking::findOrFail($id)->delete();
        return redirect()->back()->with('sukses', 'Data pesanan berhasil dihapus.');
    }
}