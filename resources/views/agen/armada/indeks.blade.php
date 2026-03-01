@extends('layouts.app')

@section('title', 'Manajemen Armada - PusatTravel')

@section('content')
<div class="max-w-7xl mx-auto" x-data="{ openTambah: false, openEdit: false, editData: {} }">

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Manajemen Armada</h2>
            <p class="text-slate-500 mt-1 text-lg">Kelola daftar mobil operasional Anda.</p>
        </div>
        <button @click="openTambah = true"
            class="group inline-flex items-center gap-2 bg-indigo-600 text-white font-bold px-6 py-3 rounded-2xl shadow-lg shadow-indigo-600/30 hover:bg-indigo-700 transition-all duration-300 hover:-translate-y-0.5">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Mobil
        </button>
    </div>

    @if(session('sukses'))
    <div
        class="mb-8 bg-emerald-50 border border-emerald-100 text-emerald-800 px-6 py-4 rounded-2xl flex items-center gap-4">
        <span class="font-bold uppercase tracking-wide text-sm">Berhasil:</span>
        <span class="font-medium">{{ session('sukses') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-xs uppercase tracking-widest border-b border-slate-100">
                        <th class="px-8 py-5 font-bold">Pelat Nomor</th>
                        <th class="px-8 py-5 font-bold">Tipe Kendaraan</th>
                        <th class="px-8 py-5 font-bold text-center">Kapasitas</th>
                        <th class="px-8 py-5 font-bold text-center">Status</th>
                        <th class="px-8 py-5 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600">
                    @forelse ($armada as $mobil)
                    <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition">
                        <td class="px-8 py-5">
                            <span
                                class="bg-slate-800 text-white font-mono font-black px-3 py-1 rounded border-b-4 border-slate-600 shadow-sm uppercase">
                                {{ $mobil->license_plate }}
                            </span>
                        </td>
                        <td class="px-8 py-5 font-bold text-slate-800 text-lg">{{ $mobil->vehicle_type }}</td>
                        <td class="px-8 py-5 text-center">
                            <span
                                class="bg-slate-100 text-slate-700 font-black px-4 py-1.5 rounded-xl">{{ $mobil->capacity }}</span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span
                                class="{{ $mobil->status == 'aktif' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-rose-50 text-rose-700 ring-rose-600/20' }} ring-1 text-[10px] px-3 py-1.5 rounded-xl font-bold uppercase tracking-wider">
                                {{ $mobil->status == 'aktif' ? 'Siap Jalan' : 'Bengkel' }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button
                                    @click="editData = { id: '{{ $mobil->id }}', plate: '{{ $mobil->license_plate }}', type: '{{ $mobil->vehicle_type }}', capacity: '{{ $mobil->capacity }}', status: '{{ $mobil->status }}' }; openEdit = true"
                                    class="bg-amber-50 text-amber-600 hover:bg-amber-100 px-4 py-2 rounded-xl font-bold text-sm transition-colors">
                                    Edit
                                </button>
                                <form action="/agen/armada/{{ $mobil->id }}" method="POST"
                                    onsubmit="return confirm('Hapus mobil ini?');">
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
                        <td colspan="5" class="px-8 py-16 text-center text-slate-400">Belum ada armada.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="openTambah"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak>
        <div @click.away="openTambah = false"
            class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl p-8 sm:p-10 animate-[zoom-in_0.2s_ease-out]">
            <h3 class="text-2xl font-black text-slate-800 mb-6">Tambah Armada Baru</h3>
            <form action="/agen/armada" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Pelat
                            Nomor</label>
                        <input type="text" name="license_plate" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Tipe
                            Kendaraan</label>
                        <input type="text" name="vehicle_type" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Kapasitas
                            Kursi</label>
                        <input type="number" name="capacity" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                </div>
                <div class="flex gap-3 mt-8">
                    <button type="button" @click="openTambah = false"
                        class="flex-1 px-6 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-100 transition">Batal</button>
                    <button type="submit"
                        class="flex-2 bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition">Simpan
                        Mobil</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="openEdit"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak>
        <div @click.away="openEdit = false"
            class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl p-8 sm:p-10 animate-[zoom-in_0.2s_ease-out]">
            <h3 class="text-2xl font-black text-slate-800 mb-6">Edit Data Armada</h3>
            <form :action="'/agen/armada/' + editData.id" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Pelat
                            Nomor</label>
                        <input type="text" name="license_plate" x-model="editData.plate" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold uppercase">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Tipe
                            Kendaraan</label>
                        <input type="text" name="vehicle_type" x-model="editData.type" required
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                    </div>
                    <div>
                        <label
                            class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Status</label>
                        <select name="status" x-model="editData.status"
                            class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold">
                            <option value="aktif">Siap Jalan</option>
                            <option value="perbaikan">Dalam Perbaikan</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-3 mt-8">
                    <button type="button" @click="openEdit = false"
                        class="flex-1 px-6 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-100 transition">Batal</button>
                    <button type="submit"
                        class="flex-2 bg-amber-500 text-white px-8 py-4 rounded-2xl font-black shadow-lg shadow-amber-500/20 hover:bg-amber-600 transition">Perbarui
                        Data</button>
                </div>
            </form>
        </div>
    </div>

</div>

<style>
[x-cloak] {
    display: none !important;
}

@keyframes zoom-in {
    from {
        opacity: 0;
        transform: scale(0.95);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }
}
</style>
@endsection