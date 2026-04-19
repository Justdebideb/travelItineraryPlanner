<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Popular Destinations Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #333; margin-bottom: 10px; }
        .header p { color: #666; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .total-row { font-weight: bold; background-color: #f9f9f9; }
        .filters { margin-bottom: 20px; padding: 10px; background-color: #f9f9f9; border-radius: 5px; }
        .footer { margin-top: 30px; text-align: center; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Popular Destinations Report</h1>
        <p>Generated on {{ now()->format('F j, Y H:i:s') }}</p>
        
        @if($request->date_from || $request->date_to)
            <div class="filters">
                <strong>Filters Applied:</strong>
                @if($request->date_from) From: {{ $request->date_from }} @endif
                @if($request->date_to) To: {{ $request->date_to }} @endif
            </div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Destination</th>
                <th>Country</th>
                <th>Total Visits</th>
            </tr>
        </thead>
        <tbody>
            @foreach($destinations as $destination)
                <tr>
                    <td>{{ $destination->location_name }}</td>
                    <td>{{ $destination->country }}</td>
                    <td>{{ $destination->total }}</td>
                </tr>
            @endforeach
            
            @if($destinations->count() > 0)
                <tr class="total-row">
                    <td colspan="2"><strong>Total</strong></td>
                    <td>{{ $destinations->sum('total') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        <p>Travel Planner Admin Report - Confidential</p>
    </div>
</body>
</html>
