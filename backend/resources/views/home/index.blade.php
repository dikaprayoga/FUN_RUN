@extends('layouts.app')

@section('title', 'SMAKZIE Fun Run 2026 - Cianjur')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-slate-900 via-sky-950 to-slate-900 text-white overflow-hidden py-20 lg:py-28">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:24px_24px]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-sky-500/20 border border-sky-400/30 text-sky-300 text-xs font-bold uppercase tracking-wider backdrop-blur-md">
                    <i class="fa-solid fa-fire text-orange-400"></i>
                    Pendaftaran Resmi Dibuka
                </div>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight">
                    SMAKZIE <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-orange-400">FUN RUN 2026</span>
                </h1>

                <p class="text-slate-300 text-sm sm:text-base max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Rayakan semangat kebugaran dan kebersamaan di lintasan lari paling ikonik di Cianjur. Dapatkan pengalaman lari tak terlupakan bersama ribuan runner lainnya!
                </p>

                <!-- Event Details Badges -->
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2 text-xs">
                    <div class="flex items-center gap-2 bg-white/10 border border-white/10 px-4 py-2.5 rounded-2xl backdrop-blur-md">
                        <i class="fa-regular fa-calendar text-sky-400 text-base"></i>
                        <div class="text-left">
                            <span class="text-slate-400 block text-[10px]">TANGGAL RACE</span>
                            <span class="font-bold text-white">{{ $event ? $event->event_date->isoFormat('dddd, D MMMM Y') : 'Minggu, 18 Oktober 2026' }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 bg-white/10 border border-white/10 px-4 py-2.5 rounded-2xl backdrop-blur-md">
                        <i class="fa-solid fa-location-dot text-orange-400 text-base"></i>
                        <div class="text-left">
                            <span class="text-slate-400 block text-[10px]">LOKASI START/FINISH</span>
                            <span class="font-bold text-white">{{ $event->location ?? 'Kampus SMKN 1 Cianjur' }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 bg-white/10 border border-white/10 px-4 py-2.5 rounded-2xl backdrop-blur-md">
                        <i class="fa-regular fa-clock text-emerald-400 text-base"></i>
                        <div class="text-left">
                            <span class="text-slate-400 block text-[10px]">FLAG OFF</span>
                            <span class="font-bold text-white">{{ $event->start_time ?? '06:00 WIB' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action CTA -->
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-4">
                    <a href="#categories" class="px-8 py-4 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-black text-sm rounded-2xl shadow-xl shadow-orange-500/25 hover:shadow-orange-500/40 transition transform hover:-translate-y-0.5 flex items-center gap-2">
                        <span>DAFTAR LARI SEKARANG</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    
                    @auth
                        <a href="{{ route('participant.tickets') }}" class="px-6 py-4 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm rounded-2xl backdrop-blur-md transition flex items-center gap-2">
                            <i class="fa-solid fa-ticket text-sky-400"></i>
                            <span>Lihat Tiket Saya</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-4 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm rounded-2xl backdrop-blur-md transition flex items-center gap-2">
                            <i class="fa-solid fa-user text-sky-400"></i>
                            <span>Masuk / Pendaftar</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Hero Right Card -->
            <div class="lg:col-span-5">
                <div class="bg-gradient-to-b from-white/15 to-white/5 border border-white/20 rounded-3xl p-6 sm:p-8 backdrop-blur-xl shadow-2xl space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-white/10">
                        <span class="text-xs font-bold uppercase tracking-wider text-sky-300">Status Registrasi</span>
                        <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-xs font-bold flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            Online & Live
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div class="bg-white/5 p-4 rounded-2xl border border-white/10">
                            <div class="text-2xl sm:text-3xl font-black text-white">1.500</div>
                            <div class="text-[10px] text-slate-300 uppercase tracking-wider font-semibold mt-1">Total Slot Peserta</div>
                        </div>
                        <div class="bg-white/5 p-4 rounded-2xl border border-white/10">
                            <div class="text-2xl sm:text-3xl font-black text-orange-400">3</div>
                            <div class="text-[10px] text-slate-300 uppercase tracking-wider font-semibold mt-1">Kategori Lomba</div>
                        </div>
                    </div>

                    <div class="space-y-3 pt-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-300 flex items-center gap-2">
                            <i class="fa-solid fa-gift text-sky-400"></i>
                            Benefit Peserta (Race Pack):
                        </p>
                        <div class="grid grid-cols-2 gap-2 text-xs text-slate-200">
                            <div class="flex items-center gap-2 bg-white/5 p-2 rounded-xl border border-white/5">
                                <i class="fa-solid fa-shirt text-sky-400"></i>
                                <span>Jersey Eksklusif</span>
                            </div>
                            <div class="flex items-center gap-2 bg-white/5 p-2 rounded-xl border border-white/5">
                                <i class="fa-solid fa-medal text-amber-400"></i>
                                <span>Medali Finisher Logam</span>
                            </div>
                            <div class="flex items-center gap-2 bg-white/5 p-2 rounded-xl border border-white/5">
                                <i class="fa-solid fa-qrcode text-emerald-400"></i>
                                <span>BIB Nomor + Timing</span>
                            </div>
                            <div class="flex items-center gap-2 bg-white/5 p-2 rounded-xl border border-white/5">
                                <i class="fa-solid fa-bottle-water text-cyan-400"></i>
                                <span>Refreshment & Buah</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section id="categories" class="py-20 bg-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-extrabold uppercase tracking-widest text-sky-600 bg-sky-100 px-3 py-1 rounded-full">Pilihan Jarak</span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 mt-3 tracking-tight">Pilih Kategori Lari Anda</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-2">Daftar secara individu atau daftarkan beberapa runner sekaligus dalam satu formulir pendaftaran.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @if($event && $event->categories->count() > 0)
                @foreach($event->categories as $cat)
                    @php
                        $percentage = $cat->quota > 0 ? min(100, round((($cat->quota - $cat->remaining_quota) / $cat->quota) * 100)) : 0;
                        $isSoldOut = $cat->remaining_quota <= 0;
                    @endphp
                    <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-lg hover:shadow-xl transition-all duration-300 flex flex-col justify-between relative group hover:-translate-y-1">
                        @if($cat->distance_km >= 21)
                            <div class="absolute -top-3 right-8 bg-gradient-to-r from-orange-500 to-amber-500 text-white text-[10px] font-black uppercase tracking-wider px-3 py-1 rounded-full shadow-md">
                                Half Marathon
                            </div>
                        @endif

                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-2xl {{ $cat->distance_km <= 5 ? 'bg-sky-100 text-sky-600' : ($cat->distance_km <= 10 ? 'bg-orange-100 text-orange-600' : 'bg-purple-100 text-purple-600') }} flex items-center justify-center text-xl font-black">
                                    <i class="fa-solid fa-person-running"></i>
                                </div>
                                <span class="text-3xl font-black text-slate-900">{{ $cat->distance_km }}K</span>
                            </div>

                            <h3 class="text-xl font-black text-slate-900 tracking-tight">{{ $cat->name }}</h3>
                            <p class="text-slate-500 text-xs mt-1">{{ $cat->description ?: 'Rute steril aspal Cianjur dengan pengawalan resmi.' }}</p>

                            <div class="mt-6 pt-6 border-t border-slate-100">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Biaya Pendaftaran</span>
                                <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-0.5">
                                    Rp {{ number_format($cat->price, 0, ',', '.') }}
                                    <span class="text-xs font-medium text-slate-400">/ orang</span>
                                </div>
                            </div>

                            <!-- Quota Progress -->
                            <div class="mt-6 space-y-1.5">
                                <div class="flex justify-between text-xs font-semibold">
                                    <span class="text-slate-500">Sisa Kuota:</span>
                                    <span class="{{ $isSoldOut ? 'text-red-600 font-bold' : 'text-slate-800 font-bold' }}">
                                        {{ $isSoldOut ? 'HABIS (Sold Out)' : $cat->remaining_quota . ' slot tersisa' }}
                                    </span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                    <div class="h-2.5 rounded-full {{ $isSoldOut ? 'bg-red-500' : ($percentage > 80 ? 'bg-orange-500' : 'bg-sky-500') }}" style="width: {{ $percentage }}%"></div>
                                </div>
                                <div class="text-[10px] text-slate-400 text-right">{{ $percentage }}% terisi</div>
                            </div>

                            <!-- Entitlements -->
                            <div class="mt-6 space-y-2">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Fasilitas Termasuk:</div>
                                <ul class="text-xs space-y-2 text-slate-600">
                                    <li class="flex items-center gap-2">
                                        <i class="fa-solid fa-check text-emerald-500"></i>
                                        <span>Jersey Lari Exclusive Kategori {{ $cat->distance_km }}K</span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <i class="fa-solid fa-check text-emerald-500"></i>
                                        <span>Medali Finisher Logam (Semua Finisher)</span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <i class="fa-solid fa-check text-emerald-500"></i>
                                        <span>Nomor Dada BIB (Prefix: {{ $cat->bib_prefix }})</span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <i class="fa-solid fa-check text-emerald-500"></i>
                                        <span>E-Tiket dengan QR Code unik & PDF</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="mt-8">
                            @if($isSoldOut)
                                <button disabled class="w-full py-3.5 bg-slate-200 text-slate-400 font-bold text-xs rounded-2xl cursor-not-allowed">
                                    Kuota Penuh
                                </button>
                            @else
                                <a href="{{ route('participant.register_run', ['category_id' => $cat->id]) }}" class="block text-center w-full py-3.5 bg-gradient-to-r from-sky-600 to-sky-700 hover:from-sky-700 hover:to-sky-800 text-white font-bold text-xs rounded-2xl shadow-md shadow-sky-500/20 transition transform hover:-translate-y-0.5">
                                    Daftar Kategori Ini
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-slate-200 text-slate-500 text-xs">
                    Belum ada kategori aktif. Silakan hubungi admin.
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Race Pack Collection Section -->
<section id="rpc" class="py-20 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <span class="text-xs font-extrabold uppercase tracking-widest text-orange-600 bg-orange-100 px-3 py-1 rounded-full">Informasi Pengambilan</span>
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">Race Pack Collection (RPC)</h2>
                <p class="text-slate-600 text-xs sm:text-sm leading-relaxed">
                    Pengambilan perlengkapan lari (Jersey, BIB, Goodie Bag) dilakukan sebelum hari perlombaan. Pastikan Anda membawa kartu identitas (KTP/SIM/Paspor) serta QR Code E-Tiket dari aplikasi atau unduhan PDF.
                </p>

                <div class="space-y-4 pt-2">
                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center shrink-0 text-base">
                            <i class="fa-regular fa-calendar-check"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Jadwal Pengambilan</h4>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $event->rpc_date_start ? $event->rpc_date_start->format('d M Y') : '16 Oktober 2026' }} - {{ $event->rpc_date_end ? $event->rpc_date_end->format('d M Y') : '17 Oktober 2026' }} &bull; Pukul 10:00 - 20:00 WIB</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center shrink-0 text-base">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Lokasi Penukaran</h4>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $event->rpc_location ?? 'Kampus SMKN 1 Cianjur (SMAKZIE)' }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 text-base">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Mekanisme Pengambilan</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Tunjukkan QR Code E-Tiket dari layar HP atau cetak PDF ke panitia di meja registrasi. 1 QR code mewakili 1 race pack.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visual Info Card -->
            <div class="bg-gradient-to-tr from-sky-900 to-slate-900 rounded-3xl p-8 sm:p-10 text-white shadow-xl space-y-6">
                <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-sky-400 text-xl font-black">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-2xl font-black tracking-tight">Siap Untuk Berlari Bersama Ribuan Runner?</h3>
                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                    Jangan sampai kehabisan kuota! Segera pilih kategori lari favorit Anda dan amankan slot BIB hari ini.
                </p>
                <div class="pt-2">
                    <a href="{{ route('participant.register_run') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-orange-500 hover:bg-orange-600 text-white font-black text-xs rounded-2xl shadow-lg transition">
                        <span>DAFTAR SEKARANG</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
