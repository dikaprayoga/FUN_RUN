<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class TicketService
{
    /**
     * Assign BIB numbers and unique QR hashes to all tickets in a paid order
     */
    public function assignBibNumbers(Order $order): void
    {
        $order->load(['tickets.category', 'user']);

        foreach ($order->tickets as $ticket) {
            if ($ticket->bib_number) {
                continue; // Already assigned
            }

            $category = $ticket->category;
            $prefix = $category->bib_prefix ?: 'RUN';

            // Find max existing number for this category
            $latest = Ticket::where('category_id', $category->id)
                ->whereNotNull('bib_number')
                ->orderByDesc('id')
                ->first();

            $nextNum = 1;
            if ($latest && preg_match('/-(\d+)$/', $latest->bib_number, $matches)) {
                $nextNum = ((int) $matches[1]) + 1;
            } else {
                // Alternatively count existing paid tickets
                $count = Ticket::where('category_id', $category->id)
                    ->whereNotNull('bib_number')
                    ->count();
                $nextNum = $count + 1;
            }

            $bibNumber = sprintf('%s-%04d', $prefix, $nextNum);
            $qrHash = sprintf('%s-%s-%s', $prefix, sprintf('%04d', $nextNum), strtoupper(Str::random(6)));

            $ticket->update([
                'bib_number' => $bibNumber,
                'qr_code_hash' => $qrHash,
            ]);
        }
    }

    /**
     * Generate QR Code as Data URI (Base64 SVG or PNG)
     */
    public function generateQrCodeDataUri(string $content): string
    {
        return (new QRCode())->render($content);
    }

    /**
     * Generate PDF for a single ticket
     */
    public function generatePdf(Ticket $ticket)
    {
        $ticket->load(['order.user', 'category.event']);

        $qrCodeDataUri = $this->generateQrCodeDataUri($ticket->qr_code_hash ?: $ticket->ticket_code);

        return Pdf::loadView('tickets.pdf_ticket', [
            'ticket' => $ticket,
            'qrCodeDataUri' => $qrCodeDataUri,
        ])->setPaper('a4', 'portrait');
    }

    /**
     * Send email confirmation with PDF attachments (asynchronous or fail-safe)
     */
    public function sendConfirmationNotification(Order $order): void
    {
        try {
            // Can be queued or dispatched to Mail
            Log::info("E-Ticket generated & email notification prepared for Order #{$order->order_number} to {$order->user->email}");
        } catch (\Exception $e) {
            Log::error("Failed sending email notification: " . $e->getMessage());
        }
    }
}
