<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@hotel.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Guest
        \App\Models\User::create([
            'name' => 'Guest User',
            'email' => 'guest@hotel.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // Room Types
        $deluxe = \App\Models\RoomType::create([
            'name' => 'Deluxe Room',
            'description' => 'A spacious room with a view.',
            'price_per_night' => 500000,
            'capacity' => 2,
        ]);

        $suite = \App\Models\RoomType::create([
            'name' => 'Executive Suite',
            'description' => 'Luxury suite with living room.',
            'price_per_night' => 1200000,
            'capacity' => 4,
        ]);

        // Rooms
        for ($i = 101; $i <= 105; $i++) {
            \App\Models\Room::create([
                'room_type_id' => $deluxe->id,
                'room_number' => (string)$i,
                'status' => 'available',
            ]);
        }

        for ($i = 201; $i <= 203; $i++) {
            \App\Models\Room::create([
                'room_type_id' => $suite->id,
                'room_number' => (string)$i,
                'status' => 'available',
            ]);
        }

        // Bookings
        $user = \App\Models\User::where('email', 'guest@hotel.com')->first();
        $room = \App\Models\Room::first();

        \App\Models\Booking::create([
            'user_id' => $user->id,
            'room_id' => $room->id,
            'check_in' => now()->addDays(1),
            'check_out' => now()->addDays(3),
            'total_price' => 1000.00,
            'status' => 'pending',
        ]);
    }
}
