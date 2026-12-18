<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Fun Run Portal</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        sport: {
                            orange: '#f97316',
                            amber: '#f59e0b',
                            emerald: '#10b981',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-800">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col shrink-0 shadow-xl">
            <!-- Brand -->
            <div class="h-16 flex items-center px-6 bg-slate-950 border-b border-slate-800 gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-sport-orange flex items-center justify-center text-white font-black text-xl shadow-lg">
                    <i class="fa-solid fa-person-running"></i>
                </div>
                <div>
                    <h1 class="font-bold text-white tracking-wide text-sm">FUN RUN 2026</h1>
                    <span class="text-xs text-brand-500 font-medium tracking-wider uppercase">Admin Portal</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-brand-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.scan.index') }}" 
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.scan.*') ? 'bg-sport-orange text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-qrcode w-5 text-center"></i>
                        <span>Scan & Check-in</span>
                    </div>
                    <span class="bg-red-500/20 text-sport-orange text-[10px] font-bold px-2 py-0.5 rounded-full border border-sport-orange/30 uppercase">Live</span>
                </a>

                <a href="{{ route('admin.tickets.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.tickets.*') ? 'bg-brand-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-users w-5 text-center"></i>
                    <span>Data Peserta & Tiket</span>
                </a>

                <a href="{{ route('admin.event.edit') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.event.*') ? 'bg-brand-600 text-white shadow-md' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-calendar-days w-5 text-center"></i>
                    <span>Pengaturan Event</span>
                </a>

                <div class="pt-6 pb-2 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    Sistem & API
                </div>

                <a href="{{ url('/api/event/active') }}" target="_blank"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs text-slate-400 hover:bg-slate-800 hover:text-white transition">
                    <i class="fa-solid fa-code w-5 text-center"></i>
                    <span>JSON API Event</span>
                </a>
            </nav>

            <!-- User Info & Logout -->
            <div class="p-4 bg-slate-950/70 border-t border-slate-800">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center text-slate-300 font-bold">
                        <i class="fa-solid fa-user-shield text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name ?? 'Administrator' }}</p>
                        <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email ?? '-' }}</p>
                    </div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-medium text-red-400 hover:text-white hover:bg-red-600/20 rounded-lg transition border border-red-500/20">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Header -->
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 shrink-0">
                <div class="flex items-center gap-4">
                    <h2 class="text-lg font-bold text-slate-800">@yield('page-title', 'Dashboard')</h2>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-xs text-slate-500 flex items-center gap-2">
                        <i class="fa-regular fa-clock text-brand-600"></i>
                        {{ now()->isoFormat('dddd, D MMMM Y') }}
                    </span>
                    <a href="{{ route('admin.scan.index') }}" class="inline-flex items-center gap-2 bg-sport-orange hover:bg-orange-600 text-white text-xs font-semibold px-3.5 py-2 rounded-lg shadow-sm transition">
                        <i class="fa-solid fa-camera"></i>
                        <span>Buka QR Scanner</span>
                    </a>
                </div>
            </header>

            <!-- Alerts -->
            <div class="px-8 pt-4">
                @if(session('success'))
                    <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm mb-4">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl text-sm mb-4">
                        <i class="fa-solid fa-circle-exclamation text-red-600 text-lg"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
            </div>

            <!-- Page Body -->
            <main class="flex-1 overflow-y-auto px-8 py-4">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
