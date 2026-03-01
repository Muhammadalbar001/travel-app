@extends('layouts.app')

@section('title', 'Edit Armada - Agen')

@section('content')
<div class="mb-6">
    <a href="/agen/armada" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">&larr; Kembali ke Daftar
        Armada</a>
    <h2 class="text-2xl font-bold text-gray-800 mt-2">Edit Data Mobil</h2>
    <p class="text-gray-600">Ubah detail kendaraan atau perbarui statusnya jika sedang di bengkel.</p>
</div>

<div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 max-w-2xl">
    <form action="/agen/armada/{{ $mobil->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Pelat Nomor (Nopol)</label>
            <input type="text" name="license_plate" value="{{ $mobil->license_plate }}" required
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 uppercase">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Tipe Kendaraan</label>
            <input type="text" name="vehicle_type" value="{{ $mobil->vehicle_type }}" required
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Kapasitas Kursi Penumpang</label>
            <input type="number" name="capacity" value="{{ $mobil->capacity }}" min="1" required
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Status Kendaraan</label>
            <select name="status"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="aktif" {{ $mobil->status === 'aktif' ? 'selected' : '' }}>Aktif (Siap Jalan)</option>
                <option value="perbaikan" {{ $mobil->status === 'perbaikan' ? 'selected' : '' }}>Perbaikan (Di Bengkel)
                </option>
            </select>
        </div>

        <button type="submit"
            class="w-full bg-yellow-500 text-white font-bold py-3 px-4 rounded hover:bg-yellow-600 transition">
            Perbarui Data Armada
        </button>
    </form>
</div>
@endsection