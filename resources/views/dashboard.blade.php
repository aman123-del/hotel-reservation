<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl bg-gradient-to-r from-primary to-secondary text-transparent bg-clip-text leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Hero Section -->
            <div class="bg-gradient-to-r from-primary to-secondary rounded-2xl shadow-xl overflow-hidden mb-10 text-white relative transform transition hover:scale-[1.01] duration-300">
                <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 rounded-full bg-white opacity-10 blur-2xl"></div>
                <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-60 h-60 rounded-full bg-white opacity-10 blur-2xl"></div>
                
                <div class="p-8 md:p-12 relative z-10 flex flex-col md:flex-row items-center justify-between">
                    <div class="mb-6 md:mb-0">
                        <h3 class="text-3xl md:text-5xl font-extrabold mb-3 tracking-tight">Halo, {{ Auth::user()->name }}!</h3>
                        <p class="text-blue-100 text-lg max-w-xl leading-relaxed">Siap untuk liburan berikutnya? Dapatkan penawaran eksklusif dan kenyamanan terbaik hanya untuk Anda.</p>
                    </div>
                    <a href="{{ route('rooms.index') }}" class="bg-accent text-gray-900 font-bold py-3.5 px-8 rounded-full shadow-lg hover:bg-yellow-400 hover:shadow-xl transition duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Cari Kamar
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                <!-- Stats Card -->
                <div class="bg-white rounded-2xl shadow-lg p-6 border-l-8 border-primary flex items-center hover:shadow-xl transition duration-300">
                    <div class="p-4 rounded-full bg-blue-50 text-primary mr-5">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm font-bold uppercase tracking-wide">Total Pemesanan</p>
                        <p class="text-3xl font-extrabold text-gray-900">{{ $bookings->count() }}</p>
                    </div>
                </div>

                <!-- Active Bookings Summary -->
                 <div class="bg-white rounded-2xl shadow-lg p-6 border-l-8 border-secondary flex items-center hover:shadow-xl transition duration-300">
                    <div class="p-4 rounded-full bg-teal-50 text-secondary mr-5">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm font-bold uppercase tracking-wide">Status Akun</p>
                        <p class="text-3xl font-extrabold text-gray-900">Aktif</p>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="bg-white rounded-2xl shadow-lg run-in overflow-hidden border border-gray-100">
                <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <div class="flex items-center gap-3">
                        <div class="w-1 h-6 bg-primary rounded-full"></div>
                        <h4 class="text-xl font-bold text-gray-900">Pemesanan Terakhir</h4>
                    </div>
                    <a href="{{ route('my-bookings') }}" class="text-primary hover:text-blue-800 text-sm font-bold flex items-center gap-1 transition">
                        Lihat Semua <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                
                @if($bookings->isEmpty())
                    <div class="p-16 text-center">
                        <div class="inline-block p-6 rounded-full bg-blue-50 mb-4">
                            <svg class="h-10 w-10 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg> 
                        </div>
                        <h5 class="text-xl font-bold text-gray-900 mb-2">Belum ada pemesanan</h5>
                        <p class="text-gray-500 mb-6">Mulai pengalaman Anda dengan memilih kamar terbaik kami.</p>
                        <a href="{{ route('rooms.index') }}" class="text-primary font-bold hover:underline">Mulai sekarang &rarr;</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/50 text-gray-500 uppercase text-xs font-bold tracking-wider border-b border-gray-100">
                                    <th class="px-8 py-5">Kamar</th>
                                    <th class="px-8 py-5">Tanggal Check-in</th>
                                    <th class="px-8 py-5">Status</th>
                                    <th class="px-8 py-5 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($bookings as $booking)
                                    <tr class="hover:bg-blue-50/30 transition duration-200">
                                        <td class="px-8 py-5">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-12 w-12 rounded-xl bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-primary font-bold shadow-sm">
                                                    {{ $booking->room->room_number }}
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-bold text-gray-900">{{ $booking->room->type->name }}</div>
                                                    <div class="text-xs text-gray-500 text-opacity-80">ID: #{{ $booking->id }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-5 text-gray-700 font-medium">
                                            {{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}
                                        </td>
                                        <td class="px-8 py-5">
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full border 
                                                {{ $booking->status === 'approved' ? 'bg-green-50 text-green-700 border-green-200' : 
                                                   ($booking->status === 'pending' ? 'bg-yellow-50 text-yellow-700 border-yellow-200' : 'bg-red-50 text-red-700 border-red-200') }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-5 text-right font-bold text-gray-900">
                                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
