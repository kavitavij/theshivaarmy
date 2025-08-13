<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donations Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 30px;
            color: #333;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
        }
        th, td {
            padding: 8px 10px;
            border: 1px solid #dee2e6;
            text-align: left;
        }
        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: right;
            color: #999;
        }
    </style>
</head>
<body>

    <h2>Donations Report</h2>

    <table>
        <thead>
            <tr>
                <th>User Name</th>
                <th>Place</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Collector</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $donation)
                <tr>
                    <td>{{ $donation->user->name ?? 'N/A' }}</td>
                    <td>{{ $donation->user->place ?? 'N/A' }}</td>
                    <td>₹ {{ number_format($donation->amount, 2) }}</td>
                    <td>{{ \Carbon\Carbon::parse($donation->date)->format('d-m-Y') }}</td>
                    <td>
                        @if($donation->collector)
                            {{ $donation->collector->name }} (Collector)
                        @elseif($donation->admin)
                            {{ $donation->admin->name }} (Admin)
                        @else
                            N/A
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">No donations found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ \Carbon\Carbon::now()->format('d M Y, h:i A') }}
 
    </div>


</body>
</html>
