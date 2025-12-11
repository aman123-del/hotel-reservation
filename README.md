<p align="center"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></p>

# Hotel Reservation System

A modern Hotel Reservation System built with Laravel 12. This application allows efficient management of rooms, bookings, and guests.

## Features

-   **Admin Panel**:
    -   Dashboard with key metrics.
    -   Manage Room Types (Create, Edit, Delete).
    -   Manage Rooms (Availability, Status).
    -   Manage Bookings (Approve, Cancel, View).
-   **Guest Interface**:
    -   Browse available rooms.
    -   View room details and amenities.
    -   Book rooms.
    -   User Profile & Booking History.
-   **Authentication**:
    -   Secure login/registration for Guests and Admins.
    -   Role-based access control.

## Tech Stack

-   **Framework**: [Laravel 12](https://laravel.com)
-   **Database**: MySQL (via XAMPP)
-   **Frontend**: Blade Templates, Tailwind CSS
-   **Authentication**: Laravel Breeze / Custom Middleware

## Installation

1.  Clone the repository.
2.  Run `composer install`.
3.  Run `npm install && npm run build`.
4.  Copy `.env.example` to `.env` and configure your database settings.
5.  Run `php artisan key:generate`.
6.  Run `php artisan migrate --seed` (once seeders are ready).
7.  Serve the application: `php artisan serve`.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
