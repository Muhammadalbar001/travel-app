@extends('layouts.app')

@section('title', 'Pesanan Berhasil - PusatTravel')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4">

    <div class="text-center mb-10">
        <div
            class="inline-flex items-center justify-center w-24 h-24 {{ $booking->status == 'confirmed' ? 'bg-indigo-100' : 'bg-emerald-100' }} rounded-full mb-6 animate-bounce shadow-lg shadow-emerald-100 transition-colors duration-500">
            @if($booking->status == 'confirmed')
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                stroke="currentColor" class="w-12 h-12 text-indigo-600">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
            </svg>
            @else
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3"
                stroke="currentColor" class="w-12 h-12 text-emerald-600">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            </svg>
            @endif
        </div>
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">
            {{ $booking->status == 'confirmed' ? 'Tiket Anda Sudah Terbit!' : 'Pesanan Berhasil Dibuat!' }}
        </h2>
        <p class="text-slate-500 mt-2 font-medium text-lg">
            {{ $booking->status == 'confirmed' ? 'Silakan unduh tiket digital Anda di bawah ini.' : 'Segera selesaikan pembayaran untuk mengamankan kursi Anda.' }}
        </p>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden mb-8">
        <div class="bg-slate-50 px-8 py-4 border-b border-slate-100 flex justify-between items-center">
            <span class="text-xs font-black uppercase tracking-widest text-slate-400">Kode Booking</span>
            <span class="font-mono font-black text-indigo-600 text-lg">{{ $booking->booking_code }}</span>
        </div>

        <div class="p-8 sm:p-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Rute
                        Perjalanan</label>
                    <p class="font-bold text-slate-800 text-lg">
                        {{ $booking->route->origin_city }}
                        <span class="text-slate-300 mx-1">&rarr;</span>
                        {{ $booking->route->destination_city }}
                    </p>
                    <p class="text-sm text-slate-500 font-medium">{{ $booking->route->agency->agency_name }}</p>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Nomor
                        Kursi</label>
                    <div class="flex gap-2 mt-1">
                        @foreach(explode(',', $booking->seats) as $seat)
                        <span
                            class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-lg font-black text-sm border border-indigo-100">{{ $seat }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div
                class="{{ $booking->status == 'confirmed' ? 'bg-slate-900' : 'bg-indigo-600' }} rounded-3xl p-8 text-white relative overflow-hidden shadow-xl shadow-indigo-200 transition-colors duration-500">
                <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-4">
                    <div>
                        <p class="text-indigo-200 text-xs font-bold uppercase tracking-widest mb-1">Total Pembayaran</p>
                        <h3 class="text-4xl font-black tracking-tight">Rp
                            {{ number_format($booking->total_price, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-white/20 backdrop-blur-md px-4 py-2 rounded-xl border border-white/20">
                        <p class="text-[10px] font-black uppercase tracking-tighter leading-tight text-center">
                            Status<br>
                            <span class="{{ $booking->status == 'confirmed' ? 'text-emerald-400' : 'text-amber-300' }}">
                                {{ $booking->status == 'confirmed' ? 'LUNAS / TERBIT' : 'MENUNGGU TRANSFER' }}
                            </span>
                        </p>
                    </div>
                </div>
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] p-8 sm:p-10 shadow-xl shadow-slate-200/60 border border-slate-100">
        @if($booking->status == 'pending')
        <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-3">
            <span
                class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center text-sm font-black">!</span>
            Instruksi Pembayaran
        </h3>

        <div class="space-y-6">
            <div class="flex items-start gap-4">
                <div
                    class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center font-bold text-slate-400 shrink-0">
                    1</div>
                <div>
                    <p class="font-bold text-slate-800">Transfer ke Rekening Agen</p>
                    <p class="text-sm text-slate-500 mt-1">Bank Mandiri: <span
                            class="font-black text-slate-800">123-456-7890</span> a.n <span
                            class="font-bold">{{ $booking->route->agency->agency_name }}</span></p>
                </div>
            </div>

            <div class="flex items-start gap-4">
                <div
                    class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center font-bold text-slate-400 shrink-0">
                    2</div>
                <div>
                    <p class="font-bold text-slate-800">Sertakan Kode Booking</p>
                    <p class="text-sm text-slate-500 mt-1">Tulis <span
                            class="font-black text-indigo-600">{{ $booking->booking_code }}</span> pada berita transfer.
                    </p>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-4">
            <p class="font-bold text-slate-800">Terima kasih atas pembayarannya!</p>
            <p class="text-sm text-slate-500 mt-1">E-Ticket Anda siap digunakan untuk perjalanan.</p>
        </div>
        @endif

        <div class="mt-10 flex flex-col sm:flex-row gap-3">
            @if($booking->status == 'confirmed')
            <a href="{{ route('booking.cetak', $booking->id) }}"
                class="flex-1 bg-indigo-600 text-white font-black py-4 rounded-2xl text-center shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition flex items-center justify-center gap-3 group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                    stroke="currentColor" class="w-5 h-5 group-hover:animate-bounce">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Unduh E-Ticket (PDF)
            </a>
            @else
            <a href="https://wa.me/6281234567890?text=Konfirmasi%20Booking%20{{ $booking->booking_code }}"
                target="_blank"
                class="flex-1 bg-emerald-600 text-white font-black py-4 rounded-2xl text-center shadow-lg shadow-emerald-100 hover:bg-emerald-700 transition flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5" viewBox="0 0 16 16">
                    <path
                        d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z" />
                </svg>
                Konfirmasi WhatsApp
            </a>
            @endif

            <a href="/"
                class="flex-1 bg-slate-100 text-slate-600 font-bold py-4 rounded-2xl text-center hover:bg-slate-200 transition">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection