<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Booking;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('is_active', true)->get();
        return view('home', compact('tickets'));
    }

    public function showBookingForm($ticket_id)
    {
        $ticket = Ticket::findOrFail($ticket_id);
        if (!$ticket->is_active) {
            return redirect()->route('home')->with('error', 'Tiket ini sedang tidak aktif.');
        }
        return view('booking.form', compact('ticket'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ticket_id' => ['required', 'exists:tickets,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $ticket = Ticket::findOrFail($request->ticket_id);
        $totalPrice = $ticket->price * $request->quantity;

        // Generate Booking Code: TKT-YYYYMMDD-[RANDOM5]
        $dateStr = Carbon::parse($request->visit_date)->format('Ymd');
        $randomStr = strtoupper(Str::random(5));
        $bookingCode = 'TKT-' . $dateStr . '-' . $randomStr;

        // Pastikan booking code unik
        while (Booking::where('booking_code', $bookingCode)->exists()) {
            $randomStr = strtoupper(Str::random(5));
            $bookingCode = 'TKT-' . $dateStr . '-' . $randomStr;
        }

        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'ticket_id' => $ticket->id,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'visit_date' => $request->visit_date,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->route('booking.success', $booking->booking_code)
            ->with('success', 'Booking tiket berhasil! Silakan simpan bukti booking Anda.');
    }

    public function success($booking_code)
    {
        $booking = Booking::with('ticket')->where('booking_code', $booking_code)->firstOrFail();
        return view('booking.success', compact('booking'));
    }

    public function downloadPdf($booking_code)
    {
        $booking = Booking::with('ticket')->where('booking_code', $booking_code)->firstOrFail();
        
        // Membagikan settings info wisata secara manual untuk PDF view
        $settings = \App\Models\Setting::pluck('value', 'key')->all();
        $site_name = $settings['tourist_spot_name'] ?? 'Tiket Wisata';
        $site_address = $settings['tourist_spot_address'] ?? '';
        $site_phone = $settings['tourist_spot_phone'] ?? '';
        $site_email = $settings['tourist_spot_email'] ?? '';
        
        // Menghasilkan QR code SVG asli
        $qrcodeSvg = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(120)->generate($booking->booking_code);
        
        // Membungkus SVG ke dalam data URI format xml agar dirender sempurna oleh DOMPDF lewat tag img
        $qrcodeDataUri = 'data:image/svg+xml;base64,' . base64_encode($qrcodeSvg);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('booking.pdf', compact('booking', 'site_name', 'site_address', 'site_phone', 'site_email', 'qrcodeDataUri'));
        
        return $pdf->download('Bukti-Booking-' . $booking->booking_code . '.pdf');
    }

    public function searchForm()
    {
        return view('booking.search');
    }

    public function search(Request $request)
    {
        $request->validate([
            'search_query' => ['required', 'string'],
        ]);

        $query = $request->search_query;

        $bookings = Booking::with('ticket')
            ->where('booking_code', $query)
            ->orWhere('customer_email', $query)
            ->orWhere('customer_phone', $query)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('booking.search_results', compact('bookings', 'query'));
    }
}
