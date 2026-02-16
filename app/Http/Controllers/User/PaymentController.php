<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function create($booking_id)
    {
        $booking = Booking::where('user_id', Auth::id())
                         ->where('status', 'pending')
                         ->with('venue')
                         ->findOrFail($booking_id);

        // Cek payment existing
        $existingPayment = Payment::where('booking_id', $booking_id)
                                 ->whereIn('status', ['pending', 'verified', 'paid'])
                                 ->first();

        if ($existingPayment) {
            return redirect()->route('payments.show', $existingPayment->id)
                           ->with('info', 'Pembayaran sudah ada. Silakan lanjutkan pembayaran yang tersedia.');
        }

        $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        
        return view('user.payment', compact('booking', 'invoiceNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'payment_method' => 'required|in:bank_transfer,ewallet', // Sesuaikan dengan form
            'amount' => 'required|numeric|min:1',
            'proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Cek booking
        $booking = Booking::where('user_id', Auth::id())
                         ->where('status', 'pending')
                         ->findOrFail($request->booking_id);

        // Validasi amount
        if ($request->amount != $booking->total_price) {
            return back()->with('error', 'Jumlah pembayaran harus sama dengan total harga.')
                        ->withInput();
        }

        DB::beginTransaction();
        try {
            // Upload proof
            $proofPath = $request->file('proof')->store('payment_proofs', 'public');

            // Generate invoice
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            // Simpan payment
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'invoice_number' => $invoiceNumber,
                'payment_method' => $request->payment_method,
                'amount' => $request->amount,
                'proof' => $proofPath, // Simpan di field 'proof'
                'payment_date' => now(),
                'status' => 'pending',
            ]);

            // Update booking status
            $booking->update([
                'status' => 'waiting_payment'
            ]);

            DB::commit();

            // Redirect ke detail payment
            return redirect()->route('payments.show', $payment->id)
                           ->with('success', 'Pembayaran berhasil diupload. Menunggu verifikasi admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Payment error: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengupload pembayaran: ' . $e->getMessage())
                        ->withInput();
        }
    }

    public function show($id)
    {
        $payment = Payment::whereHas('booking', function($query) {
            $query->where('user_id', Auth::id());
        })->with('booking.venue')->findOrFail($id);

        return view('user.payment-detail', compact('payment'));
    }

    public function success($payment_id)
    {
        $payment = Payment::whereHas('booking', function($query) {
            $query->where('user_id', Auth::id());
        })->with('booking.venue')->findOrFail($payment_id);

        return view('user.payment-success', compact('payment'));
    }

    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'proof' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $payment = Payment::whereHas('booking', function($query) {
            $query->where('user_id', Auth::id());
        })->findOrFail($id);

        if ($payment->status != 'pending') {
            return back()->with('error', 'Tidak bisa upload bukti untuk pembayaran ini.');
        }

        // Hapus file lama jika ada
        if ($payment->proof && Storage::disk('public')->exists($payment->proof)) {
            Storage::disk('public')->delete($payment->proof);
        }

        // Upload file baru
        $proofPath = $request->file('proof')->store('payment_proofs', 'public');

        $payment->update([
            'proof' => $proofPath,
            'updated_at' => now()
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diupdate.');
    }
}