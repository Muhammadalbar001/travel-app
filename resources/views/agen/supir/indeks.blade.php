@extends('layouts.app')

@section('title', 'Panel Supir - PusatTravel')

@section('content')
<div class="max-w-lg mx-auto py-6 px-4">

    <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white mb-8 shadow-2xl relative overflow-hidden">
        <div class="relative z-10">
            <p class="text-indigo-300 text-xs font-black uppercase tracking-widest mb-2">Driver Panel</p>
            <h2 class="text-2xl font-black mb-6">Halo, {{ Auth::user()->name }}!</h2>

            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/10">
                <p class="text-xs text-slate-400 font-bold uppercase mb-3">Status Kerja Saat Ini:</p>
                <form action="{{ route('supir.status') }}" method="POST" class="grid grid-cols-2 gap-2">
                    @csrf
                    <button name="status" value="tersedia"
                        class="py-3 rounded-xl text-xs font-bold transition-all {{ $supir->status == 'tersedia' ? 'bg-emerald-500 text-white shadow-lg' : 'bg-white/5 text-slate-300' }}">Tersedia</button>
                    <button name="status" value="jalan"
                        class="py-3 rounded-xl text-xs font-bold transition-all {{ $supir->status == 'jalan' ? 'bg-blue-500 text-white shadow-lg' : 'bg-white/5 text-slate-300' }}">Sedang
                        Jalan</button>
                </form>
            </div>
        </div>
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-indigo-500/20 rounded-full blur-3xl"></div>
    </div>

    <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center justify-between">
        Manifest Penumpang
        <span
            class="text-xs bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full uppercase tracking-tighter">{{ date('d M Y') }}</span>
    </h3>

    <div class="space-y-4">
        @forelse($manifest as $item)
        <div
            class="bg-white rounded-3xl p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex items-center justify-between group">
            <div class="flex items-center gap-4">
                <div
                    class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center font-black text-indigo-600 border border-slate-100">
                    {{ $item->seats }}
                </div>
                <div>
                    <h4 class="font-bold text-slate-800 leading-none mb-1">{{ $item->user->name }}</h4>
                    <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $item->route->origin_city }} &rarr;
                        {{ $item->route->destination_city }}</p>
                </div>
            </div>
            <a href="https://wa.me/{{ $item->user->phone }}"
                class="p-3 bg-emerald-50 text-emerald-600 rounded-2xl hover:bg-emerald-600 hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                </svg>
            </a>
        </div>
        @empty
        <div class="text-center py-16 bg-white rounded-[2.5rem] border border-dashed border-slate-200">
            <p class="text-slate-400 font-medium">Belum ada penumpang hari ini.</p>
        </div>
        @endforelse
    </div>

</div>
@endsection