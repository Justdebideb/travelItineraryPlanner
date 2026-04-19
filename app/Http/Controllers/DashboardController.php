<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\Destination;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Complex Query 3: User dashboard stats
        $stats = [
            'total_itineraries' => Itinerary::where('user_id', $user->id)->count(),
            'upcoming_trips' => Itinerary::where('user_id', $user->id)
                ->where('start_date', '>', now())
                ->where('status', 'published')
                ->count(),
            'past_trips' => Itinerary::where('user_id', $user->id)
                ->where('end_date', '<', now())
                ->where('status', 'published')
                ->count(),
            'total_destinations' => Destination::whereHas('itinerary', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count(),
            'total_activities' => Activity::whereHas('destination.itinerary', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })->count(),
        ];

        // Recent itineraries
        $recentItineraries = Itinerary::where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        // Upcoming trips
        $upcomingTrips = Itinerary::where('user_id', $user->id)
            ->where('start_date', '>', now())
            ->where('status', 'published')
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentItineraries', 'upcomingTrips'));
    }
}
