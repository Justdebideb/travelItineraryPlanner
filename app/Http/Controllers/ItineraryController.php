<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\Destination;
use App\Models\Activity;
use App\Mail\ItineraryPublishedMail;
use App\Services\QRCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class ItineraryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin,traveler')->except(['show', 'index']);
    }

    public function index(Request $request)
    {
        $query = Itinerary::with('user')
            ->when(auth()->user()->isTraveler(), function($q) {
                return $q->where('user_id', auth()->id());
            })
            ->when($request->status, function($q, $status) {
                return $q->where('status', $status);
            })
            ->when($request->search, function($q, $search) {
                return $q->where('title', 'like', "%{$search}%");
            })
            ->when($request->date_from, function($q, $date) {
                return $q->where('start_date', '>=', $date);
            })
            ->when($request->date_to, function($q, $date) {
                return $q->where('end_date', '<=', $date);
            });

        $itineraries = $query->latest()->paginate(10);

        return view('itineraries.index', compact('itineraries'));
    }

    public function create()
    {
        return view('itineraries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:draft,published,archived',
        ]);

        $data = $request->except('cover_image');
        $data['user_id'] = auth()->id();

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('itinerary-covers', 'public');
            $data['cover_image'] = $path;
        }

        $itinerary = Itinerary::create($data);

        if ($itinerary->status === 'published') {
            Mail::to(auth()->user()->email)->send(new ItineraryPublishedMail($itinerary));
        }

        return redirect()->route('itineraries.show', $itinerary)
            ->with('success', 'Itinerary created successfully!');
    }

    public function show(Itinerary $itinerary)
    {
        // Check access for viewers
        if (auth()->user()->isViewer()) {
            $hasAccess = $itinerary->shares()
                ->where('shared_with_user_id', auth()->id())
                ->where('expires_at', '>', now())
                ->exists();

            if (!$hasAccess) {
                abort(403, 'You do not have access to this itinerary.');
            }
        } elseif (auth()->user()->isTraveler() && $itinerary->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access.');
        }

        $itinerary->load(['destinations.activities', 'user']);

        // Generate QR code for published itineraries
        $qrCode = null;
        if ($itinerary->status === 'published') {
            $qrCode = QRCodeService::generate($itinerary->share_token);
        }

        return view('itineraries.show', compact('itinerary', 'qrCode'));
    }

    public function edit(Itinerary $itinerary)
    {
        // Check if user owns this itinerary or is admin
        if ($itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to edit this itinerary.');
        }
        return view('itineraries.edit', compact('itinerary'));
    }

    public function update(Request $request, Itinerary $itinerary)
    {
        // Check if user owns this itinerary or is admin
        if ($itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to update this itinerary.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:draft,published,archived',
        ]);

        $data = $request->except('cover_image');

        if ($request->hasFile('cover_image')) {
            if ($itinerary->cover_image) {
                Storage::disk('public')->delete($itinerary->cover_image);
            }
            $path = $request->file('cover_image')->store('itinerary-covers', 'public');
            $data['cover_image'] = $path;
        }

        $oldStatus = $itinerary->status;
        $itinerary->update($data);

        if ($oldStatus !== 'published' && $itinerary->status === 'published') {
            Mail::to(auth()->user()->email)->send(new ItineraryPublishedMail($itinerary));
        }

        return redirect()->route('itineraries.show', $itinerary)
            ->with('success', 'Itinerary updated successfully!');
    }

    public function destroy(Itinerary $itinerary)
    {
        // Check if user owns this itinerary or is admin
        if ($itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'You do not have permission to delete this itinerary.');
        }

        if ($itinerary->cover_image) {
            Storage::disk('public')->delete($itinerary->cover_image);
        }

        $itinerary->delete();

        return redirect()->route('itineraries.index')
            ->with('success', 'Itinerary deleted successfully!');
    }

    public function exportPdf(Itinerary $itinerary)
    {
        // Check access similar to show method
        if (auth()->user()->isViewer()) {
            $hasAccess = $itinerary->shares()
                ->where('shared_with_user_id', auth()->id())
                ->where('expires_at', '>', now())
                ->exists();

            if (!$hasAccess) {
                abort(403);
            }
        } elseif (auth()->user()->isTraveler() && $itinerary->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $itinerary->load(['destinations.activities', 'user']);

        $pdf = PDF::loadView('pdf.itinerary', compact('itinerary'));

        return $pdf->download("itinerary-{$itinerary->id}.pdf");
    }

    // Complex Query 1: Itineraries with full details
    public function getFullDetails(Itinerary $itinerary)
    {
        $details = Itinerary::with([
            'user',
            'destinations' => function($q) {
                $q->with(['activities' => function($q2) {
                    $q2->select('*');
                }]);
            }
        ])
        ->withCount(['destinations as destinations_count', 'destinations.activities as total_activities'])
        ->select('itineraries.*')
        ->withSum('destinations.activities', 'cost')
        ->findOrFail($itinerary->id);

        return response()->json($details);
    }
}
