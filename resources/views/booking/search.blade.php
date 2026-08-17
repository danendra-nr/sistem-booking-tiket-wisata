@extends('layouts.app')

@section('title', 'Cari Bukti Booking – ' . $site_name)

@section('content')
<div class="max-w-md mx-auto px-4 py-16">

    <div class="text-center mb-8">
        <div class="w-12 h-12 bg-blue-50 border border-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900">Cari Bukti Booking</h2>
        <p class="text-slate-400 text-sm mt-1 max-w-xs mx-auto">
            Masukkan kode booking, email, atau nomor HP yang digunakan saat memesan tiket
        </p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <form action="{{ route('booking.search.submit') }}" method="GET" class="space-y-4">
            <div>
                <label for="search_query" class="block text-sm font-bold text-slate-700 mb-1.5">
                    Kode Booking / Email / Nomor HP
                </label>
                <input
                    type="text"
                    name="search_query"
                    id="search_query"
                    required
                    placeholder="Contoh: TKT-20260817-XXXXX"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors"
                >
                <p class="text-xs text-slate-400 mt-1.5">Bisa juga menggunakan email atau nomor telepon yang dipakai saat booking</p>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-extrabold py-3 px-4 rounded-xl text-sm transition-all duration-150 shadow-sm">
                Cari Tiket Saya
            </button>
        </form>
    </div>

    <p class="text-center mt-6 text-sm text-slate-400">
        Belum pesan tiket?
        <a href="{{ route('home') }}" class="text-blue-600 font-semibold hover:underline">Lihat daftar tiket →</a>
    </p>
</div>
@endsection
