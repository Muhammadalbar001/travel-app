<?php

namespace App\Http\Controllers\Supir;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $supir = Driver::where('user_id', $user->id)->first();

        // Ambil pesanan yang lunas untuk rute agen tempat supir ini bekerja
        // (Sederhananya: Tampilkan semua manifest hari ini untuk agennya)
        $manifest = Booking::with(['user', 'route'])
            ->whereHas('route', function($q) use ($supir) {
                $q->where('agency_id', $supir->agency_id);
            })
            ->where('status', 'confirmed')
            ->whereDate('created_at', date('Y-m-d'))
            ->get();

        return view('supir.dashboard', compact('supir', 'manifest'));
    }

    public function updateStatus(Request $request)
    {
        $supir = Driver::where('user_id', Auth::id())->first();
        $supir->update(['status' => $request->status]);

        return redirect()->back()->with('sukses', 'Status kerja diperbarui!');
    }
}