@extends('layouts.app')

@section('title', 'Tambah Armada - PusatTravel')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="mb-8">
        <a href="/agen/armada"
            class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-bold mb-4 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Daftar Armada
        </a>
        <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Tambah Mobil Baru</h2>
        <p class="text-slate-500 mt-1">Lengkapi data kendaraan untuk ditambahkan ke garasi operasional.</p>
    </div>

    <div class="bg-white p-8 sm:p-10 rounded-[2rem] shadow-lg shadow-slate-200/50 border border-slate-100">
        <form action="/agen/armada" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block text-slate-700 text-sm font-bold uppercase tracking-widest mb-3">Pelat Nomor
                    (Nopol)</label>
                <input type="text" name="license_plate" required placeholder="DA 1234 XX"
                    class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-slate-800 uppercase transition-all placeholder:text-slate-300 placeholder:font-normal">
            </div>

            <div class="mb-6">
                <label class="block text-slate-700 text-sm font-bold uppercase tracking-widest mb-3">Tipe
                    Kendaraan</label>
                <input type="text" name="vehicle_type" required placeholder="Contoh: Toyota Hiace Commuter"
                    class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-slate-800 transition-all placeholder:text-slate-300 placeholder:font-normal">
            </div>

            <div class="mb-8">
                <label class="block text-slate-700 text-sm font-bold uppercase tracking-widest mb-3">Kapasitas
                    Penumpang</label>
                <div class="relative">
                    <input type="number" name="capacity" min="1" required placeholder="14"
                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-slate-800 transition-all placeholder:text-slate-300 placeholder:font-normal">
                    <span class="absolute right-5 top-4 text-slate-400 font-bold">Kursi</span>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 text-white font-extrabold text-lg py-4 rounded-2xl shadow-lg shadow-indigo-600/30 hover:bg-indigo-700 hover:shadow-indigo-600/40 transition-all duration-300 hover:-translate-y-1">
                Simpan Armada ke Garasi
            </button>
        </form>
    </div>
</div>
@endsection