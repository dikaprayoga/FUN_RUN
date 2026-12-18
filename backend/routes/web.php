<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ScanController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Api\TicketController as ApiTicketController;
use App\Http\Controllers\Web\AuthController as WebAuthController;
use App\Http\Controllers\Web\HomeController;
use App\Models\Order;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public & Landing Page Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Authentication Routes (Participants & Admins)
|--------------------------------------------------------------------------
*/
Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login'])->name('login.submit');
Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [WebAuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

// Direct Admin Login Route (if accessed directly)
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Participant Protected Routes (Registration & Tickets)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/register-run', [HomeController::class, 'showRegistrationForm'])->name('participant.register_run');
    Route::post('/register-run', [HomeController::class, 'submitCheckout'])->name('participant.checkout');
    Route::get('/my-tickets', [HomeController::class, 'myTickets'])->name('participant.tickets');
    Route::get('/my-tickets/{id}', [HomeController::class, 'ticketDetail'])->name('participant.ticket_detail');
    Route::get('/tickets/{id}/download-pdf', [ApiTicketController::class, 'downloadPdf'])->name('participant.ticket_pdf');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Protected for Admin Staff)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // QR Code Scanner & Operations
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan/verify', [ScanController::class, 'verify'])->name('scan.verify');
    Route::post('/scan/race-pack/{id}', [ScanController::class, 'markRacePack'])->name('scan.race_pack');
    Route::post('/scan/checkin/{id}', [ScanController::class, 'markCheckIn'])->name('scan.checkin');

    // Tickets & Participants
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/export', [AdminTicketController::class, 'exportCsv'])->name('tickets.export');
    Route::get('/tickets/{id}', [AdminTicketController::class, 'show'])->name('tickets.show');

    // Event & Categories Settings
    Route::get('/event', [EventController::class, 'edit'])->name('event.edit');
    Route::put('/event', [EventController::class, 'update'])->name('event.update');
});

/*
|--------------------------------------------------------------------------
| Payment Sandbox / Mock Simulator
|--------------------------------------------------------------------------
*/
Route::get('/mock-payment/{orderNumber}', function ($orderNumber) {
    $order = Order::with(['user', 'tickets.category'])->where('order_number', $orderNumber)->firstOrFail();
    return view('mock_payment', compact('order'));
})->name('payment.mock');
