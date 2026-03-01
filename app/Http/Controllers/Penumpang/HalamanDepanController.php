<?php

namespace App\Http\Controllers\Penumpang;

use App\Http\Controllers\Controller;
use App\Models\Route;
use App\Models\Booking; 
use Illuminate\Http\Request;
use Illuminate\Support\Str; 
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
class HalamanDepanController extends Controller
{
    public function indeks()
    {
        $rutePopuler = Route::with('agency')->take(3)->get();
        return view('beranda', compact('rutePopuler'));
    }

    public function cari(Request $request)
    {
        $asal = $request->input('asal');
        $tujuan = $request->input('tujuan');

        $hasilRute = Route::with('agency')
            ->when($asal, function ($query, $asal) {
                return $query->where('origin_city', 'like', '%' . $asal . '%');
            })
            ->when($tujuan, function ($query, $tujuan) {
                return $query->where('destination_city', 'like', '%' . $tujuan . '%');
            })
            ->get();

        return view('penumpang.daftar_rute', compact('hasilRute', 'asal', 'tujuan'));
    }

    public function detail($id)
    {
        $rute = Route::with(['agency', 'agency.vehicles', 'agency.drivers'])->findOrFail($id);
        $mobil = $rute->agency->vehicles->first();
        return view('penumpang.detail_rute', compact('rute', 'mobil'));
    }

    // FUNGSI YANG HILANG TADI:
    public function simpanPesanan(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect('/masuk')->withErrors(['email' => 'Silakan login terlebih dahulu untuk memesan.']);
        }

        $request->validate([
            'seats' => 'required',
        ]);

        $rute = Route::findOrFail($id);
        $kursiTerpilih = explode(',', $request->seats);
        $totalHarga = count($kursiTerpilih) * $rute->regular_price;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'route_id' => $rute->id,
            'booking_code' => 'TRV-' . strtoupper(Str::random(8)),
            'seats' => $request->seats,
            'total_price' => $totalHarga,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);
        

        // Arahkan ke halaman sukses (kita akan buat view-nya setelah ini)
        return redirect()->route('booking.sukses', $booking->id);
    }
    public function suksesBooking($id)
{
    // Ambil data booking beserta relasi rute dan agennya
    $booking = Booking::with(['route', 'route.agency'])->findOrFail($id);
    
    return view('penumpang.sukses_booking', compact('booking'));
}
    public function cetakTiket($id)
{
    $booking = Booking::with(['user', 'route', 'route.agency'])->findOrFail($id);

    // Pastikan hanya tiket yang sudah lunas yang bisa dicetak (opsional)
    if ($booking->status !== 'confirmed') {
        return redirect()->back()->withErrors(['error' => 'Tiket hanya bisa dicetak setelah pembayaran dikonfirmasi.']);
    }

    $pdf = Pdf::loadView('penumpang.tiket_pdf', compact('booking'))
              ->setPaper('a4', 'portrait');

    return $pdf->download('Tiket-' . $booking->booking_code . '.pdf');
}
    public function riwayat()
{
    // Ambil semua booking milik user yang sedang login
    $riwayat = Booking::with(['route', 'route.agency'])
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('penumpang.riwayat', compact('riwayat'));
}
}