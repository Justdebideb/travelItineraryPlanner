@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <!-- Itinerary Header -->
                <div class="mb-6">
                    @if($itinerary->cover_image)
                        <div class="relative h-64 w-full">
                            <img src="{{ Storage::url($itinerary->cover_image) }}" alt="{{ $itinerary->title }}" class="w-full h-full object-cover rounded-lg">
                            <div class="absolute inset-0 bg-black bg-opacity-40 rounded-lg flex items-center justify-center">
                                <div class="text-center">
                                    <h1 class="text-3xl font-bold text-white mb-2">{{ $itinerary->title }}</h1>
                                    <p class="text-white">{{ $itinerary->start_date->format('M d, Y') }} - {{ $itinerary->end_date->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center mb-6">
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $itinerary->title }}</h1>
                            <p class="text-gray-600">{{ $itinerary->start_date->format('M d, Y') }} - {{ $itinerary->end_date->format('M d, Y') }}</p>
                        </div>
                    @endif
                    
                    <div class="flex justify-between items-center mb-6">
                        <div class="flex items-center space-x-4">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                @if($itinerary->status === 'published') bg-green-100 text-green-800
                                @elseif($itinerary->status === 'draft') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst($itinerary->status) }}
                            </span>
                            <span class="text-sm text-gray-500">Created by {{ $itinerary->user->name }}</span>
                        </div>
                        
                        <div class="flex space-x-4">
                            @if(auth()->user()->isTraveler() && $itinerary->user_id === auth()->id())
                                <a href="{{ route('itineraries.edit', $itinerary) }}" class="text-blue-600 hover:text-blue-700">Edit</a>
                                <a href="{{ route('itineraries.share-form', $itinerary) }}" class="text-blue-600 hover:text-blue-700">Share</a>
                                <form action="{{ route('itineraries.destroy', $itinerary) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this itinerary?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700">Delete</button>
                                </form>
                            @endif
                            
                            @if($itinerary->status === 'published')
                                <a href="{{ route('itineraries.export-pdf', $itinerary) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm">📄 Export PDF</a>
                            @endif
                        </div>
                    </div>

                    <!-- Description -->
                    @if($itinerary->description)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Description</h3>
                            <p class="text-gray-700">{{ $itinerary->description }}</p>
                        </div>
                    @endif

                    <!-- QR Code -->
                    @if($qrCode)
                        <div class="bg-blue-50 p-4 rounded-lg text-center">
                            <h3 class="text-lg font-semibold text-blue-900 mb-2">📱 Share with QR Code</h3>
                            <p class="text-sm text-blue-700">Scan this code to share this itinerary:</p>
                            <div class="bg-white p-2 rounded inline-block">
                                <code class="text-lg font-mono">{{ $qrCode }}</code>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Destinations and Activities -->
                @if($itinerary->destinations->count() > 0)
                    <div class="mt-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">🗺️ Destinations & Activities</h2>
                        
                        @foreach($itinerary->destinations as $destination)
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ $destination->location_name }}, {{ $destination->country }}
                                        <span class="text-sm text-gray-500 ml-2">
                                            {{ $destination->arrival_date->format('M d') }} - {{ $destination->departure_date->format('M d') }}
                                            ({{ $destination->duration }} days)
                                        </span>
                                    </h3>
                                    
                                    @if($destination->accommodation)
                                        <div class="text-sm text-gray-600 mb-2">
                                            <strong>🏨 Accommodation:</strong> {{ $destination->accommodation }}
                                        </div>
                                    @endif
                                    
                                    @if($destination->notes)
                                        <div class="text-sm text-gray-600 mb-4">
                                            <strong>📝 Notes:</strong> {{ $destination->notes }}
                                        </div>
                                    @endif
                                </div>

                                <!-- Activities -->
                                @if($destination->activities->count() > 0)
                                    <div class="mt-4">
                                        <h4 class="text-md font-semibold text-gray-900 mb-3">📅 Activities</h4>
                                        
                                        @foreach($destination->activities as $activity)
                                            <div class="bg-white p-4 rounded-lg mb-3 border-l-4 border-gray-200">
                                                <div class="flex justify-between items-start">
                                                    <div class="flex-1">
                                                        <h5 class="text-md font-medium text-gray-900 mb-1">
                                                            {{ $activity->title }}
                                                        </h5>
                                                        <p class="text-sm text-gray-600 mb-2">{{ $activity->description }}</p>
                                                        
                                                        <div class="flex items-center space-x-4 text-sm text-gray-500">
                                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                                @if($activity->category === 'food') bg-orange-100 text-orange-800
                                                                @elseif($activity->category === 'sightseeing') bg-blue-100 text-blue-800
                                                                @elseif($activity->category === 'transport') bg-purple-100 text-purple-800
                                                                @elseif($activity->category === 'leisure') bg-pink-100 text-pink-800
                                                                @elseif($activity->category === 'accommodation') bg-green-100 text-green-800
                                                                @else bg-gray-100 text-gray-800 @endif">
                                                                {{ ucfirst($activity->category) }}
                                                            </span>
                                                            <span>{{ $activity->scheduled_time->format('M d, Y H:i') }}</span>
                                                            <span>• {{ $activity->duration_minutes }} min</span>
                                                            <span>• ${{ number_format($activity->cost, 2) }}</span>
                                                        </div>
                                                        
                                                        @if($activity->image)
                                                            <img src="{{ Storage::url($activity->image) }}" alt="{{ $activity->title }}" class="mt-2 w-full h-32 object-cover rounded-lg">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-500">No destinations added to this itinerary yet.</p>
                        @if(auth()->user()->isTraveler() && $itinerary->user_id === auth()->id())
                            <a href="{{ route('destinations.create', $itinerary) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm">+ Add Destination</a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
