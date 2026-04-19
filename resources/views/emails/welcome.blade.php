<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Travel Itinerary Planner</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        <h1>✈️ Welcome to Travel Itinerary Planner!</h1>
        <p>Your journey to amazing travel experiences starts here</p>
    </div>
    
    <div class="content">
        <h2>Hello {{ $user->name }}!</h2>
        <p>Thank you for joining Travel Itinerary Planner. We're excited to help you organize and share your travel adventures.</p>
        
        <p>With our platform, you can:</p>
        <ul>
            <li>📝 Create detailed travel itineraries</li>
            <li>🗺️ Add destinations and activities</li>
            <li>👥 Share your plans with friends and family</li>
            <li>📊 Track your travel history</li>
            <li>📱 Access your plans anywhere</li>
        </ul>
        
        <p>Get started by creating your first itinerary!</p>
        
        <div style="text-align: center;">
            <a href="{{ url('/dashboard') }}" class="button">Go to Dashboard</a>
        </div>
    </div>
    
    <div class="footer">
        <p>If you have any questions, feel free to contact our support team.</p>
        <p>Happy travels! 🌍</p>
    </div>
</body>
</html>
