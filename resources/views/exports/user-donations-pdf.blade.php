<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>User Donations Report</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #333;
            margin: 30px;
        }

        h2 {
            font-size: 20px;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        h4 {
            font-size: 14px;
            font-weight: normal;
            margin: 0;
            margin-bottom: 15px;
            color: #555;
        }

        .report-header {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px 10px;
            text-align: left;
        }

        th {
            background-color: #f8f9fa;
            color: #2c3e50;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #fdfdfd;
        }

        tr:hover td {
            background-color: #f1f1f1;
        }

        .footer {
            margin-top: 30px;
            font-size: 11px;
            text-align: right;
            color: #888;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }

        .text-center {
            text-align: center;
        }

        .amount {
            color: #000000;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="report-header">
        <h2>Donations Report</h2>
        <h4>
            <strong>
                Name: {{ $user->name }} <br>
                Place: {{ $user->place }}
            </strong> <br>
            @if($from && $to)
            From {{ \Carbon\Carbon::parse($from)->format('d M Y') }}
            to {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
            @elseif($from)
            From {{ \Carbon\Carbon::parse($from)->format('d M Y') }}
            @elseif($to)
            Up to {{ \Carbon\Carbon::parse($to)->format('d M Y') }}
            @else
            All Donations
            @endif
        </h4>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Collector</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $index => $donation)
            <tr class="amount">
                <td>{{ $index + 1 }}</td>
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
                <td colspan="4" class="text-center">No donations found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ now()->format('d M Y, h:i A') }}
    </div>

</body>

</html>