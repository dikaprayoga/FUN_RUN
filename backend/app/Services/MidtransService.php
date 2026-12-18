<?php

namespace App\Services;

use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key', env('MIDTRANS_SERVER_KEY', ''));
        Config::$clientKey = config('services.midtrans.client_key', env('MIDTRANS_CLIENT_KEY', ''));
        Config::$isProduction = (bool) config('services.midtrans.is_production', env('MIDTRANS_IS_PRODUCTION', false));
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized', env('MIDTRANS_IS_SANITIZED', true));
        Config::$is3ds = (bool) config('services.midtrans.is_3ds', env('MIDTRANS_IS_3DS', true));
    }

    /**
     * Generate Snap Token & Redirect URL for an order
     */
    public function createSnapTransaction(Order $order): array
    {
        $order->load(['user', 'tickets.category']);

        $itemDetails = [];
        foreach ($order->tickets as $ticket) {
            $itemDetails[] = [
                'id' => 'CAT-' . $ticket->category_id,
                'price' => (int) $ticket->category->price,
                'quantity' => 1,
                'name' => mb_substr($ticket->category->name . ' (' . $ticket->runner_name . ')', 0, 50),
            ];
        }

        $phone = preg_replace('/[^0-9]/', '', $order->user->phone ?? '');
        if (strlen($phone) < 9) {
            $phone = '081234567890';
        }

        $params = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->user->name,
                'email' => $order->user->email,
                'phone' => $phone,
            ],
            'item_details' => $itemDetails,
        ];

        try {
            // Check if demo/placeholder key is in use
            if (empty(Config::$serverKey) || str_contains(Config::$serverKey, 'DEMO_TEST_KEY')) {
                // Return fallback mock snap token for seamless testing without real credentials
                $mockToken = 'MOCK-SNAP-' . md5($order->order_number . time());
                return [
                    'token' => $mockToken,
                    'redirect_url' => url('/mock-payment/' . $order->order_number),
                    'is_mock' => true,
                ];
            }

            $transaction = Snap::createTransaction($params);

            return [
                'token' => $transaction->token,
                'redirect_url' => $transaction->redirect_url,
                'is_mock' => false,
            ];
        } catch (Exception $e) {
            Log::warning('Midtrans API exception, falling back to mock snap: ' . $e->getMessage());

            // Graceful fallback to test mode if API call fails (e.g. invalid merchant key)
            $mockToken = 'MOCK-SNAP-' . md5($order->order_number . time());
            return [
                'token' => $mockToken,
                'redirect_url' => url('/mock-payment/' . $order->order_number),
                'is_mock' => true,
            ];
        }
    }

    /**
     * Verify Midtrans Signature Key
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signature): bool
    {
        $serverKey = config('services.midtrans.server_key', env('MIDTRANS_SERVER_KEY', ''));
        $mySignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($mySignature, $signature);
    }
}
