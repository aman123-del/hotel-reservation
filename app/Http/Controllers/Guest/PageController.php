<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use App\Models\Room;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $roomTypes = RoomType::all();
        return view('guest.home', compact('roomTypes'));
    }

    public function rooms()
    {
        $rooms = Room::with('type')->where('status', 'available')->get();
        return view('guest.rooms.index', compact('rooms'));
    }

    public function showRoom($id)
    {
        $room = Room::with('type')->findOrFail($id);
        return view('guest.rooms.show', compact('room'));
    }
}
