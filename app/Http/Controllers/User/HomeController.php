<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $venues = Venue::where('status', 'available')
                       ->latest()
                       ->take(6)
                       ->get();
        
        return view('user.home', compact('venues'));
    }

    public function about()
    {
        return view('user.about');
    }

    public function contact()
    {
        return view('user.contact');
    }

    public function showVenue($id)
    {
        $venue = Venue::findOrFail($id);

        $bookings = Booking::where('user_id', Auth::id())
                           ->with('venue')
                           ->latest()
                           ->get();

        return view('user.venue-detail', compact('venue', 'bookings'));
    }
}
