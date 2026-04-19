<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Itinerary Shared With You</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .share-info {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }
        .itinerary-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background: #3b82f6;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎁 An Itinerary Has Been Shared With You!</h1>
        <p>{{ $itinerary->user->name }} wants to share their travel plans with you</p>
    </div>
    
    <div class="content">
        <h2>Hello {{ $sharedWith->name }}!</h2>
        
        <div class="share-info">
            <p><strong>From:</strong> {{ $itinerary->user->name }} ({{ $itinerary->user->email }})</p>
            <p><strong>Shared on:</strong> {{ $share->created_at->format('M d, Y \a\t H:i') }}</p>
            <p><strong>Access expires:</strong> {{ $share->expires_at->format('M d, Y \a\t H:i') }}</p>
        </div>
        
        <div class="itinerary-card">
            <h3>{{ $itinerary->title }}</h3>
            <p><strong>Duration:</strong> {{ $itinerary->start_date->format('M d, Y') }} - {{ $itinerary->end_date->format('M d, Y') }}</p>
            <p><strong>Destinations:</strong> {{ $itinerary->destinations_count ?? count($itinerary->destinations) }}</p>
            <p><strong>Activities:</strong> {{ $itinerary->total_activities_count ?? $itinerary->destinations->sum(function($d) { return $d->activities->count(); }) }}</p>
            @if($itinerary->description)
            <p><strong>Description:</strong> {{ $itinerary->description }}</p>
            @endif
        </div>
        
        <p>You've been given access to view this amazing travel itinerary. Explore the destinations, activities, and plans that have been carefully organized.</p>
        
        <div style="text-align: center;">
            <a href="{{ url('/shared/' . $share->token) }}" class="button">View Shared Itinerary</a>
        </div>
        
        <p style="font-size: 14px; color: #666; margin-top: 20px;">
            <strong>Note:</strong> This shared link will expire on {{ $share->expires_at->format('M d, Y') }}. Make sure to view it before then!
        </p>
    </div>
    
    <div class="footer">
        <p>Thank you for using Travel Itinerary Planner!</p>
        <p>Happy exploring! 🗺️</p>
    </div>
</body>
</html>
