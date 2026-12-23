
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Booking</title>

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

    <main class="booking-container">
        <h2>Confirm Booking</h2>

        <p class="booking-subtitle">
            Review your booking details before confirming.
        </p>

        <section class="booking-card">

            <div class="booking-details">
                <h3 id="bookingMovie">Campus Drama Night</h3>

                <p id="bookingShowtime">
                    December 5, 2026 | 18:00
                </p>

                <p>
                    Selected Seat:
                    <strong id="bookingSeat">—</strong>
                </p>
            </div>

            <div class="booking-actions">
                <button id="confirmBooking">
                    Confirm Booking
                </button>

                <a href="{{ url('/seats') }}">Back</a>
            </div>

            <p id="bookingMessage" role="status" aria-live="polite"></p>

            <div class="ticket-info" id="bookingTicket" hidden>
                <p>
                    Reference ID:
                    <span id="ticketReference"></span>
                </p>

                <p>
                    Seat:
                    <span id="ticketSeat"></span>
                </p>

                <p>
                    <strong>Name:</strong>
                    <span id="ticketName"></span>
                </p>

                <p>
                    <strong>Movie:</strong>
                    <span id="ticketMovie"></span>
                </p>

                <p>
                    <strong>Showtime:</strong>
                    <span id="ticketShowtime"></span>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="active-status">Active</span>
                </p>
            </div>

        </section>
    </main>

    <footer>
        University Cinema or Theater Ticket Booking System
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
