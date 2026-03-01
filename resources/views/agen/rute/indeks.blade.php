@extends('layouts.app')

@section('title', 'Manajemen Rute - PusatTravel')

@section('content')
<div class="max-w-7xl mx-auto" x-data="{ openTambah: false, openEdit: false, ruteData: {} }">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Rute & Harga Tiket</h2>
            <p class="text-slate-500 mt-1 text-lg">Atur jurusan perjalanan dan harga tiket layanan Anda.</p>
        </div>
        <button @click="openTambah = true"
            class="group inline-flex items-center gap-2 bg-indigo-600 text-white font-bold px-6 py-3 rounded-2xl shadow-lg shadow-indigo-600/30 hover:bg-indigo-700 transition-all duration-300 hover:-translate-y-0.5">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Rute Baru
        </button>
    </div>

    @if(session('sukses'))
    <div
        class="mb-8 bg-emerald-50 border border-emerald-100 text-emerald-800 px-6 py-4 rounded-2xl flex items-center gap-4">
        <span class="font-bold uppercase tracking-wide text-xs bg-emerald-100 px-2 py-1 rounded">Berhasil</span>
        <span class="font-medium">{{ session('sukses') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-xs uppercase tracking-widest border-b border-slate-100">
                        <th class="px-8 py-5 font-bold">Jurusan (Asal &rarr; Tujuan)</th>
                        <th class="px-8 py-5 font-bold">Jam Berangkat</th>
                        <th class="px-8 py-5 font-bold">Harga Reguler</th>
                        <th class="px-8 py-5 font-bold">Harga Charter</th>
                        <th class="px-8 py-5 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse ($daftarRute as $rute)
                    <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition duration-200">
                        <td class="px-8 py-5">
                            <p class="font-black text-slate-800 text-lg flex items-center gap-2">
                                {{ $rute->origin_city }}
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" class="w-4 h-4 text-slate-300">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                </svg>
                                {{ $rute->destination_city }}
                            </p>
                        </td>
                        <td class="px-8 py-5">
                            <span
                                class="bg-indigo-50 text-indigo-700 font-bold px-3 py-1.5 rounded-xl border border-indigo-100">
                                {{ \Carbon\Carbon::parse($rute->departure_time)->format('H:i') }} WITA
                            </span>
                        </td>
                        <td class="px-8 py-5 font-bold text-emerald-600 text-lg">
                            Rp {{ number_format($rute->regular_price, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-5 font-bold text-orange-600 text-lg">
                            Rp {{ number_format($rute->charter_price, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button
                                    @click="ruteData = { id: '{{ $rute->id }}', origin: '{{ $rute->origin_city }}', destination: '{{ $rute->destination_city }}', time: '{{ \Carbon\Carbon::parse($rute->departure_time)->format('H:i') }}', reg_price: '{{ (int)$rute->regular_price }}', cha_price: '{{ (int)$rute->charter_price }}' }; openEdit = true"
                                    class="bg-amber-50 text-amber-600 hover:bg-amber-100 px-4 py-2 rounded-xl font-bold text-sm transition-colors">
                                    Edit
                                </button>
                                <form action="/agen/rute/{{ $rute->id }}" method="POST"
                                    onsubmit="return confirm('Hapus rute ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="bg-rose-50 text-rose-600 hover:bg-rose-100 px-4 py-2 rounded-xl font-bold text-sm transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-16 text-center text-slate-400">Belum ada rute perjalanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="openTambah"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak>
        <div @click.away="openTambah = false"
            class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl p-8 sm:p-10 overflow-y-auto max-h-[90vh]">
            <h3 class="text-2xl font-black text-slate-800 mb-6">Tambah Rute & Harga</h3>
            <form action="/agen/rute" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Kota
                            Asal</label>
                        <input type="text" name="origin_city" required placeholder="Banjarmasin"
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Kota
                            Tujuan</label>
                        <input type="text" name="destination_city" required placeholder="Palangkaraya"
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Jam
                            Keberangkatan</label>
                        <input type="time" name="departure_time" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Harga
                            Reguler (/Kursi)</label>
                        <input type="number" name="regular_price" required placeholder="150000"
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Harga
                            Charter (/Mobil)</label>
                        <input type="number" name="charter_price" required placeholder="1200000"
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                </div>
                <div class="flex gap-3 mt-10">
                    <button type="button" @click="openTambah = false"
                        class="flex-1 px-6 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-100 transition">Batal</button>
                    <button type="submit"
                        class="flex-2 bg-indigo-600 text-white px-10 py-4 rounded-2xl font-black shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition">Simpan
                        Rute</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="openEdit"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak>
        <div @click.away="openEdit = false"
            class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl p-8 sm:p-10 overflow-y-auto max-h-[90vh]">
            <h3 class="text-2xl font-black text-slate-800 mb-6">Update Rute & Harga</h3>
            <form :action="'/agen/rute/' + ruteData.id" method="POST">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Kota
                            Asal</label>
                        <input type="text" name="origin_city" x-model="ruteData.origin" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Kota
                            Tujuan</label>
                        <input type="text" name="destination_city" x-model="ruteData.destination" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Jam
                            Keberangkatan</label>
                        <input type="time" name="departure_time" x-model="ruteData.time" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Harga
                            Reguler</label>
                        <input type="number" name="regular_price" x-model="ruteData.reg_price" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Harga
                            Charter</label>
                        <input type="number" name="charter_price" x-model="ruteData.cha_price" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                </div>
                <div class="flex gap-3 mt-10">
                    <button type="button" @click="openEdit = false"
                        class="flex-1 px-6 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-100 transition">Batal</button>
                    <button type="submit"
                        class="flex-2 bg-amber-500 text-white px-10 py-4 rounded-2xl font-black shadow-lg shadow-amber-500/20 hover:bg-amber-600 transition">Update
                        Rute</button>
                </div>
            </form>
        </div>
    </div>

</div>

<style>
[x-cloak] {
    display: none !important;
}
</style>
@endsection