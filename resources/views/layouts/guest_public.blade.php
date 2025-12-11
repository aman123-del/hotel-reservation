<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Hotel Reserve') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        primary: '#0055D4',
                        secondary: '#00C2CB',
                        accent: '#FFB703',
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-800">
    <div class="min-h-screen flex flex-col">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg sticky top-0 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="shrink-0 flex items-center">
                            <a href="{{ route('home') }}" class="flex items-center gap-2">
                                <span class="bg-gradient-to-r from-primary to-secondary text-transparent bg-clip-text text-3xl font-extrabold tracking-tight">
                                    Hotel Reserve
                                </span>
                            </a>
                        </div>
                    </div>

                    <!-- Desktop Menu -->
                    <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-8">
                        <a href="{{ route('home') }}" class="text-gray-600 hover:text-primary font-semibold text-sm transition duration-300">Beranda</a>
                        <a href="{{ route('rooms.index') }}" class="text-gray-600 hover:text-primary font-semibold text-sm transition duration-300">Kamar Kami</a>
                        
                        @auth
                            <div class="relative ml-3 group">
                                <a href="{{ url('/dashboard') }}" class="flex items-center gap-2 text-primary font-bold bg-blue-50 px-4 py-2 rounded-full hover:bg-blue-100 transition duration-300">
                                    <span>Dashboard</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </a>
                            </div>
                        @else
                            <div class="flex items-center gap-4">
                                <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-primary transition">Masuk</a>
                                <a href="{{ route('register') }}" class="text-sm font-bold bg-gradient-to-r from-primary to-secondary text-white px-5 py-2.5 rounded-full hover:shadow-lg hover:opacity-90 transition duration-300 transform hover:-translate-y-0.5">
                                    Daftar
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="flex-grow">
            @yield('content')
        </main>

        <footer class="bg-gray-900 text-white mt-auto">
            <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="col-span-1 md:col-span-1">
                        <h3 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-cyan-300 text-transparent bg-clip-text mb-4">Hotel Reserve</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            Pengalaman menginap mewah dan tak terlupakan di jantung kota. Kenyamanan Anda adalah prioritas kami.
                        </p>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-4 text-white">Tautan Cepat</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="{{ route('home') }}" class="hover:text-secondary transition">Beranda</a></li>
                            <li><a href="{{ route('rooms.index') }}" class="hover:text-secondary transition">Kamar</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-4 text-white">Hubungi Kami</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li>Jakarta, Indonesia</li>
                            <li>support@hotelreserve.com</li>
                            <li>+62 123 4567 890</li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-4 text-white">Newsletter</h4>
                        <div class="flex flex-col gap-2">
                             <input type="email" placeholder="Email Anda" class="px-4 py-2 rounded bg-gray-800 border border-gray-700 text-white focus:outline-none focus:border-primary transition">
                             <button class="bg-primary hover:bg-blue-600 text-white px-4 py-2 rounded font-semibold transition">Langganan</button>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-12 pt-8 text-center text-sm text-gray-500">
                    &copy; {{ date('Y') }} Hotel Reserve. Hak Cipta Dilindungi.
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
