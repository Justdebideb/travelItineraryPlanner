@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Share "{{ $itinerary->title }}"</h2>
                    <a href="{{ route('itineraries.show', $itinerary) }}" class="text-blue-600 hover:text-blue-700">
                        ← Back to Itinerary
                    </a>
                </div>

                <!-- Share Form -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold mb-4">Share with Users</h3>

                    <form method="POST" action="{{ route('itineraries.share', $itinerary) }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" name="email" id="email" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Enter email address to share with">
                        </div>

                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Share Itinerary
                        </button>
                    </form>
                </div>

                <!-- Existing Shares -->
                @if($shares->count() > 0)
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Current Shares</h3>
                        <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            User
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Email
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Shared On
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($shares as $share)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                {{ $share->sharedWithUser->name ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                {{ $share->shared_with_email }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $share->created_at->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <form method="POST" action="{{ route('itineraries.revoke-share', [$itinerary, $share]) }}"
                                                      onsubmit="return confirm('Are you sure you want to revoke this share?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                                        Revoke
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8 bg-gray-50 rounded-lg">
                        <p class="text-gray-500">This itinerary hasn't been shared with anyone yet.</p>
                    </div>
                @endif

                <!-- Share Link -->
                <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                    <h3 class="text-lg font-semibold mb-2">Public Share Link</h3>
                    <p class="text-sm text-gray-600 mb-3">
                        Anyone with this link can view your itinerary:
                    </p>
                    <div class="flex items-center space-x-2">
                        <input type="text" readonly id="shareLinkInput"
                               value="{{ route('shared.itinerary', $itinerary->share_token) }}"
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-md bg-white">
                        <button onclick="copyShareLink()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Copy Link
                        </button>
                    </div>

                    <div class="mt-4 text-center">
                        <h4 class="text-md font-semibold mb-2">Share with QR Code</h4>
                        <p class="text-sm text-gray-600 mb-3">Scan this code to share this itinerary:</p>
                        <canvas id="qrCodeCanvas" class="mx-auto"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrious@4.0.2/dist/qrious.min.js"></script>
<script>
// Generate QR Code
document.addEventListener('DOMContentLoaded', function() {
    const shareLink = document.getElementById('shareLinkInput').value;
    new QRious({
        element: document.getElementById('qrCodeCanvas'),
        value: shareLink,
        size: 200,
        background: 'white',
        foreground: 'black',
        level: 'H'
    });
});

function copyShareLink() {
    const shareLink = document.getElementById('shareLinkInput').value;
    navigator.clipboard.writeText(shareLink).then(function() {
        // Show success message
        const button = event.target;
        const originalText = button.textContent;
        button.textContent = 'Copied!';
        button.classList.add('bg-green-600', 'hover:bg-green-700');
        button.classList.remove('bg-blue-600', 'hover:bg-blue-700');

        setTimeout(function() {
            button.textContent = originalText;
            button.classList.remove('bg-green-600', 'hover:bg-green-700');
            button.classList.add('bg-blue-600', 'hover:bg-blue-700');
        }, 2000);
    });
}
</script>
@endsection
