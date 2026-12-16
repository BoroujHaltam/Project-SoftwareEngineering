<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Showtime extends Model
{
    // Database table
    protected $table = 'Showtimes';

    // Primary key
    protected $primaryKey = 'Showtime_ID';

    // Disable timestamps
    public $timestamps = false;

    // Fields allowed for mass assignment
    protected $fillable = [
        'Movie_ID',
        'Show_Date',
        'Show_Time',
        'Total_Seats',
    ];
}
