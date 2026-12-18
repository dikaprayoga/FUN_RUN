<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    protected MidtransService $midtransService;
    protected TicketService $ticketService;

    public function __construct(MidtransService $midtransService, TicketService $ticketService)
    {
        $this->midtransService = $midtransService;
        $this->ticketService = $ticketService;
    }

    public function handleMidtransWebhook(Request $request): JsonResponse
    {
        // Support GET requests for browser health check & dashboard verification
        if ($request->isMethod('get')) {
            return response()->json([
                'status' => 'active',
                'message' => 'SMAKZIE FUN RUN 2026 - Midtrans Payment Webhook Endpoint siap menerima notifikasi.',
                'server_time' => now()->toIso8601String(),
            ], 200);
        }

        $payload = $request->all();
        Log::info('Midtrans Webhook Received: ', $payload);

        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? 'midtrans';

        if (! $orderId) {
            return response()->json([
                'status' => 'success',
                'message' => 'Notification endpoint reached (empty or test ping)',
            ], 200);
        }

        $order = Order::where('order_number', $orderId)->first();
        if (! $order) {
            Log::warning("Midtrans Webhook: Order not found for {$orderId}");
            return response()->json([
                'status' => 'ignored',
                'message' => "Order {$orderId} not found, webhook acknowledged",
            ], 200);
        }

        // Verify signature if provided
        if ($signatureKey && env('MIDTRANS_SERVER_KEY') && ! str_contains(env('MIDTRANS_SERVER_KEY'), 'DEMO_TEST_KEY')) {
            $isValid = $this->midtransService->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey);
            if (! $isValid) {
                Log::warning("Midtrans Webhook: Invalid Signature for Order {$orderId}");
                return response()->json(['message' => 'Invalid signature'], 403);
            }
        }

        // Process status
        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $this->markOrderAsPaid($order, $paymentType);
            }
        } elseif ($transactionStatus === 'settlement') {
            $this->markOrderAsPaid($order, $paymentType);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $order->update(['payment_status' => 'failed']);
        } elseif ($transactionStatus === 'pending') {
            $order->update(['payment_status' => 'pending']);
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Simulate successful payment (ideal for demo/local test without live gateway)
     */
    public function simulateSuccess(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        if ($order->payment_status === 'paid') {
            if (! $request->wantsJson() && ! $request->isJson() && ! $request->ajax()) {
                return redirect()->route('participant.tickets')->with('success', 'Pesanan ini sudah berstatus lunas. E-tiket Anda sudah siap!');
            }

            return response()->json([
                'success' => true,
                'message' => 'Pesanan sudah berstatus lunas.',
                'data' => $order->load(['tickets.category']),
            ]);
        }

        $this->markOrderAsPaid($order, 'simulated_qris');

        if (! $request->wantsJson() && ! $request->isJson() && ! $request->ajax()) {
            return redirect()->route('participant.tickets')->with('success', 'Simulasi pembayaran sukses! Tiket & nomor BIB resmi Anda berhasil diterbitkan.');
        }

        return response()->json([
            'success' => true,
            'message' => 'Simulasi pembayaran sukses! Tiket & BIB berhasil digenerate.',
            'data' => $order->load(['tickets.category']),
        ]);
    }

    protected function markOrderAsPaid(Order $order, string $paymentType): void
    {
        $order->update([
            'payment_status' => 'paid',
            'payment_type' => $paymentType,
            'paid_at' => now(),
        ]);

        // Auto assign BIB numbers and QR hashes
        $this->ticketService->assignBibNumbers($order);

        // Send email notification
        $this->ticketService->sendConfirmationNotification($order);
    }
}
