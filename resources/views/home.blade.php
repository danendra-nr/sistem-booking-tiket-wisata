@extends('layouts.app')

@section('title', 'Daftar Tiket Wisata - ' . $site_name)

@section('content')

<!-- Hero Section – Clean Dominan Putih -->
<div class="bg-white border-b border-slate-100 py-12 px-4">
    <div class="max-w-3xl mx-auto text-center">
        <span class="inline-block text-xs font-bold uppercase tracking-widest text-blue-500 bg-blue-50 border border-blue-100 px-3 py-1 rounded-full mb-4">Tiket Masuk Resmi</span>
        <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-4 leading-tight">{{ $site_name }}</h1>
        <p class="text-slate-500 text-base md:text-lg max-w-2xl mx-auto leading-relaxed mb-8">
            {{ $site_desc }}
        </p>

        <!-- Info Badges -->
        <div class="flex flex-wrap justify-center gap-3 text-sm">
            <div class="bg-white border border-slate-200 text-slate-600 px-4 py-2 rounded-full flex items-center gap-2 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-semibold">{{ $site_hours }}</span>
            </div>
            <div class="bg-white border border-slate-200 text-slate-600 px-4 py-2 rounded-full flex items-center gap-2 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="font-semibold">{{ Str::limit($site_address, 40) }}</span>
            </div>
            @if(!empty($site_phone))
            <div class="bg-white border border-slate-200 text-slate-600 px-4 py-2 rounded-full flex items-center gap-2 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span class="font-semibold">{{ $site_phone }}</span>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Ticket Section -->
<div class="max-w-5xl mx-auto px-4 py-14">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-8 gap-2">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900">Pilih Tiket</h2>
            <p class="text-slate-400 text-sm mt-1">Pesan instan tanpa perlu membuat akun</p>
        </div>
        <a href="{{ route('booking.search') }}" class="text-sm text-blue-600 font-semibold hover:underline inline-flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            Sudah pesan? Cari bukti booking
        </a>
    </div>

    <!-- Ticket Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @forelse($tickets as $ticket)
            <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden hover:border-blue-200 hover:shadow-md transition-all duration-200 flex flex-col">

                <div class="p-6 flex flex-col flex-grow">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                            </svg>
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-500">Tiket Masuk</span>
                    </div>

                    <h3 class="text-lg font-extrabold text-slate-900 mb-2 leading-snug">{{ $ticket->name }}</h3>
                    <p class="text-slate-500 text-sm leading-relaxed flex-grow">{{ $ticket->description }}</p>

                    <div class="mt-6 pt-5 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Harga / Orang</span>
                            <span class="text-2xl font-black text-blue-600">Rp {{ number_format($ticket->price, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('booking.form', $ticket->id) }}"
                           class="block w-full text-center bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-bold py-3 px-4 rounded-xl text-sm transition-all duration-150">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 rounded-2xl border-2 border-dashed border-slate-200 bg-white">
                <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <p class="text-slate-500 font-semibold text-sm">Belum ada tiket aktif yang tersedia.</p>
            </div>
        @endforelse
    </div>
</div>

@endsection
