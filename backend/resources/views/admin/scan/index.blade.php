@extends('layouts.admin')

@section('title', 'Scanner QR Code & Check-in')
@section('page-title', 'Scanner Race Pack Collection & Hari-H')

@push('styles')
<style>
    #reader video {
        border-radius: 12px;
        object-fit: cover;
    }
</style>
@endpush

@section('content')
<div class="space-y-6" x-data="scanApp()">
    <!-- Top Alert Instructions -->
    <div class="bg-sky-50 border border-sky-200 rounded-2xl p-4 flex items-start gap-4">
        <div class="w-10 h-10 rounded-xl bg-sky-600 text-white flex items-center justify-center shrink-0 text-lg">
            <i class="fa-solid fa-qrcode"></i>
        </div>
        <div>
            <h4 class="text-sm font-bold text-sky-900">Panduan Operasional Panitia di Lokasi</h4>
            <p class="text-xs text-sky-800 mt-0.5">
                Arahkan kamera ke QR Code pada E-Tiket di layar HP peserta (atau tiket cetak). Sistem akan otomatis membaca data peserta, menampilkan ukuran jersey, dan menyediakan tombol serah terima Race Pack serta kehadiran hari-H.
            </p>
        </div>
    </div>

    <!-- Main Scanner & Result Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Left: Camera & Manual Input (5 cols) -->
        <div class="lg:col-span-5 space-y-5">
            <!-- Camera Scanner Box -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide flex items-center gap-2">
                        <i class="fa-solid fa-camera text-orange-500"></i>
                        <span>Kamera Pemindai</span>
                    </h3>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="toggleScanner()" 
                                class="text-xs font-semibold px-3 py-1.5 rounded-lg border transition flex items-center gap-1.5"
                                :class="isScanning ? 'bg-red-50 text-red-600 border-red-200 hover:bg-red-100' : 'bg-emerald-50 text-emerald-600 border-emerald-200 hover:bg-emerald-100'">
                            <i class="fa-solid" :class="isScanning ? 'fa-video-slash' : 'fa-video'"></i>
                            <span x-text="isScanning ? 'Hentikan Kamera' : 'Mulai Kamera'"></span>
                        </button>
                    </div>
                </div>

                <!-- Video Viewport -->
                <div class="relative bg-slate-950 rounded-xl overflow-hidden min-h-[280px] flex items-center justify-center border-2 border-dashed border-slate-700">
                    <div id="reader" class="w-full"></div>
                    <div x-show="!isScanning" class="text-center p-6 text-slate-400">
                        <i class="fa-solid fa-qrcode text-4xl mb-2 text-slate-600"></i>
                        <p class="text-xs">Kamera tidak aktif. Klik "Mulai Kamera" di atas atau gunakan input manual di bawah.</p>
                    </div>
                </div>

                <!-- Manual Input Fallback -->
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Input Manual BIB / Kode Tiket / Hash QR</label>
                    <form @submit.prevent="verifyCode(manualCode)" class="flex gap-2">
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <i class="fa-solid fa-barcode"></i>
                            </span>
                            <input type="text" x-model="manualCode" placeholder="Contoh: 5K-0001 atau NFR2026..." 
                                   class="w-full pl-9 pr-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500 font-mono">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 shadow-sm">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <span>Cari</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Recent Scans in Session -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-sky-600"></i>
                    <span>Riwayat Pemindaian Sesi Ini</span>
                </h4>
                <div class="space-y-2 max-h-48 overflow-y-auto" x-show="scanHistory.length > 0">
                    <template x-for="(h, idx) in scanHistory" :key="idx">
                        <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 border border-slate-100 text-xs">
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-bold text-sky-700" x-text="h.bib"></span>
                                <span class="text-slate-700 font-medium truncate max-w-[140px]" x-text="h.name"></span>
                            </div>
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-bold" 
                                  :class="h.action === 'RPC' ? 'bg-orange-100 text-orange-800' : 'bg-purple-100 text-purple-800'"
                                  x-text="h.action"></span>
                        </div>
                    </template>
                </div>
                <div x-show="scanHistory.length === 0" class="text-center py-4 text-xs text-slate-400">
                    Belum ada riwayat pemindaian.
                </div>
            </div>
        </div>

        <!-- Right: Verification Result & Actions (7 cols) -->
        <div class="lg:col-span-7">
            <!-- Initial State (Waiting) -->
            <div x-show="!currentTicket && !isLoading && !errorMessage" 
                 class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-12 text-center flex flex-col items-center justify-center min-h-[420px]">
                <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 text-3xl mb-4">
                    <i class="fa-solid fa-id-card-clip"></i>
                </div>
                <h3 class="text-base font-bold text-slate-700">Menunggu Pemindaian Tiket</h3>
                <p class="text-xs text-slate-400 max-w-sm mt-1">
                    Silakan scan QR Code atau ketikkan nomor BIB peserta di panel kiri untuk menampilkan data verifikasi.
                </p>
            </div>

            <!-- Loading Spinner -->
            <div x-show="isLoading" 
                 class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-12 text-center flex flex-col items-center justify-center min-h-[420px]">
                <i class="fa-solid fa-circle-notch fa-spin text-4xl text-sky-600 mb-3"></i>
                <p class="text-sm font-semibold text-slate-600">Memverifikasi kode tiket...</p>
            </div>

            <!-- Error State -->
            <div x-show="errorMessage" x-cloak
                 class="bg-red-50 rounded-2xl border border-red-200 p-8 text-center flex flex-col items-center justify-center min-h-[300px]">
                <div class="w-16 h-16 rounded-full bg-red-100 text-red-600 flex items-center justify-center text-2xl mb-3">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="text-base font-bold text-red-900">Verifikasi Gagal</h3>
                <p class="text-sm text-red-700 mt-1" x-text="errorMessage"></p>
                <button type="button" @click="resetCurrent()" class="mt-4 px-4 py-2 bg-red-600 text-white text-xs font-bold rounded-xl hover:bg-red-700">
                    Coba Kode Lain
                </button>
            </div>

            <!-- Verified Ticket Details Card -->
            <div x-show="currentTicket" x-cloak class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <!-- Header Banner -->
                <div class="p-6 bg-gradient-to-r from-sky-800 to-slate-900 text-white flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-sky-300 uppercase tracking-wider mb-1" x-text="currentTicket ? currentTicket.category_name + ' (' + currentTicket.distance_km + ' KM)' : ''"></div>
                        <h2 class="text-4xl font-black font-mono tracking-wider text-amber-300" x-text="currentTicket ? currentTicket.bib_number : ''"></h2>
                        <div class="text-lg font-bold mt-1" x-text="currentTicket ? currentTicket.runner_name : ''"></div>
                    </div>
                    <!-- Big Jersey Size Badge -->
                    <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20 text-center min-w-[120px]">
                        <span class="block text-[11px] uppercase tracking-wider text-sky-200 font-bold">Ukuran Jersey</span>
                        <span class="text-4xl font-black text-white" x-text="currentTicket ? currentTicket.jersey_size : ''"></span>
                    </div>
                </div>

                <!-- Body Details -->
                <div class="p-6 space-y-6">
                    <!-- Runner Info Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-slate-400 block font-semibold uppercase text-[10px]">No. KTP / NIK</span>
                            <span class="font-bold text-slate-800 font-mono text-sm" x-text="currentTicket ? currentTicket.runner_id_card : ''"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-slate-400 block font-semibold uppercase text-[10px]">Golongan Darah</span>
                            <span class="font-bold text-red-600 text-sm" x-text="currentTicket ? currentTicket.blood_type : ''"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-slate-400 block font-semibold uppercase text-[10px]">Status Pembayaran</span>
                            <span class="font-bold text-emerald-600 text-sm uppercase" x-text="currentTicket ? currentTicket.payment_status : ''"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <span class="text-slate-400 block font-semibold uppercase text-[10px]">No. Telepon / WhatsApp</span>
                            <span class="font-bold text-slate-800" x-text="currentTicket ? currentTicket.runner_phone : ''"></span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 sm:col-span-2">
                            <span class="text-slate-400 block font-semibold uppercase text-[10px]">Kontak Darurat</span>
                            <span class="font-bold text-slate-800" x-text="currentTicket ? currentTicket.emergency_contact : ''"></span>
                        </div>
                    </div>

                    <!-- Actions Section: Race Pack & Check-in -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                        <!-- Action 1: Race Pack Collection -->
                        <div class="p-5 rounded-2xl border" 
                             :class="currentTicket && currentTicket.is_race_pack_collected ? 'bg-emerald-50/70 border-emerald-200' : 'bg-orange-50/70 border-orange-200'">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                                    <i class="fa-solid fa-shirt" :class="currentTicket && currentTicket.is_race_pack_collected ? 'text-emerald-600' : 'text-orange-600'"></i>
                                    <span>Paket Lomba (RPC)</span>
                                </h4>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                      :class="currentTicket && currentTicket.is_race_pack_collected ? 'bg-emerald-200 text-emerald-900' : 'bg-orange-200 text-orange-900'"
                                      x-text="currentTicket && currentTicket.is_race_pack_collected ? 'SUDAH DIAMBIL' : 'BELUM DIAMBIL'"></span>
                            </div>

                            <template x-if="currentTicket && currentTicket.is_race_pack_collected">
                                <div class="text-xs text-emerald-800 space-y-1">
                                    <p class="flex items-center gap-1.5">
                                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                        <span>Diambil pada: <strong x-text="currentTicket.race_pack_collected_at"></strong></span>
                                    </p>
                                    <p class="text-[11px] text-emerald-700" x-text="'Petugas: ' + (currentTicket.race_pack_admin_name || 'Admin')"></p>
                                </div>
                            </template>

                            <template x-if="currentTicket && !currentTicket.is_race_pack_collected">
                                <div>
                                    <p class="text-xs text-orange-800 mb-3">Siapkan jersey ukuran <strong class="text-sm font-black text-orange-900" x-text="currentTicket.jersey_size"></strong>, BIB, dan race pack.</p>
                                    <button type="button" @click="submitRacePack()" :disabled="actionLoading"
                                            class="w-full py-2.5 px-4 bg-orange-600 hover:bg-orange-700 text-white font-bold text-xs rounded-xl shadow transition flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-hand-holding-box"></i>
                                        <span>Serahkan Race Pack</span>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <!-- Action 2: Check-in Hari-H -->
                        <div class="p-5 rounded-2xl border"
                             :class="currentTicket && currentTicket.is_checked_in ? 'bg-purple-50/70 border-purple-200' : 'bg-slate-50 border-slate-200'">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                                    <i class="fa-solid fa-flag-checkered" :class="currentTicket && currentTicket.is_checked_in ? 'text-purple-600' : 'text-slate-500'"></i>
                                    <span>Kehadiran Hari-H</span>
                                </h4>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                      :class="currentTicket && currentTicket.is_checked_in ? 'bg-purple-200 text-purple-900' : 'bg-slate-200 text-slate-700'"
                                      x-text="currentTicket && currentTicket.is_checked_in ? 'SUDAH HADIR' : 'BELUM CHECK-IN'"></span>
                            </div>

                            <template x-if="currentTicket && currentTicket.is_checked_in">
                                <div class="text-xs text-purple-800 space-y-1">
                                    <p class="flex items-center gap-1.5">
                                        <i class="fa-solid fa-circle-check text-purple-600"></i>
                                        <span>Check-in pada: <strong x-text="currentTicket.checked_in_at"></strong></span>
                                    </p>
                                    <p class="text-[11px] text-purple-700" x-text="'Petugas: ' + (currentTicket.check_in_admin_name || 'Admin')"></p>
                                </div>
                            </template>

                            <template x-if="currentTicket && !currentTicket.is_checked_in">
                                <div>
                                    <p class="text-xs text-slate-600 mb-3">Konfirmasi kedatangan peserta di area flag-off.</p>
                                    <button type="button" @click="submitCheckIn()" :disabled="actionLoading"
                                            class="w-full py-2.5 px-4 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-xl shadow transition flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-clipboard-check"></i>
                                        <span>Check-in Hari-H</span>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Footer Next Scan Button -->
                <div class="px-6 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-500">Tiket ID: #<span x-text="currentTicket.id"></span></span>
                    <button type="button" @click="resetCurrent()" class="text-xs font-bold text-sky-600 hover:text-sky-800">
                        Scan Peserta Berikutnya &rarr;
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- HTML5 QR Code Library -->
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
function scanApp() {
    return {
        html5QrCode: null,
        isScanning: false,
        isLoading: false,
        actionLoading: false,
        manualCode: '',
        errorMessage: null,
        currentTicket: null,
        scanHistory: [],

        init() {
            // Audio beeps
            this.audioCtx = null;
        },

        playBeep(type = 'success') {
            try {
                if (!this.audioCtx) {
                    this.audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                }
                const osc = this.audioCtx.createOscillator();
                const gain = this.audioCtx.createGain();
                osc.connect(gain);
                gain.connect(this.audioCtx.destination);

                if (type === 'success') {
                    osc.frequency.setValueAtTime(800, this.audioCtx.currentTime);
                    osc.frequency.exponentialRampToValueAtTime(1200, this.audioCtx.currentTime + 0.15);
                    gain.gain.setValueAtTime(0.3, this.audioCtx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, this.audioCtx.currentTime + 0.2);
                    osc.start();
                    osc.stop(this.audioCtx.currentTime + 0.2);
                } else {
                    osc.frequency.setValueAtTime(300, this.audioCtx.currentTime);
                    gain.gain.setValueAtTime(0.3, this.audioCtx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, this.audioCtx.currentTime + 0.3);
                    osc.start();
                    osc.stop(this.audioCtx.currentTime + 0.3);
                }
            } catch (e) {
                console.log('Audio feedback not permitted');
            }
        },

        async toggleScanner() {
            if (this.isScanning) {
                if (this.html5QrCode) {
                    await this.html5QrCode.stop();
                    this.isScanning = false;
                }
            } else {
                try {
                    this.html5QrCode = new Html5Qrcode("reader");
                    const config = { fps: 10, qrbox: { width: 220, height: 220 } };
                    await this.html5QrCode.start(
                        { facingMode: "environment" },
                        config,
                        (decodedText) => {
                            this.onScanSuccess(decodedText);
                        },
                        (error) => {
                            // ignore continuous frame errors
                        }
                    );
                    this.isScanning = true;
                } catch (err) {
                    alert("Gagal membuka kamera: " + err);
                    this.isScanning = false;
                }
            }
        },

        onScanSuccess(decodedText) {
            // Pause/debounce scanning to avoid multiple hits
            if (this.isLoading) return;
            this.verifyCode(decodedText);
        },

        async verifyCode(code) {
            if (!code || code.trim() === '') return;
            this.isLoading = true;
            this.errorMessage = null;

            try {
                const res = await fetch("{{ route('admin.scan.verify') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ code: code.trim() })
                });

                const json = await res.json();
                if (json.success) {
                    this.playBeep('success');
                    this.currentTicket = json.ticket;
                    this.manualCode = '';
                } else {
                    this.playBeep('error');
                    this.errorMessage = json.message || "Tiket tidak ditemukan.";
                    this.currentTicket = null;
                }
            } catch (err) {
                this.playBeep('error');
                this.errorMessage = "Terjadi kesalahan jaringan atau server.";
                this.currentTicket = null;
            } finally {
                this.isLoading = false;
            }
        },

        async submitRacePack() {
            if (!this.currentTicket) return;
            this.actionLoading = true;

            try {
                const url = `/admin/scan/race-pack/${this.currentTicket.id}`;
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const json = await res.json();
                if (json.success) {
                    this.playBeep('success');
                    this.currentTicket.is_race_pack_collected = true;
                    this.currentTicket.race_pack_collected_at = 'Baru saja';
                    this.currentTicket.race_pack_admin_name = 'Anda';

                    this.scanHistory.unshift({
                        bib: this.currentTicket.bib_number,
                        name: this.currentTicket.runner_name,
                        action: 'RPC'
                    });
                } else {
                    alert(json.message);
                }
            } catch (err) {
                alert("Gagal memperbarui status race pack.");
            } finally {
                this.actionLoading = false;
            }
        },

        async submitCheckIn() {
            if (!this.currentTicket) return;
            this.actionLoading = true;

            try {
                const url = `/admin/scan/checkin/${this.currentTicket.id}`;
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                const json = await res.json();
                if (json.success) {
                    this.playBeep('success');
                    this.currentTicket.is_checked_in = true;
                    this.currentTicket.checked_in_at = 'Baru saja';
                    this.currentTicket.check_in_admin_name = 'Anda';

                    this.scanHistory.unshift({
                        bib: this.currentTicket.bib_number,
                        name: this.currentTicket.runner_name,
                        action: 'HADIR'
                    });
                } else {
                    alert(json.message);
                }
            } catch (err) {
                alert("Gagal memperbarui status check-in.");
            } finally {
                this.actionLoading = false;
            }
        },

        resetCurrent() {
            this.currentTicket = null;
            this.errorMessage = null;
            this.manualCode = '';
        }
    }
}
</script>
@endpush
