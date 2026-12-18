<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    protected TicketService $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    public function myTickets(Request $request): JsonResponse
    {
        $tickets = Ticket::with(['category.event', 'order'])
            ->whereHas('order', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id)
                    ->where('payment_status', 'paid');
            })
            ->orderBy('id', 'desc')
            ->get();

        $data = $tickets->map(function ($t) {
            return [
                'id' => $t->id,
                'ticket_code' => $t->ticket_code,
                'bib_number' => $t->bib_number,
                'qr_code_hash' => $t->qr_code_hash,
                'runner_name' => $t->runner_name,
                'runner_id_card' => $t->runner_id_card,
                'runner_email' => $t->runner_email,
                'runner_phone' => $t->runner_phone,
                'emergency_contact_name' => $t->emergency_contact_name,
                'emergency_contact_phone' => $t->emergency_contact_phone,
                'blood_type' => $t->blood_type,
                'jersey_size' => $t->jersey_size,
                'is_race_pack_collected' => $t->is_race_pack_collected,
                'race_pack_collected_at' => $t->race_pack_collected_at ? $t->race_pack_collected_at->format('Y-m-d H:i') : null,
                'is_checked_in' => $t->is_checked_in,
                'checked_in_at' => $t->checked_in_at ? $t->checked_in_at->format('Y-m-d H:i') : null,
                'category' => [
                    'id' => $t->category->id,
                    'name' => $t->category->name,
                    'distance_km' => $t->category->distance_km,
                    'bib_prefix' => $t->category->bib_prefix,
                ],
                'event' => [
                    'title' => $t->category->event->title ?? 'SMAKZIE FUN RUN 2026',
                    'event_date' => $t->category->event->event_date ? $t->category->event->event_date->format('Y-m-d') : null,
                    'start_time' => $t->category->event->start_time ?? '06:00 WIB',
                    'location' => $t->category->event->location ?? 'Kampus SMKN 1 Cianjur',
                    'rpc_location' => $t->category->event->rpc_location,
                ],
                'pdf_url' => url('/api/tickets/' . $t->id . '/download-pdf'),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function show(Request $request, $id): JsonResponse
    {
        $ticket = Ticket::with(['category.event', 'order'])
            ->whereHas('order', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->where('id', $id)
            ->firstOrFail();

        $qrCodeDataUri = $this->ticketService->generateQrCodeDataUri($ticket->qr_code_hash ?: $ticket->ticket_code);

        return response()->json([
            'success' => true,
            'data' => [
                'ticket' => $ticket,
                'qr_code_data_uri' => $qrCodeDataUri,
                'pdf_url' => url('/api/tickets/' . $ticket->id . '/download-pdf'),
            ],
        ]);
    }

    public function downloadPdf($id)
    {
        $ticket = Ticket::with(['category.event', 'order.user'])->findOrFail($id);

        $pdf = $this->ticketService->generatePdf($ticket);

        $filename = 'E-Tiket-' . ($ticket->bib_number ?: $ticket->ticket_code) . '.pdf';

        return $pdf->download($filename);
    }
}
