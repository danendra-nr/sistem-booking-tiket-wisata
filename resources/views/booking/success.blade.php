@extends('layouts.app')

@section('title', 'Bukti Booking – ' . $booking->booking_code . ' | ' . $site_name)

@section('content')
<div class="max-w-lg mx-auto px-4 py-10">

    <!-- Status Banner -->
    <div class="flex items-center justify-center gap-3 mb-6">
        @if($booking->status == 'paid')
            <div class="w-10 h-10 rounded-full bg-emerald-100 border border-emerald-200 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div>
                <p class="font-extrabold text-slate-900 text-lg leading-tight">Tiket Terverifikasi</p>
                <p class="text-emerald-600 text-xs font-bold">Status: LUNAS ✓</p>
            </div>
        @elseif($booking->status == 'cancelled')
            <div class="w-10 h-10 rounded-full bg-rose-100 border border-rose-200 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </div>
            <div>
                <p class="font-extrabold text-slate-900 text-lg leading-tight">Booking Dibatalkan</p>
                <p class="text-rose-500 text-xs font-bold">Status: BATAL</p>
            </div>
        @else
            <div class="w-10 h-10 rounded-full bg-amber-100 border border-amber-200 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="font-extrabold text-slate-900 text-lg leading-tight">Booking Berhasil</p>
                <p class="text-amber-600 text-xs font-bold">Status: MENUNGGU PEMBAYARAN</p>
            </div>
        @endif
    </div>

    <!-- Booking Card (Tiket Visual) -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">

        <!-- Card Header -->
        <div class="bg-blue-600 text-white px-7 py-6 text-center">
            <p class="text-blue-200 text-xs font-bold uppercase tracking-widest mb-2">{{ $site_name }}</p>
            <p class="text-xs text-blue-300 font-medium uppercase tracking-wide">Bukti Pemesanan Tiket Masuk</p>
        </div>

        <!-- Dashed Divider (Tiket style) -->
        <div class="flex items-center">
            <div class="w-6 h-6 rounded-full bg-slate-50 border-r-0 -ml-3 border border-slate-100"></div>
            <div class="flex-grow border-t-2 border-dashed border-slate-100 mx-2"></div>
            <div class="w-6 h-6 rounded-full bg-slate-50 border-l-0 -mr-3 border border-slate-100"></div>
        </div>

        <div class="px-7 py-6 space-y-5">
            <!-- Kode Booking -->
            <div class="text-center">
                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mb-1">Kode Booking</p>
                <p class="text-3xl font-black text-slate-900 tracking-wider select-all font-mono">{{ $booking->booking_code }}</p>
                <p class="text-xs text-slate-400 mt-1">Tunjukkan kode ini kepada petugas di pintu masuk</p>
            </div>

            <!-- Dashed Divider -->
            <hr class="border-dashed border-slate-100">

            <!-- Detail Grid -->
            <div class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
                <div>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Jenis Tiket</p>
                    <p class="font-bold text-slate-800 mt-0.5 leading-snug">{{ $booking->ticket->name }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Nama Pemesan</p>
                    <p class="font-bold text-slate-800 mt-0.5">{{ $booking->customer_name }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Tanggal Kunjungan</p>
                    <p class="font-extrabold text-blue-600 mt-0.5 text-base">{{ $booking->visit_date->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Jumlah Tiket</p>
                    <p class="font-extrabold text-slate-800 mt-0.5 text-base">{{ $booking->quantity }} Orang</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Kontak</p>
                    <p class="font-medium text-slate-700 mt-0.5 text-xs">{{ $booking->customer_phone }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Email</p>
                    <p class="font-medium text-slate-700 mt-0.5 text-xs truncate">{{ $booking->customer_email }}</p>
                </div>
            </div>

            <!-- Total Harga -->
            <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 flex justify-between items-center">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wide">Total Pembayaran</p>
                    <p class="text-xs text-slate-400 mt-0.5">Bayar di loket / kasir masuk</p>
                </div>
                <p class="text-2xl font-black text-blue-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
            </div>

            <!-- QR Code Area -->
            <div class="flex flex-col items-center py-4">
                <div class="bg-white border border-slate-200 p-4 rounded-2xl mb-2">
                    {!! QrCode::size(120)->generate($booking->booking_code) !!}
                </div>
                <p class="text-xs text-slate-400 text-center max-w-xs leading-relaxed">
                    Pindai kode QR di atas atau tunjukkan kode booking kepada petugas di gerbang masuk wisata.
                </p>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="mt-5 grid grid-cols-2 gap-3">
        <a href="{{ route('home') }}"
           class="text-center bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold py-3 px-4 rounded-xl text-sm transition-all duration-150 shadow-sm">
            Kembali
        </a>
        <a href="{{ route('booking.pdf', $booking->booking_code) }}"
           class="text-center bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-bold py-3 px-4 rounded-xl text-sm transition-all duration-150 shadow-sm">
            Unduh PDF
        </a>
    </div>

    <!-- Search another -->
    <div class="text-center mt-5">
        <a href="{{ route('booking.search') }}" class="text-xs text-slate-400 hover:text-blue-600 transition-colors font-semibold">
            Cari bukti booking lainnya →
        </a>
    </div>
</div>
@endsection
