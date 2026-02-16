<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VenueController extends Controller
{
    public function index()
    {
        $venues = Venue::latest()->paginate(10);
        return view('admin.venues', ['formType' => 'index', 'venues' => $venues]);
    }

    public function create()
    {
        return view('admin.venues', ['formType' => 'create']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:available,unavailable',
        ]);
        
        $imagePath = $request->file('image')->store('venues', 'public');
        
        Venue::create([
            'name' => $request->name,
            'location' => $request->location,
            'capacity' => $request->capacity,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath,
            'status' => $request->status,
        ]);
        
        return redirect()->route('admin.venues.index')
                       ->with('success', 'Venue berhasil ditambahkan.');
    }

    public function show($id)
    {
        $venue = Venue::withCount('bookings')->findOrFail($id);
        return view('admin.venues', ['formType' => 'show', 'venue' => $venue]);
    }

    public function edit($id)
    {
        $venue = Venue::findOrFail($id);
        return view('admin.venues', ['formType' => 'edit', 'venue' => $venue]);
    }

    public function update(Request $request, $id)
    {
        $venue = Venue::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:available,unavailable',
        ]);
        
        $data = $request->only(['name', 'location', 'capacity', 'price', 'description', 'status']);
        
        if ($request->hasFile('image')) {
            if ($venue->image) {
                Storage::disk('public')->delete($venue->image);
            }
            $data['image'] = $request->file('image')->store('venues', 'public');
        }
        
        $venue->update($data);
        
        return redirect()->route('admin.venues.index')
                       ->with('success', 'Venue berhasil diupdate.');
    }

    public function destroy($id)
    {
        $venue = Venue::findOrFail($id);
        
        if ($venue->bookings()->count() > 0) {
            return back()->with('error', 'Tidak bisa menghapus venue yang memiliki booking.');
        }
        
        if ($venue->image) {
            Storage::disk('public')->delete($venue->image);
        }
        
        $venue->delete();
        
        return redirect()->route('admin.venues.index')
                       ->with('success', 'Venue berhasil dihapus.');
    }
}