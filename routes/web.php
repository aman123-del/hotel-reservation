<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\Guest\PageController::class, 'home'])->name('home');
Route::get('/rooms', [\App\Http\Controllers\Guest\PageController::class, 'rooms'])->name('rooms.index');
Route::get('/rooms/{id}', [\App\Http\Controllers\Guest\PageController::class, 'showRoom'])->name('rooms.show');

Route::get('/dashboard', function () {
    $bookings = \App\Models\Booking::where('user_id', auth()->id())
        ->with(['room.type'])
        ->latest()
        ->limit(5)
        ->get();
        
    return view('dashboard', compact('bookings'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/bookings/create', [\App\Http\Controllers\Guest\BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [\App\Http\Controllers\Guest\BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [\App\Http\Controllers\Guest\BookingController::class, 'index'])->name('my-bookings');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', \App\Http\Controllers\Admin\DashboardController::class)->name('dashboard');

    Route::resource('room_types', \App\Http\Controllers\Admin\RoomTypeController::class);
    Route::resource('rooms', \App\Http\Controllers\Admin\RoomController::class);
    Route::resource('bookings', \App\Http\Controllers\Admin\BookingController::class)->only(['index', 'show', 'update']);
});
