<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Venue;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['venue', 'payment'])
            ->latest()
            ->get();

        return view('user.bookings', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venue_id' => 'required|exists:venues,id',
            'booking_date' => 'required|date|after:today',
            'duration' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $venue = Venue::findOrFail($request->venue_id);

        // Cek ketersediaan tanggal
        $exists = Booking::where('venue_id', $request->venue_id)
                         ->where('booking_date', $request->booking_date)
                         ->whereIn('status', ['pending', 'paid', 'approved'])
                         ->exists();

        if ($exists) {
            return back()->with('error', 'Tanggal sudah dibooking.');
        }

        // Buat booking dengan status pending
        $booking = DB::transaction(function () use ($request, $venue) {
            return Booking::create([
                'user_id' => Auth::id(),
                'venue_id' => $venue->id,
                'booking_date' => $request->booking_date,
                'duration' => $request->duration,
                'total_price' => $venue->price * $request->duration,
                'notes' => $request->notes ?? '',
                'status' => 'pending', // Status awal pending
            ]);
        });

        // Redirect ke halaman pembayaran
        return redirect()->route('payments.create', $booking->id)
                         ->with('success', 'Booking berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    public function show($id)
    {
        $booking = Booking::where('user_id', Auth::id())
                         ->with(['venue', 'payment'])
                         ->findOrFail($id);

        return view('user.booking-detail', compact('booking'));
    }

    public function cancel($id)
    {
        $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

        if (!in_array($booking->status, ['pending', 'waiting_payment'])) {
            return back()->with('error', 'Booking tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);
        return redirect()->route('bookings.index')->with('success', 'Booking dibatalkan.');
    }
}