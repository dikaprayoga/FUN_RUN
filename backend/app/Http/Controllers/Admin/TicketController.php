<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['category', 'order.user']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('runner_name', 'like', "%{$s}%")
                    ->orWhere('runner_email', 'like', "%{$s}%")
                    ->orWhere('runner_id_card', 'like', "%{$s}%")
                    ->orWhere('bib_number', 'like', "%{$s}%")
                    ->orWhere('ticket_code', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('rpc_status')) {
            if ($request->rpc_status === 'collected') {
                $query->where('is_race_pack_collected', true);
            } elseif ($request->rpc_status === 'pending') {
                $query->where('is_race_pack_collected', false);
            }
        }

        if ($request->filled('checkin_status')) {
            if ($request->checkin_status === 'checked_in') {
                $query->where('is_checked_in', true);
            } elseif ($request->checkin_status === 'pending') {
                $query->where('is_checked_in', false);
            }
        }

        $categories = Category::all();
        $tickets = $query->orderBy('id', 'desc')->paginate(20)->withQueryString();

        return view('admin.tickets.index', compact('tickets', 'categories'));
    }

    public function show($id)
    {
        $ticket = Ticket::with(['category.event', 'order.user'])->findOrFail($id);

        return view('admin.tickets.show', compact('ticket'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $fileName = 'peserta-fun-run-' . date('Y-m-d-His') . '.csv';

        $query = Ticket::with(['category', 'order.user'])->orderBy('bib_number', 'asc');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $headers = [
            'Content-type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$fileName}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');
            // Write UTF-8 BOM for Microsoft Excel
            fputs($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No. BIB',
                'Kode Tiket',
                'No. Pesanan',
                'Kategori',
                'Nama Pelari',
                'NIK / KTP',
                'Email',
                'No. HP',
                'Golongan Darah',
                'Ukuran Jersey',
                'Kontak Darurat (Nama)',
                'Kontak Darurat (No HP)',
                'Status Bayar',
                'Ambil Race Pack',
                'Waktu Ambil RPC',
                'Admin RPC',
                'Check-in Hari H',
                'Waktu Check-in',
            ]);

            $query->chunk(200, function ($tickets) use ($handle) {
                foreach ($tickets as $t) {
                    fputcsv($handle, [
                        $t->bib_number ?: '-',
                        $t->ticket_code,
                        $t->order->order_number ?? '-',
                        $t->category->name ?? '-',
                        $t->runner_name,
                        "'" . $t->runner_id_card, // prefix tick to preserve leading zeros in Excel
                        $t->runner_email,
                        "'" . $t->runner_phone,
                        $t->blood_type,
                        $t->jersey_size,
                        $t->emergency_contact_name,
                        "'" . $t->emergency_contact_phone,
                        $t->order->payment_status ?? 'pending',
                        $t->is_race_pack_collected ? 'SUDAH' : 'BELUM',
                        $t->race_pack_collected_at ? $t->race_pack_collected_at->format('Y-m-d H:i') : '-',
                        $t->race_pack_admin_name ?: '-',
                        $t->is_checked_in ? 'HADIR' : 'BELUM',
                        $t->checked_in_at ? $t->checked_in_at->format('Y-m-d H:i') : '-',
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }
}
