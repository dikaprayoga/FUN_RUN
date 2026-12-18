<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $event = Event::with('categories')->where('status', 'active')->first();

        $totalPaidTickets = Ticket::whereHas('order', function ($q) {
            $q->where('payment_status', 'paid');
        })->count();

        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');

        $racePacksCollected = Ticket::where('is_race_pack_collected', true)->count();
        $checkedInCount = Ticket::where('is_checked_in', true)->count();

        $categories = Category::withCount(['tickets' => function ($q) {
            $q->whereHas('order', function ($oq) {
                $oq->where('payment_status', 'paid');
            });
        }])->get();

        $recentOrders = Order::with(['user', 'tickets.category'])
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $recentTickets = Ticket::with(['category', 'order'])
            ->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid');
            })
            ->orderBy('id', 'desc')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'event',
            'totalPaidTickets',
            'totalRevenue',
            'racePacksCollected',
            'checkedInCount',
            'categories',
            'recentOrders',
            'recentTickets'
        ));
    }
}
