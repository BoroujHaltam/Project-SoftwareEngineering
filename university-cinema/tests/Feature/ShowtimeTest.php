
<?php

use App\Models\User;
use App\Models\Movie;
use App\Models\Showtime;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    Schema::create('Users', function (Blueprint $table) {
        $table->increments('User_ID');
        $table->string('Name', 100);
        $table->string('Email', 150)->unique();
        $table->string('Password_Hash');
        $table->string('Role', 20)->default('Student');
    });

    Schema::create('Movies', function (Blueprint $table) {
        $table->increments('Movie_ID');
        $table->string('Title', 150);
        $table->text('Description')->nullable();
        $table->integer('Duration');
    });

    Schema::create('Showtimes', function (Blueprint $table) {
        $table->increments('Showtime_ID');
        $table->unsignedInteger('Movie_ID');
        $table->date('Show_Date');
        $table->time('Show_Time');
        $table->integer('Total_Seats');
    });

    Schema::create('Bookings', function (Blueprint $table) {
        $table->increments('Booking_ID');
        $table->unsignedInteger('User_ID');
        $table->unsignedInteger('Showtime_ID');
        $table->string('Seat_Number', 15);
        $table->string('Reference_ID', 40);
        $table->string('Booking_Status', 20)->default('Active');
    });

    $user = User::create([
        'Name' => 'Test Student',
        'Email' => 'showtime@example.com',
        'Password_Hash' => bcrypt('password123'),
        'Role' => 'Student',
    ]);

    Sanctum::actingAs($user);
});

// Test 1: View showtimes for a movie
test('student can view showtimes for a movie', function () {
    $movie = Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A science fiction movie',
        'Duration' => 169,
    ]);

    Showtime::create([
        'Movie_ID' => $movie->Movie_ID,
        'Show_Date' => '2027-01-10',
        'Show_Time' => '18:00:00',
        'Total_Seats' => 40,
    ]);

    Showtime::create([
        'Movie_ID' => $movie->Movie_ID,
        'Show_Date' => '2027-01-11',
        'Show_Time' => '20:00:00',
        'Total_Seats' => 40,
    ]);

    $response = $this->getJson(
        '/api/movies/' . $movie->Movie_ID . '/showtimes'
    );

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(2, 'data');
});

// Test 2: Movie has no showtimes
test('student receives empty data when movie has no showtimes', function () {
    $movie = Movie::create([
        'Title' => 'Inception',
        'Description' => 'A dream-based movie',
        'Duration' => 148,
    ]);

    $response = $this->getJson(
        '/api/movies/' . $movie->Movie_ID . '/showtimes'
    );

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'No showtimes found')
        ->assertJsonCount(0, 'data');
});

// Test 3: View available seats
test('student can view available seats', function () {
    $movie = Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A science fiction movie',
        'Duration' => 169,
    ]);

    $showtime = Showtime::create([
        'Movie_ID' => $movie->Movie_ID,
        'Show_Date' => '2027-01-10',
        'Show_Time' => '18:00:00',
        'Total_Seats' => 20,
    ]);

    $response = $this->getJson(
        '/api/showtimes/' . $showtime->Showtime_ID . '/seats'
    );

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.total_seats', 20)
        ->assertJsonCount(20, 'data.seats')
        ->assertJsonPath('data.seats.0.seat_number', 'A1')
        ->assertJsonPath('data.seats.0.status', 'Available');
});

// Test 4: Show booked seats
test('student can see booked seats', function () {
    $user = User::first();

    $movie = Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A science fiction movie',
        'Duration' => 169,
    ]);

    $showtime = Showtime::create([
        'Movie_ID' => $movie->Movie_ID,
        'Show_Date' => '2027-01-10',
        'Show_Time' => '18:00:00',
        'Total_Seats' => 20,
    ]);

    DB::table('Bookings')->insert([
        'User_ID' => $user->User_ID,
        'Showtime_ID' => $showtime->Showtime_ID,
        'Seat_Number' => 'A1',
        'Reference_ID' => 'CIN-TEST123456',
        'Booking_Status' => 'Active',
    ]);

    $response = $this->getJson(
        '/api/showtimes/' . $showtime->Showtime_ID . '/seats'
    );

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.seats.0.seat_number', 'A1')
        ->assertJsonPath('data.seats.0.status', 'Booked')
        ->assertJsonPath('data.seats.1.status', 'Available');
});

// Test 5: Showtime does not exist
test('student receives 404 when showtime does not exist', function () {
    $response = $this->getJson('/api/showtimes/99999/seats');

    $response->assertNotFound()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Showtime not found');
});
