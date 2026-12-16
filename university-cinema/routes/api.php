
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ShowtimeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminBookingController;

// Authentication API
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Public Movies API
Route::get('/movies', [MovieController::class, 'index']);
Route::get('/movies/{id}', [MovieController::class, 'show']);

// Public Showtimes API
Route::get('/movies/{movieId}/showtimes', [ShowtimeController::class, 'index']);
Route::get('/showtimes/{showtimeId}/seats', [ShowtimeController::class, 'seats']);

// Test Backend API
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'University Cinema API is working!'
    ]);
});

// Protected API (Requires Login)
Route::middleware('auth:sanctum')->group(function () {

    // Current User
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Logout
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Booking API
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/me', [BookingController::class, 'myBookings']);
    Route::patch('/bookings/{id}/cancel', [BookingController::class, 'cancel']);

    // Admin Bookings API
    Route::get('/admin/bookings', [AdminBookingController::class, 'index']);
});
