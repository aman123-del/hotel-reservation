@extends('layouts.guest_public')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <!-- Placeholder for Room Image -->
                            <div class="h-80 rounded-2xl overflow-hidden shadow-lg mb-6">
                                <img src="{{ asset('images/rooms/room' . ($room->id % 3 + 1) . '.png') }}" alt="Kamar {{ $room->room_number }}" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold mb-4">Kamar {{ $room->room_number }}</h1>
                            <p class="text-xl text-gray-600 mb-2">{{ $room->type->name }}</p>
                            <div class="text-2xl font-bold text-blue-600 mb-6">
                                Rp {{ number_format($room->type->price_per_night, 0, ',', '.') }}
                                <span class="text-sm text-gray-500 font-normal">/ malam</span>
                            </div>

                            <div class="mb-6">
                                <h3 class="text-lg font-semibold mb-2">Deskripsi</h3>
                                <p class="text-gray-700">{{ $room->type->description }}</p>
                            </div>

                            <div class="mb-8">
                                <h3 class="text-lg font-semibold mb-2">Detail</h3>
                                <ul class="list-disc list-inside text-gray-700">
                                    <li>Kapasitas: {{ $room->type->capacity }} Orang</li>
                                    <li>Status: <span class="uppercase font-bold {{ $room->status === 'available' ? 'text-green-600' : 'text-red-600' }}">{{ $room->status === 'available' ? 'Tersedia' : 'Tidak Tersedia' }}</span></li>
                                </ul>
                            </div>

                            @if($room->status === 'available')
                                <a href="{{ route('bookings.create', ['room_id' => $room->id]) }}" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded transition duration-150">
                                    Pesan Kamar Ini
                                </a>
                            @else
                                <button disabled class="block w-full text-center bg-gray-400 text-white font-bold py-3 px-4 rounded cursor-not-allowed">
                                    Kamar Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8">
                <a href="{{ route('rooms.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">&larr; Kembali ke Daftar Kamar</a>
            </div>
        </div>
    </div>
@endsection
