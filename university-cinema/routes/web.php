<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'index');

Route::view('/movies', 'movies');
Route::view('/seats', 'seats');
Route::view('/booking', 'booking');
Route::view('/bookings', 'bookings');
Route::view('/admin', 'admin');
