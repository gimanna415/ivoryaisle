<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'venue']);
        
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        $bookings = $query->latest()->paginate(10);
        
        return view('admin.bookings', ['formType' => 'index', 'bookings' => $bookings]);
    }

    public function show($id)
    {
        $booking = Booking::with(['user', 'venue', 'payment'])->findOrFail($id);
        return view('admin.bookings', ['formType' => 'show', 'booking' => $booking]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,approved,cancelled',
        ]);
        
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);
        
        if ($request->status == 'approved' && $booking->payment) {
            $booking->payment->update(['status' => 'verified']);
        }
        
        return back()->with('success', 'Status booking berhasil diupdate.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        
        if ($booking->payment()->exists()) {
            return back()->with('error', 'Tidak bisa menghapus booking yang sudah memiliki pembayaran.');
        }
        
        $booking->delete();
        
        return redirect()->route('admin.bookings.index')
                       ->with('success', 'Booking berhasil dihapus.');
    }
}