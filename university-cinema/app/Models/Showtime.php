<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Showtime extends Model
{
    protected $table = 'Showtimes';

    protected $primaryKey = 'Showtime_ID';

    public $timestamps = false;

    protected $fillable = [
        'Movie_ID',
        'Show_Date',
        'Show_Time',
        'Total_Seats',
    ];
}

