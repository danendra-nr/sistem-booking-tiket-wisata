<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Ticket;
use App\Models\Booking;

class AdminController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $bookingsCount = Booking::count();
        $pendingCount = Booking::where('status', 'pending')->count();
        $paidCount = Booking::where('status', 'paid')->count();
        
        // Pemasukan Lunas & Pending
        $totalRevenuePaid = Booking::where('status', 'paid')->sum('total_price');
        $totalRevenuePending = Booking::where('status', 'pending')->sum('total_price');
        
        $bookings = Booking::with('ticket')->orderBy('created_at', 'desc')->paginate(10);
        
        $scanMatch = null;
        if (request()->has('scan_match')) {
            $scanMatch = Booking::with('ticket')->find(request()->query('scan_match'));
        }

        return view('admin.dashboard', compact('bookings', 'bookingsCount', 'pendingCount', 'paidCount', 'scanMatch', 'totalRevenuePaid', 'totalRevenuePending'));
    }

    public function scanQr(Request $request)
    {
        $code = $request->query('code');
        if (!$code) {
            return redirect()->route('admin.dashboard')->with('error', 'Kode QR tidak valid atau kosong.');
        }

        $booking = Booking::with('ticket')->where('booking_code', $code)->first();
        if (!$booking) {
            return redirect()->route('admin.dashboard')->with('error', 'Data booking dengan kode ' . $code . ' tidak ditemukan.');
        }

        // Tampilkan info modal scan di dashboard dengan mengirim id booking yang ditemukan
        return redirect()->route('admin.dashboard', ['scan_match' => $booking->id]);
    }

    // Ubah status booking
    public function updateBookingStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'in:pending,paid,cancelled'],
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status booking ' . $booking->booking_code . ' berhasil diubah menjadi: ' . strtoupper($request->status));
    }

    // Kelola Tiket (CRUD)
    public function tickets()
    {
        $tickets = Ticket::all();
        return view('admin.tickets.index', compact('tickets'));
    }

    public function storeTicket(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Ticket::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Tiket baru berhasil ditambahkan.');
    }

    public function updateTicket(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $ticket = Ticket::findOrFail($id);
        $ticket->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Data tiket berhasil diperbarui.');
    }

    public function deleteTicket($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->delete();

        return back()->with('success', 'Tiket berhasil dihapus.');
    }

    // Kelola Info Wisata
    public function settings()
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'tourist_spot_name' => ['required', 'string', 'max:255'],
            'tourist_spot_description' => ['required', 'string'],
            'tourist_spot_address' => ['required', 'string'],
            'tourist_spot_phone' => ['required', 'string'],
            'tourist_spot_whatsapp' => ['nullable', 'string'],
            'tourist_spot_email' => ['required', 'email'],
            'tourist_spot_hours' => ['required', 'string'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Informasi tempat wisata berhasil diperbarui.');
    }
}
