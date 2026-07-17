<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Portal - E Arsip Desa Wanayasa</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js (Untuk Handle Menu Mobile) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .bg-nu-green { background-color: #00b7ff; }
        .hover-bg-nu-dark:hover { background-color: #0097d3; }
        .text-nu-green { color: #00b7ff }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased" x-data="{ mobileMenuOpen: false }">
    <div class="min-h-screen flex flex-col md:flex-row relative overflow-x-hidden">
        
        <!-- Backdrop Overlay untuk Mobile saat Sidebar Terbuka -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/50 z-40 md:hidden" 
             @click="mobileMenuOpen = false"></div>

        <!-- Sidebar -->
        <aside :class="mobileMenuOpen ? 'flex' : 'hidden'"
               class="w-64 bg-nu-green text-white flex-shrink-0 md:h-screen md:sticky md:top-0 md:flex flex-col fixed inset-y-0 left-0 z-50 transform md:transform-none transition-transform duration-200">
            
            <div class="p-6 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-nu-green font-bold text-xl">U</div>
                    <div>
                        <h2 class="text-lg font-bold leading-non tracking-tight">E Arsip Desa Wanayasa</h2>
                        <span class="text-xs text-green-200 uppercase tracking-widest">Portal User</span>
                    </div>
                </div>
                <!-- Tombol Close Sidebar Khusus Mobile -->
                <button @click="mobileMenuOpen = false" class="text-white md:hidden focus:outline-none p-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <a href="{{ route('home') }}" class="flex items-center px-4 py-3 rounded-lg hover-bg-nu-dark transition-colors mb-2 bg-white/5">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <span class="font-medium">Cari Arsip</span>
                </a>

                <a href="{{ route('portal.browse') }}" class="flex items-center px-4 py-3 rounded-lg hover-bg-nu-dark transition-colors mb-4 {{ request()->routeIs('portal.browse') ? 'bg-white/20' : 'bg-white/5' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                    <span class="font-medium">Jelajahi Katalog</span>
                </a>

                <div class="px-4 pb-2 text-xs font-semibold text-white/50 uppercase tracking-widest">Menu Utama</div>
                
                <a href="{{ route('portal.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover-bg-nu-dark transition-colors {{ request()->routeIs('portal.dashboard') ? 'bg-white/20' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span>Dashboard</span>
                </a>
                
                <a href="{{ route('portal.favorites') }}" class="flex items-center px-4 py-3 rounded-lg hover-bg-nu-dark transition-colors {{ request()->routeIs('portal.favorites') ? 'bg-white/20' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    <span>Arsip Favorit</span>
                </a>

                <a href="{{ route('portal.history') }}" class="flex items-center px-4 py-3 rounded-lg hover-bg-nu-dark transition-colors {{ request()->routeIs('portal.history') ? 'bg-white/20' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Riwayat Unduhan</span>
                </a>

                <div class="px-4 pb-2 pt-6 text-xs font-semibold text-white/50 uppercase tracking-widest">Akun</div>
                
                <a href="{{ route('portal.profile.edit') }}" class="flex items-center px-4 py-3 rounded-lg hover-bg-nu-dark transition-colors {{ request()->routeIs('portal.profile.*') ? 'bg-white/20' : '' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span>Edit Profil</span>
                </a>
            </nav>

            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3 mb-4 px-2">
                    <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center text-sm font-bold">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="overflow-hidden">
                        <div class="text-sm font-medium truncate">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-white/60 truncate">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center justify-center w-full px-4 py-2 rounded-lg bg-red-600/20 hover:bg-red-600 text-red-100 hover:text-white transition-all text-sm font-medium">
                        Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Mobile Header (Visible only on small screens) -->
        <div class="md:hidden bg-nu-green text-white p-4 flex justify-between items-center z-30 shadow-md">
            <span class="font-bold">Portal User</span>
            <!-- Tombol Hamburger Menu Mobile -->
            <button class="text-white focus:outline-none p-1 flex items-center gap-1" @click="mobileMenuOpen = true">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                <span class="text-sm font-medium">Menu</span>
            </button>
        </div>

        <!-- Main Content -->
        <main class="flex-1 p-6 md:p-10 overflow-y-auto">
            @if(session('success'))
                <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center shadow-sm" role="alert">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>