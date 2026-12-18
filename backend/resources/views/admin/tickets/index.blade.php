@extends('layouts.admin')

@section('title', 'Data Peserta & Tiket')
@section('page-title', 'Data Pendaftar & E-Tiket')

@section('content')
<div class="space-y-6">
    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80">
        <form method="GET" action="{{ route('admin.tickets.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <!-- Search Keyword -->
            <div class="lg:col-span-4">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari Nama, BIB, NIK, Tiket..." 
                           class="w-full pl-9 pr-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                </div>
            </div>

            <!-- Category Filter -->
            <div class="lg:col-span-3">
                <select name="category_id" class="w-full py-2 px-3 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="">-- Semua Kategori Lari --</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }} ({{ $c->distance_km }}K)
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Race Pack Status -->
            <div class="lg:col-span-2">
                <select name="rpc_status" class="w-full py-2 px-3 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="">-- Status RPC --</option>
                    <option value="collected" {{ request('rpc_status') == 'collected' ? 'selected' : '' }}>Sudah Diambil</option>
                    <option value="pending" {{ request('rpc_status') == 'pending' ? 'selected' : '' }}>Belum Diambil</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="lg:col-span-3 flex items-center justify-end gap-2">
                <button type="submit" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-filter"></i>
                    <span>Filter</span>
                </button>
                <a href="{{ route('admin.tickets.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-xl transition">
                    Reset
                </a>
                <a href="{{ route('admin.tickets.export', request()->query()) }}" class="px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition flex items-center gap-1.5 shadow-sm ml-auto">
                    <i class="fa-solid fa-file-excel"></i>
                    <span>Export CSV</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-slate-500 uppercase tracking-wider font-bold">
                        <th class="py-3 px-4">BIB & Tiket</th>
                        <th class="py-3 px-4">Nama Pelari</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-center">Jersey</th>
                        <th class="py-3 px-4 text-center">Gol. Darah</th>
                        <th class="py-3 px-4 text-center">Race Pack</th>
                        <th class="py-3 px-4 text-center">Check-in</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tickets as $t)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4">
                                <span class="font-mono font-bold text-sky-700 block">{{ $t->bib_number ?: 'BELUM TERBIT' }}</span>
                                <span class="text-[11px] text-slate-400 font-mono">{{ $t->ticket_code }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-900 block text-sm">{{ $t->runner_name }}</span>
                                <span class="text-[11px] text-slate-500 flex items-center gap-2 mt-0.5">
                                    <span>NIK: {{ $t->runner_id_card }}</span> &bull; 
                                    <span>{{ $t->runner_phone }}</span>
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-semibold text-slate-800">{{ $t->category->name }}</span>
                                <span class="block text-[11px] text-slate-500">{{ $t->category->distance_km }} KM</span>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-slate-700">
                                <span class="inline-block bg-slate-100 text-slate-800 px-2 py-0.5 rounded border border-slate-200">
                                    {{ $t->jersey_size }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-red-600">
                                {{ $t->blood_type }}
                            </td>
                            <td class="py-3 px-4 text-center">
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
                            <td class="py-3 px-4 text-center">
                                @if($t->is_checked_in)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800">
                                        Hadir
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">
                                        Belum
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right space-x-1">
                                <a href="{{ route('admin.tickets.show', $t->id) }}" class="p-1.5 text-sky-600 hover:text-sky-800 hover:bg-sky-50 rounded" title="Lihat Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ url('/api/tickets/' . $t->id . '/download-pdf') }}" target="_blank" class="p-1.5 text-orange-600 hover:text-orange-800 hover:bg-orange-50 rounded" title="Download PDF E-Tiket">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400">
                                <i class="fa-solid fa-ticket-simple text-3xl mb-2 text-slate-300"></i>
                                <p>Tidak ada data tiket yang cocok dengan filter pencarian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        <div class="p-4 border-t border-slate-200">
            {{ $tickets->links() }}
        </div>
    </div>
</div>
@endsection
