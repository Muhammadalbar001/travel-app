<!DOCTYPE html>
<html lang="id">

<head>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PusatTravel - Solusi Perjalanan Anda')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    [x-cloak] {
        display: none !important;
    }
    </style>
</head>

<body class="bg-slate-50/50 text-slate-800 antialiased flex flex-col min-h-screen">

    <nav class="sticky top-0 z-40 w-full backdrop-blur-md bg-white/70 border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">

                <div class="flex items-center">
                    <a href="/" class="flex items-center gap-2 group">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                stroke="white" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 0 1-2.448-2.448 14.9 14.9 0 0 1 .06-.312m-2.24 2.39a4.493 4.493 0 0 0-1.757 4.306 4.493 4.493 0 0 0 4.306-1.758M16.5 9a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
                            </svg>
                        </div>
                        <span class="text-xl font-black text-slate-800 tracking-tight ml-2">Pusat<span
                                class="text-indigo-600">Travel</span></span>
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-1">
                    @auth
                    @if(Auth::user()->role === 'agen')
                    <a href="/agen/dashboard"
                        class="{{ Request::is('agen/dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} px-4 py-2 rounded-xl font-bold text-sm transition-all">Dashboard</a>
                    <a href="/agen/pesanan"
                        class="{{ Request::is('agen/pesanan*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} px-4 py-2 rounded-xl font-bold text-sm transition-all">Manajemen
                        Pesanan</a>
                    <a href="/agen/armada"
                        class="{{ Request::is('agen/armada*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} px-4 py-2 rounded-xl font-bold text-sm transition-all">Armada</a>

                    @elseif(Auth::user()->role === 'supir')
                    <a href="/supir/dashboard"
                        class="{{ Request::is('supir/dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} px-4 py-2 rounded-xl font-bold text-sm transition-all">Dashboard
                        Supir</a>
                    <a href="/supir/riwayat"
                        class="{{ Request::is('supir/riwayat*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} px-4 py-2 rounded-xl font-bold text-sm transition-all">Riwayat
                        Jalan</a>

                    @elseif(Auth::user()->role === 'penumpang')
                    <a href="/"
                        class="{{ Request::is('/') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} px-4 py-2 rounded-xl font-bold text-sm transition-all">Beranda</a>
                    <a href="{{ route('penumpang.riwayat') }}"
                        class="{{ Request::is('riwayat*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} px-4 py-2 rounded-xl font-bold text-sm transition-all">Pesanan
                        Saya</a>
                    <a href="{{ route('penumpang.profil') }}"
                        class="{{ Request::is('profil*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-indigo-600 hover:bg-slate-50' }} px-4 py-2 rounded-xl font-bold text-sm transition-all">Profil</a>
                    @endif
                    @else
                    <a href="/" class="text-slate-500 hover:text-indigo-600 px-4 py-2 font-bold text-sm">Beranda</a>
                    <a href="/cari" class="text-slate-500 hover:text-indigo-600 px-4 py-2 font-bold text-sm">Cari
                        Tiket</a>
                    @endauth
                </div>

                <div class="flex items-center gap-4">
                    @auth
                    <div
                        class="flex items-center gap-3 bg-slate-100/50 px-3 py-1.5 rounded-2xl border border-slate-200/50 shadow-sm group">
                        <div class="text-right hidden sm:block leading-tight">
                            <p class="text-[11px] font-black text-slate-800 truncate max-w-[120px]">
                                {{ Auth::user()->name }}</p>
                            <p class="text-[9px] font-bold text-indigo-500 uppercase tracking-widest mt-0.5">
                                {{ Auth::user()->role }}</p>
                        </div>

                        @php
                        $profileRoute = '#';
                        if(Auth::user()->role === 'penumpang') $profileRoute = route('penumpang.profil');
                        // Tambahkan logika route profil supir/agen jika sudah ada
                        @endphp

                        <a href="{{ $profileRoute }}"
                            class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-black text-sm shadow-md shadow-indigo-200 transition-transform hover:scale-105 active:scale-95">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </a>

                        <form action="/keluar" method="POST" class="m-0 border-l border-slate-200 pl-1 ml-1">
                            @csrf
                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 transition-colors"
                                title="Keluar dari Akun">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                </svg>
                            </button>
                        </form>
                    </div>
                    @else
                    <a href="/masuk"
                        class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-black text-sm shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 transition-all active:scale-95">
                        Masuk
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-100 py-8 text-center mt-auto">
        <p class="text-slate-400 text-xs font-medium uppercase tracking-[0.2em]">&copy; {{ date('Y') }} PusatTravel
            Platform</p>
    </footer>

</body>

</html>