<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VenueController extends Controller
{
    public function index(Request $request)
    {
        $query = Venue::query()->where('status', 'available');
        
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('location', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }
        
        if ($request->has('min_price') && $request->min_price != '') {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price') && $request->max_price != '') {
            $query->where('price', '<=', $request->max_price);
        }
        
        if ($request->has('capacity') && $request->capacity != '') {
            $capacity = $request->capacity;
            if ($capacity == '100') {
                $query->where('capacity', '<=', 100);
            } elseif ($capacity == '250') {
                $query->whereBetween('capacity', [100, 250]);
            } elseif ($capacity == '500') {
                $query->whereBetween('capacity', [250, 500]);
            } elseif ($capacity == '501') {
                $query->where('capacity', '>', 500);
            }
        }
        
        $venues = $query->latest()->paginate(9);
        
        $featuredVenues = Venue::where('status', 'available')
            ->latest()
            ->limit(2)
            ->get();
        
        return view('user.venue', compact('venues', 'featuredVenues'));
    }

    public function show($id)
    {
        $venue = Venue::findOrFail($id);

        $bookings = Auth::check() 
                    ? Booking::where('user_id', Auth::id())->with('venue')->latest()->get()
                    : collect(); // koleksi kosong jika guest

        return view('user.venue-detail', compact('venue', 'bookings'));
    }
}