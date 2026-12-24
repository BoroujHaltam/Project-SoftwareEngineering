<?php

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    Schema::dropIfExists('Bookings');
    Schema::dropIfExists('Showtimes');
    Schema::dropIfExists('Movies');
    Schema::dropIfExists('Users');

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

    $student = User::create([
        'Name' => 'Test Student',
        'Email' => 'student-additional@example.com',
        'Password_Hash' => bcrypt('password123'),
        'Role' => 'Student',
    ]);

    Sanctum::actingAs($student);

    Carbon::setTestNow(Carbon::parse('2027-01-01 10:00:00'));
});

afterEach(function () {
    Carbon::setTestNow();
});

/**
 * Create a movie and a future showtime for additional coverage tests.
 */
function makeAdditionalCoverageShowtime($totalSeats = 40, $date = '2027-01-10', $time = '18:00:00')
{
    $movie = Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A science fiction movie',
        'Duration' => 169,
    ]);

    $showtime = Showtime::create([
        'Movie_ID' => $movie->Movie_ID,
        'Show_Date' => $date,
        'Show_Time' => $time,
        'Total_Seats' => $totalSeats,
    ]);

    return [$movie, $showtime];
}

/**
 * Create an administrator for role-protection tests.
 */
function makeAdditionalCoverageAdmin()
{
    return User::create([
        'Name' => 'Test Admin',
        'Email' => 'admin-additional@example.com',
        'Password_Hash' => bcrypt('password123'),
        'Role' => 'Admin',
    ]);
}

/**
 * Create a booking record.
 */
function makeAdditionalCoverageBooking($userId, $showtimeId, $seat, $reference, $status = 'Active')
{
    return Booking::create([
        'User_ID' => $userId,
        'Showtime_ID' => $showtimeId,
        'Seat_Number' => $seat,
        'Reference_ID' => $reference,
        'Booking_Status' => $status,
    ]);
}

/*
|--------------------------------------------------------------------------
| Authentication additional coverage (2 tests)
|--------------------------------------------------------------------------
*/

test('registration rejects an invalid email address', function () {
    $this->postJson('/api/auth/register', [
        'name' => 'Invalid Email Student',
        'email' => 'not-an-email',
        'password' => 'password123',
    ])->assertUnprocessable()
      ->assertJsonValidationErrors(['email']);
});

test('login rejects missing email and password', function () {
    $this->postJson('/api/auth/login', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'password']);
});

/*
|--------------------------------------------------------------------------
| Movie additional coverage (2 tests)
|--------------------------------------------------------------------------
*/

test('student receives an empty list when no movies exist', function () {
    $this->getJson('/api/movies')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'No movies found')
        ->assertJsonCount(0, 'data');
});

test('student can find a movie using part of its title', function () {
    Movie::create([
        'Title' => 'Interstellar',
        'Description' => 'A science fiction movie',
        'Duration' => 169,
    ]);

    Movie::create([
        'Title' => 'Inception',
        'Description' => 'A dream-based movie',
        'Duration' => 148,
    ]);

    $this->getJson('/api/movies?search=stellar')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.Title', 'Interstellar');
});

/*
|--------------------------------------------------------------------------
| Showtime additional coverage (2 tests)
|--------------------------------------------------------------------------
*/

test('student receives an empty list for a movie with an unknown id', function () {
    $this->getJson('/api/movies/99999/showtimes')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'No showtimes found')
        ->assertJsonCount(0, 'data');
});

test('cancelled booking makes its seat available again', function () {
    [$movie, $showtime] = makeAdditionalCoverageShowtime();

    makeAdditionalCoverageBooking(
        User::first()->User_ID,
        $showtime->Showtime_ID,
        'A1',
        'CIN-CANCELLED-SEAT',
        'Cancelled'
    );

    $this->getJson('/api/showtimes/' . $showtime->Showtime_ID . '/seats')
        ->assertOk()
        ->assertJsonPath('data.seats.0.seat_number', 'A1')
        ->assertJsonPath('data.seats.0.status', 'Available');
});

/*
|--------------------------------------------------------------------------
| Booking additional coverage (7 tests)
|--------------------------------------------------------------------------
*/

test('admin cannot create a student booking', function () {
    $admin = makeAdditionalCoverageAdmin();
    [, $showtime] = makeAdditionalCoverageShowtime();

    Sanctum::actingAs($admin);

    $this->postJson('/api/bookings', [
        'showtime_id' => $showtime->Showtime_ID,
        'seat_number' => 'A1',
    ])->assertForbidden()
      ->assertJsonPath('success', false)
      ->assertJsonPath('message', 'Access denied. Students only.');
});

test('admin cannot access the student bookings endpoint', function () {
    $admin = makeAdditionalCoverageAdmin();

    Sanctum::actingAs($admin);

    $this->getJson('/api/bookings/me')
        ->assertForbidden()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Access denied. Students only.');
});

test('admin cannot cancel a student booking', function () {
    [, $showtime] = makeAdditionalCoverageShowtime();
    $booking = makeAdditionalCoverageBooking(
        User::first()->User_ID,
        $showtime->Showtime_ID,
        'A1',
        'CIN-ADMIN-CANCEL'
    );

    $admin = makeAdditionalCoverageAdmin();
    Sanctum::actingAs($admin);

    $this->patchJson('/api/bookings/' . $booking->Booking_ID . '/cancel')
        ->assertForbidden()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Access denied. Students only.');
});

test('booking rejects missing required fields', function () {
    $this->postJson('/api/bookings', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['showtime_id', 'seat_number']);
});

