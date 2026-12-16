<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    // Database table
    protected $table = 'Bookings';

    // Primary key
    protected $primaryKey = 'Booking_ID';

    // Disable timestamps
    public $timestamps = false;

    // Fields allowed for mass assignment
    protected $fillable = [
        'User_ID',
        'Showtime_ID',
        'Seat_Number',
        'Reference_ID',
        'Booking_Status',
    ];
}

