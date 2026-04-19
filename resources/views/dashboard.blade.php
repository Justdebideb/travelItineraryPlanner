@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <h2 class="text-2xl font-bold mb-6">Welcome back, {{ auth()->user()->name }}!</h2>
                
                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="text-sm text-blue-600">Total Itineraries</div>
                        <div class="text-2xl font-bold">{{ $stats['total_itineraries'] }}</div>
                    </div>
                    <div class="bg-green-50 p-4 rounded-lg">
                        <div class="text-sm text-green-600">Upcoming Trips</div>
                        <div class="text-2xl font-bold">{{ $stats['upcoming_trips'] }}</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <div class="text-sm text-gray-600">Past Trips</div>
                        <div class="text-2xl font-bold">{{ $stats['past_trips'] }}</div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg">
                        <div class="text-sm text-purple-600">Destinations</div>
                        <div class="text-2xl font-bold">{{ $stats['total_destinations'] }}</div>
                    </div>
                    <div class="bg-orange-50 p-4 rounded-lg">
                        <div class="text-sm text-orange-600">Activities</div>
                        <div class="text-2xl font-bold">{{ $stats['total_activities'] }}</div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Recent Itineraries -->
                    <div>
                        <h3 class="text-lg font-semibold mb-3">Recent Itineraries</h3>
                        @foreach($recentItineraries as $itinerary)
                            <div class="border rounded-lg p-3 mb-2">
                                <a href="{{ route('itineraries.show', $itinerary) }}" class="font-medium text-blue-600 hover:underline">
                                    {{ $itinerary->title }}
                                </a>
                                <p class="text-sm text-gray-500">
                                    {{ $itinerary->start_date->format('M d, Y') }} - {{ $itinerary->end_date->format('M d, Y') }}
                                </p>
                            </div>
                        @endforeach
                        <a href="{{ route('itineraries.create') }}" class="inline-block mt-2 text-blue-600">+ Create New Itinerary</a>
                    </div>
                    
                    <!-- Upcoming Trips -->
                    <div>
                        <h3 class="text-lg font-semibold mb-3">Upcoming Trips</h3>
                        @foreach($upcomingTrips as $trip)
                            <div class="border rounded-lg p-3 mb-2">
                                <a href="{{ route('itineraries.show', $trip) }}" class="font-medium text-blue-600 hover:underline">
                                    {{ $trip->title }}
                                </a>
                                <p class="text-sm text-gray-500">
                                    Starts: {{ $trip->start_date->format('M d, Y') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
