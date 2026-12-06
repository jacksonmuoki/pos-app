<?php

namespace App\Services;

use App\Support\CompanySettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class PaymentService
{
    private string $baseUrl = 'https://backend.payhero.co.ke';

    public function startStk(
        int $orderId,
        int $userId,
        string $phone,
        int $amount,
        string $staffName
    ): array {
        $credentials = CompanySettings::payhero();

        if (
            ! $credentials ||
            ! CompanySettings::get('mpesa_enabled', '0')
        ) {
            return $this->failure(
                'M-Pesa is not enabled or PayHero credentials are incomplete.'
            );
        }

        if ($amount < 1) {
            return $this->failure('Enter a valid M-Pesa amount.');
        }

        $phone = $this->normalizePhone($phone);

        if (! $phone) {
            return $this->failure('Enter a valid Kenyan M-Pesa phone number.');
        }

        $callbackBaseUrl = rtrim(
            (string) config('services.payhero.callback_base_url'),
            '/'
        );

        if (! str_starts_with($callbackBaseUrl, 'https://')) {
            return $this->failure(
                'PayHero requires a valid public HTTPS callback URL. Check PAYHERO_CALLBACK_BASE_URL in your .env file.'
            );
        }

        $paymentId = null;

        try {
            // Generate a unique callback token for this tenant.
            $callbackToken = CompanySettings::get('payhero_callback_token');

            if (! $callbackToken) {
                $callbackToken = Str::random(64);

                CompanySettings::put(
                    'payhero_callback_token',
                    $callbackToken
                );
            }

            $externalReference = 'POS-' .
                $orderId . '-' .
                Str::upper(Str::random(10));

            // Create the pending payment before contacting PayHero.
            $paymentId = DB::transaction(function () use (
                $orderId,
                $userId,
                $phone,
                $amount,
                $externalReference
            ) {
                $order = DB::table('orders')
                    ->where('id', $orderId)
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $order ||
                    ! in_array($order->status, ['open', 'pending'], true)
                ) {
                    throw new RuntimeException(
                        'This order is no longer open for payment.'
                    );
                }

                $pending = DB::table('payments')
                    ->where('order_id', $orderId)
                    ->where('payment_method', 'mpesa')
                    ->whereIn('status', ['pending', 'unknown'])
                    ->exists();

                if ($pending) {
                    throw new RuntimeException(
                        'An M-Pesa payment is already awaiting confirmation.'
                    );
                }

                $paid = (float) DB::table('payments')
                    ->where('order_id', $orderId)
                    ->where('status', 'success')
                    ->sum('amount');

                $remaining = max(
                    0,
                    (float) $order->total - $paid
                );

                if ($amount > $remaining) {
                    throw new RuntimeException(
                        'M-Pesa amount cannot exceed the remaining balance of ' .
                        CompanySettings::money($remaining)
                    );
                }

                $data = [
                    'order_id' => $orderId,
                    'payment_method' => 'mpesa',
                    'amount' => $amount,
                    'status' => 'pending',
                    'external_reference' => $externalReference,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (Schema::hasColumn('payments', 'phone_number')) {
                    $data['phone_number'] = $phone;
                } elseif (Schema::hasColumn('payments', 'phone')) {
                    $data['phone'] = $phone;
                }

                if (Schema::hasColumn('payments', 'user_id')) {
                    $data['user_id'] = $userId;
                }

                return DB::table('payments')->insertGetId($data);
            });

            $callbackUrl = $callbackBaseUrl . '/payhero/callback?token='
                . urlencode($callbackToken);

            // Initiate the STK push.
            $response = Http::withBasicAuth(
                $credentials['username'],
                $credentials['password']
            )
                ->acceptJson()
                ->asJson()
                ->timeout(30)
                ->post($this->baseUrl . '/api/v2/payments', [
                    'amount' => $amount,
                    'phone_number' => $phone,
                    'channel_id' => (int) $credentials['channel_id'],
                    'provider' => 'm-pesa',
                    'external_reference' => $externalReference,
                    'customer_name' => $staffName,
                    'callback_url' => $callbackUrl,
                ]);

            $body = $response->json();

            if (! is_array($body)) {
                $body = [];
            }

            if (! $response->successful() || empty($body['success'])) {

                // Extract PayHero's error from common response formats.
                $providerError = $body['error_message']
                    ?? $body['message']
                    ?? $body['error']
                    ?? null;

                if (is_array($providerError)) {
                    $providerError = json_encode($providerError);
                }

                // Some APIs return validation errors under invalid_arguments.
                if (
                    (! is_string($providerError) || trim($providerError) === '')
                    && ! empty($body['invalid_arguments'])
                ) {
                    $providerError = collect($body['invalid_arguments'])
                        ->map(function ($item) {
                            if (is_array($item)) {
                                return $item['message']
                                    ?? $item['field']
                                    ?? 'Invalid request field';
                            }

                            return (string) $item;
                        })
                        ->implode('; ');
                }

                // Also check the common errors array.
                if (
                    (! is_string($providerError) || trim($providerError) === '')
                    && ! empty($body['errors'])
                ) {
                    $providerError = json_encode($body['errors']);
                }

                // If the response is not JSON, inspect its plain-text body.
                if (
                    (! is_string($providerError) || trim($providerError) === '')
                    && trim($response->body()) !== ''
                ) {
                    $providerError = Str::limit(
                        trim(strip_tags($response->body())),
                        180
                    );
                }

                $providerError = is_string($providerError)
                    && trim($providerError) !== ''
                        ? Str::limit($providerError, 180)
                        : 'PayHero returned HTTP '
                            . $response->status()
                            . ' without a readable error description.';

                $failureMessage = 'PayHero HTTP '
                    . $response->status()
                    . ': '
                    . $providerError;

                DB::table('payments')
                    ->where('id', $paymentId)
                    ->update([
                        'status' => 'failed',
                        'response_message' => Str::limit(
                            $failureMessage,
                            250
                        ),
                        'updated_at' => now(),
                    ]);

                return $this->failure($failureMessage);
            }

            $update = [
                'response_message' =>
                    'STK prompt queued. Awaiting customer confirmation.',
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('payments', 'payhero_reference')) {
                $update['payhero_reference'] = $body['reference'] ?? null;
            }

            if (Schema::hasColumn('payments', 'checkout_request_id')) {
                $update['checkout_request_id'] =
                    $body['CheckoutRequestID'] ?? null;
            }

            DB::table('payments')
                ->where('id', $paymentId)
                ->update($update);

            return [
                'ok' => true,
                'settled' => false,
                'message' =>
                    'M-Pesa prompt sent. Ask the customer to enter their PIN.',
            ];

        } catch (Throwable $e) {

            // Do not automatically retry an uncertain request.
            // PayHero may have accepted it even if our request timed out.
            if ($paymentId) {
                DB::table('payments')
                    ->where('id', $paymentId)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'unknown',
                        'response_message' =>
                            'STK request outcome is uncertain. Check transaction status.',
                        'updated_at' => now(),
                    ]);
            }

            report($e);

            return $this->failure(
                $e instanceof RuntimeException
                    ? $e->getMessage()
                    : 'Unable to initiate M-Pesa. Check the transaction status before retrying.'
            );
        }
    }

    /**
     * Process PayHero callback.
     */
    public function handleCallback(array $payload): array
    {
        $data = $payload['response'] ?? $payload;

        if (! is_array($data)) {
            return [
                'ok' => false,
                'message' => 'Invalid callback payload.',
            ];
        }

        $externalReference = $data['ExternalReference']
            ?? $data['external_reference']
            ?? null;

        $checkoutId = $data['CheckoutRequestID']
            ?? $data['checkout_request_id']
            ?? null;

        $resultCode = $data['ResultCode']
            ?? $data['result_code']
            ?? null;

        $statusText = strtolower(
            (string) ($data['Status'] ?? $data['status'] ?? '')
        );

        $successful =
            (string) $resultCode === '0' ||
            in_array($statusText, ['success', 'successful'], true);

        $failed = ! $successful && (
            in_array(
                $statusText,
                ['failed', 'cancelled', 'canceled', 'rejected', 'expired', 'timeout'],
                true
            ) ||
            (
                $resultCode !== null &&
                (string) $resultCode !== ''
            )
        );

        if (! $externalReference && ! $checkoutId) {
            return [
                'ok' => false,
                'message' => 'Callback has no payment reference.',
            ];
        }

        return DB::transaction(function () use (
            $data,
            $payload,
            $externalReference,
            $checkoutId,
            $successful,
            $failed
        ) {
            $query = DB::table('payments');

            if ($externalReference) {
                $query->where(
                    'external_reference',
                    $externalReference
                );
            }

            if (
                $checkoutId &&
                Schema::hasColumn('payments', 'checkout_request_id')
            ) {
                if ($externalReference) {
                    $query->where(
                        'checkout_request_id',
                        $checkoutId
                    );
                } else {
                    $query->where(
                        'checkout_request_id',
                        $checkoutId
                    );
                }
            }

            $payment = $query->lockForUpdate()->first();

            // If matching both identifiers failed, do not accept a
            // different payment merely because its checkout ID matches.
            if (! $payment) {
                return [
                    'ok' => false,
                    'message' => 'Payment reference was not found or did not match.',
                ];
            }

            // Idempotency: never process a successful payment twice.
            if ($payment->status === 'success') {
                return [
                    'ok' => true,
                    'message' => 'Payment was already processed.',
                ];
            }

            $callbackAmount = (float) (
                $data['Amount'] ?? $data['amount'] ?? 0
            );

            if (
                $successful &&
                abs($callbackAmount - (float) $payment->amount) > 0.001
            ) {
                DB::table('payments')
                    ->where('id', $payment->id)
                    ->update([
                        'status' => 'review',
                        'response_message' =>
                            'Callback amount does not match the initiated payment.',
                        'updated_at' => now(),
                    ]);

                return [
                    'ok' => false,
                    'message' => 'Payment amount mismatch.',
                ];
            }

            $update = [
                'updated_at' => now(),
                'response_message' => (string) (
                    $data['ResultDesc']
                    ?? $data['result_desc']
                    ?? 'PayHero callback received.'
                ),
            ];

            if (Schema::hasColumn('payments', 'raw_callback')) {
                $update['raw_callback'] = json_encode($payload);
            }

            if (Schema::hasColumn('payments', 'mpesa_receipt')) {
                $update['mpesa_receipt'] =
                    $data['MpesaReceiptNumber']
                    ?? $data['mpesa_receipt_number']
                    ?? null;
            }

            if ($successful) {
                $update['status'] = 'success';

                if (Schema::hasColumn('payments', 'paid_at')) {
                    $update['paid_at'] = now();
                }
            } elseif ($failed) {
                $update['status'] = 'failed';
            } else {
                $update['status'] = 'pending';
            }

            DB::table('payments')
                ->where('id', $payment->id)
                ->update($update);

            if ($successful) {
                $this->settleIfFullyPaid((int) $payment->order_id);
            }

            return [
                'ok' => true,
                'message' => 'Callback processed.',
            ];
        });
    }

    /**
     * Settle order when successful payments cover its total.
     */
    private function settleIfFullyPaid(int $orderId): void
    {
        $order = DB::table('orders')
            ->where('id', $orderId)
            ->lockForUpdate()
            ->first();

        if (! $order || $order->status === 'cancelled') {
            return;
        }

        $paid = (float) DB::table('payments')
            ->where('order_id', $orderId)
            ->where('status', 'success')
            ->sum('amount');

        if ($paid < (float) $order->total) {
            return;
        }

        if ($order->status !== 'paid') {
            $methods = DB::table('payments')
                ->where('order_id', $orderId)
                ->where('status', 'success')
                ->distinct()
                ->pluck('payment_method')
                ->all();

            $method = count($methods) > 1
                ? 'split'
                : ($methods[0] ?? 'mpesa');

            $orderUpdate = [
                'status' => 'paid',
                'payment_method' => $method,
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('orders', 'paid_at')) {
                $orderUpdate['paid_at'] = now();
            }

            if (Schema::hasColumn('orders', 'change_due')) {
                $orderUpdate['change_due'] = max(
                    0,
                    $paid - (float) $order->total
                );
            }

            DB::table('orders')
                ->where('id', $orderId)
                ->update($orderUpdate);
        }

        // Check column existence before reading it.
        if (! Schema::hasColumn('orders', 'stock_deducted_at')) {
            throw new RuntimeException(
                'The orders.stock_deducted_at column is missing. Run tenant migrations first.'
            );
        }

        $order = DB::table('orders')
            ->where('id', $orderId)
            ->lockForUpdate()
            ->first();

        if (! $order->stock_deducted_at) {
            $this->deductStockOnce($orderId);
        }
    }

    /**
     * Deduct stock exactly once per order.
     */
    private function deductStockOnce(int $orderId): void
    {
        $order = DB::table('orders')
            ->where('id', $orderId)
            ->lockForUpdate()
            ->first();

        if (! $order || $order->stock_deducted_at) {
            return;
        }

        $items = DB::table('order_items')
            ->where('order_id', $orderId)
            ->select(
                'product_id',
                DB::raw('SUM(qty) as quantity')
            )
            ->groupBy('product_id')
            ->get();

        foreach ($items as $item) {
            if (! $item->product_id) {
                continue;
            }

            $product = DB::table('products')
                ->where('id', $item->product_id)
                ->lockForUpdate()
                ->first();

            if (! $product) {
                throw new RuntimeException(
                    'A product on order #' . $orderId . ' no longer exists.'
                );
            }

            if (! Schema::hasColumn('products', 'stock')) {
                throw new RuntimeException(
                    'The products.stock column does not exist.'
                );
            }

            $tracksStock = ! property_exists($product, 'track_stock')
                || (bool) $product->track_stock;

            if (! $tracksStock) {
                continue;
            }

            $before = (float) $product->stock;
            $quantity = (float) $item->quantity;

            if ($before < $quantity) {
                throw new RuntimeException(
                    'Insufficient stock while settling order #' . $orderId
                );
            }

            $after = $before - $quantity;

            DB::table('products')
                ->where('id', $product->id)
                ->update([
                    'stock' => $after,
                    'updated_at' => now(),
                ]);

            $adjustment = [
                'product_id' => $product->id,
                'change' => -$quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'reason' => 'sale',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('stock_adjustments', 'user_id')) {
                $adjustment['user_id'] = $order->user_id;
            }

            if (Schema::hasColumn('stock_adjustments', 'note')) {
                $adjustment['note'] =
                    'Stock deducted for order #' . $orderId;
            } elseif (Schema::hasColumn('stock_adjustments', 'notes')) {
                $adjustment['notes'] =
                    'Stock deducted for order #' . $orderId;
            }

            DB::table('stock_adjustments')->insert($adjustment);
        }

        DB::table('orders')
            ->where('id', $orderId)
            ->update([
                'stock_deducted_at' => now(),
                'updated_at' => now(),
            ]);
    }

    /**
     * Normalize Kenyan phone numbers to international format.
     */
    private function normalizePhone(string $phone): ?string
    {
        $phone = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        } elseif (
            str_starts_with($phone, '7') ||
            str_starts_with($phone, '1')
        ) {
            $phone = '254' . $phone;
        }

        return preg_match('/^254[17]\d{8}$/', $phone)
            ? '+' . $phone
            : null;
    }

    private function failure(string $message): array
    {
        return [
            'ok' => false,
            'settled' => false,
            'message' => $message,
        ];
    }
}
