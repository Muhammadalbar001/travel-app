@extends('layouts.app')

@section('title', 'Pilih Kursi - PusatTravel')

@section('content')
<div class="max-w-6xl mx-auto" x-data="{ selectedSeats: [], pricePerSeat: {{ $rute->regular_price }} }">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

        <div class="lg:col-span-2">
            <div class="bg-white rounded-[3rem] p-10 shadow-xl border border-slate-100">
                <div class="mb-8 flex justify-between items-center">
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight">Pilih Posisi Kursi</h3>
                    <div class="flex gap-4 text-xs font-bold uppercase tracking-widest">
                        <div class="flex items-center gap-2"><span
                                class="w-4 h-4 rounded bg-slate-100 border border-slate-200"></span> Tersedia</div>
                        <div class="flex items-center gap-2"><span class="w-4 h-4 rounded bg-indigo-600"></span> Dipilih
                        </div>
                        <div class="flex items-center gap-2"><span class="w-4 h-4 rounded bg-slate-300"></span> Terisi
                        </div>
                    </div>
                </div>

                <div
                    class="relative max-w-[320px] mx-auto bg-slate-50 rounded-[3.5rem] p-10 border-4 border-slate-200 shadow-inner">

                    <div
                        class="w-full h-14 bg-slate-200 rounded-t-[2.5rem] mb-12 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-b from-slate-300/50 to-transparent"></div>
                        <span
                            class="relative z-10 font-black text-slate-400 text-[10px] uppercase tracking-[0.2em]">Dashboard
                            Depan</span>
                    </div>

                    <div class="grid grid-cols-3 gap-y-8 gap-x-4 items-center">

                        <button
                            @click="selectedSeats.includes('1') ? selectedSeats = selectedSeats.filter(s => s !== '1') : selectedSeats.push('1')"
                            :class="selectedSeats.includes('1') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 scale-110' : 'bg-white text-slate-400 border border-slate-200 hover:border-indigo-300'"
                            class="w-14 h-14 rounded-2xl font-black transition-all flex items-center justify-center text-lg">
                            1
                        </button>
                        <div class="w-14 h-14"></div>
                        <div
                            class="w-14 h-14 bg-slate-300 rounded-2xl flex flex-col items-center justify-center shadow-sm border-b-4 border-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="w-6 h-6 text-slate-500">
                                <path fill-rule="evenodd"
                                    d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-4.5 9.75a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-[8px] font-black text-slate-500 uppercase mt-1">Supir</span>
                        </div>

                        <div class="col-span-3 h-4"></div>

                        <button
                            @click="selectedSeats.includes('2') ? selectedSeats = selectedSeats.filter(s => s !== '2') : selectedSeats.push('2')"
                            :class="selectedSeats.includes('2') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-white text-slate-400 border border-slate-200'"
                            class="w-14 h-14 rounded-2xl font-black transition-all text-lg">2</button>
                        <button
                            @click="selectedSeats.includes('3') ? selectedSeats = selectedSeats.filter(s => s !== '3') : selectedSeats.push('3')"
                            :class="selectedSeats.includes('3') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-white text-slate-400 border border-slate-200'"
                            class="w-14 h-14 rounded-2xl font-black transition-all text-lg">3</button>
                        <button
                            @click="selectedSeats.includes('4') ? selectedSeats = selectedSeats.filter(s => s !== '4') : selectedSeats.push('4')"
                            :class="selectedSeats.includes('4') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-white text-slate-400 border border-slate-200'"
                            class="w-14 h-14 rounded-2xl font-black transition-all text-lg">4</button>

                        <button
                            @click="selectedSeats.includes('5') ? selectedSeats = selectedSeats.filter(s => s !== '5') : selectedSeats.push('5')"
                            :class="selectedSeats.includes('5') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-white text-slate-400 border border-slate-200'"
                            class="w-14 h-14 rounded-2xl font-black transition-all text-lg">5</button>
                        <button
                            @click="selectedSeats.includes('6') ? selectedSeats = selectedSeats.filter(s => s !== '6') : selectedSeats.push('6')"
                            :class="selectedSeats.includes('6') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-white text-slate-400 border border-slate-200'"
                            class="w-14 h-14 rounded-2xl font-black transition-all text-lg">6</button>
                        <button
                            @click="selectedSeats.includes('7') ? selectedSeats = selectedSeats.filter(s => s !== '7') : selectedSeats.push('7')"
                            :class="selectedSeats.includes('7') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-white text-slate-400 border border-slate-200'"
                            class="w-14 h-14 rounded-2xl font-black transition-all text-lg">7</button>
                    </div>
                </div>
                <p class="text-center text-slate-400 text-sm mt-8">* Klik pada nomor kursi untuk memilih duduk.</p>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border border-slate-100">
                <h4 class="text-xl font-black text-slate-800 mb-6 tracking-tight">Ringkasan Tiket</h4>

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 font-bold text-sm uppercase">Travel</span>
                        <span class="text-slate-800 font-black">{{ $rute->agency->agency_name }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-400 font-bold uppercase">Mobil</span>
                        <span class="text-slate-800 font-bold">{{ $mobil->vehicle_type ?? 'Hiace' }}</span>
                    </div>
                    <hr class="border-slate-50">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 font-bold text-sm uppercase tracking-tighter">Kursi Dipilih</span>
                        <div class="flex gap-2">
                            <template x-for="seat in selectedSeats" :key="seat">
                                <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded-md font-black text-xs"
                                    x-text="seat"></span>
                            </template>
                            <span x-show="selectedSeats.length === 0" class="text-slate-300 text-xs italic">Belum
                                ada</span>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 rounded-2xl p-6 mb-8">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-slate-500 font-bold text-sm">Total Bayar</span>
                        <span class="text-emerald-600 font-black text-2xl"
                            x-text="'Rp ' + (selectedSeats.length * pricePerSeat).toLocaleString('id-ID')"></span>
                    </div>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest text-right">Sudah termasuk
                        asuransi</p>
                </div>

                <form action="{{ route('rute.pesan', $rute->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="seats" :value="selectedSeats.join(',')">

                    <button type="submit" :disabled="selectedSeats.length === 0"
                        :class="selectedSeats.length === 0 ? 'bg-slate-200 cursor-not-allowed text-slate-400' : 'bg-indigo-600 text-white hover:bg-indigo-700 shadow-lg shadow-indigo-200'"
                        class="w-full py-4 rounded-2xl font-black text-lg transition-all duration-300">
                        Pesan Sekarang
                    </button>
                </form>
            </div>

            <div class="bg-indigo-50 rounded-[2rem] p-6 border border-indigo-100">
                <h5 class="font-black text-indigo-900 mb-2">Punya Rombongan?</h5>
                <p class="text-indigo-700/70 text-sm leading-relaxed mb-4">Anda bisa menyewa seluruh mobil ini seharga
                    <span class="font-black text-indigo-900">Rp
                        {{ number_format($rute->charter_price, 0, ',', '.') }}</span>
                </p>
                <a href="#"
                    class="inline-block text-xs font-black text-indigo-600 uppercase tracking-widest border-b-2 border-indigo-200 pb-1">Beralih
                    ke Charter &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection