<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\ItineraryShare;
use App\Models\User;
use App\Mail\ItinerarySharedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ShareController extends Controller
{
    public function showShareForm(Itinerary $itinerary)
    {
        // Check if user owns this itinerary or is admin
        if ($itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to share this itinerary.');
        }

        $shares = $itinerary->shares()->with('sharedWithUser')->get();

        return view('itineraries.share', compact('itinerary', 'shares'));
    }

    public function share(Request $request, Itinerary $itinerary)
    {
        // Check if user owns this itinerary or is admin
        if ($itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to share this itinerary.');
        }

        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $userToShare = User::where('email', $request->email)->first();

        // Check if already shared
        $existingShare = ItineraryShare::where('itinerary_id', $itinerary->id)
            ->where('shared_with_email', $request->email)
            ->first();

        if ($existingShare) {
            return back()->with('error', 'Itinerary already shared with this user.');
        }

        $share = ItineraryShare::create([
            'itinerary_id' => $itinerary->id,
            'shared_with_user_id' => $userToShare->id,
            'shared_with_email' => $request->email,
        ]);

        // Update itinerary is_shared flag
        $itinerary->update(['is_shared' => true]);

        // Send email notification
        Mail::to($userToShare->email)->send(new ItinerarySharedMail($itinerary, $userToShare, $share));

        return back()->with('success', "Itinerary shared successfully with {$userToShare->name}!");
    }

    public function viewShared($token)
    {
        $share = ItineraryShare::where('token', $token)
            ->where('expires_at', '>', now())
            ->firstOrFail();

        $itinerary = $share->itinerary;
        $itinerary->load(['destinations.activities', 'user']);

        // If user is logged in as viewer, grant access
        if (auth()->check() && auth()->user()->isViewer()) {
            return view('shared.itinerary', compact('itinerary', 'share'));
        }

        // For public access with just token
        return view('shared.itinerary', compact('itinerary', 'share'));
    }

    public function revokeShare(Itinerary $itinerary, ItineraryShare $share)
    {
        // Check if user owns this itinerary or is admin
        if ($itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to revoke shares for this itinerary.');
        }

        $share->delete();

        // Check if there are any remaining shares
        if ($itinerary->shares()->count() === 0) {
            $itinerary->update(['is_shared' => false]);
        }

        return back()->with('success', 'Share access revoked successfully.');
    }
}
