@extends('layouts.app')

@section('title', 'Edit Armada - PusatTravel')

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
        <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Edit Data Mobil</h2>
        <p class="text-slate-500 mt-1">Ubah detail kendaraan atau perbarui status perbaikannya.</p>
    </div>

    <div class="bg-white p-8 sm:p-10 rounded-[2rem] shadow-lg shadow-slate-200/50 border border-slate-100">
        <form action="/agen/armada/{{ $mobil->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-slate-700 text-sm font-bold uppercase tracking-widest mb-3">Pelat Nomor</label>
                <input type="text" name="license_plate" value="{{ $mobil->license_plate }}" required
                    class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-slate-800 uppercase transition-all">
            </div>

            <div class="mb-6">
                <label class="block text-slate-700 text-sm font-bold uppercase tracking-widest mb-3">Tipe
                    Kendaraan</label>
                <input type="text" name="vehicle_type" value="{{ $mobil->vehicle_type }}" required
                    class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-slate-800 transition-all">
            </div>

            <div class="mb-6">
                <label class="block text-slate-700 text-sm font-bold uppercase tracking-widest mb-3">Kapasitas
                    Kursi</label>
                <div class="relative">
                    <input type="number" name="capacity" value="{{ $mobil->capacity }}" min="1" required
                        class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-slate-800 transition-all">
                    <span class="absolute right-5 top-4 text-slate-400 font-bold">Kursi</span>
                </div>
            </div>

            <div class="mb-10">
                <label class="block text-slate-700 text-sm font-bold uppercase tracking-widest mb-3">Status
                    Kendaraan</label>
                <select name="status"
                    class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-slate-800 transition-all appearance-none cursor-pointer">
                    <option value="aktif" {{ $mobil->status === 'aktif' ? 'selected' : '' }}>🟢 Siap Jalan (Aktif)
                    </option>
                    <option value="perbaikan" {{ $mobil->status === 'perbaikan' ? 'selected' : '' }}>🔴 Di Bengkel
                        (Perbaikan)</option>
                </select>
            </div>

            <button type="submit"
                class="w-full bg-amber-500 text-white font-extrabold text-lg py-4 rounded-2xl shadow-lg shadow-amber-500/30 hover:bg-amber-600 hover:shadow-amber-500/40 transition-all duration-300 hover:-translate-y-1">
                Perbarui Data Mobil
            </button>
        </form>
    </div>
</div>
@endsection