@extends('layouts.app')

@section('title', 'Dashboard Admin – ' . $site_name)

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900">Dashboard Admin</h2>
            <p class="text-slate-400 text-sm mt-0.5">Kelola transaksi pembelian tiket masuk wisata</p>
        </div>
        <!-- Admin Tabs -->
        <div class="flex flex-wrap gap-2 w-full sm:w-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex-1 sm:flex-initial text-center bg-blue-600 text-white font-bold py-2 px-4 rounded-xl text-xs shadow-sm">
                Kelola Booking
            </a>
            <a href="{{ route('admin.tickets') }}" class="flex-1 sm:flex-initial text-center bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold py-2 px-4 rounded-xl text-xs transition-colors">
                Kelola Tiket
            </a>
            <a href="{{ route('admin.settings') }}" class="flex-1 sm:flex-initial text-center bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold py-2 px-4 rounded-xl text-xs transition-colors">
                Info Wisata
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-slate-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Booking</p>
                <p class="text-2xl font-black text-slate-900 mt-0.5">{{ $bookingsCount }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pending Tiket</p>
                <p class="text-2xl font-black text-amber-600 mt-0.5">{{ $pendingCount }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Lunas Tiket</p>
                <p class="text-2xl font-black text-emerald-600 mt-0.5">{{ $paidCount }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 border border-emerald-200 flex items-center justify-center text-emerald-700 shrink-0">
                <span class="text-sm font-black">Rp</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pemasukan Lunas</p>
                <p class="text-xl font-black text-emerald-600 mt-0.5">Rp {{ number_format($totalRevenuePaid, 0, ',', '.') }}</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-100 border border-amber-200 flex items-center justify-center text-amber-700 shrink-0">
                <span class="text-sm font-black">Rp</span>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pemasukan Pending</p>
                <p class="text-xl font-black text-amber-600 mt-0.5">Rp {{ number_format($totalRevenuePending, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Scanner & Modal Result Area -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- QR Code Scanner Card (Kamera) -->
        <div class="lg:col-span-1 bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
            <h3 class="font-extrabold text-slate-900 text-sm mb-3">Scan QR Code Tiket</h3>
            <p class="text-slate-400 text-xs mb-4">Gunakan kamera perangkat Anda untuk memindai tiket masuk wisatawan secara langsung</p>
            
            <div id="qr-reader" class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50" style="width: 100%;"></div>
            <div id="qr-reader-results" class="mt-2 text-xs font-semibold text-center text-blue-600"></div>

            <button id="toggle-scanner-btn" onclick="startScanner()" class="w-full mt-4 bg-blue-50 border border-blue-100 hover:bg-blue-100 text-blue-600 font-bold py-2.5 px-4 rounded-xl text-xs transition-colors">
                Mulai Scanner Kamera
            </button>
        </div>

        <!-- Detail Hasil Scan / Status (Jika ada data scan_match) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 p-5 shadow-sm flex flex-col justify-between">
            @if(isset($scanMatch))
                <div>
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                        <h3 class="font-extrabold text-slate-900 text-sm">Hasil Scan Tiket</h3>
                        <a href="{{ route('admin.dashboard') }}" class="text-xs text-slate-400 hover:text-slate-600 font-bold">Tutup</a>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs mb-4">
                        <div>
                            <span class="text-slate-400 block font-bold">KODE BOOKING</span>
                            <span class="text-lg font-black text-slate-950 font-mono tracking-wider">{{ $scanMatch->booking_code }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-bold">STATUS</span>
                            @if($scanMatch->status == 'paid')
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-100 font-bold px-2.5 py-0.5 rounded-full inline-block mt-0.5">Lunas</span>
                            @elseif($scanMatch->status == 'cancelled')
                                <span class="bg-rose-50 text-rose-700 border border-rose-100 font-bold px-2.5 py-0.5 rounded-full inline-block mt-0.5">Batal</span>
                            @else
                                <span class="bg-amber-50 text-amber-700 border border-amber-100 font-bold px-2.5 py-0.5 rounded-full inline-block mt-0.5 font-pulse">Menunggu Pembayaran</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-slate-400 block font-bold">NAMA PEMESAN</span>
                            <span class="text-slate-800 font-bold">{{ $scanMatch->customer_name }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-bold">TIKET / QUANTITY</span>
                            <span class="text-slate-800 font-bold">{{ $scanMatch->ticket->name }} ({{ $scanMatch->quantity }} Orang)</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-bold">TANGGAL KUNJUNGAN</span>
                            <span class="text-blue-600 font-extrabold text-sm">{{ $scanMatch->visit_date->format('d M Y') }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-bold">TOTAL HARGA</span>
                            <span class="text-slate-850 font-bold">Rp {{ number_format($scanMatch->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex gap-2">
                    @if($scanMatch->status == 'pending')
                        <form action="{{ route('admin.booking.status', $scanMatch->id) }}" method="POST" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" name="status" value="paid" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-2.5 px-4 rounded-xl text-xs shadow-sm transition-colors text-center">
                                Konfirmasi & Set Lunas
                            </button>
                        </form>
                    @elseif($scanMatch->status == 'paid')
                        <form action="{{ route('admin.booking.status', $scanMatch->id) }}" method="POST" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" name="status" value="pending" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-2.5 px-4 rounded-xl text-xs shadow-sm transition-colors text-center">
                                Batal Verifikasi (Set Pending)
                            </button>
                        </form>
                    @else
                        <form action="{{ route('admin.booking.status', $scanMatch->id) }}" method="POST" class="flex-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" name="status" value="pending" class="w-full bg-slate-550 hover:bg-slate-600 text-white font-bold py-2.5 px-4 rounded-xl text-xs shadow-sm transition-colors text-center">
                                Aktifkan Kembali (Set Pending)
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('admin.dashboard') }}" class="flex-initial bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-2.5 px-4 rounded-xl text-xs transition-colors text-center">
                        Tutup Panel
                    </a>
                </div>
            @else
                <div class="flex flex-col items-center justify-center h-full text-center py-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 4h.01M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <p class="text-slate-400 text-xs font-semibold">Belum ada scan tiket aktif</p>
                    <p class="text-slate-300 text-[10px] mt-0.5">Mulai scanner dan arahkan kamera ke QR Code tiket pengunjung</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Booking Table -->
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="font-extrabold text-slate-900">Daftar Transaksi Pemesanan</h3>
            <p class="text-xs text-slate-400 mt-0.5">Kelola status pembayaran setiap booking masuk</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] text-slate-400 uppercase tracking-widest font-bold border-b border-slate-100 bg-slate-50/70">
                        <th class="px-6 py-3">Kode Booking</th>
                        <th class="px-6 py-3">Pemesan</th>
                        <th class="px-6 py-3">Tiket & Qty</th>
                        <th class="px-6 py-3">Kunjungan</th>
                        <th class="px-6 py-3">Total</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-slate-50/40 transition-colors">
                            <td class="px-6 py-4">
                                <a href="{{ route('booking.success', $booking->booking_code) }}" target="_blank"
                                   class="font-black text-blue-600 hover:underline tracking-wide text-sm font-mono">
                                    {{ $booking->booking_code }}
                                </a>
                                <p class="text-[10px] text-slate-400 mt-0.5">{{ $booking->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">{{ $booking->customer_name }}</p>
                                <p class="text-xs text-slate-400 mt-0.5 truncate max-w-[180px]">{{ $booking->customer_email }}</p>
                                <p class="text-xs text-slate-400">{{ $booking->customer_phone }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-800 text-xs leading-snug max-w-[140px]">{{ $booking->ticket->name }}</p>
                                <p class="text-xs text-blue-600 font-bold mt-0.5">{{ $booking->quantity }} Tiket</p>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800 whitespace-nowrap text-sm">
                                {{ $booking->visit_date->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 font-extrabold text-blue-600 whitespace-nowrap">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($booking->status == 'paid')
                                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-extrabold px-2.5 py-1 rounded-full">Lunas</span>
                                @elseif($booking->status == 'cancelled')
                                    <span class="bg-rose-50 text-rose-700 border border-rose-100 text-[10px] font-extrabold px-2.5 py-1 rounded-full">Batal</span>
                                @else
                                    <span class="bg-amber-50 text-amber-700 border border-amber-100 text-[10px] font-extrabold px-2.5 py-1 rounded-full">Pending</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" class="flex gap-1.5 justify-center">
                                    @csrf
                                    @method('PATCH')
                                    @if($booking->status == 'pending')
                                        <button type="submit" name="status" value="paid" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-[10px] px-2.5 py-1.5 rounded-lg transition-colors">
                                            ✓ Lunas
                                        </button>
                                        <button type="submit" name="status" value="cancelled" class="bg-rose-100 hover:bg-rose-200 text-rose-700 font-bold text-[10px] px-2.5 py-1.5 rounded-lg transition-colors">
                                            Batal
                                        </button>
                                    @elseif($booking->status == 'paid')
                                        <button type="submit" name="status" value="pending" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-[10px] px-2.5 py-1.5 rounded-lg transition-colors">
                                            Pending
                                        </button>
                                    @else
                                        <button type="submit" name="status" value="pending" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-[10px] px-2.5 py-1.5 rounded-lg transition-colors">
                                            Aktifkan
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 font-medium text-sm">
                                Belum ada riwayat transaksi booking.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $bookings->links() }}
        </div>
        @endif
    </div>

</div>

<!-- Memuat HTML5-QRCode Scanner Library dari CDN -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    let html5QrcodeScanner = null;

    function startScanner() {
        const toggleBtn = document.getElementById('toggle-scanner-btn');
        toggleBtn.disabled = true;
        toggleBtn.textContent = 'Memuat Kamera...';

        html5QrcodeScanner = new Html5QrcodeScanner(
            "qr-reader", 
            { 
                fps: 10, 
                qrbox: {width: 250, height: 250},
                rememberLastUsedCamera: true
            },
            /* verbose= */ false
        );

        function onScanSuccess(decodedText, decodedResult) {
            // Stop scanning once success
            html5QrcodeScanner.clear().then(_ => {
                document.getElementById('qr-reader-results').textContent = 'QR Code ditemukan: ' + decodedText;
                
                // Redirect ke URL admin scan route
                window.location.href = `/admin/booking/scan?code=` + encodeURIComponent(decodedText);
            }).catch(error => {
                console.error("Gagal menonaktifkan scanner: ", error);
            });
        }

        function onScanFailure(error) {
            // Kita silent agar tidak membanjiri log
        }

        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        toggleBtn.style.display = 'none';
    }
</script>
@endsection

