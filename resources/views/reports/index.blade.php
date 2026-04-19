@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Admin Reports</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Popular Destinations Report -->
                    <div class="bg-white p-6 border border-gray-200 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">🌍 Popular Destinations</h3>
                        <p class="text-sm text-gray-600 mb-4">Most visited destinations across all itineraries</p>
                        <div class="flex space-x-2">
                            <button onclick="loadReport('popular-destinations')" class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 text-sm">
                                View Report
                            </button>
                            <a href="{{ route('reports.popular-destinations.export') }}?export=pdf" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 text-sm text-center">
                                📄 Export PDF
                            </a>
                        </div>
                    </div>

                    <!-- Monthly Trends Report -->
                    <div class="bg-white p-6 border border-gray-200 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">📈 Monthly Trends</h3>
                        <p class="text-sm text-gray-600 mb-4">Itinerary creation trends over time</p>
                        <div class="flex space-x-2">
                            <button onclick="loadReport('monthly-trends')" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 text-sm">
                                View Report
                            </button>
                            <a href="{{ route('reports.monthly-trends.export') }}?export=pdf" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 text-sm text-center">
                                📄 Export PDF
                            </a>
                        </div>
                    </div>

                    <!-- Itinerary Summary Report -->
                    <div class="bg-white p-6 border border-gray-200 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">📊 Itinerary Summary</h3>
                        <p class="text-sm text-gray-600 mb-4">Comprehensive itinerary analytics with filters</p>
                        <div class="flex space-x-2">
                            <button onclick="loadReport('itinerary-summary')" class="flex-1 bg-purple-600 text-white py-2 px-4 rounded-md hover:bg-purple-700 text-sm">
                                View Report
                            </button>
                            <a href="{{ route('reports.itinerary-summary.export') }}?export=pdf" class="flex-1 bg-orange-600 text-white py-2 px-4 rounded-md hover:bg-orange-700 text-sm text-center">
                                📄 Export PDF
                            </a>
                        </div>
                    </div>

                    <!-- Shared Itineraries Report -->
                    <div class="bg-white p-6 border border-gray-200 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">🔗 Shared Itineraries</h3>
                        <p class="text-sm text-gray-600 mb-4">Track all shared itineraries and access</p>
                        <div class="flex space-x-2">
                            <button onclick="loadReport('shared-itineraries')" class="flex-1 bg-yellow-600 text-white py-2 px-4 rounded-md hover:bg-yellow-700 text-sm">
                                View Report
                            </button>
                            <a href="{{ route('reports.shared-itineraries.export') }}?export=pdf" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 text-sm text-center">
                                📄 Export PDF
                            </a>
                        </div>
                    </div>

                    <!-- Cost Overview Report -->
                    <div class="bg-white p-6 border border-gray-200 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">💰 Cost Overview</h3>
                        <p class="text-sm text-gray-600 mb-4">Financial analysis of travel costs</p>
                        <div class="flex space-x-2">
                            <button onclick="loadReport('cost-overview')" class="flex-1 bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 text-sm">
                                View Report
                            </button>
                            <a href="{{ route('reports.cost-overview.export') }}?export=pdf" class="flex-1 bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 text-sm text-center">
                                📄 Export PDF
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Report Display Area -->
                <div id="reportDisplay" class="mt-8 hidden">
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <div class="flex justify-between items-center mb-4">
                            <h3 id="reportTitle" class="text-lg font-medium text-gray-900"></h3>
                            <button onclick="closeReport()" class="text-gray-500 hover:text-gray-700">
                                ✕ Close
                            </button>
                        </div>
                        <div id="reportContent" class="bg-white p-4 rounded-lg">
                            <!-- Report content will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function loadReport(type) {
    const reportDisplay = document.getElementById('reportDisplay');
    const reportTitle = document.getElementById('reportTitle');
    const reportContent = document.getElementById('reportContent');

    // Show loading state
    reportContent.innerHTML = '<div class="text-center py-8"><p>Loading report...</p></div>';
    reportDisplay.classList.remove('hidden');

    // Fetch report data
    fetch(`/admin/reports/${type}`)
        .then(response => response.json())
        .then(data => {
            // Update title
            const titles = {
                'popular-destinations': 'Popular Destinations',
                'monthly-trends': 'Monthly Trends',
                'itinerary-summary': 'Itinerary Summary',
                'shared-itineraries': 'Shared Itineraries',
                'cost-overview': 'Cost Overview'
            };
            reportTitle.textContent = titles[type];

            // Render report content based on type
            renderReportContent(type, data);
        })
        .catch(error => {
            reportContent.innerHTML = '<div class="text-red-600">Error loading report: ' + error.message + '</div>';
        });
}

