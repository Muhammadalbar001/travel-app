@extends('layouts.app')

@section('title', 'Manajemen Pesanan - Agen')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Daftar Pesanan Tiket</h2>
            <p class="text-slate-500 mt-1 text-lg">Validasi pembayaran dan kelola keberangkatan penumpang.</p>
        </div>
    </div>

    @if(session('sukses'))
    <div
        class="mb-8 bg-emerald-50 border border-emerald-100 text-emerald-800 px-6 py-4 rounded-2xl flex items-center gap-4 animate-bounce">
        <span class="font-bold text-sm uppercase tracking-widest bg-emerald-100 px-2 py-1 rounded">Berhasil</span>
        <span class="font-medium">{{ session('sukses') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-xs uppercase tracking-widest border-b border-slate-100">
                        <th class="px-8 py-5 font-bold">Penumpang</th>
                        <th class="px-8 py-5 font-bold">Rute & Kursi</th>
                        <th class="px-8 py-5 font-bold">Total Harga</th>
                        <th class="px-8 py-5 font-bold text-center">Status</th>
                        <th class="px-8 py-5 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse ($daftarPesanan as $pesanan)
                    <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                        <td class="px-8 py-5">
                            <p class="font-bold text-slate-800">{{ $pesanan->user->name }}</p>
                            <p class="text-xs text-slate-400 font-mono">{{ $pesanan->booking_code }}</p>
                        </td>
                        <td class="px-8 py-5">
                            <p class="font-bold text-indigo-600 text-sm">
                                {{ $pesanan->route->origin_city }} &rarr; {{ $pesanan->route->destination_city }}
                            </p>
                            <div class="flex gap-1 mt-1">
                                @foreach(explode(',', $pesanan->seats) as $seat)
                                <span
                                    class="text-[10px] bg-slate-100 px-1.5 py-0.5 rounded font-bold">#{{ $seat }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-8 py-5 font-black text-slate-800">
                            Rp {{ number_format($pesanan->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-5 text-center">
                            @if($pesanan->status == 'pending')
                            <span
                                class="bg-amber-50 text-amber-600 ring-1 ring-amber-600/20 text-[10px] px-3 py-1.5 rounded-xl font-bold uppercase tracking-widest">Menunggu</span>
                            @else
                            <span
                                class="bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20 text-[10px] px-3 py-1.5 rounded-xl font-bold uppercase tracking-widest">Dibayar</span>
                            @endif
                        </td>
                        <td class="px-8 py-5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                @if($pesanan->status == 'pending')
                                <form action="{{ route('agen.pesanan.konfirmasi', $pesanan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="bg-indigo-600 text-white px-4 py-2 rounded-xl font-bold text-xs hover:bg-indigo-700 transition">Konfirmasi</button>
                                </form>
                                @endif
                                <form action="{{ route('agen.pesanan.hapus', $pesanan->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus pesanan ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="bg-rose-50 text-rose-600 p-2 rounded-xl hover:bg-rose-100 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-16 text-center text-slate-400 font-medium">Belum ada pesanan
                            tiket yang masuk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection