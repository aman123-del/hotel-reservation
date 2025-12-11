<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'total_rooms' => Room::count(),
            'total_room_types' => RoomType::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'available_rooms' => Room::where('status', 'available')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
