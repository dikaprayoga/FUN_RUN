@extends('layouts.app')

@section('title', 'Tiket Saya - SMAKZIE Fun Run 2026')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Tiket Lari Saya</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola nomor BIB, unduh e-tiket resmi (PDF), dan pantau status Race Pack</p>
        </div>
        <div>
            <a href="{{ route('participant.register_run') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-bold text-xs rounded-xl shadow-md shadow-orange-500/20 transition">
                <i class="fa-solid fa-plus"></i>
                <span>Daftar Lari Lagi</span>
            </a>
        </div>
    </div>

    <!-- Pending Orders Alert / Card (if any) -->
    @if(isset($pendingOrders) && $pendingOrders->count() > 0)
        <div class="mb-8 space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-amber-700 flex items-center gap-2">
                <i class="fa-solid fa-clock"></i>
                Pesanan Menunggu Pembayaran ({{ $pendingOrders->count() }})
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($pendingOrders as $order)
                    <div class="bg-amber-50/70 border border-amber-200 rounded-3xl p-5 flex flex-col justify-between">
                        <div class="flex items-start justify-between">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-amber-600">ID Pesanan</span>
                                <div class="font-black text-slate-900 text-sm">{{ $order->order_number }}</div>
                                <div class="text-[11px] text-slate-500 mt-1">{{ $order->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB &bull; {{ $order->tickets->count() }} Pelari</div>
                            </div>
                            <span class="text-xs font-bold bg-amber-200 text-amber-900 px-2.5 py-1 rounded-full">Menunggu Bayar</span>
                        </div>

                        <div class="mt-4 pt-3 border-t border-amber-200/60 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-slate-400 uppercase font-semibold">Total Tagihan</span>
                                <div class="text-base font-black text-slate-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                            </div>
                            <a href="{{ route('payment.mock', $order->order_number) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center gap-1.5">
                                <span>Bayar Sekarang</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Paid Active Tickets List -->
    <div>
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-ticket text-sky-600"></i>
            E-Tiket & Nomor BIB Resmi Terbit ({{ $tickets->count() }})
        </h2>

        @if($tickets->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($tickets as $t)
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-md hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col justify-between group">
                        <!-- Top BIB Strip -->
                        <div class="p-6 bg-gradient-to-r from-slate-900 to-sky-950 text-white relative">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ $t->category->distance_km >= 21 ? 'bg-orange-500 text-white' : ($t->category->distance_km >= 10 ? 'bg-amber-400 text-slate-950' : 'bg-sky-400 text-slate-950') }}">
                                    {{ $t->category->name }}
                                </span>
                                <span class="text-[11px] font-bold text-slate-300">
                                    {{ $t->category->distance_km }} KM
                                </span>
                            </div>

                            <div class="mt-4 flex items-baseline justify-between">
                                <div>
                                    <span class="text-[10px] text-sky-300 font-bold uppercase tracking-widest block">Nomor BIB Dada</span>
                                    <div class="text-3xl font-black tracking-widest text-white font-mono">
                                        {{ $t->bib_number ?: 'PROSES' }}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $t->ticket_code }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Ticket Body -->
                        <div class="p-6 space-y-4 flex-1">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Nama Peserta</span>
                                <h3 class="text-base font-black text-slate-900 leading-tight">{{ $t->runner_name }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $t->runner_email }} &bull; {{ $t->runner_phone }}</p>
                            </div>

                            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100 text-xs">
                                <div class="bg-slate-50 p-2 rounded-xl">
                                    <span class="text-[10px] text-slate-400 font-semibold block">Jersey</span>
                                    <span class="font-bold text-slate-800">Size {{ $t->jersey_size }}</span>
                                </div>
                                <div class="bg-slate-50 p-2 rounded-xl">
                                    <span class="text-[10px] text-slate-400 font-semibold block">Gol. Darah</span>
                                    <span class="font-bold text-slate-800">Tipe {{ $t->blood_type }}</span>
                                </div>
                            </div>

                            <!-- Operational Status -->
                            <div class="pt-2 border-t border-slate-100 space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Race Pack:</span>
                                    @if($t->is_race_pack_collected)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                                            <i class="fa-solid fa-check"></i> Sudah Diambil
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200">
                                            <i class="fa-regular fa-clock"></i> Belum Diambil
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Check-in Lomba:</span>
                                    @if($t->is_checked_in)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                                            <i class="fa-solid fa-person-running"></i> Masuk Arena
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">
                                            Belum Check-In
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Ticket Footer Buttons -->
                        <div class="p-4 bg-slate-50 border-t border-slate-100 grid grid-cols-2 gap-2">
                            <a href="{{ route('participant.ticket_detail', $t->id) }}" class="text-center py-2.5 px-3 bg-white hover:bg-sky-50 text-sky-700 font-bold text-xs rounded-xl border border-slate-200 transition flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-qrcode text-sky-500"></i>
                                <span>Lihat QR</span>
                            </a>
                            <a href="{{ url('/api/tickets/' . $t->id . '/download-pdf') }}" target="_blank" class="text-center py-2.5 px-3 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-sm transition flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-download"></i>
                                <span>Unduh PDF</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/80 max-w-lg mx-auto space-y-4 shadow-sm">
                <div class="w-16 h-16 rounded-3xl bg-sky-50 text-sky-600 flex items-center justify-center text-2xl mx-auto">
                    <i class="fa-solid fa-ticket-simple"></i>
                </div>
                <h3 class="text-lg font-black text-slate-900">Belum Ada Tiket Lari Aktif</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Anda belum memiliki nomor BIB aktif. Pilih kategori lari sekarang dan dapatkan slot resmi SMAKZIE Fun Run 2026.
                </p>
                <div class="pt-2">
                    <a href="{{ route('participant.register_run') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-sky-600 to-sky-700 hover:from-sky-700 hover:to-sky-800 text-white font-bold text-xs rounded-xl shadow-md shadow-sky-500/20 transition">
                        <i class="fa-solid fa-person-running"></i>
                        <span>Daftar Kategori Lari Sekarang</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
