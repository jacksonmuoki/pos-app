<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Sales Export</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            font-size: 9px;
        }

        h1 {
            font-size: 19px;
            margin: 0 0 5px;
            color: #166534;
        }

        .meta {
            color: #64748b;
            margin-bottom: 15px;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #166534;
            color: #fff;
            text-align: left;
            padding: 7px 6px;
            font-size: 8px;
        }

        td {
            border-bottom: 1px solid #e5e7eb;
            padding: 6px;
            vertical-align: top;
        }

        tr:nth-child(even) td {
            background: #f8fafc;
        }

        .number {
            text-align: right;
            white-space: nowrap;
        }

        .total {
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }
    </style>
</head>

<body>

    <h1>Sales Management Report</h1>

    <div class="meta">

        Generated:
        {{ $generatedAt->format('d M Y H:i') }}

        @if(!empty($filters['from']) || !empty($filters['to']))
            &nbsp; | &nbsp;

            Period:
            {{ $filters['from'] ?? 'Beginning' }}
            to
            {{ $filters['to'] ?? 'Today' }}
        @else
            &nbsp; | &nbsp; Period: All time
        @endif

        @if(!empty($filters['status']))
            &nbsp; | &nbsp;
            Status: {{ ucfirst($filters['status']) }}
        @endif

        @if(!empty($filters['user_id']))
            &nbsp; | &nbsp;
            Cashier ID: {{ $filters['user_id'] }}
        @endif

        @if(!empty($filters['method']))
            &nbsp; | &nbsp;
            Method: {{ strtoupper($filters['method']) }}
        @endif

        <br>

        Records: {{ number_format($orders->count()) }}

    </div>

    <table>

        <thead>
            <tr>
                <th>Receipt</th>
                <th>Date &amp; Time</th>
                <th>Cashier</th>
                <th>Customer</th>
                <th>Status</th>
                <th class="number">Subtotal</th>
                <th class="number">Discount</th>
                <th class="number">Tax</th>
                <th class="number">Total</th>
            </tr>
        </thead>

        <tbody>

            @forelse($orders as $order)

                <tr>
                    <td>{{ $order->receipt_no }}</td>

                    <td>
                        {{ $order->created_at?->format('d M Y H:i') ?? '-' }}
                    </td>

                    <td>
                        {{ $order->user->name ?? '-' }}
                    </td>

                    <td>
                        {{ $order->customer->name ?? 'Walk-in Customer' }}
                    </td>

                    <td>
                        {{ ucfirst($order->status ?? 'pending') }}
                    </td>

                    <td class="number">
                        {{ number_format((float) $order->subtotal, 2) }}
                    </td>

                    <td class="number">
                        {{ number_format((float) $order->discount, 2) }}
                    </td>

                    <td class="number">
                        {{ number_format((float) $order->tax, 2) }}
                    </td>

                    <td class="number total">
                        {{ number_format((float) $order->total, 2) }}
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="9" class="empty">
                        No sales match the selected filters.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</body>
</html>