function renderReportContent(type, data) {
    const reportContent = document.getElementById('reportContent');
    let html = '';

    switch(type) {
        case 'popular-destinations':
            html = renderPopularDestinations(data);
            break;
        case 'monthly-trends':
            html = renderMonthlyTrends(data);
            break;
        case 'itinerary-summary':
            html = renderItinerarySummary(data);
            break;
        case 'shared-itineraries':
            html = renderSharedItineraries(data);
            break;
        case 'cost-overview':
            html = renderCostOverview(data);
            break;
    }

    reportContent.innerHTML = html;
}

function renderPopularDestinations(data) {
    let html = '<div class="overflow-x-auto"><table class="min-w-full divide-y divide-gray-200"><thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Destination</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Country</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Visits</th></tr></thead><tbody class="bg-white divide-y divide-gray-200">';

    data.forEach(item => {
        html += `<tr><td class="px-6 py-4 whitespace-nowrap">${item.location_name}</td><td class="px-6 py-4 whitespace-nowrap">${item.country}</td><td class="px-6 py-4 whitespace-nowrap">${item.total}</td></tr>`;
    });

    html += '</tbody></table></div>';
    return html;
}

function renderMonthlyTrends(data) {
    let html = '<div class="space-y-4">';

    data.forEach(item => {
        html += `<div class="flex justify-between items-center p-4 bg-gray-50 rounded"><div><span class="font-medium">${item.month}</span></div><div class="text-blue-600 font-bold">${item.total} itineraries</div></div>`;
    });

    html += '</div>';
    return html;
}

function renderItinerarySummary(data) {
    return `<div class="space-y-4">
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="bg-blue-50 p-4 rounded"><div class="text-2xl font-bold text-blue-600">${data.total}</div><div class="text-sm">Total Itineraries</div></div>
            <div class="bg-green-50 p-4 rounded"><div class="text-2xl font-bold text-green-600">${data.by_status.published}</div><div class="text-sm">Published</div></div>
            <div class="bg-yellow-50 p-4 rounded"><div class="text-2xl font-bold text-yellow-600">${data.by_status.draft}</div><div class="text-sm">Draft</div></div>
        </div>
        <div class="overflow-x-auto"><table class="min-w-full"><thead><tr><th>Title</th><th>Owner</th><th>Status</th></tr></thead><tbody>`;

        data.itineraries.data.forEach(item => {
            html += `<tr><td>${item.title}</td><td>${item.user.name}</td><td><span class="px-2 py-1 text-xs rounded-full bg-${item.status === 'published' ? 'green' : 'yellow'}-100 text-${item.status === 'published' ? 'green' : 'yellow'}-800">${item.status}</span></td></tr>`;
        });

        html += '</tbody></table></div></div>';
}

function renderSharedItineraries(data) {
    let html = '<div class="overflow-x-auto"><table class="min-w-full divide-y divide-gray-200"><thead class="bg-gray-50"><tr><th>Itinerary</th><th>Shared With</th><th>Shared By</th><th>Expires</th></tr></thead><tbody>';

    data.data.forEach(item => {
        html += `<tr><td>${item.itinerary.title}</td><td>${item.sharedWith ? item.sharedWith.name : item.shared_with_email}</td><td>${item.itinerary.user.name}</td><td>${item.expires_at}</td></tr>`;
    });

    html += '</tbody></table></div>';
    return html;
}

function renderCostOverview(data) {
    let html = '<div class="overflow-x-auto"><table class="min-w-full divide-y divide-gray-200"><thead class="bg-gray-50"><tr><th>Itinerary</th><th>Owner</th><th>Total Cost</th><th>Avg Cost/Day</th></tr></thead><tbody>';

    data.forEach(item => {
        html += `<tr><td>${item.title}</td><td>${item.owner}</td><td class="text-green-600 font-bold">$${item.total_cost}</td><td>$${item.avg_cost_per_day}</td></tr>`;
    });

    html += '</tbody></table></div>';
    return html;
}

function closeReport() {
    const reportDisplay = document.getElementById('reportDisplay');
    reportDisplay.classList.add('hidden');
}
</script>
@endsection
