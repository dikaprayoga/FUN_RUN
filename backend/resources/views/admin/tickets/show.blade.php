@extends('layouts.admin')

@section('title', 'Detail Tiket - ' . ($ticket->bib_number ?: $ticket->ticket_code))
@section('page-title', 'Detail Peserta & Tiket')

@section('content')
<div class="space-y-6 max-w-5xl">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.tickets.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Peserta</span>
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ url('/api/tickets/' . $ticket->id . '/download-pdf') }}" target="_blank" 
               class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center gap-2">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Unduh PDF E-Tiket</span>
            </a>
        </div>
    </div>

    <!-- Main Detail Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Left: BIB Banner Card -->
        <div class="bg-gradient-to-br from-sky-600 to-slate-900 rounded-2xl p-6 text-white text-center shadow-lg">
            <span class="inline-block bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-4">
                {{ $ticket->category->name }} ({{ $ticket->category->distance_km }} KM)
            </span>
            <p class="text-xs uppercase tracking-widest text-sky-200">Nomor Dada (BIB)</p>
            <h2 class="text-5xl font-black font-mono tracking-wider text-amber-300 my-2">
                {{ $ticket->bib_number ?: 'BELUM TERBIT' }}
            </h2>
            <h3 class="text-xl font-bold uppercase">{{ $ticket->runner_name }}</h3>
            <p class="text-xs text-sky-200 mt-1">Kode: {{ $ticket->ticket_code }}</p>

            <div class="mt-6 pt-6 border-t border-white/20 grid grid-cols-2 gap-4 text-center">
                <div class="bg-white/10 rounded-xl p-3">
                    <span class="block text-[10px] uppercase text-sky-200">Jersey</span>
                    <span class="text-2xl font-black">{{ $ticket->jersey_size }}</span>
                </div>
                <div class="bg-white/10 rounded-xl p-3">
                    <span class="block text-[10px] uppercase text-sky-200">Gol. Darah</span>
                    <span class="text-2xl font-black text-red-300">{{ $ticket->blood_type }}</span>
                </div>
            </div>
        </div>

        <!-- Right: Full Data Table (2 cols) -->
        <div class="md:col-span-2 space-y-6">
            <!-- Runner Biodata Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-user text-sky-600"></i>
                    <span>Informasi Pelari & Medis</span>
                </h3>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px]">Nama Lengkap</dt>
                        <dd class="font-bold text-slate-900 text-sm mt-0.5">{{ $ticket->runner_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px]">No. Identitas (NIK / KTP)</dt>
                        <dd class="font-bold text-slate-900 font-mono text-sm mt-0.5">{{ $ticket->runner_id_card }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px]">Email Pelari</dt>
                        <dd class="font-medium text-slate-800 mt-0.5">{{ $ticket->runner_email }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px]">No. Telepon / WhatsApp</dt>
                        <dd class="font-medium text-slate-800 mt-0.5">{{ $ticket->runner_phone }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px]">Nama Kontak Darurat</dt>
                        <dd class="font-bold text-slate-800 mt-0.5">{{ $ticket->emergency_contact_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-400 font-semibold uppercase text-[10px]">Nomor Kontak Darurat</dt>
                        <dd class="font-bold text-slate-800 mt-0.5">{{ $ticket->emergency_contact_phone }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Operational & Order Status Card -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-clipboard-check text-emerald-600"></i>
                    <span>Status Operasional & Transaksi</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-slate-500 font-semibold block uppercase text-[10px]">Status Bayar</span>
                        <span class="font-bold text-emerald-600 text-sm block mt-1 uppercase">{{ $ticket->order->payment_status ?? 'UNPAID' }}</span>
                        <span class="text-[11px] text-slate-400">Order: {{ $ticket->order->order_number ?? '-' }}</span>
                    </div>

                    <div class="p-4 rounded-xl {{ $ticket->is_race_pack_collected ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-orange-50 border-orange-200 text-orange-800' }}">
                        <span class="font-semibold block uppercase text-[10px]">Pengambilan Race Pack</span>
                        <span class="font-bold text-sm block mt-1">{{ $ticket->is_race_pack_collected ? 'SUDAH DIAMBIL' : 'BELUM DIAMBIL' }}</span>
                        @if($ticket->is_race_pack_collected)
                            <span class="text-[10px] block mt-0.5">{{ $ticket->race_pack_collected_at->format('d M Y H:i') }}</span>
                        @endif
                    </div>

                    <div class="p-4 rounded-xl {{ $ticket->is_checked_in ? 'bg-purple-50 border-purple-200 text-purple-800' : 'bg-slate-50 border-slate-200 text-slate-700' }}">
                        <span class="font-semibold block uppercase text-[10px]">Check-in Hari H</span>
                        <span class="font-bold text-sm block mt-1">{{ $ticket->is_checked_in ? 'SUDAH HADIR' : 'BELUM CHECK-IN' }}</span>
                        @if($ticket->is_checked_in)
                            <span class="text-[10px] block mt-0.5">{{ $ticket->checked_in_at->format('d M Y H:i') }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
