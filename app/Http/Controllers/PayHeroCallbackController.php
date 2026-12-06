<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use App\Support\CompanySettings;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PayHeroCallbackController extends Controller
{
    public function handle(Request $request, PaymentService $payments): JsonResponse
    {
        $configuredToken = (string) CompanySettings::get('payhero_callback_token', '');
        $providedToken = (string) $request->query('token', '');

        if (
            $configuredToken === ''
            || $providedToken === ''
            || ! hash_equals($configuredToken, $providedToken)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized callback.',
            ], 403);
        }

        $payload = $request->json()->all();

        if (! is_array($payload) || empty($payload)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid callback payload.',
            ], 400);
        }

        $result = $payments->handleCallback($payload);

        return response()->json([
            'success' => (bool) ($result['ok'] ?? false),
            'message' => $result['message'] ?? 'Callback received.',
        ], ($result['ok'] ?? false) ? 200 : 422);
    }
}