@extends('layouts.admin')

@section('title', 'Pengaturan Event & Kategori')
@section('page-title', 'Pengaturan Event & Kategori Lari')

@section('content')
<div class="max-w-5xl space-y-6">
    <form action="{{ route('admin.event.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Event Information Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                <i class="fa-solid fa-flag-checkered text-sky-600"></i>
                <span>Informasi Utama Event Lari</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 uppercase mb-1">Judul Event</label>
                    <input type="text" name="title" value="{{ old('title', $event->title) }}" required
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500 font-semibold text-sm">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Tanggal Event Lari</label>
                    <input type="date" name="event_date" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Waktu Mulai (Flag-Off)</label>
                    <input type="text" name="start_time" value="{{ old('start_time', $event->start_time) }}" required placeholder="Contoh: 05:30 WIB"
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 uppercase mb-1">Lokasi Titik Kumpul / Start</label>
                    <input type="text" name="location" value="{{ old('location', $event->location) }}" required
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 uppercase mb-1">Link Google Maps Lokasi</label>
                    <input type="url" name="location_map_url" value="{{ old('location_map_url', $event->location_map_url) }}"
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500 font-mono">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Awal Pendaftaran Tiket</label>
                    <input type="date" name="registration_start" value="{{ old('registration_start', $event->registration_start->format('Y-m-d')) }}" required
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Batas Akhir Pendaftaran</label>
                    <input type="date" name="registration_end" value="{{ old('registration_end', $event->registration_end->format('Y-m-d')) }}" required
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 uppercase mb-1">Deskripsi & Fasilitas Event</label>
                    <textarea name="description" rows="3"
                              class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">{{ old('description', $event->description) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Race Pack Collection (RPC) Settings -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                <i class="fa-solid fa-shirt text-orange-500"></i>
                <span>Jadwal & Lokasi Pengambilan Race Pack (RPC)</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Mulai Pengambilan RPC</label>
                    <input type="date" name="rpc_start_date" value="{{ old('rpc_start_date', $event->rpc_start_date ? $event->rpc_start_date->format('Y-m-d') : '') }}"
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase mb-1">Selesai Pengambilan RPC</label>
                    <input type="date" name="rpc_end_date" value="{{ old('rpc_end_date', $event->rpc_end_date ? $event->rpc_end_date->format('Y-m-d') : '') }}"
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 uppercase mb-1">Lokasi Pengambilan RPC</label>
                    <input type="text" name="rpc_location" value="{{ old('rpc_location', $event->rpc_location) }}"
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 uppercase mb-1">Syarat & Ketentuan Pengambilan RPC</label>
                    <textarea name="rpc_rules" rows="2"
                              class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">{{ old('rpc_rules', $event->rpc_rules) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Category Settings -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200/80">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 flex items-center gap-2">
                <i class="fa-solid fa-tags text-emerald-600"></i>
                <span>Kelola Kategori Lari & Kuota</span>
            </h3>

            <div class="space-y-4">
                @foreach($event->categories as $idx => $cat)
                    <input type="hidden" name="categories[{{ $idx }}][id]" value="{{ $cat->id }}">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-4 gap-4 items-center">
                        <div>
                            <span class="font-bold text-slate-900 block text-sm">{{ $cat->name }}</span>
                            <span class="text-xs text-slate-500">Jarak: {{ $cat->distance_km }} KM</span>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Prefix BIB</label>
                            <input type="text" name="categories[{{ $idx }}][bib_prefix]" value="{{ old('categories.'.$idx.'.bib_prefix', $cat->bib_prefix) }}" required
                                   class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-lg font-mono font-bold uppercase">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Harga (Rp)</label>
                            <input type="number" name="categories[{{ $idx }}][price]" value="{{ old('categories.'.$idx.'.price', (int)$cat->price) }}" required min="0" step="5000"
                                   class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-lg font-bold">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kuota Peserta</label>
                            <input type="number" name="categories[{{ $idx }}][quota]" value="{{ old('categories.'.$idx.'.quota', $cat->quota) }}" required min="1"
                                   class="w-full px-3 py-1.5 text-xs bg-white border border-slate-300 rounded-lg font-bold">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end">
            <button type="submit" class="px-6 py-3 bg-sky-600 hover:bg-sky-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-sky-600/30 transition flex items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Simpan Perubahan Pengaturan</span>
            </button>
        </div>
    </form>
</div>
@endsection
