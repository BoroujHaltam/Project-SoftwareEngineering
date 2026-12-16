<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    // Database table
    protected $table = 'Movies';

    // Primary key
    protected $primaryKey = 'Movie_ID';

    // Disable timestamps
    public $timestamps = false;

    // Fields allowed for mass assignment
    protected $fillable = [
        'Title',
        'Description',
        'Duration',
    ];
}
