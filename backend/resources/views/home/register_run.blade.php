@extends('layouts.app')

@section('title', 'Formulir Pendaftaran Lari - SMAKZIE Fun Run 2026')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="registrationApp()">
    <div class="mb-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-sky-600 transition mb-3">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Beranda</span>
        </a>
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Formulir Pendaftaran Peserta</h1>
        <p class="text-xs text-slate-500 mt-1">Lengkapi data identitas dan ukuran jersey untuk nomor BIB resmi lomba</p>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-xs space-y-1">
            <div class="font-bold flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                Mohon periksa data formulir:
            </div>
            <ul class="list-disc list-inside text-red-600">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('participant.checkout') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        @csrf

        <!-- Left Column: Participants Forms -->
        <div class="lg:col-span-8 space-y-6">
            <template x-for="(participant, index) in participants" :key="index">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-sm relative">
                    <!-- Participant Header -->
                    <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-black" x-text="index + 1"></span>
                            <div>
                                <h3 class="text-sm font-black text-slate-900" x-text="'Peserta ' + (index + 1)"></h3>
                                <p class="text-[10px] text-slate-400">Data pelari untuk penerbitan BIB & Asuransi</p>
                            </div>
                        </div>

                        <template x-if="participants.length > 1">
                            <button type="button" @click="removeParticipant(index)" class="text-xs text-red-500 hover:text-red-700 font-semibold flex items-center gap-1 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-xl transition">
                                <i class="fa-regular fa-trash-can"></i>
                                <span>Hapus</span>
                            </button>
                        </template>
                    </div>

                    <!-- Category Selection -->
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Kategori Jarak</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <template x-for="cat in categories" :key="cat.id">
                                <label class="border-2 rounded-2xl p-4 cursor-pointer transition flex flex-col justify-between"
                                       :class="participant.category_id == cat.id ? 'border-sky-600 bg-sky-50/50 shadow-sm' : 'border-slate-200 hover:border-slate-300 bg-slate-50/30'">
                                    <div class="flex items-center justify-between mb-2">
                                        <input type="radio" :name="'participants[' + index + '][category_id]'" :value="cat.id" x-model="participant.category_id" class="text-sky-600 focus:ring-sky-500">
                                        <span class="text-xs font-black text-slate-900" x-text="cat.distance_km + 'K'"></span>
                                    </div>
                                    <div>
                                        <div class="font-bold text-xs text-slate-800" x-text="cat.name"></div>
                                        <div class="text-xs font-extrabold text-orange-600 mt-1" x-text="formatRupiah(cat.price)"></div>
                                    </div>
                                </label>
                            </template>
                        </div>
                    </div>

                    <!-- Runner Information -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap (Sesuai KTP)</label>
                            <input type="text" :name="'participants[' + index + '][runner_name]'" x-model="participant.runner_name" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition"
                                placeholder="Contoh: Budi Santoso">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor NIK KTP / Paspor</label>
                            <input type="text" :name="'participants[' + index + '][runner_id_card]'" x-model="participant.runner_id_card" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition"
                                placeholder="16 digit NIK KTP">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Pelari</label>
                            <input type="email" :name="'participants[' + index + '][runner_email]'" x-model="participant.runner_email" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition"
                                placeholder="budi@example.com">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor WhatsApp Pelari</label>
                            <input type="tel" :name="'participants[' + index + '][runner_phone]'" x-model="participant.runner_phone" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition"
                                placeholder="081234567890">
                        </div>

                        <div class="sm:col-span-2 space-y-3 pt-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                    <i class="fa-solid fa-shirt text-sky-600"></i>
                                    <span>Pilihan Ukuran Jersey Dry-Fit & Model 3D</span>
                                </label>
                                <button type="button" @click="showSizeChartModal = true" class="text-[11px] font-bold text-sky-600 hover:text-sky-700 flex items-center gap-1 bg-sky-50 hover:bg-sky-100 px-2.5 py-1 rounded-lg transition">
                                    <i class="fa-solid fa-ruler-combined text-orange-500"></i>
                                    <span>Panduan Ukuran</span>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                                <div class="sm:col-span-6">
                                    <select :name="'participants[' + index + '][jersey_size]'" x-model="participant.jersey_size" required
                                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition">
                                        <option value="XS">XS (Lebar 44 cm • Panjang 65 cm)</option>
                                        <option value="S">S (Lebar 47 cm • Panjang 68 cm)</option>
                                        <option value="M">M (Lebar 50 cm • Panjang 70 cm)</option>
                                        <option value="L">L (Lebar 53 cm • Panjang 72 cm)</option>
                                        <option value="XL">XL (Lebar 56 cm • Panjang 74 cm)</option>
                                        <option value="XXL">XXL (Lebar 59 cm • Panjang 76 cm)</option>
                                        <option value="3XL">3XL (Lebar 62 cm • Panjang 78 cm)</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-6 flex flex-wrap gap-1.5">
                                    <template x-for="sz in ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL']" :key="sz">
                                        <button type="button" @click="participant.jersey_size = sz"
                                            :class="participant.jersey_size === sz ? 'bg-sky-600 text-white border-sky-600 shadow-sm' : 'bg-slate-100 text-slate-700 border-slate-200 hover:bg-slate-200'"
                                            class="px-2.5 py-1.5 text-xs font-black rounded-lg border transition">
                                            <span x-text="sz"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                            <!-- Interactive 3D Jersey Container with 360 Rotation -->
                            <div x-data="jerseyViewer(participant)" 
                                 @mousedown="startDrag($event)" 
                                 @mousemove.window="onDrag($event)" 
                                 @mouseup.window="endDrag()" 
                                 @touchstart="startDrag($event)" 
                                 @touchmove.window="onDrag($event)" 
                                 @touchend.window="endDrag()"
                                 class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-950 rounded-2xl p-4 border border-slate-700/60 shadow-md select-none overflow-hidden cursor-grab active:cursor-grabbing">
                                
                                <!-- Background Subtle Tech Grid -->
                                <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 16px 16px;"></div>

                                <!-- Top Header inside 3D Card -->
                                <div class="flex items-center justify-between relative z-10 mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wider bg-sky-500/20 text-sky-300 border border-sky-500/30">
                                            <i class="fa-solid fa-cube text-sky-400 text-[9px]"></i>
                                            <span x-text="isFront ? 'TAMPAK DEPAN (3D)' : 'TAMPAK BELAKANG (3D)'"></span>
                                        </span>
                                    </div>
                                    <div class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold tracking-wider bg-orange-500/20 text-orange-300 border border-orange-500/40">
                                        <span x-text="'SIZE ' + participant.jersey_size + ' • ' + getSizeInfo().chest + 'x' + getSizeInfo().length + ' cm'"></span>
                                    </div>
                                </div>

                                <!-- 3D Viewport with CSS 3D Perspective -->
                                <div class="w-full h-56 flex items-center justify-center relative" style="perspective: 900px;">
                                    <div :style="`transform: rotateX(${rotX}deg) rotateY(${rotY}deg); transform-style: preserve-3d; transition: ${isDragging ? 'none' : 'transform 0.15s ease-out'};`" class="relative w-48 h-48 pointer-events-none">
                                        
                                        <!-- FRONT FACE (Visible when angle <= 90 or >= 270) -->
                                        <div style="backface-visibility: hidden; transform: translateZ(2px);" class="absolute inset-0 flex items-center justify-center">
                                            <svg viewBox="0 0 200 200" class="w-48 h-48 drop-shadow-[0_15px_25px_rgba(2,132,199,0.35)]">
                                                <defs>
                                                    <linearGradient id="frontGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                                        <stop offset="0%" stop-color="#0284c7" />
                                                        <stop offset="65%" stop-color="#0369a1" />
                                                        <stop offset="100%" stop-color="#0f172a" />
                                                    </linearGradient>
                                                </defs>
                                                <!-- Silhouette -->
                                                <path d="M 72 25 L 35 32 L -2 74 L 16 100 L 42 84 L 46 188 Q 100 193 154 188 L 158 84 L 184 100 L 202 74 L 165 32 L 128 25 Q 100 48 72 25 Z" fill="url(#frontGrad)" stroke="#38bdf8" stroke-width="1.2"/>
                                                <!-- Sleeve Stripes -->
                                                <line x1="35" y1="32" x2="-2" y2="74" stroke="#f97316" stroke-width="4" stroke-linecap="round"/>
                                                <line x1="38" y1="36" x2="3" y2="76" stroke="#fbbf24" stroke-width="1.5"/>
                                                <line x1="165" y1="32" x2="202" y2="74" stroke="#f97316" stroke-width="4" stroke-linecap="round"/>
                                                <line x1="162" y1="36" x2="197" y2="76" stroke="#fbbf24" stroke-width="1.5"/>
                                                <!-- Side Ventilation Mesh -->
                                                <path d="M 42 84 L 54 120 L 52 186 L 46 188 Z" fill="#0f172a" opacity="0.65" stroke="#f97316" stroke-width="0.8"/>
                                                <path d="M 158 84 L 146 120 L 148 186 L 154 188 Z" fill="#0f172a" opacity="0.65" stroke="#f97316" stroke-width="0.8"/>
                                                <!-- Dynamic Speed Chevrons -->
                                                <path d="M 65 95 L 100 85 L 135 95" stroke="#f97316" stroke-width="2.5" fill="none" opacity="0.85"/>
                                                <path d="M 68 110 L 100 100 L 132 110" stroke="#38bdf8" stroke-width="2" fill="none" opacity="0.75"/>
                                                <path d="M 72 125 L 100 115 L 128 125" stroke="#fbbf24" stroke-width="1.5" fill="none" opacity="0.65"/>
                                                <!-- Collar (V-neck) -->
                                                <path d="M 72 25 Q 100 48 128 25 Q 100 42 72 25 Z" fill="#f97316"/>
                                                <path d="M 74 27 Q 100 47 126 27" stroke="#0f172a" stroke-width="1.2" fill="none"/>
                                                <!-- Left Chest Runner Badge -->
                                                <rect x="62" y="55" width="20" height="20" rx="4" fill="#f97316"/>
                                                <circle cx="72" cy="61" r="2.2" fill="#ffffff"/>
                                                <line x1="72" y1="63" x2="72" y2="70" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
                                                <line x1="72" y1="66" x2="68" y2="71" stroke="#ffffff" stroke-width="1.6" stroke-linecap="round"/>
                                                <line x1="72" y1="68" x2="76" y2="72" stroke="#ffffff" stroke-width="1.6" stroke-linecap="round"/>
                                                <!-- Right Chest Text -->
                                                <text x="90" y="62" fill="#ffffff" font-size="7" font-weight="900" letter-spacing="1">SMAKZIE</text>
                                                <text x="90" y="72" fill="#38bdf8" font-size="8.5" font-weight="900" letter-spacing="0.5">FUN RUN</text>
                                                <!-- Abdomen Motto -->
                                                <text x="100" y="148" fill="#ffffff" opacity="0.85" font-size="5.5" font-weight="bold" text-anchor="middle" letter-spacing="1.2">RUN THE CITY • 2026</text>
                                                <!-- Woven Size Tag -->
                                                <rect x="52" y="170" width="36" height="12" rx="3" fill="#0f172a" stroke="#f97316" stroke-width="0.8"/>
                                                <text x="70" y="179" fill="#fdba74" font-size="5.5" font-weight="bold" text-anchor="middle" letter-spacing="0.5">SIZE [ <tspan x-text="participant.jersey_size"></tspan> ]</text>
                                            </svg>
                                        </div>

                                        <!-- BACK FACE (Visible when rotated 180 deg) -->
                                        <div style="backface-visibility: hidden; transform: rotateY(180deg) translateZ(2px);" class="absolute inset-0 flex items-center justify-center">
                                            <svg viewBox="0 0 200 200" class="w-48 h-48 drop-shadow-[0_15px_25px_rgba(2,132,199,0.35)]">
                                                <defs>
                                                    <linearGradient id="backGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                                        <stop offset="0%" stop-color="#0284c7" />
                                                        <stop offset="65%" stop-color="#0369a1" />
                                                        <stop offset="100%" stop-color="#0f172a" />
                                                    </linearGradient>
                                                </defs>
                                                <!-- Silhouette Back -->
                                                <path d="M 72 25 L 35 32 L -2 74 L 16 100 L 42 84 L 46 188 Q 100 193 154 188 L 158 84 L 184 100 L 202 74 L 165 32 L 128 25 Q 100 32 72 25 Z" fill="url(#backGrad)" stroke="#38bdf8" stroke-width="1.2"/>
                                                <!-- Collar Back -->
                                                <path d="M 72 25 Q 100 32 128 25 Q 100 29 72 25 Z" fill="#f97316"/>
                                                <!-- Reflective Safety Strip -->
                                                <line x1="65" y1="42" x2="135" y2="42" stroke="#ffffff" stroke-width="3" stroke-linecap="round" opacity="0.9"/>
                                                <!-- Big FINISHER Text -->
                                                <text x="100" y="60" fill="#ffffff" font-size="14" font-weight="900" text-anchor="middle" letter-spacing="3">FINISHER</text>
                                                <text x="100" y="72" fill="#f97316" font-size="6.5" font-weight="800" text-anchor="middle" letter-spacing="1.5">NEVER STOP RUNNING</text>
                                                <!-- BIB Frame Box -->
                                                <rect x="65" y="85" width="70" height="48" rx="6" fill="#ffffff" fill-opacity="0.08" stroke="#38bdf8" stroke-width="1"/>
                                                <text x="100" y="98" fill="#94a3b8" font-size="6" font-weight="bold" text-anchor="middle" letter-spacing="0.8">SMAKZIE FUN RUN</text>
                                                <text x="100" y="116" fill="#ffffff" font-size="16" font-weight="900" text-anchor="middle" letter-spacing="2">2026</text>
                                                <text x="100" y="127" fill="#f97316" font-size="7" font-weight="900" text-anchor="middle" letter-spacing="1">SIZE: <tspan x-text="participant.jersey_size"></tspan></text>
                                                <!-- Bottom Motto -->
                                                <text x="100" y="156" fill="#64748b" font-size="5.5" font-weight="bold" text-anchor="middle" letter-spacing="1">KEEP GOING • FINISH STRONG</text>
                                            </svg>
                                        </div>

                                    </div>

                                    <!-- Subtle Floating Floor Shadow -->
                                    <div class="absolute bottom-2 w-32 h-4 rounded-full bg-sky-500/20 blur-md transform scale-y-50 pointer-events-none"></div>
                                </div>

                                <!-- Gesture Drag Instruction Hint -->
                                <div class="text-center my-1 pointer-events-none">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-black/40 text-slate-400 text-[10px]">
                                        <i class="fa-solid fa-hand-pointer text-orange-400 text-[9px]"></i>
                                        <span>Klik & geser untuk memutar 360° secara bebas</span>
                                    </span>
                                </div>

                                <!-- Bottom Quick Controls -->
                                <div class="flex items-center justify-between pt-2 border-t border-slate-800 relative z-10">
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" @click="setFront()" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-[10px] font-bold border border-slate-700 transition flex items-center gap-1">
                                            <i class="fa-solid fa-rotate-left text-[9px]"></i>
                                            <span>Depan</span>
                                        </button>
                                        <button type="button" @click="setBack()" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-[10px] font-bold border border-slate-700 transition flex items-center gap-1">
                                            <i class="fa-solid fa-rotate-right text-[9px]"></i>
                                            <span>Belakang</span>
                                        </button>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="toggleAutoRotate()" :class="autoRotate ? 'bg-sky-600 text-white border-sky-500' : 'bg-slate-800 text-slate-300 border-slate-700 hover:bg-slate-700'" class="px-2.5 py-1 rounded-lg text-[10px] font-bold border transition flex items-center gap-1">
                                            <i class="fa-solid" :class="autoRotate ? 'fa-pause' : 'fa-play'"></i>
                                            <span x-text="autoRotate ? 'Jeda' : 'Putar 360°'"></span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Size Dimension Note -->
                                <div class="mt-2.5 p-2 rounded-xl bg-slate-800/60 border border-slate-700/50 text-[11px] text-slate-300 flex items-center gap-2">
                                    <i class="fa-solid fa-circle-info text-sky-400 shrink-0"></i>
                                    <span>
                                        Saran: <strong class="text-white" x-text="getSizeInfo().note"></strong> (Bahan Quick-Dry Micro-mesh, anti-bakteri & nyaman untuk lari jarak jauh)
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Golongan Darah</label>
                            <select :name="'participants[' + index + '][blood_type]'" x-model="participant.blood_type" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition">
                                <option value="O" selected>O</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="AB">AB</option>
                                <option value="UNKNOWN">Tidak Tahu / Belum Cek</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kontak Darurat (Nama)</label>
                            <input type="text" :name="'participants[' + index + '][emergency_contact_name]'" x-model="participant.emergency_contact_name" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition"
                                placeholder="Nama Keluarga / Kerabat">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kontak Darurat (Nomor HP)</label>
                            <input type="tel" :name="'participants[' + index + '][emergency_contact_phone]'" x-model="participant.emergency_contact_phone" required
                                class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition"
                                placeholder="08xxxxxxxxxx">
                        </div>
                    </div>
                </div>
            </template>

            <!-- Add More Runners Button -->
            <div class="text-center pt-2">
                <button type="button" @click="addParticipant()" class="inline-flex items-center gap-2 px-6 py-3.5 bg-white hover:bg-slate-50 text-sky-600 font-bold text-xs rounded-2xl border-2 border-dashed border-sky-300 hover:border-sky-500 transition shadow-sm">
                    <i class="fa-solid fa-user-plus text-base"></i>
                    <span>+ Tambah Peserta Lain (Daftar Bareng Teman / Komunitas)</span>
                </button>
            </div>

            <!-- Notes -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80">
                <label for="notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Catatan Tambahan (Opsional)</label>
                <textarea name="notes" id="notes" rows="2"
                    class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition"
                    placeholder="Tuliskan catatan khusus atau riwayat medis ringan jika ada..."></textarea>
            </div>
        </div>

        <!-- Right Column: Order Summary & Checkout -->
        <div class="lg:col-span-4 sticky top-24 space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-lg space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h3 class="text-base font-black text-slate-900 tracking-tight">Ringkasan Pesanan</h3>
                    <p class="text-xs text-slate-400 mt-0.5">SMAKZIE Fun Run 2026</p>
                </div>

                <!-- Participants List in Summary -->
                <div class="space-y-3 text-xs">
                    <template x-for="(p, i) in participants" :key="i">
                        <div class="flex items-center justify-between py-1.5 border-b border-slate-50">
                            <div>
                                <span class="font-bold text-slate-800" x-text="p.runner_name || ('Peserta ' + (i + 1))"></span>
                                <span class="text-[10px] text-slate-400 block" x-text="getCategoryName(p.category_id)"></span>
                            </div>
                            <span class="font-extrabold text-slate-900" x-text="formatRupiah(getCategoryPrice(p.category_id))"></span>
                        </div>
                    </template>
                </div>

                <!-- Price Totals -->
                <div class="space-y-2 pt-2 text-xs border-t border-slate-100">
                    <div class="flex justify-between text-slate-600">
                        <span>Total Peserta:</span>
                        <span class="font-bold text-slate-800" x-text="participants.length + ' Orang'"></span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Biaya Penanganan:</span>
                        <span class="font-bold text-emerald-600">GRATIS</span>
                    </div>
                    <div class="flex justify-between items-baseline pt-3 border-t border-slate-100">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Tagihan:</span>
                        <span class="text-2xl font-black text-orange-600" x-text="formatRupiah(calculateTotal())"></span>
                    </div>
                </div>

                <!-- Checkout Button -->
                <button type="submit" class="w-full py-4 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-black text-xs rounded-2xl shadow-xl shadow-orange-500/25 hover:shadow-orange-500/40 transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-lock text-sm"></i>
                    <span>LANJUT KE PEMBAYARAN</span>
                </button>

                <!-- Guarantee & Info -->
                <div class="space-y-2 pt-2 text-[11px] text-slate-400">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-shield-check text-emerald-500"></i>
                        <span>Pembayaran aman via Midtrans Sandbox / Simulator</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-bolt text-amber-500"></i>
                        <span>E-Tiket & QR Code otomatis terbit saat pembayaran lunas</span>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Modal Panduan Ukuran & Spesifikasi Jersey -->
    <div x-show="showSizeChartModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" 
         x-cloak>
        <div @click.away="showSizeChartModal = false" class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-sky-100 text-sky-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-shirt"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900">Panduan Ukuran Jersey Lari Resmi</h3>
                        <p class="text-xs text-slate-400">SMAKZIE Fun Run 2026 • Dry-Fit Performance</p>
                    </div>
                </div>
                <button type="button" @click="showSizeChartModal = false" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Size Table -->
            <div class="overflow-x-auto rounded-2xl border border-slate-200 mb-6">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-700 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Ukuran</th>
                            <th class="py-3 px-4">Lebar Dada (Chest)</th>
                            <th class="py-3 px-4">Panjang Baju</th>
                            <th class="py-3 px-4">Rekomendasi Postur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-600">
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3 px-4 font-black text-slate-900">XS</td>
                            <td class="py-3 px-4">44 cm</td>
                            <td class="py-3 px-4">65 cm</td>
                            <td class="py-3 px-4 text-slate-500">TB 150 - 160 cm • BB 45 - 52 kg</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3 px-4 font-black text-slate-900">S</td>
                            <td class="py-3 px-4">47 cm</td>
                            <td class="py-3 px-4">68 cm</td>
                            <td class="py-3 px-4 text-slate-500">TB 160 - 168 cm • BB 50 - 60 kg</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3 px-4 font-black text-slate-900">M</td>
                            <td class="py-3 px-4">50 cm</td>
                            <td class="py-3 px-4">70 cm</td>
                            <td class="py-3 px-4 text-slate-500">TB 165 - 173 cm • BB 60 - 70 kg</td>
                        </tr>
                        <tr class="hover:bg-sky-50/80 bg-sky-50/40">
                            <td class="py-3 px-4 font-black text-sky-700">L (Reguler)</td>
                            <td class="py-3 px-4 font-bold text-sky-700">53 cm</td>
                            <td class="py-3 px-4 font-bold text-sky-700">72 cm</td>
                            <td class="py-3 px-4 text-sky-800">TB 170 - 178 cm • BB 70 - 80 kg</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3 px-4 font-black text-slate-900">XL</td>
                            <td class="py-3 px-4">56 cm</td>
                            <td class="py-3 px-4">74 cm</td>
                            <td class="py-3 px-4 text-slate-500">TB 175 - 183 cm • BB 80 - 90 kg</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3 px-4 font-black text-slate-900">XXL</td>
                            <td class="py-3 px-4">59 cm</td>
                            <td class="py-3 px-4">76 cm</td>
                            <td class="py-3 px-4 text-slate-500">TB 180 - 188 cm • BB 90 - 100 kg</td>
                        </tr>
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3 px-4 font-black text-slate-900">3XL</td>
                            <td class="py-3 px-4">62 cm</td>
                            <td class="py-3 px-4">78 cm</td>
                            <td class="py-3 px-4 text-slate-500">TB >185 cm • BB >100 kg</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Material Features Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                    <i class="fa-solid fa-droplet text-sky-500 mt-1"></i>
                    <div>
                        <h5 class="text-xs font-bold text-slate-900">Bahan Quick-Dry Breathable</h5>
                        <p class="text-[11px] text-slate-500 mt-0.5">Menyerap keringat seketika dan tetap ringan sepanjang lari.</p>
                    </div>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                    <i class="fa-solid fa-sun text-amber-500 mt-1"></i>
                    <div>
                        <h5 class="text-xs font-bold text-slate-900">Anti-UV UPF 30+</h5>
                        <p class="text-[11px] text-slate-500 mt-0.5">Melindungi kulit pelari saat berlari di bawah terik matahari pagi.</p>
                    </div>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                    <i class="fa-solid fa-wind text-emerald-500 mt-1"></i>
                    <div>
                        <h5 class="text-xs font-bold text-slate-900">Micro-Mesh Panel</h5>
                        <p class="text-[11px] text-slate-500 mt-0.5">Sirkulasi udara samping untuk pendinginan suhu tubuh aktif.</p>
                    </div>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                    <i class="fa-solid fa-sparkles text-orange-500 mt-1"></i>
                    <div>
                        <h5 class="text-xs font-bold text-slate-900">Full Sublimation HD</h5>
                        <p class="text-[11px] text-slate-500 mt-0.5">Warna tajam tahan luntur, aman dicuci berulang kali tanpa mengelupas.</p>
                    </div>
                </div>
            </div>

            <!-- Button Close -->
            <button type="button" @click="showSizeChartModal = false" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition">
                Tutup Panduan
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function registrationApp() {
        return {
            showSizeChartModal: false,
            categories: @json($event->categories),
            participants: [
                {
                    category_id: '{{ $selectedCategoryId }}',
                    runner_name: '{{ auth()->user()->name }}',
                    runner_id_card: '3171012345678001',
                    runner_email: '{{ auth()->user()->email }}',
                    runner_phone: '{{ auth()->user()->phone ?? "08123456789" }}',
                    jersey_size: 'L',
                    blood_type: 'O',
                    emergency_contact_name: 'Keluarga Budi',
                    emergency_contact_phone: '081298765432'
                }
            ],
            addParticipant() {
                this.participants.push({
                    category_id: this.categories[0] ? this.categories[0].id : '',
                    runner_name: '',
                    runner_id_card: '',
                    runner_email: '',
                    runner_phone: '',
                    jersey_size: 'M',
                    blood_type: 'O',
                    emergency_contact_name: '',
                    emergency_contact_phone: ''
                });
            },
            removeParticipant(index) {
                if (this.participants.length > 1) {
                    this.participants.splice(index, 1);
                }
            },
            getCategory(id) {
                return this.categories.find(c => c.id == id);
            },
            getCategoryName(id) {
                const cat = this.getCategory(id);
                return cat ? cat.name : 'Kategori';
            },
            getCategoryPrice(id) {
                const cat = this.getCategory(id);
                return cat ? parseFloat(cat.price) : 0;
            },
            calculateTotal() {
                return this.participants.reduce((sum, p) => sum + this.getCategoryPrice(p.category_id), 0);
            },
            formatRupiah(amount) {
                return 'Rp ' + Number(amount).toLocaleString('id-ID');
            }
        }
    }

    function jerseyViewer(participant) {
        return {
            rotY: 0,
            rotX: -6,
            isDragging: false,
            startX: 0,
            startY: 0,
            autoRotate: false,
            timer: null,
            sizeChart: {
                'XS': { chest: 44, length: 65, note: 'TB 150-160 cm, BB 45-52 kg' },
                'S': { chest: 47, length: 68, note: 'TB 160-168 cm, BB 50-60 kg' },
                'M': { chest: 50, length: 70, note: 'TB 165-173 cm, BB 60-70 kg' },
                'L': { chest: 53, length: 72, note: 'TB 170-178 cm, BB 70-80 kg' },
                'XL': { chest: 56, length: 74, note: 'TB 175-183 cm, BB 80-90 kg' },
                'XXL': { chest: 59, length: 76, note: 'TB 180-188 cm, BB 90-100 kg' },
                '3XL': { chest: 62, length: 78, note: 'TB >185 cm, BB >100 kg' }
            },
            getSizeInfo() {
                return this.sizeChart[participant.jersey_size] || this.sizeChart['L'];
            },
            get isFront() {
                const norm = ((this.rotY % 360) + 360) % 360;
                return norm <= 90 || norm >= 270;
            },
            startDrag(e) {
                this.isDragging = true;
                this.stopAutoRotate();
                const pt = e.touches ? e.touches[0] : e;
                this.startX = pt.clientX;
                this.startY = pt.clientY;
            },
            onDrag(e) {
                if (!this.isDragging) return;
                const pt = e.touches ? e.touches[0] : e;
                const dx = pt.clientX - this.startX;
                const dy = pt.clientY - this.startY;
                this.rotY += dx * 0.9;
                this.rotX = Math.max(-28, Math.min(25, this.rotX - dy * 0.4));
                this.startX = pt.clientX;
                this.startY = pt.clientY;
            },
            endDrag() {
                this.isDragging = false;
            },
            toggleAutoRotate() {
                this.autoRotate = !this.autoRotate;
                if (this.autoRotate) {
                    this.timer = setInterval(() => {
                        this.rotY = (this.rotY + 2) % 360;
                    }, 30);
                } else {
                    clearInterval(this.timer);
                }
            },
            stopAutoRotate() {
                this.autoRotate = false;
                if (this.timer) {
                    clearInterval(this.timer);
                    this.timer = null;
                }
            },
            setFront() {
                this.stopAutoRotate();
                this.rotY = 0;
                this.rotX = -6;
            },
            setBack() {
                this.stopAutoRotate();
                this.rotY = 180;
                this.rotX = -6;
            }
        }
    }
</script>
@endpush
