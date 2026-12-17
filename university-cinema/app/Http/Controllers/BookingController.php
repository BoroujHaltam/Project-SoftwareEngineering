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
        // Only students can book seats
        if ($request->user()->Role !== 'Student') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Students only.'
            ], 403);
        }

        // Validate request data
        $validator = Validator::make($request->all(), [
            'showtime_id' => 'required|integer|min:1',
            'seat_number' => [
                'required',
                'string',
                'regex:/^[A-D](?:[1-9]|10)$/'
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

                // Find and lock the showtime
                $showtime = Showtime::where(
                    'Showtime_ID',
                    $request->showtime_id
                )->lockForUpdate()->first();

                if (!$showtime) {
                    return 'showtime_not_found';
                }

                // Check if showtime has started
                $showtimeDateTime = Carbon::parse(
                    $showtime->Show_Date . ' ' . $showtime->Show_Time
                );

                if (now()->greaterThanOrEqualTo($showtimeDateTime)) {
                    return 'showtime_started';
                }

                // Check if seat is within the showtime capacity
                $row = ord($request->seat_number[0]) - 65;
                $number = (int) substr($request->seat_number, 1);

                $seatIndex = ($row * 10) + $number;

                if ($seatIndex > $showtime->Total_Seats) {
                    return 'invalid_seat';
                }

                // Check if the seat is already booked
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

                // Generate a unique ticket reference
                do {
                    $referenceId = 'CIN-' . Str::upper(Str::random(12));
                } while (
                    Booking::where('Reference_ID', $referenceId)->exists()
                );

                // Create the booking
                return Booking::create([
                    'User_ID' => $request->user()->User_ID,
                    'Showtime_ID' => $showtime->Showtime_ID,
                    'Seat_Number' => $request->seat_number,
                    'Reference_ID' => $referenceId,
                    'Booking_Status' => 'Active',
                ]);
            });

            // Handle booking results
            if ($booking === 'showtime_not_found') {
                return response()->json([
                    'success' => false,
                    'message' => 'Showtime not found'
                ], 404);
            }

            if ($booking === 'showtime_started') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot book a showtime that has already started'
                ], 400);
            }

            if ($booking === 'invalid_seat') {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid seat number for this showtime'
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

            // Handle duplicate database constraints
            if (($e->errorInfo[1] ?? null) == 1062) {
                return response()->json([
                    'success' => false,
                    'message' => 'This seat is already booked'
                ], 409);
            }

            throw $e;
        }
    }

    // Get student's bookings
    public function myBookings(Request $request)
    {
        // Only students can view their bookings
        if ($request->user()->Role !== 'Student') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Students only.'
            ], 403);
        }

        $bookings = DB::table('Bookings')
            ->join(
                'Showtimes',
                'Bookings.Showtime_ID',
                '=',
                'Showtimes.Showtime_ID'
            )
            ->join(
                'Movies',
                'Showtimes.Movie_ID',
                '=',
                'Movies.Movie_ID'
            )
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

    // Cancel student's booking
    public function cancel(Request $request, $id)
    {
        // Only students can cancel bookings
        if ($request->user()->Role !== 'Student') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Students only.'
            ], 403);
        }

        $result = DB::transaction(function () use ($request, $id) {

            // Find and lock the booking
            $booking = Booking::where('Booking_ID', $id)
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return 'booking_not_found';
            }

            // Check booking ownership
            if ((int) $booking->User_ID !== (int) $request->user()->User_ID) {
                return 'not_owner';
            }

            // Check booking status
            if ($booking->Booking_Status !== 'Active') {
                return 'not_active';
            }

            // Find and lock the showtime
            $showtime = Showtime::where(
                'Showtime_ID',
                $booking->Showtime_ID
            )->lockForUpdate()->first();

            if (!$showtime) {
                return 'showtime_not_found';
            }

            // Check if showtime has started
            $showtimeDateTime = Carbon::parse(
                $showtime->Show_Date . ' ' . $showtime->Show_Time
            );

            if (now()->greaterThanOrEqualTo($showtimeDateTime)) {
                return 'showtime_started';
            }

            // Update booking status
            $booking->Booking_Status = 'Cancelled';
            $booking->save();

            return $booking;
        });

        // Handle cancellation results
        if ($result === 'booking_not_found') {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }

        if ($result === 'not_owner') {
            return response()->json([
                'success' => false,
                'message' => 'You are not allowed to cancel this booking'
            ], 403);
        }

        if ($result === 'not_active') {
            return response()->json([
                'success' => false,
                'message' => 'Only active bookings can be cancelled'
            ], 409);
        }

        if ($result === 'showtime_not_found') {
            return response()->json([
                'success' => false,
                'message' => 'Showtime not found'
            ], 404);
        }

        if ($result === 'showtime_started') {
            return response()->json([
                'success' => false,
                'message' => 'Cannot cancel booking after showtime has started'
            ], 409);
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully',
            'data' => [
                'booking_id' => $result->Booking_ID,
                'reference_id' => $result->Reference_ID,
                'booking_status' => $result->Booking_Status
            ]
        ]);
    }
}
