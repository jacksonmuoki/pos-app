
@php
    $paper = in_array((int) ($paper ?? 80), [58, 80], true)
        ? (int) $paper
        : 80;

    $cashier = $order->user->name ?? '-';
    $customerName = $order->customer->name ?? 'Walk-in Customer';
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            background: #fff;
            color: #000;
            font-family: "DejaVu Sans Mono", monospace;
            font-size: {{ $paper === 58 ? '8px' : '10px' }};
            line-height: 1.4;
        }

        .receipt {
    width: 74mm;
    max-width: 74mm;
    margin-left: 3mm;
    margin-right: 3mm;
    padding: 3mm 0;
    overflow: hidden;
}

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .business-name {
            font-size: {{ $paper === 58 ? '12px' : '15px' }};
            font-weight: bold;
            text-transform: uppercase;
            overflow-wrap: break-word;
            margin-bottom: 3px;
        }

        .receipt-title {
            font-size: 12px;
            font-weight: bold;
            margin: 7px 0;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 7px 0;
        }

        .details,
        .totals {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .details td,
        .totals td {
            padding: 2px 1px;
            vertical-align: top;
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

        .details td:first-child,
        .totals td:first-child {
            width: 43%;
            text-align: left;
        }

        .details td:last-child,
        .totals td:last-child {
            width: 57%;
            text-align: right;
        }

        .item {
            width: 100%;
            padding: 4px 0;
            border-bottom: 1px dotted #777;
            page-break-inside: avoid;
        }

        .item-name {
            width: 100%;
            font-weight: bold;
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

        .item-info {
            width: 100%;
            display: table;
            table-layout: fixed;
            margin-top: 2px;
            font-size: {{ $paper === 58 ? '7px' : '9px' }};
        }

        .item-info span {
            display: table-cell;
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

        .item-info .qty {
            width: 18%;
            text-align: left;
        }

        .item-info .price {
            width: 38%;
            text-align: center;
        }

        .item-info .amount {
            width: 44%;
            text-align: right;
        }

        .grand-total td {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding-top: 5px;
            padding-bottom: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .payment-row {
            margin: 3px 0;
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

        .footer {
            text-align: center;
            margin-top: 12px;
            font-weight: bold;
            overflow-wrap: break-word;
        }

        table,
        tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

<div class="receipt">

    <div class="center">
        <div class="business-name">{{ $companyName }}</div>

        @if($settings->get('company_phone'))
            <div>{{ $settings->get('company_phone') }}</div>
        @endif

        @if($settings->get('company_address'))
            <div>{{ $settings->get('company_address') }}</div>
        @endif

        <div class="receipt-title">SALES RECEIPT</div>
    </div>

    <div class="divider"></div>

    <table class="details">
        <tr>
            <td>Receipt No:</td>
            <td class="bold">{{ $order->receipt_no }}</td>
        </tr>
        <tr>
            <td>Date:</td>
            <td>{{ $order->created_at?->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td>Time:</td>
            <td>{{ $order->created_at?->format('h:i A') }}</td>
        </tr>
        <tr>
            <td>Cashier:</td>
            <td>{{ $cashier }}</td>
        </tr>
        <tr>
            <td>Customer:</td>
            <td>{{ $customerName }}</td>
        </tr>

        @if($tableNo)
            <tr>
                <td>Table:</td>
                <td>{{ $tableNo }}</td>
            </tr>
        @endif
    </table>

    <div class="divider"></div>

    <div class="bold">PURCHASED ITEMS</div>

    @forelse($items as $item)
        <div class="item">

            <div class="item-name">
                {{ $item['name'] }}
            </div>

            <div class="item-info">
                <span class="qty">
                    Qty: {{ number_format($item['quantity'], 0) }}
                </span>

                <span class="price">
                    {{ number_format($item['unit_price'], 2) }}
                </span>

                <span class="amount">
                    {{ number_format($item['line_total'], 2) }}
                </span>
            </div>

        </div>
    @empty
        <div class="center">No items recorded</div>
    @endforelse

    <div class="divider"></div>

    <table class="totals">
        <tr>
            <td>Subtotal</td>
            <td>{{ $currency }} {{ number_format($subtotal, 2) }}</td>
        </tr>

        @if($discount > 0)
            <tr>
                <td>Discount</td>
                <td>-{{ $currency }} {{ number_format($discount, 2) }}</td>
            </tr>
        @endif

        @if($tax > 0)
            <tr>
                <td>Tax</td>
                <td>{{ $currency }} {{ number_format($tax, 2) }}</td>
            </tr>
        @endif

        <tr class="grand-total">
            <td>TOTAL</td>
            <td>{{ $currency }} {{ number_format($total, 2) }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="bold">PAYMENT DETAILS</div>

    @forelse($payments as $payment)
        <div class="payment-row">
            {{ strtoupper($payment['method']) }}:
            {{ $currency }} {{ number_format($payment['amount'], 2) }}
            ({{ ucfirst($payment['status']) }})

            @if(!empty($payment['provider_reference']))
                <br>Reference: {{ $payment['provider_reference'] }}
            @endif

            @if(!empty($payment['mpesa_receipt']))
                <br>M-Pesa Receipt: {{ $payment['mpesa_receipt'] }}
            @endif
        </div>
    @empty
        <div>No payment records</div>
    @endforelse

    <div class="divider"></div>

    <table class="totals">
        <tr>
            <td>Amount Paid</td>
            <td>{{ $currency }} {{ number_format($amountPaid, 2) }}</td>
        </tr>

        @if($changeDue > 0)
            <tr>
                <td>Change</td>
                <td>{{ $currency }} {{ number_format($changeDue, 2) }}</td>
            </tr>
        @endif

        @if($balance > 0)
            <tr>
                <td>Balance</td>
                <td>{{ $currency }} {{ number_format($balance, 2) }}</td>
            </tr>
        @endif
    </table>

    <div class="divider"></div>

    <div class="footer">
        THANK YOU FOR SHOPPING WITH US
        <br>
        <span style="font-weight:normal">
            Please come again!
        </span>
    </div>

</div>

</body>
</html>
