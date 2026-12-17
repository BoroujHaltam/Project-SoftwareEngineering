<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Bookings Log</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header>
    <h1>University Cinema & Theater</h1>
    <nav>
        <a href="{{ url('/admin') }}">Bookings Log</a>
        <a href="{{ url('/') }}">Log out</a>
    </nav>
</header>

<main class="container">
    <h2>Admin Bookings Log</h2>
    <p>View and monitor all student bookings.</p>

    <div class="admin-filters">
        <div>
            <label for="movieFilter">Movie:</label>
            <select id="movieFilter">
                <option value="all">All Movies</option>
                <option value="Campus Drama Night">Campus Drama Night</option>
                <option value="Science Documentary Special">
                    Science Documentary Special
                </option>
            </select>
        </div>

        <div>
            <label for="statusFilter">Status:</label>
            <select id="statusFilter">
                <option value="all">All Status</option>
                <option value="Active">Active</option>
                <option value="Cancelled">Cancelled</option>
            </select>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Reference ID</th>
                    <th>Student Name</th>
                    <th>Movie</th>
                    <th>Showtime</th>
                    <th>Seat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="bookingTable"></tbody>
        </table>
    </div>

    <p id="noResults" style="display:none;">
        No bookings found.
    </p>
</main>

<script>

const ADMIN_API_URL = "/api";

const movieFilter = document.getElementById("movieFilter");
const statusFilter = document.getElementById("statusFilter");
const bookingTable = document.getElementById("bookingTable");
const noResults = document.getElementById("noResults");

let allAdminBookings = [];

async function loadAdminBookings() {

    const token = localStorage.getItem("token");
    const currentUser = JSON.parse(
        localStorage.getItem("currentUser") || "null"
    );

    if (!token || !currentUser) {
        alert("Please log in first.");
        window.location.href = "/";
        return;
    }

    if (currentUser.role !== "Admin") {
        alert("Access denied. Admin only.");
        window.location.href = "/movies";
        return;
    }

    try {
        const response = await fetch(`${ADMIN_API_URL}/admin/bookings`, {
            method: "GET",
            headers: {
                "Accept": "application/json",
                "Authorization": `Bearer ${token}`
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || "Failed to load bookings.");
        }

        allAdminBookings = result.data || [];

        displayAdminBookings();

    } catch (error) {
        console.error("Admin API Error:", error);
        alert(error.message || "Cannot connect to the server.");
    }
}

// Display and filter bookings
function displayAdminBookings() {

    bookingTable.innerHTML = "";

    const selectedMovie = movieFilter.value;
    const selectedStatus = statusFilter.value;

    const filteredBookings = allAdminBookings.filter(booking => {

        const movieMatch =
            selectedMovie === "all" ||
            booking.Movie_Title === selectedMovie;

        const statusMatch =
            selectedStatus === "all" ||
            booking.Booking_Status === selectedStatus;

        return movieMatch && statusMatch;
    });

    filteredBookings.forEach(booking => {

        const row = document.createElement("tr");

        const values = [
            booking.Reference_ID,
            booking.Student_Name,
            booking.Movie_Title,
            `${booking.Show_Date} ${booking.Show_Time}`,
            booking.Seat_Number,
            booking.Booking_Status
        ];

        values.forEach(value => {
            const cell = document.createElement("td");
            cell.textContent = value ?? "";
            row.appendChild(cell);
        });

        bookingTable.appendChild(row);
    });

    noResults.style.display =
        filteredBookings.length === 0 ? "block" : "none";
}

// Filter events
movieFilter.addEventListener("change", displayAdminBookings);
statusFilter.addEventListener("change", displayAdminBookings);

// Load bookings when page opens
loadAdminBookings();

</script>

</body>
</html>
