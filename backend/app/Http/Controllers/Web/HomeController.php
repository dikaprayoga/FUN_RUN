<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Services\MidtransService;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    protected MidtransService $midtransService;
    protected TicketService $ticketService;

    public function __construct(MidtransService $midtransService, TicketService $ticketService)
    {
        $this->midtransService = $midtransService;
        $this->ticketService = $ticketService;
    }

    /**
     * Landing Page for Public & Participants
     */
    public function index()
    {
        $event = Event::with(['categories' => function ($q) {
            $q->where('is_active', true)->orderBy('price', 'asc');
        }])->where('status', 'active')->first();

        return view('home.index', compact('event'));
    }

    /**
     * Participant Web Registration Form
     */
    public function showRegistrationForm(Request $request)
    {
        $event = Event::with(['categories' => function ($q) {
            $q->where('is_active', true)->orderBy('price', 'asc');
        }])->where('status', 'active')->firstOrFail();

        $selectedCategoryId = $request->query('category_id', $event->categories->first()->id ?? null);

        return view('home.register_run', compact('event', 'selectedCategoryId'));
    }

    /**
     * Handle Web Checkout
     */
    public function submitCheckout(Request $request)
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

        $user = Auth::user();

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
                return back()->withInput()->with('error', "Kuota untuk kategori {$category->name} tidak mencukupi (sisa: {$category->remaining_quota}).");
            }
            $totalAmount += ($category->price * $requestedCount);
        }

        // Database transaction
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

        return redirect()->route('payment.mock', $order->order_number);
    }

    /**
     * Participant Web Tickets List
     */
    public function myTickets()
    {
        $user = Auth::user();
        $tickets = Ticket::with(['category.event', 'order'])
            ->whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('payment_status', 'paid');
            })
            ->orderBy('id', 'desc')
            ->get();

        $pendingOrders = Order::with(['tickets.category'])
            ->where('user_id', $user->id)
            ->where('payment_status', 'pending')
            ->orderBy('id', 'desc')
            ->get();

        return view('home.my_tickets', compact('tickets', 'pendingOrders'));
    }

    /**
     * Single Ticket Detail on Web
     */
    public function ticketDetail($id)
    {
        $user = Auth::user();
        $ticket = Ticket::with(['category.event', 'order'])
            ->whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('id', $id)
            ->firstOrFail();

        $qrCodeDataUri = $this->ticketService->generateQrCodeDataUri($ticket->qr_code_hash ?: $ticket->ticket_code);

        return view('home.ticket_detail', compact('ticket', 'qrCodeDataUri'));
    }
}
