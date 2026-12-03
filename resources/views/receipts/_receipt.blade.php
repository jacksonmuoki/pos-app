
<div class="receipt">
    <h3 style="text-align:center;margin:0">
        {{ $companyName }}
    </h3>

    <p style="text-align:center;margin:4px 0 12px">
        Receipt {{ $order->receipt_no }}<br>
        {{ $order->created_at?->format('d M Y H:i') }}
    </p>

    <p>
        Cashier: {{ $order->user->name ?? '-' }}<br>
        Customer: {{ $order->customer->name ?? 'Walk-in Customer' }}
    </p>

    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr>
                <th align="left">Item</th>
                <th align="center">Qty</th>
                <th align="right">Price</th>
                <th align="right">Amount</th>
            </tr>
        </thead>

        <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td align="center">
                        {{ number_format($item['quantity'], 0) }}
                    </td>
                    <td align="right">
                        {{ number_format($item['unit_price'], 2) }}
                    </td>
                    <td align="right">
                        {{ number_format($item['line_total'], 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" align="center">No items recorded.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table style="width:100%;margin-top:10px">
        <tr>
            <td>Subtotal</td>
            <td align="right">{{ number_format($subtotal, 2) }}</td>
        </tr>
        <tr>
            <td>Discount</td>
            <td align="right">-{{ number_format($discount, 2) }}</td>
        </tr>
        <tr>
            <td>Tax</td>
            <td align="right">{{ number_format($tax, 2) }}</td>
        </tr>
        <tr>
            <th align="left">Total</th>
            <th align="right">{{ number_format($total, 2) }}</th>
        </tr>
    </table>

    <p style="margin-top:12px"><strong>Payment</strong></p>

    @foreach($payments as $payment)
        <p style="margin:2px 0">
            {{ strtoupper($payment['method']) }}
            {{ number_format($payment['amount'], 2) }}
            ({{ ucfirst($payment['status']) }})

            @if($payment['provider_reference'])
                Ref: {{ $payment['provider_reference'] }}
            @endif
        </p>
    @endforeach

    <p style="text-align:right">
        Amount paid: {{ number_format($amountPaid, 2) }}
    </p>

    <p style="text-align:right">
        Balance: {{ number_format($balance, 2) }}
    </p>

    <p style="text-align:center;margin-top:16px">
        Thank you for your business.
    </p>
</div>
