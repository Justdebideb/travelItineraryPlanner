<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\User;
use App\Models\Destination;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin');
    }

    public function index()
    {
        return view('reports.index');
    }

    // Complex Query 2: Most popular destinations
    public function popularDestinations(Request $request)
    {
        $query = Destination::select('location_name', 'country', DB::raw('count(*) as total'))
            ->groupBy('location_name', 'country')
            ->orderBy('total', 'desc');

        if ($request->date_from) {
            $query->whereHas('itinerary', function($q) use ($request) {
                $q->where('start_date', '>=', $request->date_from);
            });
        }

        if ($request->date_to) {
            $query->whereHas('itinerary', function($q) use ($request) {
                $q->where('end_date', '<=', $request->date_to);
            });
        }

        $destinations = $query->limit(10)->get();

        if ($request->export === 'pdf') {
            $pdf = PDF::loadView('pdf.popular-destinations', compact('destinations', 'request'));
            return $pdf->download('popular-destinations-report.pdf');
        }

        return response()->json($destinations);
    }

    // Complex Query 6: Monthly trend query
    public function monthlyTrends(Request $request)
    {
        $trends = Itinerary::select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('count(*) as total')
            )
            ->when($request->year, function($q, $year) {
                return $q->whereYear('created_at', $year);
            })
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        if ($request->export === 'pdf') {
            $pdf = PDF::loadView('pdf.monthly-trends', compact('trends', 'request'));
            return $pdf->download('monthly-trends-report.pdf');
        }

        return response()->json($trends);
    }

    // Complex Query 4: Search & filter itineraries for report
    public function itinerarySummary(Request $request)
    {
        $query = Itinerary::with('user')
            ->when($request->status, function($q, $status) {
                return $q->where('status', $status);
            })
            ->when($request->date_from, function($q, $date) {
                return $q->where('start_date', '>=', $date);
            })
            ->when($request->date_to, function($q, $date) {
                return $q->where('end_date', '<=', $date);
            })
            ->when($request->user_id, function($q, $userId) {
                return $q->where('user_id', $userId);
            });

        $summary = [
            'total' => $query->count(),
            'by_status' => [
                'draft' => (clone $query)->where('status', 'draft')->count(),
                'published' => (clone $query)->where('status', 'published')->count(),
                'archived' => (clone $query)->where('status', 'archived')->count(),
            ],
            'itineraries' => $query->latest()->paginate(20),
        ];

        // Save report to database
        Report::create([
            'generated_by' => auth()->id(),
            'type' => 'itinerary_summary',
            'filters_used' => $request->all(),
        ]);

        if ($request->export === 'pdf') {
            $pdf = PDF::loadView('pdf.admin-report', compact('summary', 'request'));
            return $pdf->download('admin-report.pdf');
        }

        return response()->json($summary);
    }

    // Complex Query 5: Shared itineraries
    public function sharedItineraries(Request $request)
    {
        $shared = ItineraryShare::with(['itinerary.user', 'sharedWithUser'])
            ->when($request->email, function($q, $email) {
                return $q->where('shared_with_email', 'like', "%{$email}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        if ($request->export === 'pdf') {
            $pdf = PDF::loadView('pdf.shared-itineraries', compact('shared', 'request'));
            return $pdf->download('shared-itineraries-report.pdf');
        }

        return response()->json($shared);
    }

    // Cost Overview
    public function costOverview(Request $request)
    {
        $costs = Itinerary::select('id', 'title', 'user_id')
            ->with(['user', 'destinations.activities'])
            ->when($request->date_from, function($q, $date) {
                return $q->where('start_date', '>=', $date);
            })
            ->when($request->date_to, function($q, $date) {
                return $q->where('end_date', '<=', $date);
            })
            ->get()
            ->map(function($itinerary) {
                return [
                    'id' => $itinerary->id,
                    'title' => $itinerary->title,
                    'owner' => $itinerary->user->name,
                    'total_cost' => $itinerary->total_cost,
                    'avg_cost_per_day' => $itinerary->total_cost / max(1, $itinerary->start_date->diffInDays($itinerary->end_date) + 1),
                ];
            });

        if ($request->export === 'pdf') {
            $pdf = PDF::loadView('pdf.cost-overview', compact('costs', 'request'));
            return $pdf->download('cost-overview-report.pdf');
        }

        return response()->json($costs);
    }
}
