<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\Venue;

class DashboardController extends Controller
{
   public function index()
{
    $stats = [
        'total_venues' => Venue::count(),
        'total_bookings' => Booking::count(),
        'total_users' => User::where('role', 'user')->count(),
        'total_revenue' => Payment::where('status', 'verified')->sum('amount'),
        'pending_bookings' => Booking::where('status', 'pending')->count(),
        'pending_payments' => Payment::where('status', 'pending')->count(),
    ];

    // Tambahkan statusData untuk pie chart
    $statusData = [
        'waiting_payment' => Booking::where('status', 'waiting_payment')->count(),
        'paid' => Booking::where('status', 'paid')->count(),
        'canceled' => Booking::where('status', 'canceled')->count(),
    ];

    $statusColors = [
        'waiting_payment' => '#f39c12',
        'paid' => '#27ae60',
        'canceled' => '#c0392b',
    ];
    
    $recent_bookings = Booking::with(['user', 'venue'])
                              ->latest()
                              ->take(5)
                              ->get();
    
    $recent_payments = Payment::with('booking')
                              ->latest()
                              ->take(5)
                              ->get();
    
    return view('admin.dashboard', compact('stats', 'recent_bookings', 'recent_payments', 'statusData', 'statusColors'));
}
}