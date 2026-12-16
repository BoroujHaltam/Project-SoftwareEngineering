<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Showtime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Database\QueryException;

class BookingController extends Controller
{
    // Create a booking and generate a ticket
    public function store(Request $request)
    {
        // 1. Validate request data
        $validator = Validator::make($request->all(), [
            'showtime_id' => 'required|integer|min:1',
            'seat_number' => [
                'required',
                'string',
                'regex:/^[A-D](10|[1-9])$/'
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $booking = DB::transaction(function () use ($request) {

                // 2. Find and lock the showtime
                $showtime = Showtime::where(
                    'Showtime_ID',
                    $request->showtime_id
                )->lockForUpdate()->first();

                if (!$showtime) {
                    return null;
                }

                // 3. Check if showtime has already started
                $showtimeDateTime = Carbon::parse(
                    $showtime->Show_Date . ' ' . $showtime->Show_Time
                );

                if ($showtimeDateTime->isPast()) {
                    return 'past_showtime';
                }

                // 4. Check if seat is already booked
                $alreadyBooked = Booking::where(
                    'Showtime_ID',
                    $request->showtime_id
                )
                ->where('Seat_Number', $request->seat_number)
                ->where('Booking_Status', 'Active')
                ->exists();

                if ($alreadyBooked) {
                    return 'already_booked';
                }

                // 5. Generate a unique ticket reference
                do {
                    $referenceId = 'CIN-' . Str::upper(Str::random(12));
                } while (
                    Booking::where('Reference_ID', $referenceId)->exists()
                );

                // 6. Create the booking
                return Booking::create([
                    'User_ID' => $request->user()->User_ID,
                    'Showtime_ID' => $showtime->Showtime_ID,
                    'Seat_Number' => $request->seat_number,
                    'Reference_ID' => $referenceId,
                    'Booking_Status' => 'Active',
                ]);
            });

            // 7. Handle booking results
            if ($booking === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Showtime not found'
                ], 404);
            }

            if ($booking === 'past_showtime') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot book a past showtime'
                ], 400);
            }

            if ($booking === 'already_booked') {
                return response()->json([
                    'success' => false,
                    'message' => 'This seat is already booked'
                ], 409);
            }

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully',
                'data' => [
                    'booking_id' => $booking->Booking_ID,
                    'reference_id' => $booking->Reference_ID,
                    'showtime_id' => $booking->Showtime_ID,
                    'seat_number' => $booking->Seat_Number,
                    'booking_status' => $booking->Booking_Status
                ]
            ], 201);

        } catch (QueryException $e) {

            // Handle duplicate active seat constraint
            if (in_array($e->errorInfo[1] ?? null, [1062])) {
                return response()->json([
                    'success' => false,
                    'message' => 'This seat is already booked'
                ], 409);
            }

            throw $e;
        }
    }

    // Get student's bookings - Feature 5
    public function myBookings(Request $request)
{
    $bookings = DB::table('Bookings')
        ->join('Showtimes', 'Bookings.Showtime_ID', '=', 'Showtimes.Showtime_ID')
        ->join('Movies', 'Showtimes.Movie_ID', '=', 'Movies.Movie_ID')
        ->where('Bookings.User_ID', $request->user()->User_ID)
        ->select(
            'Bookings.Booking_ID',
            'Bookings.Reference_ID',
            'Bookings.Seat_Number',
            'Bookings.Booking_Status',
            'Movies.Title as Movie_Title',
            'Showtimes.Show_Date',
            'Showtimes.Show_Time'
        )
        ->orderByDesc('Bookings.Booking_ID')
        ->get();

    return response()->json([
        'success' => true,
        'message' => $bookings->isEmpty()
            ? 'You have no bookings yet'
            : 'Your bookings retrieved successfully',
        'data' => $bookings
    ]);
}

public function cancel(Request $request, $id)
{
    $booking = Booking::find($id);

    // Check if booking exists
    if (!$booking) {
        return response()->json([
            'success' => false,
            'message' => 'Booking not found'
        ], 404);
    }

    // Check booking ownership
    if ($booking->User_ID !== $request->user()->User_ID) {
        return response()->json([
            'success' => false,
            'message' => 'You are not allowed to cancel this booking'
        ], 403);
    }

    // Check booking status
    if ($booking->Booking_Status !== 'Active') {
        return response()->json([
            'success' => false,
            'message' => 'Only active bookings can be cancelled'
        ], 409);
    }

    // Check if showtime has already started
    $showtime = Showtime::find($booking->Showtime_ID);

    $showtimeDateTime = Carbon::parse(
        $showtime->Show_Date . ' ' . $showtime->Show_Time
    );

    if ($showtimeDateTime->isPast()) {
        return response()->json([
            'success' => false,
            'message' => 'Cannot cancel a booking after the showtime has started'
        ], 409);
    }

    // Update booking status
    $booking->Booking_Status = 'Cancelled';
    $booking->save();

    return response()->json([
        'success' => true,
        'message' => 'Booking cancelled successfully',
        'data' => [
            'booking_id' => $booking->Booking_ID,
            'reference_id' => $booking->Reference_ID,
            'booking_status' => $booking->Booking_Status
        ]
    ]);
}
}

