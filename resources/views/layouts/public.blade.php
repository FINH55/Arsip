<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E Arsip Desa Wanayasa</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js (Untuk mendukung interaksi interaktif jika ke depan ada menu tambahan) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .bg-nu-green { background-color: #00b7ff; }
        .text-nu-green { color: #00b7ff; }
        .hover-text-nu:hover { color: #00b7ff; }
        .border-nu-green { border-color: #00b7ff; }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <!-- Logo Placeholder -->
                        <div class="w-8 h-8 bg-nu-green rounded-lg flex items-center justify-center text-white font-bold">U</div>
                        <span class="font-bold text-xl text-gray-800 tracking-tight">E Arsip <span class="text-nu-green">Desa Wanayasa</span></span>
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    @auth
                        @php
                            $dashboardRoute = (auth()->user()->isAdmin() || auth()->user()->isPimpinan()) 
                                ? route('admin.dashboard') 
                                : route('portal.dashboard');
                        @endphp
                        <a href="{{ $dashboardRoute }}" class="text-sm font-medium text-gray-600 hover:text-nu-green transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-nu-green transition-colors">
                            Login 
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 mt-12">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-gray-400 text-sm">
                &copy; {{ date('Y') }} Pemerintah Desa Wanayasa.
            </p>
        </div>
    </footer>

</body>
</html>