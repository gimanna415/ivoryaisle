<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('booking.user');
        
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        $payments = $query->latest()->paginate(10);
        
        return view('admin.payments', ['formType' => 'index', 'payments' => $payments]);
    }

    public function show($id)
    {
        $payment = Payment::with(['booking.user', 'booking.venue'])->findOrFail($id);
        return view('admin.payments', ['formType' => 'show', 'payment' => $payment]);
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:verified,rejected',
        ]);
        
        $payment = Payment::with('booking')->findOrFail($id);
        $payment->update(['status' => $request->status]);
        
        if ($request->status == 'verified') {
            $payment->booking->update(['status' => 'approved']);
        } elseif ($request->status == 'rejected') {
            $payment->booking->update(['status' => 'pending']);
        }
        
        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        
        if ($payment->status != 'pending') {
            return back()->with('error', 'Hanya pembayaran pending yang dapat dihapus.');
        }
        
        // Delete proof image
        if ($payment->proof) {
            Storage::disk('public')->delete($payment->proof);
        }
        
        // Revert booking status to pending
        $payment->booking->update(['status' => 'pending']);
        
        $payment->delete();
        
        return redirect()->route('admin.payments.index')
                       ->with('success', 'Pembayaran berhasil dihapus.');
    }
}