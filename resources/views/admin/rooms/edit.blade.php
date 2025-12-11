@extends('layouts.admin')

@section('header')
    Edit Kamar
@endsection

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="room_number" class="block text-gray-700 text-sm font-bold mb-2">Nomor Kamar:</label>
                <input type="text" name="room_number" id="room_number" value="{{ $room->room_number }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            <div class="mb-4">
                <label for="room_type_id" class="block text-gray-700 text-sm font-bold mb-2">Tipe Kamar:</label>
                <select name="room_type_id" id="room_type_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <option value="">Pilih Tipe Kamar</option>
                    @foreach($roomTypes as $type)
                        <option value="{{ $type->id }}" {{ $room->room_type_id == $type->id ? 'selected' : '' }}>{{ $type->name }} ({{ $type->capacity }} Orang) - ${{ number_format($type->price_per_night, 2) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status:</label>
                <select name="status" id="status" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <option value="available" {{ $room->status === 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                    <option value="booked" {{ $room->status === 'booked' ? 'selected' : '' }}>Dipesan (Booked)</option>
                    <option value="maintenance" {{ $room->status === 'maintenance' ? 'selected' : '' }}>Perbaikan (Maintenance)</option>
                </select>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Perbarui
                </button>
                <a href="{{ route('admin.rooms.index') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
