@extends('layouts.guest_public')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold mb-8 text-gray-800">Kamar Tersedia</h1>

            @if($rooms->isEmpty())
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <p class="text-gray-600">Tidak ada kamar tersedia saat ini. Silakan periksa kembali nanti.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($rooms as $room)
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            <div class="h-48 overflow-hidden relative">
                                <img src="{{ asset('images/rooms/room' . (($loop->index % 3) + 1) . '.png') }}" alt="Room {{ $room->room_number }}" class="w-full h-full object-cover transition duration-300 hover:scale-110">
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-800">Kamar {{ $room->room_number }}</h3>
                                        <span class="text-sm text-gray-500">{{ $room->type->name }}</span>
                                    </div>
                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full uppercase font-semibold tracking-wide">Tersedia</span>
                                </div>
                                
                                <p class="text-gray-600 mb-4 text-sm">{{ $room->type->description }}</p>
                                
                                <div class="border-t pt-4 flex justify-between items-center">
                                    <div>
                                        <span class="text-2xl font-bold text-gray-900">Rp {{ number_format($room->type->price_per_night, 0, ',', '.') }}</span>
                                        <span class="text-sm text-gray-500">/ malam</span>
                                    </div>
                                    <a href="{{ route('rooms.show', $room->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-150">
                                        Pesan Sekarang
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
