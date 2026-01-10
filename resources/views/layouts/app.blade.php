<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Kos TOPSIS - @yield('title', 'Admin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .glass-effect { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
        .sidebar-active { background-color: #EFF6FF; color: #3B82F6; border-right: 3px solid #3B82F6; }
    </style>
</head>
<body class="text-slate-700 antialiased">

    <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">
        
        {{-- LOGIKA 1: SIDEBAR HANYA MUNCUL JIKA SUDAH LOGIN (ADMIN) --}}
        @auth
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-xl transition-transform duration-300 lg:static lg:translate-x-0 border-r border-slate-100">
            <div class="flex items-center justify-center h-20 border-b border-slate-100">
                <h1 class="text-2xl font-bold text-indigo-600 tracking-tight">Kos<span class="text-slate-800">Pilihan</span>.</h1>
            </div>
            <nav class="mt-8 px-4 space-y-2">
                <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Menu Admin</p>
                
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl transition-colors hover:bg-indigo-50 hover:text-indigo-600 {{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : '' }}">
                    <i class="fas fa-home w-6"></i> <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('kos.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-colors hover:bg-indigo-50 hover:text-indigo-600 {{ request()->routeIs('kos.*') ? 'sidebar-active' : '' }}">
                    <i class="fas fa-building w-6"></i> <span class="font-medium">Data Kos</span>
                </a>

                <a href="{{ route('kriteria.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-colors hover:bg-indigo-50 hover:text-indigo-600 {{ request()->routeIs('kriteria.*') ? 'sidebar-active' : '' }}">
                    <i class="fas fa-sliders w-6"></i> <span class="font-medium">Kriteria & Bobot</span>
                </a>

                <a href="{{ route('topsis.result') }}" class="flex items-center px-4 py-3 rounded-xl transition-colors hover:bg-indigo-50 hover:text-indigo-600 {{ request()->routeIs('topsis.*') ? 'sidebar-active' : '' }}">
                    <i class="fas fa-chart-pie w-6"></i> <span class="font-medium">Hasil TOPSIS</span>
                </a>

                <div class="pt-8 mt-8 border-t border-slate-100">
                    <a href="{{ route('home') }}" target="_blank" class="flex items-center px-4 py-3 text-slate-500 hover:text-indigo-600">
                        <i class="fas fa-external-link-alt w-6"></i> <span class="font-medium">Lihat Website User</span>
                    </a>
                </div>
            </nav>
        </aside>
        @endauth

        <div class="flex-1 flex flex-col overflow-hidden">
            
            <header class="flex items-center justify-between h-20 px-6 bg-white border-b border-slate-100 lg:bg-transparent lg:border-none">
                
                @auth
                <button @click="sidebarOpen = !sidebarOpen" class="text-slate-500 focus:outline-none lg:hidden">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                @endauth

                @guest
                <div class="text-xl font-bold text-indigo-600 tracking-tight lg:hidden">
                    Kos<span class="text-slate-800">Pilihan</span>.
                </div>
                @endguest
                
                <div class="ml-auto flex items-center gap-6">

                    {{-- LOGIKA 2: TAMPILAN UNTUK USER BIASA (GUEST) --}}
                    @guest
                        <div class="hidden md:flex items-center gap-6 mr-2">
                            <a href="#daftarKos" class="text-slate-600 hover:text-indigo-600 font-medium transition {{ request()->routeIs('home') ? 'text-indigo-600 font-bold' : '' }}">
                                List Kos
                            </a>
                            <a href="{{ route('front.kuesioner') }}" class="text-slate-600 hover:text-indigo-600 font-medium transition {{ request()->routeIs('front.*') ? 'text-indigo-600 font-bold' : '' }}">
                                Cari Rekomendasi
                            </a>
                        </div>
                        <a href="{{ route('login') }}" class="px-6 py-2.5 bg-indigo-600 text-white rounded-full font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition transform hover:-translate-y-0.5 text-sm">
                            Login Admin
                        </a>
                    @endguest

                    {{-- LOGIKA 3: TAMPILAN UNTUK ADMIN (SUDAH LOGIN) --}}
                    @auth
                        <div x-data="{ dropdownOpen: false }" class="relative">
                            <button @click="dropdownOpen = !dropdownOpen" class="flex items-center gap-3 focus:outline-none bg-white md:bg-transparent p-1 rounded-full">
                                <div class="text-right hidden md:block">
                                    <span class="block text-sm font-bold text-slate-700">{{ Auth::user()->name ?? 'Administrator' }}</span>
                                    <span class="block text-xs text-slate-400">Admin Panel</span>
                                </div>
                                <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold border border-indigo-200">
                                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                                </div>
                                <i class="fas fa-chevron-down text-slate-400 text-xs hidden md:block"></i>
                            </button>

                            <div x-show="dropdownOpen" 
                                @click.away="dropdownOpen = false"
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50"
                                style="display: none;">
                                
                                <div class="px-4 py-2 border-b border-slate-50">
                                    <p class="text-xs text-slate-400">Login sebagai</p>
                                    <p class="text-sm font-bold text-slate-700 truncate">{{ Auth::user()->email ?? 'admin@spk.com' }}</p>
                                </div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 transition flex items-center gap-2">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth

                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-50 p-6 {{ !Auth::check() ? 'max-w-7xl mx-auto w-full' : '' }}">
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-teal-50 border border-teal-100 text-teal-700 flex items-center gap-3">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-100 text-rose-700 flex items-center gap-3">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>