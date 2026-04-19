@extends('layouts.app')

@use('Illuminate\Support\Facades\Storage')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">My Itineraries</h2>
                    <a href="{{ route('itineraries.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        + Create Itinerary
                    </a>
                </div>

                @if($itineraries->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($itineraries as $itinerary)
                            <div class="border rounded-lg overflow-hidden hover:shadow-lg transition">
                                @if($itinerary->cover_image)
                                    <img src="{{ Storage::url($itinerary->cover_image) }}" alt="{{ $itinerary->title }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                        <span class="text-gray-400">No image</span>
                                    </div>
                                @endif
                                <div class="p-4">
                                    <h3 class="font-bold text-lg mb-2">{{ $itinerary->title }}</h3>
                                    <p class="text-sm text-gray-600 mb-2">
                                        {{ $itinerary->start_date->format('M d, Y') }} - {{ $itinerary->end_date->format('M d, Y') }}
                                    </p>
                                    <p class="text-sm mb-2">
                                        <span class="inline-block px-2 py-1 rounded text-xs
                                            @if($itinerary->status === 'published') bg-green-100 text-green-800
                                            @elseif($itinerary->status === 'draft') bg-yellow-100 text-yellow-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($itinerary->status) }}
                                        </span>
                                    </p>
                                    <div class="flex justify-between items-center mt-4">
                                        <a href="{{ route('itineraries.show', $itinerary) }}" class="text-blue-600 hover:underline">View Details →</a>
                                        <div class="flex space-x-2">
                                            <a href="{{ route('itineraries.edit', $itinerary) }}" class="text-gray-600 hover:text-gray-800">Edit</a>
                                            <form action="{{ route('itineraries.destroy', $itinerary) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6">
                        {{ $itineraries->links() }}
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No itineraries yet. Create your first itinerary!</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
