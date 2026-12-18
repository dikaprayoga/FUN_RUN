@extends('layouts.admin')

@section('title', 'Dashboard Overview')
@section('page-title', 'Ringkasan & Analitik Event')

@section('content')
<div class="space-y-6">
    <!-- Active Event Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-sky-900 to-slate-900 p-8 text-white shadow-xl">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 bg-sky-500/20 text-sky-300 text-xs font-semibold px-3 py-1 rounded-full border border-sky-400/30 uppercase tracking-wider mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Event Aktif
                </div>
                <h1 class="text-2xl lg:text-3xl font-black tracking-tight">{{ $event->title ?? 'SMAKZIE FUN RUN 2026' }}</h1>
                <p class="text-sm text-slate-300 mt-2 flex flex-wrap items-center gap-4">
                    <span><i class="fa-regular fa-calendar text-sky-400 mr-1.5"></i> {{ \Carbon\Carbon::parse($event->event_date)->isoFormat('dddd, D MMMM Y') }}</span>
                    <span><i class="fa-regular fa-clock text-sky-400 mr-1.5"></i> {{ $event->start_time }}</span>
                    <span><i class="fa-solid fa-location-dot text-sky-400 mr-1.5"></i> {{ $event->location }}</span>
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.scan.index') }}" class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-bold text-sm px-5 py-3 rounded-xl shadow-lg shadow-orange-500/30 transition transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-qrcode text-lg"></i>
                    <span>Buka Scanner Kamera</span>
                </a>
            </div>
        </div>
        <!-- Decorative bg circle -->
        <div class="absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-sky-500/10 blur-3xl pointer-events-none"></div>
    </div>

    <!-- Stat Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Participants -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Peserta Lunas</p>
                <h3 class="text-3xl font-black text-slate-900 mt-1">{{ number_format($totalPaidTickets) }}</h3>
                <span class="text-xs text-emerald-600 font-semibold flex items-center gap-1 mt-1">
                    <i class="fa-solid fa-circle-check"></i> Tiket Terbit
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Pendapatan</p>
                <h3 class="text-2xl font-black text-emerald-600 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                <span class="text-xs text-slate-500 font-semibold flex items-center gap-1 mt-1">
                    <i class="fa-solid fa-credit-card"></i> Midtrans & Sim
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
        </div>

        <!-- Race Pack Collected -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Race Pack Diambil</p>
                <h3 class="text-3xl font-black text-orange-600 mt-1">{{ number_format($racePacksCollected) }} <span class="text-sm font-normal text-slate-500">/ {{ $totalPaidTickets }}</span></h3>
                <span class="text-xs text-slate-500 font-semibold flex items-center gap-1 mt-1">
                    <i class="fa-solid fa-shirt"></i> Paket Lomba
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-box-open"></i>
            </div>
        </div>

        <!-- Check-in Hari H -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Check-in Hari-H</p>
                <h3 class="text-3xl font-black text-purple-600 mt-1">{{ number_format($checkedInCount) }} <span class="text-sm font-normal text-slate-500">/ {{ $totalPaidTickets }}</span></h3>
                <span class="text-xs text-slate-500 font-semibold flex items-center gap-1 mt-1">
                    <i class="fa-solid fa-flag-checkered"></i> Kehadiran Pelari
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-person-running"></i>
            </div>
        </div>
    </div>

    <!-- Category Quota Bars -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-gauge-high text-sky-600"></i>
                <span>Status Kuota Kategori Jarak</span>
            </h3>
            <a href="{{ route('admin.event.edit') }}" class="text-xs text-sky-600 hover:text-sky-800 font-semibold">
                Ubah Kuota & Harga &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($categories as $cat)
                @php
                    $sold = $cat->tickets_count;
                    $pct = $cat->quota > 0 ? min(100, round(($sold / $cat->quota) * 100)) : 0;
                @endphp
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-bold text-slate-900 text-sm">{{ $cat->name }} ({{ $cat->distance_km }}K)</span>
                        <span class="text-xs font-bold text-sky-700 bg-sky-100 px-2.5 py-0.5 rounded-full">{{ $cat->bib_prefix }}</span>
                    </div>
                    <div class="flex items-baseline justify-between text-xs text-slate-600 mb-2">
                        <span>Terjual: <strong>{{ $sold }}</strong></span>
                        <span>Kuota: <strong>{{ $cat->quota }}</strong> (Sisa {{ max(0, $cat->quota - $sold) }})</span>
                    </div>
                    <!-- Progress Bar -->
                    <div class="w-full bg-slate-200 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-gradient-to-r from-sky-500 to-orange-500 h-2.5 rounded-full" style="width: {{ $pct }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-slate-500 mt-2">
                        <span>Harga: Rp {{ number_format($cat->price, 0, ',', '.') }}</span>
                        <span class="font-bold {{ $pct >= 90 ? 'text-red-500' : 'text-slate-700' }}">{{ $pct }}% Terisi</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Tickets & Recent Orders (2 Columns) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Tickets Table -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-ticket text-orange-500"></i>
                    <span>Tiket Terbit Terbaru</span>
                </h3>
                <a href="{{ route('admin.tickets.index') }}" class="text-xs text-sky-600 hover:text-sky-800 font-semibold">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 uppercase">
                            <th class="py-2.5 px-3">BIB</th>
                            <th class="py-2.5 px-3">Nama Pelari</th>
                            <th class="py-2.5 px-3">Kategori</th>
                            <th class="py-2.5 px-3 text-center">Jersey</th>
                            <th class="py-2.5 px-3 text-center">Race Pack</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentTickets as $t)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-3 font-mono font-bold text-sky-700">{{ $t->bib_number ?: '-' }}</td>
                                <td class="py-2.5 px-3 font-medium text-slate-900">{{ $t->runner_name }}</td>
                                <td class="py-2.5 px-3 text-slate-600">{{ $t->category->name }}</td>
                                <td class="py-2.5 px-3 text-center font-bold text-slate-700">{{ $t->jersey_size }}</td>
                                <td class="py-2.5 px-3 text-center">
                                    @if($t->is_race_pack_collected)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            Sudah
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-100 text-orange-800">
                                            Belum
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-slate-400">Belum ada tiket terbit.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-emerald-500"></i>
                    <span>Transaksi Terakhir</span>
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 uppercase">
                            <th class="py-2.5 px-3">No. Order</th>
                            <th class="py-2.5 px-3">Pemesan</th>
                            <th class="py-2.5 px-3">Total</th>
                            <th class="py-2.5 px-3 text-center">Status</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentOrders as $o)
                            <tr class="hover:bg-slate-50">
                                <td class="py-2.5 px-3 font-mono text-slate-700">{{ $o->order_number }}</td>
                                <td class="py-2.5 px-3 font-medium text-slate-900">{{ $o->user->name ?? 'User' }}</td>
                                <td class="py-2.5 px-3 font-bold text-slate-800">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                                <td class="py-2.5 px-3 text-center">
                                    @if($o->payment_status === 'paid')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Lunas</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Pending</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-right">
                                    @if($o->payment_status !== 'paid')
                                        <form action="{{ url('/api/payment/simulate-success/' . $o->order_number) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-[11px] text-sky-600 hover:text-sky-800 font-bold bg-sky-50 px-2 py-1 rounded border border-sky-200" title="Simulasi Bayar">
                                                Bayar Sim
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-400">&check;</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-slate-400">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
