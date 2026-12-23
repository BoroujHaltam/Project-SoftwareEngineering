
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>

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

<main class="container">
    <h2>My Bookings</h2>

    <p id="welcomeMessage">Welcome, Student</p>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Reference ID</th>
                    <th>Movie & Showtime</th>
                    <th>Seat</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody id="bookingsTableBody"></tbody>
        </table>
    </div>

    <div id="cancelBox" class="booking-card" style="display:none;">
        <p>Are you sure you want to cancel this booking?</p>

        <button id="confirmCancel">Yes, cancel</button>
        <button id="keepBooking">Keep booking</button>
    </div>
</main>

<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
