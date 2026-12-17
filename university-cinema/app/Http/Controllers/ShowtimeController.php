<?php

namespace App\Http\Controllers;

use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShowtimeController extends Controller
{
    // Get showtimes for a specific movie
    public function index($movieId)
    {
        $showtimes = Showtime::where('Movie_ID', $movieId)->get();

        return response()->json([
            'success' => true,
            'message' => $showtimes->isEmpty()
                ? 'No showtimes found'
                : 'Showtimes retrieved successfully',
            'data' => $showtimes
        ]);
    }

   
// Get available and booked seats
public function seats($showtimeId)
{
    $showtime = Showtime::find($showtimeId);

    if (!$showtime) {
        return response()->json([
            'success' => false,
            'message' => 'Showtime not found'
        ], 404);
    }

    // Get seats that have active bookings
    $bookedSeats = DB::table('Bookings')
        ->where('Showtime_ID', $showtimeId)
        ->where('Booking_Status', 'Active')
        ->pluck('Seat_Number')
        ->toArray();

    // Generate seats based on showtime capacity
    $seats = [];
    $totalSeats = (int) $showtime->Total_Seats;

    for ($row = 0; $row < 4; $row++) {
        for ($number = 1; $number <= 10; $number++) {

            $seatIndex = ($row * 10) + $number;

            if ($seatIndex > $totalSeats) {
                break 2;
            }

            $seatNumber = chr(65 + $row) . $number;

            $seats[] = [
                'seat_number' => $seatNumber,
                'status' => in_array($seatNumber, $bookedSeats)
                    ? 'Booked'
                    : 'Available'
            ];
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Seats retrieved successfully',
        'data' => [
            'showtime_id' => $showtimeId,
            'total_seats' => $totalSeats,
            'seats' => $seats
        ]
    ]);
}

}
