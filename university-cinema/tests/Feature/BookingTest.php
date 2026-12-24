
<?php

use App\Models\User;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\Booking;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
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
        'Email' => 'booking@example.com',
        'Password_Hash' => bcrypt('password123'),
        'Role' => 'Student',
    ]);

    Sanctum::actingAs($user);

    Carbon::setTestNow(Carbon::parse('2027-01-01 10:00:00'));
});

afterEach(function () {
    Carbon::setTestNow();
});

// Helper: create a future movie showtime
function createBookingShowtime($totalSeats = 40)
{
    $movie = Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A science fiction movie',
        'Duration' => 169,
    ]);

    return Showtime::create([
        'Movie_ID' => $movie->Movie_ID,
        'Show_Date' => '2027-01-10',
        'Show_Time' => '18:00:00',
        'Total_Seats' => $totalSeats,
    ]);
}

// Test 1: Student can book a seat and receive a ticket
test('student can book a seat and receive a ticket', function () {
    $showtime = createBookingShowtime();

    $response = $this->postJson('/api/bookings', [
        'showtime_id' => $showtime->Showtime_ID,
        'seat_number' => 'A1',
    ]);

    $response->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'Booking created successfully')
        ->assertJsonPath('data.seat_number', 'A1')
        ->assertJsonPath('data.booking_status', 'Active');

    $this->assertDatabaseHas('Bookings', [
        'User_ID' => User::first()->User_ID,
        'Showtime_ID' => $showtime->Showtime_ID,
        'Seat_Number' => 'A1',
        'Booking_Status' => 'Active',
    ]);

    $reference = $response->json('data.reference_id');

    expect($reference)->toStartWith('CIN-');
});

// Test 2: Booking validation rejects invalid seat number
test('booking rejects an invalid seat number', function () {
    $showtime = createBookingShowtime();

    $response = $this->postJson('/api/bookings', [
        'showtime_id' => $showtime->Showtime_ID,
        'seat_number' => 'Z99',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['seat_number']);
});

// Test 3: Booking rejects a showtime that does not exist
test('booking rejects a showtime that does not exist', function () {
    $response = $this->postJson('/api/bookings', [
        'showtime_id' => 99999,
        'seat_number' => 'A1',
    ]);

    $response->assertNotFound()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Showtime not found');
});

// Test 4: Booking rejects a seat outside showtime capacity
test('booking rejects a seat outside showtime capacity', function () {
    $showtime = createBookingShowtime(10);

    $response = $this->postJson('/api/bookings', [
        'showtime_id' => $showtime->Showtime_ID,
        'seat_number' => 'B1',
    ]);

    $response->assertBadRequest()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Invalid seat number for this showtime');
});

// Test 5: Booking rejects an already booked seat
test('booking rejects an already booked seat', function () {
    $showtime = createBookingShowtime();

    Booking::create([
        'User_ID' => User::first()->User_ID,
        'Showtime_ID' => $showtime->Showtime_ID,
        'Seat_Number' => 'A1',
        'Reference_ID' => 'CIN-EXISTING123',
        'Booking_Status' => 'Active',
    ]);

    $response = $this->postJson('/api/bookings', [
        'showtime_id' => $showtime->Showtime_ID,
        'seat_number' => 'A1',
    ]);

    $response->assertStatus(409)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'This seat is already booked');
});

// Test 6: Booking rejects a showtime that has already started
test('booking rejects a showtime that has already started', function () {
    $movie = Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A science fiction movie',
        'Duration' => 169,
    ]);

    $showtime = Showtime::create([
        'Movie_ID' => $movie->Movie_ID,
        'Show_Date' => '2027-01-01',
        'Show_Time' => '09:00:00',
        'Total_Seats' => 40,
    ]);

    $response = $this->postJson('/api/bookings', [
        'showtime_id' => $showtime->Showtime_ID,
        'seat_number' => 'A1',
    ]);

    $response->assertBadRequest()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Cannot book a showtime that has already started');
});

// Test 7: Student can view their bookings
test('student can view their bookings', function () {
    $showtime = createBookingShowtime();

    Booking::create([
        'User_ID' => User::first()->User_ID,
        'Showtime_ID' => $showtime->Showtime_ID,
        'Seat_Number' => 'A1',
        'Reference_ID' => 'CIN-MYBOOKING123',
        'Booking_Status' => 'Active',
    ]);

    $response = $this->getJson('/api/bookings/me');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.Seat_Number', 'A1')
        ->assertJsonPath('data.0.Movie_Title', 'Interstellar');
});

// Test 8: Student receives empty data when they have no bookings
test('student receives empty data when they have no bookings', function () {
    $response = $this->getJson('/api/bookings/me');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'You have no bookings yet')
        ->assertJsonCount(0, 'data');
});

// Test 9: Student can cancel an active booking
test('student can cancel an active booking', function () {
    $showtime = createBookingShowtime();

    $booking = Booking::create([
        'User_ID' => User::first()->User_ID,
        'Showtime_ID' => $showtime->Showtime_ID,
        'Seat_Number' => 'A1',
        'Reference_ID' => 'CIN-CANCEL12345',
        'Booking_Status' => 'Active',
    ]);

    $response = $this->patchJson(
        '/api/bookings/' . $booking->Booking_ID . '/cancel'
    );

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.booking_status', 'Cancelled');

    $this->assertDatabaseHas('Bookings', [
        'Booking_ID' => $booking->Booking_ID,
        'Booking_Status' => 'Cancelled',
    ]);
});

// Test 10: Student cannot cancel a booking that does not exist
test('student receives 404 when cancelling a nonexistent booking', function () {
    $response = $this->patchJson('/api/bookings/99999/cancel');

    $response->assertNotFound()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Booking not found');
});

// Test 11: Student cannot cancel another student's booking
test('student cannot cancel another students booking', function () {
    $showtime = createBookingShowtime();

    $anotherUser = User::create([
        'Name' => 'Another Student',
        'Email' => 'another@example.com',
        'Password_Hash' => bcrypt('password123'),
        'Role' => 'Student',
    ]);

    $booking = Booking::create([
        'User_ID' => $anotherUser->User_ID,
        'Showtime_ID' => $showtime->Showtime_ID,
        'Seat_Number' => 'A1',
        'Reference_ID' => 'CIN-OTHER123456',
        'Booking_Status' => 'Active',
    ]);

    $response = $this->patchJson(
        '/api/bookings/' . $booking->Booking_ID . '/cancel'
    );

    $response->assertForbidden()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'You are not allowed to cancel this booking');
});

// Test 12: Student cannot cancel an already cancelled booking
test('student cannot cancel an already cancelled booking', function () {
    $showtime = createBookingShowtime();

    $booking = Booking::create([
        'User_ID' => User::first()->User_ID,
        'Showtime_ID' => $showtime->Showtime_ID,
        'Seat_Number' => 'A1',
        'Reference_ID' => 'CIN-ALREADY123',
        'Booking_Status' => 'Cancelled',
    ]);

    $response = $this->patchJson(
        '/api/bookings/' . $booking->Booking_ID . '/cancel'
    );

    $response->assertStatus(409)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Only active bookings can be cancelled');
});
