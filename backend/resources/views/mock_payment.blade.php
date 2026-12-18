@extends('layouts.app')

@section('title', 'Simulator Pembayaran - ' . $order->order_number)

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <!-- Breadcrumb -->
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('participant.tickets') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-sky-600 transition">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Tiket Saya</span>
        </a>
        <span class="text-xs font-mono font-bold text-slate-400">Order: {{ $order->order_number }}</span>
    </div>

    @if($order->payment_status === 'paid')
        <!-- Card: Already Paid -->
        <div class="bg-white rounded-3xl p-8 border border-emerald-200 shadow-xl shadow-emerald-500/10 text-center space-y-6">
            <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-3xl flex items-center justify-center text-3xl mx-auto shadow-md shadow-emerald-500/20">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div>
                <span class="text-xs font-black uppercase tracking-widest text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
                    Pembayaran Berhasil / Lunas
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 mt-3 tracking-tight">E-Tiket & BIB Resmi Terbit!</h1>
                <p class="text-xs text-slate-500 mt-1">Pembayaran untuk order <span class="font-mono font-bold text-slate-700">{{ $order->order_number }}</span> telah diverifikasi.</p>
            </div>

            <!-- Runner BIB list -->
            <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-4 text-left space-y-3">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Nomor Dada (BIB) Peserta:</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($order->tickets as $t)
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
                            <div>
                                <span class="font-bold text-xs text-slate-900 block">{{ $t->runner_name }}</span>
                                <span class="text-[11px] text-slate-400">{{ $t->category->name }} &bull; Size {{ $t->jersey_size }}</span>
                            </div>
                            <span class="font-mono font-black text-sm text-sky-600 bg-sky-50 px-2.5 py-1 rounded-lg border border-sky-100">
                                {{ $t->bib_number ?: 'PROSES' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <a href="{{ route('participant.tickets') }}" class="py-3.5 px-4 bg-gradient-to-r from-sky-600 to-sky-700 hover:from-sky-700 hover:to-sky-800 text-white font-bold text-xs rounded-xl shadow-md shadow-sky-500/20 transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-ticket"></i>
                    <span>Buka Halaman Tiket Saya</span>
                </a>
                @if($order->tickets->count() > 0)
                    <a href="{{ url('/api/tickets/' . $order->tickets->first()->id . '/download-pdf') }}" target="_blank" class="py-3.5 px-4 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-file-pdf text-orange-400"></i>
                        <span>Unduh PDF E-Tiket</span>
                    </a>
                @endif
            </div>
        </div>

    @else
        <!-- Card: Pending Payment Simulator -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xl space-y-6" x-data="{
            isSubmitting: false,
            submitPayment() {
                this.isSubmitting = true;
                document.getElementById('paymentForm').submit();
            }
        }">
            <!-- Header -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-lg font-black">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div>
                        <h1 class="text-base font-black text-slate-900">Simulator Pembayaran Midtrans</h1>
                        <p class="text-[11px] text-slate-400">Sandbox Test Gateway &bull; SMAKZIE Fun Run 2026</p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200">
                    Menunggu Bayar
                </span>
            </div>

            <!-- Order Summary Details -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80 text-xs space-y-2.5">
                <div class="flex justify-between">
                    <span class="text-slate-500">Nomor Pesanan:</span>
                    <span class="font-mono font-bold text-slate-800">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Pemesan:</span>
                    <span class="font-bold text-slate-800">{{ $order->user->name }} ({{ $order->user->email }})</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Jumlah Peserta:</span>
                    <span class="font-bold text-slate-800">{{ $order->tickets->count() }} Pelari</span>
                </div>
                <div class="border-t border-slate-200 pt-2 flex justify-between items-baseline">
                    <span class="font-bold text-slate-700">Total Tagihan:</span>
                    <span class="text-xl font-black text-orange-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Runners List -->
            <div class="space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Rincian Pelari Terdaftar:</p>
                <div class="space-y-2">
                    @foreach($order->tickets as $t)
                        <div class="flex justify-between items-center p-3 rounded-xl bg-slate-50/70 text-xs border border-slate-200/60">
                            <div>
                                <span class="font-bold text-slate-800 block">{{ $t->runner_name }}</span>
                                <span class="text-[11px] text-slate-500">{{ $t->category->name }} ({{ $t->category->distance_km }}K) &bull; Jersey: {{ $t->jersey_size }} &bull; Gol: {{ $t->blood_type }}</span>
                            </div>
                            <span class="font-bold text-slate-700">Rp {{ number_format($t->category->price, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($order->snap_redirect_url && !str_contains($order->snap_redirect_url, 'mock-payment'))
                <!-- Official Midtrans Snap Card -->
                <div class="p-6 bg-gradient-to-r from-sky-600 to-blue-700 rounded-3xl text-white space-y-4 shadow-xl shadow-sky-500/20">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sky-200 text-xs font-bold uppercase tracking-wider">
                            <i class="fa-solid fa-credit-card"></i>
                            Pembayaran Resmi Midtrans Snap
                        </div>
                        <span class="text-[10px] font-bold bg-white/20 px-2.5 py-0.5 rounded-full text-white">Gateway Aktif</span>
                    </div>
                    <p class="text-xs text-sky-100 leading-relaxed">
                        Bayar sekarang menggunakan QRIS (GoPay/OVO/ShopeePay/BCA), Virtual Account Bank (BCA, Mandiri, BNI, BRI, Permata), atau Kartu Kredit/Debit.
                    </p>
                    <a href="{{ $order->snap_redirect_url }}" target="_blank"
                       class="w-full py-4 px-4 bg-white hover:bg-slate-100 text-sky-700 font-black text-xs rounded-xl shadow-lg transition flex items-center justify-center gap-2 group">
                        <span>BAYAR SEKARANG DI MIDTRANS SNAP</span>
                        <i class="fa-solid fa-arrow-up-right-from-square group-hover:translate-x-0.5 transition"></i>
                    </a>
                </div>
            @endif

            <!-- Simulation Action Box -->
            <div class="p-5 bg-gradient-to-br from-slate-900 to-sky-950 rounded-2xl text-white space-y-4">
                <div class="flex items-center gap-2 text-sky-400 text-xs font-bold uppercase tracking-wider">
                    <i class="fa-solid fa-bolt"></i>
                    Opsi Cepat: Simulasi Pembayaran Instan
                </div>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Karena berada di mode Sandbox/Testing, Anda dapat langsung mengonfirmasi pembayaran sukses untuk langsung menerbitkan nomor dada BIB resmi dan E-Tiket ber-QR Code.
                </p>

                <form id="paymentForm" action="{{ url('/api/payment/simulate-success/' . $order->order_number) }}" method="POST">
                    @csrf
                    <button type="button" @click="submitPayment()" :disabled="isSubmitting"
                            class="w-full py-4 px-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 disabled:opacity-50 text-white font-black text-xs rounded-xl shadow-lg shadow-emerald-500/30 transition flex items-center justify-center gap-2">
                        <template x-if="!isSubmitting">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-circle-check text-sm"></i>
                                <span>KONFIRMASI BAYAR SUKSES (QRIS / VA)</span>
                            </span>
                        </template>
                        <template x-if="isSubmitting">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-circle-notch fa-spin text-sm"></i>
                                <span>Memproses & Menerbitkan Tiket...</span>
                            </span>
                        </template>
                    </button>
                </form>

                <div class="flex items-center justify-center gap-4 text-[10px] text-slate-400 pt-1">
                    <span class="flex items-center gap-1"><i class="fa-solid fa-qrcode text-emerald-400"></i> QRIS Instan</span>
                    <span>&bull;</span>
                    <span class="flex items-center gap-1"><i class="fa-solid fa-building-columns text-sky-400"></i> Virtual Account</span>
                    <span>&bull;</span>
                    <span class="flex items-center gap-1"><i class="fa-solid fa-shield-halved text-amber-400"></i> Auto Assign BIB</span>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
