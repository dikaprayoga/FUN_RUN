<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScanController extends Controller
{
    public function index()
    {
        return view('admin.scan.index');
    }

    public function verify(Request $request): JsonResponse
    {
        $code = trim($request->input('code', ''));

        if (empty($code)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan masukkan atau pindai kode QR / BIB.',
            ], 422);
        }

        $ticket = Ticket::with(['category.event', 'order.user'])
            ->where('qr_code_hash', $code)
            ->orWhere('bib_number', $code)
            ->orWhere('ticket_code', $code)
            ->first();

        if (! $ticket) {
            return response()->json([
                'success' => false,
                'message' => "Tiket dengan kode '{$code}' tidak ditemukan!",
            ], 404);
        }

        // Check if order is paid
        $isPaid = ($ticket->order && $ticket->order->payment_status === 'paid');

        return response()->json([
            'success' => true,
            'is_paid' => $isPaid,
            'ticket' => [
                'id' => $ticket->id,
                'ticket_code' => $ticket->ticket_code,
                'bib_number' => $ticket->bib_number ?: 'BELUM TERBIT',
                'runner_name' => $ticket->runner_name,
                'runner_id_card' => $ticket->runner_id_card,
                'runner_phone' => $ticket->runner_phone,
                'runner_email' => $ticket->runner_email,
                'emergency_contact' => $ticket->emergency_contact_name . ' (' . $ticket->emergency_contact_phone . ')',
                'blood_type' => $ticket->blood_type,
                'jersey_size' => $ticket->jersey_size,
                'category_name' => $ticket->category->name ?? '-',
                'distance_km' => $ticket->category->distance_km ?? 0,
                'is_race_pack_collected' => (bool) $ticket->is_race_pack_collected,
                'race_pack_collected_at' => $ticket->race_pack_collected_at ? $ticket->race_pack_collected_at->format('d M Y H:i') : null,
                'race_pack_admin_name' => $ticket->race_pack_admin_name,
                'is_checked_in' => (bool) $ticket->is_checked_in,
                'checked_in_at' => $ticket->checked_in_at ? $ticket->checked_in_at->format('d M Y H:i') : null,
                'check_in_admin_name' => $ticket->check_in_admin_name,
                'payment_status' => $ticket->order->payment_status ?? 'unpaid',
            ],
        ]);
    }

    public function markRacePack(Request $request, $id): JsonResponse
    {
        $ticket = Ticket::findOrFail($id);

        if ($ticket->is_race_pack_collected) {
            return response()->json([
                'success' => false,
                'message' => 'Race pack untuk peserta ini sudah pernah diambil sebelumnya pada ' . $ticket->race_pack_collected_at->format('d M Y H:i') . ' oleh ' . ($ticket->race_pack_admin_name ?: 'Petugas') . '.',
            ], 422);
        }

        $ticket->update([
            'is_race_pack_collected' => true,
            'race_pack_collected_at' => now(),
            'race_pack_admin_name' => Auth::user()->name ?? 'Admin',
        ]);

        return response()->json([
            'success' => true,
            'message' => "Race Pack berhasil diserahkan kepada {$ticket->runner_name} (Jersey: {$ticket->jersey_size}).",
            'data' => $ticket,
        ]);
    }

    public function markCheckIn(Request $request, $id): JsonResponse
    {
        $ticket = Ticket::findOrFail($id);

        if ($ticket->is_checked_in) {
            return response()->json([
                'success' => false,
                'message' => 'Peserta sudah check-in pada ' . $ticket->checked_in_at->format('d M Y H:i') . '.',
            ], 422);
        }

        $ticket->update([
            'is_checked_in' => true,
            'checked_in_at' => now(),
            'check_in_admin_name' => Auth::user()->name ?? 'Admin',
        ]);

        return response()->json([
            'success' => true,
            'message' => "Check-in berhasil! Selamat berlari kepada {$ticket->runner_name} (BIB: {$ticket->bib_number}).",
            'data' => $ticket,
        ]);
    }
}
