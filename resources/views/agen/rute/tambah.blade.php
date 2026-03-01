@extends('layouts.app')

@section('title', 'Tambah Rute - Agen')

@section('content')
<div class="mb-6">
    <a href="/agen/rute" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">&larr; Kembali ke Daftar
        Rute</a>
    <h2 class="text-2xl font-bold text-gray-800 mt-2">Tambah Rute & Harga Baru</h2>
</div>

<div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 max-w-2xl">
    <form action="/agen/rute" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Kota Asal</label>
                <input type="text" name="origin_city" required placeholder="Contoh: Banjarmasin"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Kota Tujuan</label>
                <input type="text" name="destination_city" required placeholder="Contoh: Palangkaraya"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Jam Keberangkatan</label>
            <input type="time" name="departure_time" required
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <hr class="my-6 border-gray-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Pengaturan Harga</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Harga Reguler (Per Kursi)</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-gray-500 font-bold">Rp</span>
                    <input type="number" name="regular_price" required min="0" placeholder="150000"
                        class="w-full pl-10 pr-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Harga Charter (1 Mobil)</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-gray-500 font-bold">Rp</span>
                    <input type="number" name="charter_price" required min="0" placeholder="1200000"
                        class="w-full pl-10 pr-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <button type="submit"
            class="w-full bg-blue-700 text-white font-bold py-3 px-4 rounded hover:bg-blue-800 transition">
            Simpan Rute & Harga
        </button>
    </form>
</div>
@endsection