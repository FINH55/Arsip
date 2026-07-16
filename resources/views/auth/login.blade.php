<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E Arsip Desa Wanayasa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <div class="bg-[#00b7ff] p-8 text-center">
            <h1 class="text-2xl font-bold text-white mb-2">Login</h1>
            <p class="text-green-100 text-sm">Masuk untuk mengelola arsip digital</p>
        </div>

        <div class="p-8">
            @if ($errors->any())
                <div class="mb-4 bg-red-50 text-red-600 p-3 rounded-lg text-sm">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" id="email" required autofocus
                        class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-[#00b7ff] focus:ring-2 focus:ring-green-100 outline-none transition-all">
                </div>
                
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:border-[#00b7ff] focus:ring-2 focus:ring-green-100 outline-none transition-all">
                </div>

                <button type="submit" class="w-full bg-[#00b7ff] hover:bg-[#0096cc] text-white font-bold py-3 px-4 rounded-lg transition-colors shadow-lg shadow-blue-900/10">
                    Masuk Aplikasi
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-sm text-gray-400 hover:text-gray-600">Kembali ke Halaman Depan</a>
            </div>
        </div>
    </div>

</body>
</html>
