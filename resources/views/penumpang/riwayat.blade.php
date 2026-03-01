@extends('layouts.app')

@section('title', 'Pesanan Saya - PusatTravel')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Riwayat Perjalanan</h2>
        <p class="text-slate-500 mt-1 font-medium">Pantau status tiket dan unduh e-ticket Anda di sini.</p>
    </div>

    <div class="space-y-6">
        @forelse($riwayat as $item)
        <div
            class="bg-white rounded-[2.5rem] p-6 sm:p-8 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col md:flex-row justify-between items-center gap-8 group hover:border-indigo-200 transition-all duration-300">

            <div class="flex items-center gap-6 w-full md:w-auto">
                <div
                    class="w-16 h-16 rounded-3xl {{ $item->status == 'confirmed' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }} flex items-center justify-center shadow-inner shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-3 mb-1">
                        <span
                            class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">#{{ $item->booking_code }}</span>
                        <span
                            class="px-2 py-0.5 rounded-lg text-[10px] font-bold uppercase {{ $item->status == 'confirmed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $item->status == 'confirmed' ? 'Lunas' : 'Menunggu' }}
                        </span>
                    </div>
                    <h4 class="text-xl font-black text-slate-800 leading-tight">
                        {{ $item->route->origin_city }} <span class="text-slate-300 mx-1">&rarr;</span>
                        {{ $item->route->destination_city }}
                    </h4>
                    <p class="text-sm font-bold text-indigo-600 mt-1">{{ $item->route->agency->agency_name }}</p>
                    <p class="text-xs text-slate-400 mt-2 flex items-center gap-1 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-3 h-3">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5a2.25 2.25 0 0 0 2.25-2.25m-18 0V7.5" />
                        </svg>
                        Dipesan pada {{ $item->created_at->format('d M Y, H:i') }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 w-full md:w-auto border-t md:border-t-0 pt-6 md:pt-0">
                <a href="{{ route('booking.sukses', $item->id) }}"
                    class="flex-1 md:flex-none px-6 py-3.5 rounded-2xl font-black text-sm text-slate-600 bg-slate-100 hover:bg-slate-200 transition text-center">
                    Detail Pesanan
                </a>

                @if($item->status == 'confirmed')
                <a href="{{ route('booking.cetak', $item->id) }}"
                    class="flex-1 md:flex-none px-6 py-3.5 rounded-2xl font-black text-sm text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition text-center flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    E-Ticket
                </a>
                @else
                <a href="https://wa.me/6281234567890?text=Konfirmasi%20Booking%20{{ $item->booking_code }}"
                    target="_blank"
                    class="flex-1 md:flex-none px-6 py-3.5 rounded-2xl font-black text-sm text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-100 transition text-center">
                    Bayar Sekarang
                </a>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-[3rem] p-20 text-center shadow-xl shadow-slate-200/50 border border-slate-100">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-10 h-10 text-slate-300">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <h3 class="text-2xl font-black text-slate-800">Belum Ada Perjalanan</h3>
            <p class="text-slate-500 mt-2">Tiket yang Anda pesan akan muncul di sini.</p>
            <a href="/"
                class="inline-block mt-8 bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition">Cari
                Tiket Sekarang</a>
        </div>
        @endforelse
    </div>
</div>
@endsection