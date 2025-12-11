@extends('layouts.guest_public')

@section('content')
    <!-- Hero Section -->
    <div class="relative bg-white overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-br from-primary via-blue-700 to-secondary opacity-90"></div>
            <!-- Decorative shapes -->
            <div class="absolute top-0 left-0 -ml-20 -mt-20 w-80 h-80 rounded-full bg-white opacity-10 blur-3xl"></div>
            <div class="absolute bottom-0 right-0 -mr-20 -mb-20 w-96 h-96 rounded-full bg-secondary opacity-20 blur-3xl"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 text-center z-10">
            <h1 class="text-4xl md:text-6xl font-extrabold text-white tracking-tight mb-6 drop-shadow-md">
                Selamat Datang di <span class="text-accent">Hotel Reserve</span>
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-blue-100 mb-10 leading-relaxed">
                Nikmati kemewahan dan kenyamanan tiada tara. Destinasi impian untuk liburan sempurna Anda dimulai di sini.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('rooms.index') }}" class="px-8 py-4 bg-accent hover:bg-yellow-400 text-gray-900 font-bold rounded-full shadow-lg hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 text-lg">
                    Pesan Sekarang
                </a>
                <a href="#featured" class="px-8 py-4 bg-transparent border-2 border-white text-white font-bold rounded-full hover:bg-white hover:text-primary transition duration-300 text-lg">
                    Jelajahi Kamar
                </a>
            </div>
        </div>
    </div>

    <!-- Featured Room Types -->
    <div id="featured" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-sm font-bold text-primary uppercase tracking-wide mb-2">Pilihan Terbaik</h2>
                <h3 class="text-3xl md:text-4xl font-extrabold text-gray-900">Kamar Eksklusif Kami</h3>
                <div class="w-24 h-1 bg-gradient-to-r from-primary to-secondary mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($roomTypes as $type)
                    <div class="group bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 border border-gray-100 flex flex-col h-full transform hover:-translate-y-2">
                        <!-- Placeholder Image -->
                        <div class="h-56 relative overflow-hidden group-hover:scale-105 transition duration-500">
                             <img src="{{ asset('images/rooms/room' . (($loop->index % 3) + 1) . '.png') }}" alt="{{ $type->name }}" class="w-full h-full object-cover">
                        </div>
                        
                        <div class="p-8 flex-grow flex flex-col">
                            <h3 class="text-2xl font-bold mb-3 text-gray-800 group-hover:text-primary transition">{{ $type->name }}</h3>
                            <p class="text-gray-600 mb-6 flex-grow leading-relaxed">{{ Str::limit($type->description, 100) }}</p>
                            
                            <div class="flex justify-between items-end border-t border-gray-100 pt-6 mt-auto">
                                <div>
                                    <span class="text-gray-400 text-xs uppercase font-semibold">Mulai dari</span>
                                    <div class="text-2xl font-bold text-primary">Rp {{ number_format($type->price_per_night, 0, ',', '.') }}<span class="text-sm text-gray-500 font-medium">/malam</span></div>
                                </div>
                                <a href="{{ route('rooms.index') }}" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-50 text-primary hover:bg-primary hover:text-white transition duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-16 text-center">
                 <a href="{{ route('rooms.index') }}" class="inline-flex items-center text-primary font-bold hover:text-blue-800 transition text-lg">
                    Lihat Semua Kamar <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                 </a>
            </div>
        </div>
    </div>
@endsection
