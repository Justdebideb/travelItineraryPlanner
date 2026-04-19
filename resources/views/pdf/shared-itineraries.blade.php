<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Shared Itineraries Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #333; margin-bottom: 10px; }
        .header p { color: #666; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .filters { margin-bottom: 20px; padding: 10px; background-color: #f9f9f9; border-radius: 5px; }
        .footer { margin-top: 30px; text-align: center; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Shared Itineraries Report</h1>
        <p>Generated on {{ now()->format('F j, Y H:i:s') }}</p>
        
        @if($request->email)
            <div class="filters">
                <strong>Filters Applied:</strong>
                Email: {{ $request->email }}
            </div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Itinerary Title</th>
                <th>Owner</th>
                <th>Shared With</th>
                <th>Shared Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($shared as $share)
                <tr>
                    <td>{{ $share->itinerary->title }}</td>
                    <td>{{ $share->itinerary->user->name }}</td>
                    <td>{{ $share->sharedWithUser->name ?? $share->shared_with_email }}</td>
                    <td>{{ $share->created_at->format('M d, Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Travel Planner Admin Report - Confidential</p>
    </div>
</body>
</html>
