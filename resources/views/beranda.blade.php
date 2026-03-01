@extends('layouts.app')

@section('title', 'PusatTravel - Pesan Tiket Travel Online')

@section('content')
<div class="max-w-7xl mx-auto">
    <div
        class="relative rounded-[3rem] bg-slate-900 overflow-hidden min-h-[500px] flex items-center px-8 sm:px-16 shadow-2xl mb-20">
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-indigo-600/30 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-violet-600/20 rounded-full blur-[80px]"></div>

        <div class="relative z-10 w-full grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span
                    class="inline-block py-2 px-4 rounded-full bg-white/10 border border-white/20 text-indigo-300 text-xs font-black tracking-widest uppercase mb-6 backdrop-blur-md">
                    🚀 Perjalanan Nyaman Dimulai di Sini
                </span>
                <h1 class="text-4xl sm:text-6xl font-black text-white leading-[1.1] mb-6 tracking-tight">
                    Cari & Pesan <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-violet-400">Tiket
                        Travel</span> Jadi Mudah.
                </h1>
                <p class="text-slate-400 text-lg max-w-md mb-8 leading-relaxed">
                    Terhubung dengan ratusan agen travel terpercaya untuk perjalanan antar kota yang lebih aman dan
                    nyaman.
                </p>
            </div>

            <div class="bg-white/95 backdrop-blur-xl p-8 rounded-[2.5rem] shadow-2xl border border-white/20">
                <form action="{{ route('rute.cari') }}" method="GET" class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label
                                class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Dari
                                Mana?</label>
                            <input type="text" placeholder="Kota Asal"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold transition-all">
                        </div>
                        <div>
                            <label
                                class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Ke
                                Mana?</label>
                            <input type="text" placeholder="Kota Tujuan"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold transition-all">
                        </div>
                    </div>

                    <div>
                        <label
                            class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Tanggal
                            Perjalanan</label>
                        <input type="date"
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold transition-all">
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-600 text-white font-black text-lg py-5 rounded-2xl shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 hover:-translate-y-1 transition-all duration-300">
                        Cari Travel Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="mb-20">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h3 class="text-3xl font-black text-slate-800 tracking-tight">Rute Terpopuler</h3>
                <p class="text-slate-500 mt-2 font-medium">Pilihan favorit penumpang PusatTravel minggu ini.</p>
            </div>
            <a href="{{ route('rute.cari') }}" class="text-indigo-600 font-bold hover:underline">Lihat Semua &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($rutePopuler as $rute)
            <div
                class="group bg-white p-6 rounded-[2rem] shadow-lg shadow-slate-200/50 border border-slate-100 hover:border-indigo-100 transition-all duration-300">
                <div class="flex justify-between items-start mb-6">
                    <div class="bg-indigo-50 p-3 rounded-2xl text-indigo-600 ring-1 ring-indigo-100">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-slate-400 italic">Mulai dari</span>
                </div>

                <h4 class="text-xl font-black text-slate-800 mb-1 group-hover:text-indigo-600 transition-colors">
                    {{ $rute->origin_city }} &rarr; {{ $rute->destination_city }}
                </h4>
                <p class="text-sm font-medium text-slate-400 mb-6">{{ $rute->agency->agency_name }}</p>

                <div class="flex justify-between items-center">
                    <span class="text-2xl font-black text-emerald-600">Rp
                        {{ number_format($rute->regular_price, 0, ',', '.') }}</span>
                    <a href="{{ route('rute.detail', $rute->id) }}"
                        class="bg-slate-900 text-white px-5 py-2.5 rounded-xl text-xs font-bold hover:bg-indigo-600 transition-colors shadow-lg">Pesan</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection