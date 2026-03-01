@extends('layouts.app')

@section('title', 'Hasil Pencarian Travel')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-end gap-4">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Jadwal Tersedia</h2>
            <p class="text-slate-500 mt-2 font-medium">
                Menampilkan rute <span class="text-indigo-600 font-bold">{{ $asal ?? 'Semua' }}</span>
                &rarr; <span class="text-indigo-600 font-bold">{{ $tujuan ?? 'Semua' }}</span>
            </p>
        </div>
        <a href="/" class="text-sm font-bold text-slate-400 hover:text-indigo-600 transition">Ubah Pencarian</a>
    </div>

    <div class="space-y-6">
        @forelse($hasilRute as $rute)
        <div
            class="bg-white rounded-[2rem] p-6 sm:p-8 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col md:flex-row justify-between items-center gap-8 group hover:border-indigo-200 transition-all">
            <div class="flex flex-col md:flex-row items-center gap-6 w-full md:w-auto">
                <div
                    class="w-20 h-20 rounded-3xl bg-indigo-50 flex items-center justify-center text-indigo-600 ring-1 ring-indigo-100 shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-10 h-10">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                    </svg>
                </div>
                <div class="text-center md:text-left">
                    <h4 class="text-2xl font-black text-slate-800">{{ $rute->agency->agency_name }}</h4>
                    <p
                        class="text-indigo-600 font-bold flex items-center justify-center md:justify-start gap-2 mt-1 uppercase tracking-widest text-xs">
                        {{ $rute->origin_city }}
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3"
                            stroke="currentColor" class="w-3 h-3 text-slate-300">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                        {{ $rute->destination_city }}
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2 justify-center md:justify-start">
                        <span
                            class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-tighter">
                            Berangkat: {{ \Carbon\Carbon::parse($rute->departure_time)->format('H:i') }} WITA
                        </span>
                    </div>
                </div>
            </div>

            <div
                class="flex flex-col items-center md:items-end w-full md:w-auto border-t md:border-t-0 md:border-l border-slate-100 pt-6 md:pt-0 md:pl-10">
                <p class="text-xs font-bold text-slate-400 uppercase mb-1">Mulai Dari</p>
                <h5 class="text-3xl font-black text-emerald-600 mb-6 tracking-tight">
                    Rp {{ number_format($rute->regular_price, 0, ',', '.') }}
                </h5>
                <a href="{{ route('rute.detail', $rute->id) }}"
                    class="w-full md:w-auto bg-slate-900 text-white font-black px-10 py-4 rounded-2xl shadow-xl hover:bg-indigo-600 hover:-translate-y-1 transition-all duration-300 text-center">
                    Pilih Travel
                </a>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-[2rem] p-20 text-center shadow-xl shadow-slate-200/50 border border-slate-100">
            <div class="bg-slate-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-10 h-10 text-slate-300">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>
            <h3 class="text-2xl font-black text-slate-800">Rute Tidak Ditemukan</h3>
            <p class="text-slate-500 mt-2">Maaf, saat ini belum ada agen travel untuk rute tersebut.</p>
            <a href="/" class="inline-block mt-8 text-indigo-600 font-black border-b-2 border-indigo-600 pb-1">Kembali
                Cari Rute Lain</a>
        </div>
        @endforelse
    </div>
</div>
@endsection