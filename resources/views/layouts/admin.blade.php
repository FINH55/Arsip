<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E Arsip Desa Wanayasa</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-nu-green { background-color: #00b7ff; }
        .text-nu-green { color: #00b7ff; }
        .hover-bg-nu-dark:hover { background-color: #00b7ff; }
    </style>
</head>
<body class="bg-gray-50">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-nu-green text-white hidden md:flex flex-col">
            <div class="p-6 flex items-center justify-center border-b border-white/10">
                <h1 class="text-xl font-bold tracking-wider">E-ARSIP Desa Wanayasa</h1>
            </div>
            
            <nav class="flex-1 overflow-y-auto py-4">
                <ul class="space-y-1 px-3">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover-bg-nu-dark transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : '' }}">
                            <span class="font-medium">Dashboard</span>
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                    <div class="pt-4 pb-1 px-4 text-xs font-semibold text-white/60 uppercase tracking-widest">Master Data</div>
                    <li>
                        <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-3 rounded-lg hover-bg-nu-dark transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-white/20' : '' }}">
                            <span class="font-medium">Kategori Arsip</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg hover-bg-nu-dark transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-white/20' : '' }}">
                            <span class="font-medium">Manajemen User</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.logs.index') }}" class="flex items-center px-4 py-3 rounded-lg hover-bg-nu-dark transition-colors {{ request()->routeIs('admin.logs.*') ? 'bg-white/20' : '' }}">
                            <span class="font-medium">Log Aktivitas</span>
                        </a>
                    </li>
                    @endif
                    <div class="pt-4 pb-1 px-4 text-xs font-semibold text-white/60 uppercase tracking-widest">Manajemen</div>

                    <li>
                        <a href="{{ route('admin.archives.index') }}" class="flex items-center px-4 py-3 rounded-lg hover-bg-nu-dark transition-colors {{ request()->routeIs('admin.archives.*') ? 'bg-white/20' : '' }}">
                            <span class="font-medium">Data Arsip</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center font-bold">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-white/70">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                </div>
            </div>
            <div class="px-4 py-4 mt-auto">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center w-full px-4 py-2.5 rounded-lg text-red-200 hover:text-white hover:bg-red-500/20 transition-colors">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span class="font-medium">Logout</span>
            </button>
        </form>
    </div>
</aside>


        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Header (Mobile Only / Utility) -->
            <header class="bg-white shadow-sm border-b md:hidden flex items-center justify-between p-4">
                <h1 class="text-nu-green font-bold text-lg">E-ARSIP Desa Wanayasa</h1>
                <button class="text-gray-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>
            </header>

            <!-- Main Scrollable Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                <!-- Flash Message -->
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-lg bg-green-50 border-l-4 border-nu-green text-green-800 flex items-center shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif
                
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-red-50 border-l-4 border-red-500 text-red-800 shadow-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
