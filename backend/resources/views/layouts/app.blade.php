<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMAKZIE Fun Run 2026') - Tiketing Resmi</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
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
    <style>[x-cloak] { display: none !important; }</style>
    @stack('styles')
</head>
<body class="bg-slate-50 font-sans text-slate-800 flex flex-col min-h-screen">
    <!-- Main Navigation Bar -->
    <header class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200/80 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-600 to-orange-500 flex items-center justify-center text-white text-xl font-black shadow-md shadow-sky-500/20 group-hover:scale-105 transition">
                    <i class="fa-solid fa-person-running"></i>
                </div>
                <div>
                    <h1 class="text-base font-black tracking-wider text-slate-900 leading-tight">SMAKZIE FUN RUN</h1>
                    <p class="text-[10px] uppercase tracking-widest text-sky-600 font-bold">CIANJUR 2026</p>
                </div>
            </a>

            <!-- Nav Links Desktop -->
            <nav class="hidden md:flex items-center gap-6 text-xs font-semibold text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-sky-600 transition {{ request()->routeIs('home') ? 'text-sky-600 font-bold' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('home') }}#categories" class="hover:text-sky-600 transition">
                    Kategori Lari
                </a>
                <a href="{{ route('home') }}#rpc" class="hover:text-sky-600 transition">
                    Jadwal Race Pack
                </a>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-1 text-orange-600 font-bold hover:text-orange-700">
                            <i class="fa-solid fa-user-shield"></i>
                            <span>Dashboard Admin</span>
                        </a>
                    @else
                        <a href="{{ route('participant.tickets') }}" class="flex items-center gap-1 text-sky-600 font-bold hover:text-sky-700 {{ request()->routeIs('participant.tickets*') ? 'underline underline-offset-4' : '' }}">
                            <i class="fa-solid fa-ticket"></i>
                            <span>Tiket Saya</span>
                        </a>
                    @endif
                @endauth
            </nav>

            <!-- User / Auth Buttons -->
            <div class="flex items-center gap-3">
                @guest
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-700 hover:text-sky-600 px-3 py-2 rounded-xl transition">
                        Masuk (Login)
                    </a>
                    <a href="{{ route('register') }}" class="bg-gradient-to-r from-sky-600 to-sky-700 hover:from-sky-700 hover:to-sky-800 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition">
                        Daftar Akun
                    </a>
                @else
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <span class="text-xs font-bold text-slate-900 block leading-tight">{{ auth()->user()->name }}</span>
                            <span class="text-[10px] text-slate-500 uppercase">{{ auth()->user()->isAdmin() ? 'Panitia/Admin' : 'Peserta Lari' }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-semibold bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg border border-red-200 transition" title="Logout">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span class="hidden sm:inline ml-1">Keluar</span>
                            </button>
                        </form>
                    </div>
                @endguest
            </div>
        </div>
    </header>

    <!-- Global Alerts -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full">
            <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs font-medium">
                <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full">
            <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl text-xs font-medium">
                <i class="fa-solid fa-circle-exclamation text-red-600 text-base"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Page Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 text-xs py-10 mt-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-lg bg-sky-600 flex items-center justify-center text-white text-xs">
                    <i class="fa-solid fa-person-running"></i>
                </div>
                <span class="text-white font-bold">SMAKZIE FUN RUN 2026</span>
                <span>&bull; Sistem Tiketing Resmi</span>
            </div>
            <div class="text-[11px] text-slate-500">
                &copy; {{ date('Y') }} Panitia Penyelenggara Fun Run. All rights reserved.
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
