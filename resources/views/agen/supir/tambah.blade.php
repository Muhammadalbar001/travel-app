@extends('layouts.app')

@section('title', 'Tambah Supir - Agen')

@section('content')
<div class="mb-6">
    <a href="/agen/supir" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">&larr; Kembali ke Daftar
        Supir</a>
    <h2 class="text-2xl font-bold text-gray-800 mt-2">Tambah Supir Baru</h2>
    <p class="text-gray-600">Buat profil supir sekaligus akun untuk mereka login ke aplikasi.</p>
</div>

@if($errors->any())
<div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm max-w-2xl">
    {{ $errors->first() }}
</div>
@endif

<div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 max-w-2xl">
    <form action="/agen/supir" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                <input type="text" name="name" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Nomor HP / WhatsApp</label>
                <input type="text" name="phone" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nomor SIM</label>
            <input type="text" name="license_number" required placeholder="Contoh: 1234-5678-9012"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 uppercase">
        </div>

        <hr class="my-6 border-gray-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Login Supir</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Email Login</label>
                <input type="email" name="email" required placeholder="supir@travel.com"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <button type="submit"
            class="w-full bg-blue-700 text-white font-bold py-3 px-4 rounded hover:bg-blue-800 transition">
            Simpan & Buat Akun Supir
        </button>
    </form>
</div>
@endsection