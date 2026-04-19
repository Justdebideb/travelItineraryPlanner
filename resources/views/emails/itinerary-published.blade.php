<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Itinerary Published</title>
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
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
        <h1>🎉 Your Itinerary Has Been Published!</h1>
        <p>Your travel plan is now live and ready to share</p>
    </div>
    
    <div class="content">
        <h2>Congratulations!</h2>
        <p>Your itinerary <strong>{{ $itinerary->title }}</strong> has been successfully published and is now visible to others.</p>
        
        <div class="itinerary-card">
            <h3>{{ $itinerary->title }}</h3>
            <p><strong>Duration:</strong> {{ $itinerary->start_date->format('M d, Y') }} - {{ $itinerary->end_date->format('M d, Y') }}</p>
            <p><strong>Status:</strong> <span style="color: #10b981; font-weight: bold;">Published</span></p>
            @if($itinerary->description)
            <p><strong>Description:</strong> {{ $itinerary->description }}</p>
            @endif
        </div>
        
        <p>What's next?</p>
        <ul>
            <li>📤 Share your itinerary with friends and family</li>
            <li>📱 View it on any device</li>
            <li>📊 Track views and engagement</li>
            <li>📄 Export as PDF for offline use</li>
        </ul>
        
        <div style="text-align: center;">
            <a href="{{ url('/itineraries/' . $itinerary->id) }}" class="button">View Your Itinerary</a>
        </div>
    </div>
    
    <div class="footer">
        <p>Thank you for using Travel Itinerary Planner!</p>
        <p>Safe travels! ✈️</p>
    </div>
</body>
</html>
