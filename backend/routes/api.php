<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentWebhookController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

// Public Endpoints
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/event/active', [EventController::class, 'activeEvent']);

// Payment Webhooks & Testing
Route::match(['get', 'post'], '/payment/webhook', [PaymentWebhookController::class, 'handleMidtransWebhook']);
Route::post('/payment/simulate-success/{orderNumber}', [PaymentWebhookController::class, 'simulateSuccess']);
Route::get('/tickets/{id}/download-pdf', [TicketController::class, 'downloadPdf']);

// Protected Endpoints (Bearer Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Orders & Registration Checkout
    Route::post('/orders/checkout', [OrderController::class, 'checkout']);
    Route::get('/orders', [OrderController::class, 'myOrders']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);

    // E-Tickets
    Route::get('/tickets', [TicketController::class, 'myTickets']);
    Route::get('/tickets/{id}', [TicketController::class, 'show']);

    // Field Staff Scanner Endpoints
    Route::post('/scan/verify', [\App\Http\Controllers\Admin\ScanController::class, 'verify']);
    Route::post('/scan/race-pack/{id}', [\App\Http\Controllers\Admin\ScanController::class, 'markRacePack']);
    Route::post('/scan/checkin/{id}', [\App\Http\Controllers\Admin\ScanController::class, 'markCheckIn']);
});
