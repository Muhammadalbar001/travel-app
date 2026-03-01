<?php

namespace App\Http\Controllers\Agen;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller
{
    public function index()
{
    $user = Auth::user();
    $agen = Agency::where('user_id', $user->id)->first();

    // 1. Hitung Total Armada
    $totalArmada = \App\Models\Vehicle::where('agency_id', $agen->id)->count();

    // 2. Hitung Supir Aktif (status tersedia atau jalan)
    $supirAktif = \App\Models\Driver::where('agency_id', $agen->id)
        ->whereIn('status', ['tersedia', 'jalan'])
        ->count();

    // 3. Perbaikan Error: Hitung Tiket Terjual Hari Ini
    $bookingsHariIni = \App\Models\Booking::whereHas('route', function($q) use ($agen) {
            $q->where('agency_id', $agen->id);
        })
        ->whereDate('created_at', date('Y-m-d'))
        ->get();

    $pesananHariIni = 0;
    foreach ($bookingsHariIni as $b) {
        // Kita pecah string "1,2,5" menjadi array, lalu hitung jumlahnya
        $pesananHariIni += count(explode(',', $b->seats));
    }

    // 4. Ambil 5 Pesanan Terbaru untuk Tabel
    $pesananTerbaru = \App\Models\Booking::with(['user', 'route'])
        ->whereHas('route', function($q) use ($agen) {
            $q->where('agency_id', $agen->id);
        })
        ->latest()
        ->take(5)
        ->get();

    return view('agen.dashboard', [
        'namaAgen' => $agen->agency_name,
        'totalArmada' => $totalArmada,
        'supirAktif' => $supirAktif,
        'pesananHariIni' => $pesananHariIni,
        'pesananTerbaru' => $pesananTerbaru
    ]);
}
}