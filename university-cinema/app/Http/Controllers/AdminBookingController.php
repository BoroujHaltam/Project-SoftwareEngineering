<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AdminBookingController extends Controller
{
    // Get all bookings for admin
    public function index(Request $request)
    {
        // 1. Check admin role
        if ($request->user()->Role !== 'Admin') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Admin only.'
            ], 403);
        }

        // 2. Validate filters
        $validator = Validator::make($request->all(), [
            'showtime_id' => 'nullable|integer|min:1',
            'status' => 'nullable|in:Active,Cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // 3. Get bookings with related information
        $query = DB::table('Bookings')
            ->join('Users', 'Bookings.User_ID', '=', 'Users.User_ID')
            ->join('Showtimes', 'Bookings.Showtime_ID', '=', 'Showtimes.Showtime_ID')
            ->join('Movies', 'Showtimes.Movie_ID', '=', 'Movies.Movie_ID')
            ->select(
                'Bookings.Booking_ID',
                'Bookings.Reference_ID',
                'Bookings.Seat_Number',
                'Bookings.Booking_Status',
                'Users.Name as Student_Name',
                'Users.Email as Student_Email',
                'Movies.Title as Movie_Title',
                'Showtimes.Show_Date',
                'Showtimes.Show_Time'
            );

        // 4. Apply filters
        if ($request->filled('showtime_id')) {
            $query->where(
                'Bookings.Showtime_ID',
                $request->showtime_id
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'Bookings.Booking_Status',
                $request->status
            );
        }

        // 5. Retrieve bookings
        $bookings = $query
            ->orderByDesc('Bookings.Booking_ID')
            ->get();

        return response()->json([
            'success' => true,
            'message' => $bookings->isEmpty()
                ? 'No bookings found'
                : 'Bookings retrieved successfully',
            'data' => $bookings
        ]);
    }
}


