<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReceiptController extends Controller
{
    public function index(Request $request)
    {
        $receipts = Order::with(['customer', 'user'])
            ->where('status', 'paid')
            ->filter($request->except('status'))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('receipts.index', [
            'receipts' => $receipts,
        ]);
    }

    public function show(Order $order)
    {
        return view('receipts.show', $this->receiptData($order));
    }

    public function download(Request $request, Order $order)
    {
        $paper = (int) $request->query('paper', 80);

        if (!in_array($paper, [58, 80], true)) {
            $paper = 80;
        }

        $data = $this->receiptData($order);

        $items = $data['items'];
        $payments = $data['payments'];

        /*
         * Estimate receipt height dynamically.
         * This helps keep the entire receipt on one continuous PDF page.
         */
        $charactersPerLine = $paper === 58 ? 22 : 34;

        $itemLines = 0;

        foreach ($items as $item) {
            $nameLength = mb_strlen((string) $item['name']);

            $itemLines += max(
                1,
                (int) ceil($nameLength / $charactersPerLine)
            );
        }

        $paymentLines = 0;

        foreach ($payments as $payment) {
            $paymentLines += 3;

            foreach ([
                $payment['phone'] ?? null,
                $payment['external_reference'] ?? null,
                $payment['provider_reference'] ?? null,
                $payment['mpesa_receipt'] ?? null,
            ] as $detail) {
                if (!empty($detail)) {
                    $paymentLines += max(
                        1,
                        (int) ceil(
                            mb_strlen((string) $detail) / $charactersPerLine
                        )
                    );
                }
            }
        }

        /*
         * Extra space accounts for the business heading,
         * transaction details, totals, payment summary and footer.
         */
        $heightMm = 150
            + ($itemLines * 8)
            + ($paymentLines * 7)
            + ($payments->count() * 4);

        $heightMm = max(180, $heightMm);

        $width = $paper * 72 / 25.4;
        $height = $heightMm * 72 / 25.4;

        $pdf = Pdf::loadView('receipts.pdf', array_merge($data, [
            'paper' => $paper,
        ]))
            ->setPaper([0, 0, $width, $height])
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'defaultFont' => 'DejaVu Sans Mono',
            ]);

        // Preserve the existing receipt number.
        $receiptNumber = $order->receipt_no
            ?: 'receipt-' . $order->getKey();

        $filename = preg_replace(
            '/[^A-Za-z0-9._-]/',
            '-',
            (string) $receiptNumber
        );

        return $pdf->download('receipt-' . $filename . '.pdf');
    }

    /**
     * Prepare consistent receipt data from old and new POS columns.
     */
    private function receiptData(Order $order): array
    {
        $order->load([
            'items',
            'payments',
            'user',
            'customer',
        ]);

        $settings = DB::table('settings')->pluck('value', 'key');

        /*
         * Normalize order items.
         *
         * New POS columns:
         * name, qty, price
         *
         * Older columns:
         * product_name, quantity, unit_price, line_total
         */
        $items = $order->items->map(function ($item) {
            $name = $item->product_name
                ?: $item->name
                ?: 'Item';

            $quantity = (float) (
                $item->quantity
                ?? $item->qty
                ?? 0
            );

            $unitPrice = (float) (
                $item->unit_price
                ?? $item->price
                ?? 0
            );

            $lineTotal = $item->line_total !== null
                ? (float) $item->line_total
                : ($quantity * $unitPrice);

            return [
                'id' => $item->id,
                'name' => $name,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
            ];
        });

        /*
         * Normalize payment records.
         *
         * Supports both method and payment_method.
         */
        $payments = $order->payments->map(function ($payment) use ($order) {
            return [
                'id' => $payment->id,

                'method' => $payment->method
                    ?: $payment->payment_method
                    ?: $order->payment_method
                    ?: 'Unknown',

                'amount' => (float) ($payment->amount ?? 0),

                'status' => $payment->status
                    ?: 'unknown',

                'phone' => $payment->phone ?? null,

                'external_reference' =>
                    $payment->external_reference ?? null,

                'provider_reference' =>
                    $payment->provider_reference ?? null,

                'mpesa_receipt' =>
                    $payment->mpesa_receipt ?? null,

                'paid_at' => $payment->paid_at ?? null,
            ];
        });

        /*
         * Calculate subtotal from item lines when the order subtotal
         * is missing in the database.
         */
        $itemsSubtotal = (float) $items->sum('line_total');

        $subtotal = $order->subtotal !== null
            ? (float) $order->subtotal
            : $itemsSubtotal;

        $discount = (float) ($order->discount ?? 0);
        $tax = (float) ($order->tax ?? 0);
        $total = (float) ($order->total ?? 0);

        /*
         * Only successful payments count towards the amount paid.
         */
        $successfulPayments = $payments->where('status', 'success');

        $amountPaid = (float) $successfulPayments->sum('amount');

        $balance = max(0, $total - $amountPaid);

        $changeDue = (float) ($order->change_due ?? 0);

        if ($changeDue <= 0 && $amountPaid > $total) {
            $changeDue = $amountPaid - $total;
        }

        $failedPayments = $payments->where('status', 'failed');

        $pendingPayments = $payments->whereIn('status', [
            'pending',
            'processing',
        ]);

        return [
            'order' => $order,

            'companyName' => $settings->get('company_name')
                ?: 'Point of Sale',

            'currency' => $settings->get('currency')
                ?: 'KES',

            'settings' => $settings,

            'items' => $items,

            'payments' => $payments,

            'subtotal' => $subtotal,

            'discount' => $discount,

            'tax' => $tax,

            'total' => $total,

            'amountPaid' => $amountPaid,

            'balance' => $balance,

            'changeDue' => $changeDue,

            'failedPayments' => $failedPayments,

            'pendingPayments' => $pendingPayments,

            'cashier' => $order->user,

            'customer' => $order->customer,

            'tableNo' => $order->table_no,

            'orderStatus' => $order->status,
        ];
    }
}
