<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Ticket;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'participants' => 'required|array|min:1',
            'participants.*.category_id' => 'required|exists:categories,id',
            'participants.*.runner_name' => 'required|string|max:255',
            'participants.*.runner_id_card' => 'required|string|max:50',
            'participants.*.runner_email' => 'required|email|max:255',
            'participants.*.runner_phone' => 'required|string|max:25',
            'participants.*.emergency_contact_name' => 'required|string|max:255',
            'participants.*.emergency_contact_phone' => 'required|string|max:25',
            'participants.*.blood_type' => 'required|in:A,B,AB,O,UNKNOWN',
            'participants.*.jersey_size' => 'required|in:XS,S,M,L,XL,XXL,3XL',
            'notes' => 'nullable|string',
        ]);

        $user = $request->user();

        // Calculate total and check quota
        $totalAmount = 0;
        $categoryCounts = [];

        foreach ($validated['participants'] as $p) {
            $catId = $p['category_id'];
            $categoryCounts[$catId] = ($categoryCounts[$catId] ?? 0) + 1;
        }

        foreach ($categoryCounts as $catId => $requestedCount) {
            $category = Category::findOrFail($catId);
            if ($category->remaining_quota < $requestedCount) {
                return response()->json([
                    'success' => false,
                    'message' => "Kuota untuk kategori {$category->name} tidak mencukupi (sisa: {$category->remaining_quota}).",
                ], 422);
            }
            $totalAmount += ($category->price * $requestedCount);
        }

        // Create Order & Tickets in database transaction
        $order = DB::transaction(function () use ($user, $validated, $totalAmount) {
            $orderNumber = 'RUN-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $orderNumber,
                'total_amount' => $totalAmount,
                'payment_status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['participants'] as $p) {
                $category = Category::find($p['category_id']);
                $ticketCode = 'TKT-' . $category->bib_prefix . '-' . strtoupper(Str::random(8));
                $qrHash = 'NFR-' . strtoupper(Str::random(12));

                Ticket::create([
                    'order_id' => $order->id,
                    'category_id' => $p['category_id'],
                    'ticket_code' => $ticketCode,
                    'qr_code_hash' => $qrHash,
                    'runner_name' => $p['runner_name'],
                    'runner_id_card' => $p['runner_id_card'],
                    'runner_email' => $p['runner_email'],
                    'runner_phone' => $p['runner_phone'],
                    'emergency_contact_name' => $p['emergency_contact_name'],
                    'emergency_contact_phone' => $p['emergency_contact_phone'],
                    'blood_type' => $p['blood_type'],
                    'jersey_size' => $p['jersey_size'],
                ]);
            }

            return $order;
        });

        // Request Snap Token
        $snapData = $this->midtransService->createSnapTransaction($order);
        $order->update([
            'snap_token' => $snapData['token'],
            'snap_redirect_url' => $snapData['redirect_url'],
        ]);

        $order->load(['tickets.category']);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.',
            'data' => [
                'order' => $order,
                'snap_token' => $snapData['token'],
                'snap_redirect_url' => $snapData['redirect_url'],
                'is_mock_payment' => $snapData['is_mock'],
            ],
        ], 201);
    }

    public function myOrders(Request $request): JsonResponse
    {
        $orders = Order::with(['tickets.category'])
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }

    public function show(Request $request, $id): JsonResponse
    {
        $order = Order::with(['tickets.category'])
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $order,
        ]);
    }
}
