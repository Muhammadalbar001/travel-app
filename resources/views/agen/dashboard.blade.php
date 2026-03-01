@extends('layouts.app')

@section('title', 'Dashboard Agen - PusatTravel')

@section('content')

<div class="max-w-7xl mx-auto">

    <div
        class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-indigo-950 to-violet-900 rounded-[2rem] p-8 sm:p-10 mb-10 shadow-2xl shadow-indigo-900/20">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-indigo-500/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-40 h-40 bg-violet-500/20 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <span
                    class="inline-block py-1 px-3 rounded-full bg-white/10 border border-white/20 text-indigo-200 text-xs font-bold tracking-wider uppercase mb-3 backdrop-blur-sm">
                    Ringkasan Hari Ini
                </span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-2 tracking-tight">Selamat Datang,
                    {{ $namaAgen }}!</h2>
                <p class="text-indigo-200/80 text-lg max-w-xl">Pantau arus kas, ketersediaan armada, dan pesanan tiket
                    penumpang Anda secara *real-time*.</p>
            </div>
            <div>
                <a href="/agen/rute/tambah"
                    class="group relative inline-flex items-center justify-center gap-2 bg-white text-indigo-950 font-bold px-7 py-3.5 rounded-2xl shadow-xl hover:shadow-indigo-500/30 hover:bg-indigo-50 transition-all duration-300 hover:-translate-y-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor"
                        class="w-5 h-5 text-indigo-600 group-hover:rotate-90 transition-transform duration-300">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Buka Rute Baru
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div
            class="bg-white p-7 rounded-3xl shadow-lg shadow-slate-200/50 border border-slate-100 relative overflow-hidden group hover:border-indigo-100 transition-colors">
            <div
                class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-indigo-50 rounded-full blur-2xl group-hover:bg-indigo-100 transition-colors">
            </div>
            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <h3 class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Total Armada</h3>
                    <div class="flex items-baseline gap-2 mt-2">
                        <p class="text-5xl font-black text-slate-800 tracking-tight">{{ $totalArmada }}</p>
                        <span class="text-sm font-semibold text-slate-500">Unit</span>
                    </div>
                </div>
                <div class="bg-indigo-50 p-3.5 rounded-2xl text-indigo-600 ring-1 ring-indigo-100">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                    </svg>
                </div>
            </div>
        </div>

        <div
            class="bg-white p-7 rounded-3xl shadow-lg shadow-slate-200/50 border border-slate-100 relative overflow-hidden group hover:border-amber-100 transition-colors">
            <div
                class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-amber-50 rounded-full blur-2xl group-hover:bg-amber-100 transition-colors">
            </div>
            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <h3 class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Supir Aktif</h3>
                    <div class="flex items-baseline gap-2 mt-2">
                        <p class="text-5xl font-black text-slate-800 tracking-tight">{{ $supirAktif }}</p>
                        <span class="text-sm font-semibold text-slate-500">Personel</span>
                    </div>
                </div>
                <div class="bg-amber-50 p-3.5 rounded-2xl text-amber-600 ring-1 ring-amber-100">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
            </div>
        </div>

        <div
            class="bg-white p-7 rounded-3xl shadow-lg shadow-slate-200/50 border border-slate-100 relative overflow-hidden group hover:border-emerald-100 transition-colors">
            <div
                class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-emerald-50 rounded-full blur-2xl group-hover:bg-emerald-100 transition-colors">
            </div>
            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <h3 class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Tiket Terjual Hari Ini
                    </h3>
                    <div class="flex items-baseline gap-2 mt-2">
                        <p class="text-5xl font-black text-slate-800 tracking-tight">{{ $pesananHariIni }}</p>
                        <span class="text-sm font-semibold text-slate-500">Kursi</span>
                    </div>
                </div>
                <div class="bg-emerald-50 p-3.5 rounded-2xl text-emerald-600 ring-1 ring-emerald-100">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-lg shadow-slate-200/50 border border-slate-100 overflow-hidden"
        x-data="{ openDetail: false, d: {} }">
        <div class="px-8 py-6 flex justify-between items-center border-b border-slate-100">
            <h3 class="text-xl font-bold text-slate-800 tracking-tight">Pesanan Masuk Terbaru</h3>
            <a href="/agen/pesanan"
                class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-400 text-xs uppercase tracking-widest">
                        <th class="px-8 py-4 font-bold">Penumpang</th>
                        <th class="px-8 py-4 font-bold">Rute</th>
                        <th class="px-8 py-4 font-bold text-center">Kursi</th>
                        <th class="px-8 py-4 font-bold">Total</th>
                        <th class="px-8 py-4 font-bold text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse ($pesananTerbaru as $pesanan)
                    @php
                    $kursiArray = explode(',', $pesanan->seats);
                    $jumlahKursi = count($kursiArray);
                    @endphp
                    <tr class="border-b border-slate-50 hover:bg-slate-50/80 transition duration-200 cursor-pointer group"
                        @click="d = { 
                        nama: '{{ $pesanan->user->name }}', 
                        kode: '{{ $pesanan->booking_code }}',
                        rute: '{{ $pesanan->route->origin_city }} - {{ $pesanan->route->destination_city }}',
                        kursi: '{{ $pesanan->seats }}',
                        total: '{{ number_format($pesanan->total_price, 0, ',', '.') }}',
                        status: '{{ $pesanan->status }}',
                        waktu: '{{ $pesanan->created_at->format('d M Y, H:i') }}'
                    }; openDetail = true">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-black">
                                    {{ substr($pesanan->user->name ?? 'A', 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 group-hover:text-indigo-600 transition-colors">
                                        {{ $pesanan->user->name }}</p>
                                    <p class="text-[10px] text-slate-400 font-mono">{{ $pesanan->booking_code }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-5 font-bold text-slate-700 text-sm">
                            {{ $pesanan->route->origin_city }} &rarr; {{ $pesanan->route->destination_city }}
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span
                                class="bg-slate-100 text-slate-700 font-black px-3 py-1 rounded-lg text-xs">{{ $jumlahKursi }}</span>
                        </td>
                        <td class="px-8 py-5 font-black text-slate-800 text-sm">
                            Rp {{ number_format($pesanan->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span
                                class="text-[10px] px-3 py-1.5 rounded-xl font-bold uppercase tracking-widest ring-1
                            {{ $pesanan->status == 'confirmed' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-amber-50 text-amber-700 ring-amber-600/20' }}">
                                {{ $pesanan->status == 'confirmed' ? 'Dibayar' : 'Pending' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center text-slate-400 italic">Belum ada pesanan masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div x-show="openDetail"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak
            x-transition>
            <div @click.away="openDetail = false"
                class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl overflow-hidden border border-white animate-[zoom-in_0.2s_ease-out]">

                <div :class="d.status == 'confirmed' ? 'bg-emerald-600' : 'bg-indigo-600'"
                    class="p-8 text-white relative transition-colors duration-500">
                    <p class="text-white/70 text-xs font-bold uppercase tracking-widest mb-1">Detail Pesanan Tiket</p>
                    <h3 class="text-2xl font-black" x-text="d.kode"></h3>

                    <div class="absolute top-8 right-8 bg-white/20 px-3 py-1 rounded-xl border border-white/20">
                        <span class="text-[10px] font-black uppercase tracking-widest"
                            x-text="d.status == 'confirmed' ? 'Lunas' : 'Menunggu'"></span>
                    </div>
                </div>

                <div class="p-8 space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label
                                class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Penumpang</label>
                            <p class="font-bold text-slate-800 text-lg" x-text="d.nama"></p>
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Waktu
                                Pesan</label>
                            <p class="font-bold text-slate-800 text-sm" x-text="d.waktu"></p>
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Rute
                            Perjalanan</label>
                        <p class="font-bold text-slate-700 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                stroke="currentColor" class="w-4 h-4 text-indigo-500">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            <span x-text="d.rute"></span>
                        </p>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Kursi
                            Yang Dipesan</label>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <template x-for="seat in d.kursi.split(',')" :key="seat">
                                <span
                                    class="bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-xl font-black text-xs border border-indigo-100"
                                    x-text="'#' + seat"></span>
                            </template>
                        </div>
                    </div>

                    <div
                        class="bg-slate-50 p-6 rounded-[1.5rem] border border-slate-100 flex justify-between items-center">
                        <span class="font-bold text-slate-500 text-sm">Total Tagihan</span>
                        <span class="text-2xl font-black text-emerald-600" x-text="'Rp ' + d.total"></span>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button @click="openDetail = false"
                            class="flex-1 bg-slate-100 text-slate-600 font-bold py-4 rounded-2xl hover:bg-slate-200 transition">Tutup</button>

                        <template x-if="d.status == 'pending'">
                            <form :action="'/agen/pesanan/' + d.id + '/konfirmasi'" method="POST" class="flex-1">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-indigo-600 text-white font-black py-4 rounded-2xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition">
                                    Konfirmasi Bayar
                                </button>
                            </form>
                        </template>

                        <template x-if="d.status == 'confirmed'">
                            <div
                                class="flex-1 bg-emerald-50 text-emerald-700 font-black py-4 rounded-2xl text-center border border-emerald-100">
                                Selesai / Lunas
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection