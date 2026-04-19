<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monthly Trends Report</title>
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
        .chart-placeholder { text-align: center; padding: 20px; background-color: #f9f9f9; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Monthly Trends Report</h1>
        <p>Generated on {{ now()->format('F j, Y H:i:s') }}</p>
        
        @if($request->year)
            <div class="filters">
                <strong>Filters Applied:</strong>
                Year: {{ $request->year }}
            </div>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th>Itineraries Created</th>
            </tr>
        </thead>
        <tbody>
            @foreach($trends as $trend)
                <tr>
                    <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $trend->month)->format('F Y') }}</td>
                    <td>{{ $trend->total }}</td>
                </tr>
            @endforeach
            
            @if($trends->count() > 0)
                <tr class="total-row">
                    <td><strong>Total</strong></td>
                    <td>{{ $trends->sum('total') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="chart-placeholder">
        <p><em>Chart visualization would be implemented here in a full application</em></p>
    </div>

    <div class="footer">
        <p>Travel Planner Admin Report - Confidential</p>
    </div>
</body>
</html>
