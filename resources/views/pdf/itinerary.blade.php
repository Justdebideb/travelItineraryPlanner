<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $itinerary->title }} - Travel Itinerary</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 210mm;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #2563eb;
            font-size: 28px;
            font-weight: bold;
            margin: 0;
        }
        .header p {
            color: #6b7280;
            font-size: 16px;
            margin: 5px 0 0 0;
        }
        .destination {
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        .destination h2 {
            color: #1f2937;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .destination-info {
            margin-bottom: 10px;
        }
        .destination-info p {
            margin: 5px 0;
        }
        .activity {
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        .activity h4 {
            color: #4b5563;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .activity p {
            margin: 5px 0;
            font-size: 14px;
        }
        .activity-meta {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #6b7280;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $itinerary->title }}</h1>
        <p>{{ $itinerary->start_date->format('F j, Y') }} - {{ $itinerary->end_date->format('F j, Y') }}</p>
        <p>By: {{ $itinerary->user->name }}</p>
    </div>

    @foreach($itinerary->destinations as $destination)
        <div class="destination">
            <h2>{{ $destination->location_name }}, {{ $destination->country }}</h2>
            
            @if($destination->accommodation)
                <div class="destination-info">
                    <p><strong>🏨 Accommodation:</strong> {{ $destination->accommodation }}</p>
                </div>
            @endif
            
            @if($destination->notes)
                <div class="destination-info">
                    <p><strong>📝 Notes:</strong> {{ $destination->notes }}</p>
                </div>
            @endif

            @foreach($destination->activities as $activity)
                <div class="activity">
                    <h4>{{ $activity->title }}</h4>
                    <p>{{ $activity->description }}</p>
                    
                    <div class="activity-meta">
                        <span>{{ $activity->scheduled_time->format('M d, Y H:i') }}</span>
                        <span>• {{ $activity->duration_minutes }} min</span>
                        <span>• ${{ number_format($activity->cost, 2) }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach

    <div class="footer">
        <p>Generated on: {{ now()->format('F j, Y, g:i A') }}</p>
        <p>Travel Itinerary Planner - Your Complete Travel Companion</p>
    </div>
</body>
</html>
