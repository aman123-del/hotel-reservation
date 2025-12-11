@extends('layouts.admin')

@section('header')
    Detail Pemesanan #{{ $booking->id }}
@endsection

@section('content')
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-bold mb-4">Informasi Tamu</h3>
                <p><strong>Nama:</strong> {{ $booking->user->name ?? 'Tamu' }}</p>
                <p><strong>Email:</strong> {{ $booking->user->email ?? 'N/A' }}</p>
            </div>
            <div>
                <h3 class="text-lg font-bold mb-4">Informasi Kamar</h3>
                <p><strong>Nomor Kamar:</strong> {{ $booking->room->room_number ?? 'N/A' }}</p>
                <p><strong>Tipe:</strong> {{ $booking->room->type->name ?? 'N/A' }}</p>
                <p><strong>Harga/Malam:</strong> Rp {{ number_format($booking->room->type->price_per_night ?? 0, 0, ',', '.') }}</p>
            </div>
        </div>
        
        <div class="mt-6 border-t pt-6">
            <h3 class="text-lg font-bold mb-4">Detail Pemesanan</h3>
            <p><strong>Check In:</strong> {{ $booking->check_in->format('Y-m-d') }}</p>
            <p><strong>Check Out:</strong> {{ $booking->check_out->format('Y-m-d') }}</p>
            <p><strong>Total Harga:</strong> Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
            <p><strong>Status Saat Ini:</strong> {{ ucfirst($booking->status) }}</p>
        </div>

        <div class="mt-6 border-t pt-6">
            <h3 class="text-lg font-bold mb-4">Perbarui Status</h3>
            <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="flex items-center gap-4">
                @csrf
                @method('PUT')
                <select name="status" class="shadow border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                    <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi (Confirmed)</option>
                    <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                    <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
                </select>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Perbarui Status
                </button>
            </form>
        </div>
    </div>

    <div class="flex justify-end">
        <a href="{{ route('admin.bookings.index') }}" class="text-blue-500 hover:text-blue-700">Kembali ke Daftar</a>
    </div>
@endsection
