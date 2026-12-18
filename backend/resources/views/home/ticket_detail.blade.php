@extends('layouts.app')

@section('title', 'Detail E-Tiket: ' . ($ticket->bib_number ?: $ticket->ticket_code))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('participant.tickets') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-sky-600 transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Tiket Saya</span>
        </a>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-3.5 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-bold text-xs rounded-xl shadow-sm transition flex items-center gap-1.5">
                <i class="fa-solid fa-print"></i>
                <span class="hidden sm:inline">Cetak</span>
            </button>
            <a href="{{ url('/api/tickets/' . $ticket->id . '/download-pdf') }}" target="_blank" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center gap-1.5">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Unduh PDF</span>
            </a>
        </div>
    </div>

    <!-- Boarding Pass Style E-Ticket Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden">
        <!-- Ticket Header -->
        <div class="bg-gradient-to-r from-slate-900 via-sky-950 to-slate-900 p-6 sm:p-8 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-sky-400 text-xs font-black uppercase tracking-widest block">E-Tiket Resmi Peserta</span>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight mt-1">{{ $ticket->category->event->title ?? 'SMAKZIE FUN RUN 2026' }}</h1>
                <p class="text-xs text-slate-300 mt-1">
                    <i class="fa-solid fa-location-dot text-orange-400 mr-1"></i>
                    {{ $ticket->category->event->location ?? 'Kampus SMKN 1 Cianjur' }}
                </p>
            </div>
            <div class="sm:text-right">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $ticket->category->distance_km >= 21 ? 'bg-orange-500 text-white' : 'bg-sky-500 text-white' }}">
                    KATEGORI {{ $ticket->category->name }}
                </span>
                <div class="text-[11px] text-slate-400 font-mono mt-1">
                    ORDER #{{ $ticket->order->order_number ?? '-' }}
                </div>
            </div>
        </div>

        <!-- Ticket Body -->
        <div class="grid grid-cols-1 md:grid-cols-12 divide-y md:divide-y-0 md:divide-x divide-slate-200">
            <!-- Left Side: Runner Identity & Event Details -->
            <div class="md:col-span-7 p-6 sm:p-8 space-y-6">
                <!-- Large BIB Display -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 block">NOMOR DADA (BIB)</span>
                        <div class="text-3xl sm:text-4xl font-black text-slate-900 font-mono tracking-wider">
                            {{ $ticket->bib_number ?: 'PROSES' }}
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">KODE TIKET</span>
                        <span class="text-xs font-mono font-bold text-sky-700">{{ $ticket->ticket_code }}</span>
                    </div>
                </div>

                <!-- Participant Info -->
                <div class="space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Data Pelari</h3>
                    <div class="grid grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-slate-400 block text-[11px]">Nama Lengkap</span>
                            <span class="font-bold text-slate-900 text-sm">{{ $ticket->runner_name }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">NIK KTP / Paspor</span>
                            <span class="font-bold text-slate-900">{{ $ticket->runner_id_card }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Email</span>
                            <span class="font-bold text-slate-900">{{ $ticket->runner_email }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">No. Telepon / WhatsApp</span>
                            <span class="font-bold text-slate-900">{{ $ticket->runner_phone }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Ukuran Jersey</span>
                            <span class="font-bold text-slate-900">Size {{ $ticket->jersey_size }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Golongan Darah</span>
                            <span class="font-bold text-slate-900">Tipe {{ $ticket->blood_type }}</span>
                        </div>
                    </div>
                </div>

                <!-- Emergency Contact -->
                <div class="pt-4 border-t border-slate-100 text-xs">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Kontak Darurat</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-slate-400 block text-[11px]">Nama Kerabat</span>
                            <span class="font-bold text-slate-900">{{ $ticket->emergency_contact_name }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Nomor HP Darurat</span>
                            <span class="font-bold text-slate-900">{{ $ticket->emergency_contact_phone }}</span>
                        </div>
                    </div>
                </div>

                <!-- Event Schedule -->
                <div class="pt-4 border-t border-slate-100 text-xs">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Jadwal Lomba</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-slate-400 block text-[11px]">Hari & Tanggal</span>
                            <span class="font-bold text-slate-900">Minggu, 18 Oktober 2026</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Flag-Off Lari</span>
                            <span class="font-bold text-emerald-600 font-mono text-sm">06:00 WIB</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Official QR Code Pass -->
            <div class="md:col-span-5 p-6 sm:p-8 flex flex-col items-center justify-between text-center bg-slate-50/50">
                <div class="space-y-4 w-full">
                    <div class="text-[11px] font-black uppercase tracking-widest text-slate-400">
                        OFFICIAL CHECK-IN QR
                    </div>

                    <!-- High-Res QR Code -->
                    <div class="p-4 bg-white rounded-3xl border-2 border-dashed border-slate-200 inline-block shadow-sm">
                        <img src="{{ $qrCodeDataUri }}" alt="QR Code {{ $ticket->ticket_code }}" class="w-48 h-48 mx-auto">
                    </div>

                    <div>
                        <span class="text-[10px] text-slate-400 uppercase font-mono block">QR Signature Hash</span>
                        <span class="text-xs font-mono font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-md inline-block mt-0.5">
                            {{ $ticket->qr_code_hash ?: $ticket->ticket_code }}
                        </span>
                    </div>

                    <p class="text-[11px] text-slate-500 max-w-xs mx-auto leading-relaxed">
                        Tunjukkan QR Code ini ke petugas panitia saat pengambilan Race Pack & saat masuk track arena lomba.
                    </p>
                </div>

                <!-- Operational Status Box -->
                <div class="w-full pt-6 mt-6 border-t border-slate-200/80 space-y-2 text-xs text-left">
                    <div class="flex items-center justify-between p-2.5 bg-white rounded-xl border border-slate-200">
                        <span class="text-slate-600 font-medium">Race Pack:</span>
                        @if($ticket->is_race_pack_collected)
                            <span class="font-bold text-emerald-600 flex items-center gap-1">
                                <i class="fa-solid fa-circle-check"></i> Sudah Diambil
                            </span>
                        @else
                            <span class="font-bold text-amber-600 flex items-center gap-1">
                                <i class="fa-solid fa-clock"></i> Belum Diambil
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center justify-between p-2.5 bg-white rounded-xl border border-slate-200">
                        <span class="text-slate-600 font-medium">Check-In Track:</span>
                        @if($ticket->is_checked_in)
                            <span class="font-bold text-emerald-600 flex items-center gap-1">
                                <i class="fa-solid fa-circle-check"></i> Check-in OK
                            </span>
                        @else
                            <span class="font-bold text-slate-500 flex items-center gap-1">
                                <i class="fa-solid fa-circle-dot"></i> Belum Check-in
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
