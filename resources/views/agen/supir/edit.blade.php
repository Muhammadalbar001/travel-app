@extends('layouts.app')

@section('title', 'Edit Supir - Agen')

@section('content')
<div class="mb-6">
    <a href="/agen/supir" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">&larr; Kembali ke Daftar
        Supir</a>
    <h2 class="text-2xl font-bold text-gray-800 mt-2">Edit Data Supir</h2>
</div>

@if($errors->any())
<div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm max-w-2xl">
    {{ $errors->first() }}
</div>
@endif

<div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 max-w-2xl">
    <form action="/agen/supir/{{ $supir->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
            <input type="text" name="name" value="{{ $supir->user->name }}" required
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Nomor HP / WhatsApp</label>
                <input type="text" name="phone" value="{{ $supir->user->phone }}" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Nomor SIM</label>
                <input type="text" name="license_number" value="{{ $supir->license_number }}" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 uppercase">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Status Supir</label>
            <select name="status"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="tersedia" {{ $supir->status === 'tersedia' ? 'selected' : '' }}>Tersedia (Siap Bekerja)
                </option>
                <option value="jalan" {{ $supir->status === 'jalan' ? 'selected' : '' }}>Sedang Jalan</option>
                <option value="libur" {{ $supir->status === 'libur' ? 'selected' : '' }}>Libur / Cuti</option>
            </select>
        </div>

        <button type="submit"
            class="w-full bg-yellow-500 text-white font-bold py-3 px-4 rounded hover:bg-yellow-600 transition">
            Perbarui Data Supir
        </button>
    </form>
</div>
@endsection