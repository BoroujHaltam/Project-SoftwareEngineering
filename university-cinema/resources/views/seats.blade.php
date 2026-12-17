
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seat Availability</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="header">
        <h1>University Cinema & Theater</h1>
        <nav>
            <a href="{{ url('/movies') }}">Movies</a>
            <a href="{{ url('/bookings') }}">My Bookings</a>
            <a href="{{ url('/') }}">Log out</a>
        </nav>
    </header>

    <main class="seat-container">
        <div class="seat-header">
            <div>
                <h2 id="selectedMovieTitle">Campus Drama Night</h2>
                <p id="selectedMovieTime">December 5, 2026 | 18:00</p>
            </div>

            <div class="seat-count">
                <strong id="totalSeats">40 Seats</strong>
                <span id="availableSeats">Loading...</span>
            </div>
        </div>

        <section class="seat-box">
            <div class="screen">
                STAGE / SCREEN
            </div>

            <div class="seats" id="seatsContainer">
                <!-- Seats will be loaded from Laravel API -->
            </div>

            <p id="seatsLoading">Loading seats...</p>
            <p id="seatsError" style="display: none;"></p>

            <div class="seat-legend">
                <span><i class="available-color"></i> Available</span>
                <span><i class="selected-color"></i> Selected</span>
                <span><i class="booked-color"></i> Booked</span>
            </div>

            <a href="{{ url('/booking') }}" class="primary-btn" id="ContinueBooking">
                Continue
            </a>
        </section>
    </main>

    <footer>
        University Cinema or Theater Ticket Booking System
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>

