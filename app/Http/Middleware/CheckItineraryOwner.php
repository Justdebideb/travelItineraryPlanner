<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Itinerary;

class CheckItineraryOwner
{
    public function handle(Request $request, Closure $next)
    {
        $itinerary = $request->route('itinerary');
        
        if ($itinerary && $itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not own this itinerary.');
        }

        return $next($request);
    }
}
