<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Activity;
use App\Models\Itinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin,traveler');
    }

    /**
     * Show the form for creating a new destination.
     *
     * @param  \App\Models\Itinerary  $itinerary
     * @return \Illuminate\View\View
     */
    public function create(Itinerary $itinerary)
    {
        // Check if user owns this itinerary or is admin
        if ($itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to add destinations to this itinerary.');
        }

        return view('destinations.create', compact('itinerary'));
    }

    /**
     * Store a newly created destination in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Itinerary  $itinerary
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Itinerary $itinerary)
    {
        // Check if user owns this itinerary or is admin
        if ($itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to add destinations to this itinerary.');
        }

        $request->validate([
            'location_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'arrival_date' => 'required|date',
            'departure_date' => 'required|date|after_or_equal:arrival_date',
            'accommodation' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('image');
        $data['itinerary_id'] = $itinerary->id;
        $data['order_index'] = Destination::where('itinerary_id', $itinerary->id)->max('order_index') + 1;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('destination-images', 'public');
            $data['image'] = $path;
        }

        $destination = Destination::create($data);

        return redirect()->route('itineraries.show', $itinerary)
            ->with('success', 'Destination created successfully!');
    }

    /**
     * Show the form for editing the specified destination.
     *
     * @param  \App\Models\Itinerary  $itinerary
     * @param  \App\Models\Destination  $destination
     * @return \Illuminate\View\View
     */
    public function edit(Itinerary $itinerary, Destination $destination)
    {
        if ($destination->itinerary_id !== $itinerary->id) {
            abort(404);
        }

        // Check if user owns this itinerary or is admin
        if ($itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to edit destinations in this itinerary.');
        }

        return view('destinations.edit', compact('itinerary', 'destination'));
    }

    /**
     * Update the specified destination in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Itinerary  $itinerary
     * @param  \App\Models\Destination  $destination
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Itinerary $itinerary, Destination $destination)
    {
        if ($destination->itinerary_id !== $itinerary->id) {
            abort(404);
        }

        // Check if user owns this itinerary or is admin
        if ($itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to edit destinations in this itinerary.');
        }

        $request->validate([
            'location_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'arrival_date' => 'required|date',
            'departure_date' => 'required|date|after_or_equal:arrival_date',
            'accommodation' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            if ($destination->image) {
                // Delete old image
                Storage::disk('public')->delete($destination->image);
            }

            $path = $request->file('image')->store('destination-images', 'public');
            $data['image'] = $path;
        }

        $destination->update($data);

        return redirect()->route('itineraries.show', $itinerary)
            ->with('success', 'Destination updated successfully!');
    }

    /**
     * Remove the specified destination from storage.
     *
     * @param  \App\Models\Itinerary  $itinerary
     * @param  \App\Models\Destination  $destination
     * @return \Illuminate\Http\Response
     */
    public function destroy(Itinerary $itinerary, Destination $destination)
    {
        if ($destination->itinerary_id !== $itinerary->id) {
            abort(404);
        }

        // Check if user owns this itinerary or is admin
        if ($itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to delete destinations from this itinerary.');
        }

        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }

        $destination->delete();

        return redirect()->route('itineraries.show', $itinerary)
            ->with('success', 'Destination deleted successfully!');
    }
}
