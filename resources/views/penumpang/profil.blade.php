@extends('layouts.app')

@section('title', 'Profil Saya - PusatTravel')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4">
    <div class="mb-10 text-center">
        <div class="relative inline-block">
            <div
                class="w-32 h-32 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-[2.5rem] shadow-2xl shadow-indigo-200 flex items-center justify-center text-white text-5xl font-black mb-4 mx-auto border-4 border-white">
                {{ substr($user->name, 0, 1) }}
            </div>
        </div>
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">{{ $user->name }}</h2>
        <p class="text-slate-500 font-medium">Terdaftar sejak {{ $user->created_at->format('M Y') }}</p>
    </div>

    @if(session('sukses'))
    <div
        class="mb-8 bg-emerald-50 border border-emerald-100 text-emerald-800 px-6 py-4 rounded-2xl flex items-center gap-4 animate-bounce">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"
            class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
        </svg>
        <span class="font-medium">{{ session('sukses') }}</span>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="md:col-span-2">
            <div class="bg-white rounded-[2.5rem] p-8 sm:p-10 shadow-xl shadow-slate-200/50 border border-slate-100">
                <h3 class="text-xl font-black text-slate-800 mb-8 flex items-center gap-3">
                    <span
                        class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </span>
                    Informasi Pribadi
                </h3>

                <form action="{{ route('penumpang.profil.update') }}" method="POST" class="space-y-6">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label
                                class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Nama
                                Lengkap</label>
                            <input type="text" name="name" value="{{ $user->name }}" required
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold transition-all">
                        </div>
                        <div>
                            <label
                                class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Nomor
                                WhatsApp</label>
                            <input type="text" name="phone" value="{{ $user->phone }}" required
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold transition-all">
                        </div>
                    </div>

                    <div>
                        <label
                            class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Alamat
                            Email (Permanen)</label>
                        <input type="email" value="{{ $user->email }}" disabled
                            class="w-full px-5 py-4 bg-slate-100 border border-slate-200 rounded-2xl font-bold text-slate-400 cursor-not-allowed">
                    </div>

                    <hr class="my-8 border-slate-100">

                    <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-3">
                        <span
                            class="w-8 h-8 bg-rose-100 text-rose-600 rounded-lg flex items-center justify-center text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </span>
                        Ganti Password
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label
                                class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Password
                                Baru</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak diganti"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold transition-all">
                        </div>
                        <div>
                            <label
                                class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2 ml-1">Konfirmasi
                                Password</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password"
                                class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none font-bold transition-all">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-slate-900 text-white font-black py-4 rounded-2xl shadow-xl hover:bg-indigo-600 transition-all duration-300 mt-6">
                        Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-indigo-600 rounded-[2rem] p-8 text-white shadow-xl shadow-indigo-100">
                <h4 class="font-bold text-indigo-200 text-xs uppercase tracking-widest mb-6">Total Perjalanan</h4>
                <p class="text-6xl font-black mb-2">{{ auth()->user()->bookings()->count() }}</p>
                <p class="text-indigo-200 text-sm font-medium">Tiket telah dipesan lewat platform kami.</p>
            </div>

            <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-lg">
                <h4 class="font-black text-slate-800 mb-4">Butuh Bantuan?</h4>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">Jika Anda mengalami kendala pada akun, hubungi
                    bantuan teknis kami.</p>
                <a href="#"
                    class="block w-full py-3 rounded-xl bg-slate-50 text-center text-slate-600 font-bold text-sm hover:bg-slate-100 transition">Hubungi
                    Support</a>
            </div>
        </div>
    </div>
</div>
@endsection