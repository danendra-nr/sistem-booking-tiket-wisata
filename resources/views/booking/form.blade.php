@extends('layouts.app')

@section('title', 'Pesan Tiket - ' . $ticket->name . ' | ' . $site_name)

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">

    <!-- Back Button -->
    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-blue-600 transition-colors mb-7">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali ke Daftar Tiket
    </a>

    <!-- Page Title -->
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-slate-900">Form Pemesanan Tiket</h2>
        <p class="text-slate-400 text-sm mt-1">Isi data diri Anda untuk melanjutkan pemesanan tiket</p>
    </div>

    <!-- Selected Ticket Card -->
    <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 mb-6 flex items-start gap-4">
        <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
            </svg>
        </div>
        <div class="flex-grow">
            <p class="text-xs text-blue-500 font-bold uppercase tracking-wider mb-0.5">Tiket Yang Dipilih</p>
            <h3 class="font-extrabold text-slate-800 text-base leading-tight">{{ $ticket->name }}</h3>
            <p class="text-slate-500 text-xs mt-1">{{ $ticket->description }}</p>
        </div>
        <div class="text-right shrink-0">
            <p class="text-xs text-slate-400 font-semibold">Per Tiket</p>
            <p class="font-extrabold text-blue-600 text-lg">Rp {{ number_format($ticket->price, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <form action="{{ route('booking.submit') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">

            <!-- Nama -->
            <div>
                <label for="customer_name" class="block text-sm font-bold text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="customer_name" id="customer_name" required
                    value="{{ old('customer_name') }}"
                    placeholder="Masukkan nama lengkap Anda"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors">
                @error('customer_name')
                    <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="customer_email" class="block text-sm font-bold text-slate-700 mb-1.5">
                    Alamat Email <span class="text-rose-500">*</span>
                </label>
                <input type="email" name="customer_email" id="customer_email" required
                    value="{{ old('customer_email') }}"
                    placeholder="contoh@email.com"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors">
                @error('customer_email')
                    <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- WhatsApp -->
            <div>
                <label for="customer_phone" class="block text-sm font-bold text-slate-700 mb-1.5">
                    Nomor WhatsApp / Telepon <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="customer_phone" id="customer_phone" required
                    value="{{ old('customer_phone') }}"
                    placeholder="08xxxxxxxxxx"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors">
                @error('customer_phone')
                    <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal & Qty -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="visit_date" class="block text-sm font-bold text-slate-700 mb-1.5">
                        Tanggal Kunjungan <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" name="visit_date" id="visit_date" required
                        value="{{ old('visit_date', date('Y-m-d')) }}"
                        min="{{ date('Y-m-d') }}"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white transition-colors">
                    @error('visit_date')
                        <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="quantity" class="block text-sm font-bold text-slate-700 mb-1.5">
                        Jumlah Tiket <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="quantity" id="quantity" required
                        min="1" max="100"
                        value="{{ old('quantity', 1) }}"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white transition-colors">
                    @error('quantity')
                        <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Total Harga -->
            <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl flex justify-between items-center">
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wide">Total Pembayaran</p>
                    <p class="text-xs text-slate-400 mt-0.5">Dibayar langsung di loket masuk</p>
                </div>
                <span class="text-2xl font-black text-blue-600" id="total_price_display">
                    Rp {{ number_format($ticket->price, 0, ',', '.') }}
                </span>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-extrabold py-3.5 px-4 rounded-xl text-sm transition-all duration-150 shadow-sm mt-2">
                Konfirmasi &amp; Buat Booking
            </button>
        </form>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const qtyInput = document.getElementById('quantity');
        const priceDisplay = document.getElementById('total_price_display');
        const unitPrice = {{ $ticket->price }};

        function formatRupiah(amount) {
            return 'Rp ' + amount.toLocaleString('id-ID');
        }

        qtyInput.addEventListener('input', function () {
            let qty = parseInt(qtyInput.value) || 0;
            if (qty < 0) qty = 0;
            priceDisplay.textContent = formatRupiah(qty * unitPrice);
        });
    });
</script>
@endsection