test('student cannot cancel a booking after its showtime has started', function () {
    [, $showtime] = makeAdditionalCoverageShowtime(
        40,
        '2027-01-01',
        '09:00:00'
    );

    $booking = makeAdditionalCoverageBooking(
        User::first()->User_ID,
        $showtime->Showtime_ID,
        'A1',
        'CIN-STARTED-SHOW'
    );

    $this->patchJson('/api/bookings/' . $booking->Booking_ID . '/cancel')
        ->assertStatus(409)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Cannot cancel booking after showtime has started');

    $this->assertDatabaseHas('Bookings', [
        'Booking_ID' => $booking->Booking_ID,
        'Booking_Status' => 'Active',
    ]);
});

test('student bookings list does not include another students bookings', function () {
    [, $showtime] = makeAdditionalCoverageShowtime();

    $anotherStudent = User::create([
        'Name' => 'Another Student',
        'Email' => 'another-additional@example.com',
        'Password_Hash' => bcrypt('password123'),
        'Role' => 'Student',
    ]);

    makeAdditionalCoverageBooking(
        User::first()->User_ID,
        $showtime->Showtime_ID,
        'A1',
        'CIN-OWN-BOOKING'
    );

    makeAdditionalCoverageBooking(
        $anotherStudent->User_ID,
        $showtime->Showtime_ID,
        'A2',
        'CIN-OTHER-BOOKING'
    );

    $this->getJson('/api/bookings/me')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.Reference_ID', 'CIN-OWN-BOOKING');
});

test('student can book a seat after its previous booking was cancelled', function () {
    [, $showtime] = makeAdditionalCoverageShowtime();

    makeAdditionalCoverageBooking(
        User::first()->User_ID,
        $showtime->Showtime_ID,
        'A1',
        'CIN-OLD-CANCELLED',
        'Cancelled'
    );

    $this->postJson('/api/bookings', [
        'showtime_id' => $showtime->Showtime_ID,
        'seat_number' => 'A1',
    ])->assertCreated()
      ->assertJsonPath('success', true)
      ->assertJsonPath('data.seat_number', 'A1')
      ->assertJsonPath('data.booking_status', 'Active');
});

/*
|--------------------------------------------------------------------------
| Admin booking log additional coverage (6 tests)
|--------------------------------------------------------------------------
*/

test('student is denied access to the admin bookings log', function () {
    $this->getJson('/api/admin/bookings')
        ->assertForbidden()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Access denied. Admin only.');
});

test('admin can view bookings with student movie and showtime details', function () {
    [$movie, $showtime] = makeAdditionalCoverageShowtime();

    $student = User::first();

    makeAdditionalCoverageBooking(
        $student->User_ID,
        $showtime->Showtime_ID,
        'A1',
        'CIN-ADMIN-VIEW'
    );

    $admin = makeAdditionalCoverageAdmin();
    Sanctum::actingAs($admin);

    $this->getJson('/api/admin/bookings')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.Student_Name', 'Test Student')
        ->assertJsonPath('data.0.Student_Email', 'student-additional@example.com')
        ->assertJsonPath('data.0.Movie_Title', 'Interstellar')
        ->assertJsonPath('data.0.Seat_Number', 'A1')
        ->assertJsonPath('data.0.Booking_Status', 'Active');
});

test('admin can filter bookings by status', function () {
    [, $showtime] = makeAdditionalCoverageShowtime();
    $student = User::first();

    makeAdditionalCoverageBooking(
        $student->User_ID,
        $showtime->Showtime_ID,
        'A1',
        'CIN-ACTIVE-FILTER',
        'Active'
    );

    makeAdditionalCoverageBooking(
        $student->User_ID,
        $showtime->Showtime_ID,
        'A2',
        'CIN-CANCELLED-FILTER',
        'Cancelled'
    );

    $admin = makeAdditionalCoverageAdmin();
    Sanctum::actingAs($admin);

    $this->getJson('/api/admin/bookings?status=Cancelled')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.Booking_Status', 'Cancelled');
});

test('admin can filter bookings by showtime id', function () {
    [, $firstShowtime] = makeAdditionalCoverageShowtime();

    $secondMovie = Movie::create([
        'Title' => 'Inception',
        'Description' => 'A dream-based movie',
        'Duration' => 148,
    ]);

    $secondShowtime = Showtime::create([
        'Movie_ID' => $secondMovie->Movie_ID,
        'Show_Date' => '2027-01-11',
        'Show_Time' => '20:00:00',
        'Total_Seats' => 40,
    ]);

    $student = User::first();

    makeAdditionalCoverageBooking(
        $student->User_ID,
        $firstShowtime->Showtime_ID,
        'A1',
        'CIN-FIRST-SHOW'
    );

    makeAdditionalCoverageBooking(
        $student->User_ID,
        $secondShowtime->Showtime_ID,
        'A2',
        'CIN-SECOND-SHOW'
    );

    $admin = makeAdditionalCoverageAdmin();
    Sanctum::actingAs($admin);

    $this->getJson('/api/admin/bookings?showtime_id=' . $secondShowtime->Showtime_ID)
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.Reference_ID', 'CIN-SECOND-SHOW');
});

test('admin bookings log rejects an invalid status filter', function () {
    $admin = makeAdditionalCoverageAdmin();
    Sanctum::actingAs($admin);

    $this->getJson('/api/admin/bookings?status=Pending')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['status']);
});

test('admin bookings log rejects an invalid showtime id filter', function () {
    $admin = makeAdditionalCoverageAdmin();
    Sanctum::actingAs($admin);

    $this->getJson('/api/admin/bookings?showtime_id=0')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['showtime_id']);
});
