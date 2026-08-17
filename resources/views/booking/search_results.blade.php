@extends('layouts.app')

@section('title', 'Hasil Pencarian – ' . $site_name)

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">

    <!-- Back -->
    <a href="{{ route('booking.search') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-blue-600 transition-colors mb-7">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Pencarian
    </a>

    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-slate-900">Hasil Pencarian</h2>
        <p class="text-slate-400 text-sm mt-1">
            Ditemukan <span class="font-bold text-slate-700">{{ $bookings->count() }} data</span>
            untuk: <span class="font-bold text-blue-600">"{{ $query }}"</span>
        </p>
    </div>

    <div class="space-y-4">
        @forelse($bookings as $booking)
            <div class="bg-white rounded-2xl border border-slate-100 hover:border-blue-200 hover:shadow-md transition-all duration-200 overflow-hidden">

                <div class="p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest mb-1">Kode Booking</p>
                            <p class="font-black text-slate-900 tracking-wider text-xl font-mono">{{ $booking->booking_code }}</p>
                        </div>
                        @if($booking->status == 'paid')
                            <span class="bg-emerald-50 text-emerald-700 text-[10px] font-extrabold px-3 py-1 rounded-full border border-emerald-100 shrink-0">LUNAS</span>
                        @elseif($booking->status == 'cancelled')
                            <span class="bg-rose-50 text-rose-700 text-[10px] font-extrabold px-3 py-1 rounded-full border border-rose-100 shrink-0">BATAL</span>
                        @else
                            <span class="bg-amber-50 text-amber-700 text-[10px] font-extrabold px-3 py-1 rounded-full border border-amber-100 shrink-0">PENDING</span>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs mb-4">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Jenis Tiket</p>
                            <p class="text-slate-700 font-bold mt-0.5 leading-snug">{{ $booking->ticket->name }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Pemesan</p>
                            <p class="text-slate-700 font-bold mt-0.5">{{ $booking->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Tanggal Kunjungan</p>
                            <p class="text-blue-600 font-extrabold mt-0.5 text-sm">{{ $booking->visit_date->format('d M Y') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wide">Total</p>
                            <p class="text-slate-800 font-bold mt-0.5">{{ $booking->quantity }} Tiket · Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <a href="{{ route('booking.success', $booking->booking_code) }}"
                       class="block w-full text-center bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition-all duration-150 shadow-sm">
                        Lihat Bukti Booking →
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white text-center py-16 rounded-2xl border border-slate-100">
                <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <p class="text-slate-600 font-bold text-sm">Bukti booking tidak ditemukan</p>
                <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto">Pastikan kode booking, email, atau nomor HP yang diinput sudah benar.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
