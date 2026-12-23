
const API_URL = "/api";

// =====================================
// Register new student - Laravel API
// =====================================

const registerForm = document.getElementById("register-form");

if (registerForm) {
    registerForm.addEventListener("submit", async function(event) {
        event.preventDefault();

        const name = document.getElementById("full-name").value.trim();
        const email = document.getElementById("register-email").value.trim();
        const password = document.getElementById("register-password").value;
        const confirmPassword = document.getElementById("confirm-password").value;

        if (password !== confirmPassword) {
            alert("Passwords do not match!");
            return;
        }

        try {
            const response = await fetch(`${API_URL}/auth/register`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    name: name,
                    email: email,
                    password: password
                })
            });

            const result = await response.json();

            if (!response.ok) {
                alert(result.message || "Registration failed.");
                return;
            }

            alert("Registration successful! You can now log in.");
            registerForm.reset();

        } catch (error) {
            console.error("Registration error:", error);
            alert("Cannot connect to the server.");
        }
    });
}


// =====================================
// Student login - Laravel API
// =====================================

const loginForm = document.getElementById("login-form");

if (loginForm) {
    loginForm.addEventListener("submit", async function(event) {
        event.preventDefault();

        const email = document.getElementById("login-email").value.trim();
        const password = document.getElementById("login-password").value;

        try {
            const response = await fetch(`${API_URL}/auth/login`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });

            const result = await response.json();

            if (!response.ok) {
                alert(result.message || "Invalid email or password.");
                return;
            }

            const user = result.data;

            localStorage.setItem("token", user.token);
            localStorage.setItem("currentUser", JSON.stringify(user));

            alert("Login successful!");

            if (user.role === "Admin") {
                window.location.href = "/admin";
            } else {
                window.location.href = "/movies";
            }

        } catch (error) {
            console.error("Login error:", error);
            alert("Cannot connect to the server.");
        }
    });
}


// =====================================
// Movie search (Existing code)
// =====================================


// =====================================
// Movies - Connect to Laravel API
// =====================================

const searchInput = document.querySelector("#searchInput");
const searchButton = document.querySelector("#searchButton");

const moviesTableBody = document.getElementById("moviesTableBody");
const noMoviesMessage = document.getElementById("noMoviesMessage");
const moviesLoading = document.getElementById("moviesLoading");
const moviesError = document.getElementById("moviesError");

async function loadMovies(search = "") {

    if (!moviesTableBody) return;

    const token = localStorage.getItem("token");

    if (!token) {
        alert("Please log in first.");
        window.location.href = "/";
        return;
    }

    moviesTableBody.innerHTML = "";
    noMoviesMessage.style.display = "none";
    moviesError.style.display = "none";
    moviesLoading.style.display = "block";

    try {
        const response = await fetch(
            `${API_URL}/movies?search=${encodeURIComponent(search)}`,
            {
                method: "GET",
                headers: {
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                }
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || "Failed to load movies");
        }

        const movies = result.data;

        moviesLoading.style.display = "none";

        if (!movies || movies.length === 0) {
            noMoviesMessage.style.display = "block";
            return;
        }

        // Get showtimes for every movie
        for (const movie of movies) {

            const showtimesResponse = await fetch(
                `${API_URL}/movies/${movie.Movie_ID}/showtimes`,
                {
                    method: "GET",
                    headers: {
                        "Accept": "application/json",
                        "Authorization": `Bearer ${token}`
                    }
                }
            );

            const showtimesResult = await showtimesResponse.json();

            if (!showtimesResponse.ok) {
                throw new Error(
                    showtimesResult.message || "Failed to load showtimes"
                );
            }

            const showtimes = showtimesResult.data || [];

            if (showtimes.length === 0) {
                addMovieRow(movie, null);
            } else {
                showtimes.forEach(showtime => {
                    addMovieRow(movie, showtime);
                });
            }
        }

    } catch (error) {
        moviesLoading.style.display = "none";
        moviesError.textContent = error.message;
        moviesError.style.display = "block";

        console.error("Movies API Error:", error);
    }
}


// Create movie row
function addMovieRow(movie, showtime) {

    const row = document.createElement("tr");
    row.className = "movie-row";

    const movieCell = document.createElement("td");

    const movieName = document.createElement("strong");
    movieName.textContent = movie.Title;

    const movieDescription = document.createElement("p");
    movieDescription.textContent = movie.Description || "";

    movieCell.appendChild(movieName);
    movieCell.appendChild(movieDescription);

    const durationCell = document.createElement("td");
    durationCell.textContent = `${movie.Duration} min`;

    const showtimeCell = document.createElement("td");
    const actionCell = document.createElement("td");

    if (showtime) {

        const showDate = showtime.Show_Date;
        const showTime = showtime.Show_Time;

        showtimeCell.textContent = `${showDate}, ${showTime}`;

        const seatsLink = document.createElement("a");
        seatsLink.className = "primary-btn";
        seatsLink.textContent = "View Seats";

        seatsLink.href =
            `/seats?showtimeId=${encodeURIComponent(showtime.Showtime_ID)}` +
            `&movie=${encodeURIComponent(movie.Title)}` +
            `&showtime=${encodeURIComponent(showDate + " | " + showTime)}`;

        actionCell.appendChild(seatsLink);

    } else {
        showtimeCell.textContent = "No showtimes available";
        actionCell.textContent = "Unavailable";
    }

    row.appendChild(movieCell);
    row.appendChild(durationCell);
    row.appendChild(showtimeCell);
    row.appendChild(actionCell);

    moviesTableBody.appendChild(row);
}


// Search movies
if (searchButton && searchInput) {

    searchButton.addEventListener("click", function() {
        loadMovies(searchInput.value.trim());
    });

    searchInput.addEventListener("keydown", function(event) {
        if (event.key === "Enter") {
            event.preventDefault();
            loadMovies(searchInput.value.trim());
        }
    });
}


// Load all movies when opening the movies page
if (moviesTableBody) {
    loadMovies();
}


// =====================================
// Get selected movie information
// =====================================

const movieParams = new URLSearchParams(window.location.search);
if (movieParams.has("movie")) {
    localStorage.setItem("selectedMovie", movieParams.get("movie"));
    localStorage.setItem("selectedShowtime", movieParams.get("showtime") || "");
    localStorage.setItem("selectedShowtimeId", movieParams.get("showtimeId") || "");
    localStorage.removeItem("selectedSeat");
}

// =====================================
// Display selected movie on seats page
// =====================================

const movieTitle = document.getElementById("selectedMovieTitle");
const movieTime = document.getElementById("selectedMovieTime");

if (movieTitle) {
    movieTitle.textContent =
        localStorage.getItem("selectedMovie") || "Campus Drama Night";

    movieTime.textContent =
        localStorage.getItem("selectedShowtime") || "December 5, 2026 | 18:00";
}


// =====================================
// Display selected movie on booking page
// =====================================

const bookingMovieTitle = document.getElementById("bookingMovie");
const bookingShowtimeText = document.getElementById("bookingShowtime");

if (bookingMovieTitle) {
    bookingMovieTitle.textContent =
        localStorage.getItem("selectedMovie") || "Campus Drama Night";

    bookingShowtimeText.textContent =
        localStorage.getItem("selectedShowtime") || "December 5, 2026 | 18:00";
}


// Confirm the selected seat and display the returned ticket.
const confirmBookingButton = document.getElementById("confirmBooking");

if (confirmBookingButton) {
    const seat = localStorage.getItem("selectedSeat");
    const showtimeId = localStorage.getItem("selectedShowtimeId");
    const seatLabel = document.getElementById("bookingSeat");
    const message = document.getElementById("bookingMessage");
    const ticket = document.getElementById("bookingTicket");
    seatLabel.textContent = seat || "—";

    if (!seat || !showtimeId) {
        confirmBookingButton.disabled = true;
        message.textContent = "Please return to the seats page and select a seat.";
    }

    confirmBookingButton.addEventListener("click", async () => {
        const token = localStorage.getItem("token");
        if (!token) {
            message.textContent = "Please log in before confirming a booking.";
            return;
        }
        if (!seat || !showtimeId) return;

        confirmBookingButton.disabled = true;
        message.textContent = "Confirming booking…";
        try {
            const response = await fetch(`${API_URL}/bookings`, {
                method: "POST",
                headers: {
                    "Accept": "application/json",
                    "Content-Type": "application/json",
                    "Authorization": `Bearer ${token}`
                },
                body: JSON.stringify({ showtime_id: Number(showtimeId), seat_number: seat })
            });
            const result = await response.json();
            if (!response.ok || !result.success) {
                const validationMessage = Object.values(result.errors || {}).flat().join(" ");
                throw new Error(result.message || validationMessage || "Booking failed.");
            }

            const booking = result.data;
            const user = JSON.parse(localStorage.getItem("currentUser") || "{}");
            document.getElementById("ticketReference").textContent = booking.reference_id;
            document.getElementById("ticketSeat").textContent = booking.seat_number;
            document.getElementById("ticketName").textContent = user.name || "";
            document.getElementById("ticketMovie").textContent = bookingMovieTitle.textContent;
            document.getElementById("ticketShowtime").textContent = bookingShowtimeText.textContent;
            ticket.querySelector(".active-status").textContent = booking.booking_status;
            ticket.hidden = false;
            message.textContent = "Booking confirmed. Your ticket is shown below.";
            localStorage.removeItem("selectedSeat");
        } catch (error) {
            message.textContent = error.message || "Could not confirm the booking.";
            confirmBookingButton.disabled = false;
        }
    });
}

const continueBooking = document.getElementById("ContinueBooking");
if (continueBooking) {
    continueBooking.addEventListener("click", event => {
        if (!localStorage.getItem("selectedSeat") || !localStorage.getItem("selectedShowtimeId")) {
            event.preventDefault();
            alert("Please select a seat first.");
        }
    });
}

// =====================================
// Seat selection - Connect to Laravel API
// =====================================

const seatsContainer = document.getElementById("seatsContainer");
const seatsLoading = document.getElementById("seatsLoading");
const seatsError = document.getElementById("seatsError");

const totalSeatsElement = document.getElementById("totalSeats");
const availableSeatsElement = document.getElementById("availableSeats");

if (seatsContainer) {
    loadSeats();
}

async function loadSeats() {
    const token = localStorage.getItem("token");
    const showtimeId = localStorage.getItem("selectedShowtimeId");

    if (!token) {
        alert("Please log in first.");
        window.location.href = "/";
        return;
    }

    if (!showtimeId) {
        seatsLoading.style.display = "none";
        seatsError.textContent = "Please select a movie showtime first.";
        seatsError.style.display = "block";
        return;
    }

    try {
        const response = await fetch(
            `${API_URL}/showtimes/${encodeURIComponent(showtimeId)}/seats`,
            {
                method: "GET",
                headers: {
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                }
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || "Could not load seats.");
        }

        const data = result.data;
        const seats = data.seats || [];

        seatsContainer.innerHTML = "";

        const selectedMovie = localStorage.getItem("selectedMovie");
        const selectedShowtime = localStorage.getItem("selectedShowtime");

        document.getElementById("selectedMovieTitle").textContent =
            selectedMovie || "University Cinema";

        document.getElementById("selectedMovieTime").textContent =
            selectedShowtime || "";

        const availableCount = seats.filter(
            seat => seat.status === "Available"
        ).length;

        totalSeatsElement.textContent = `${data.total_seats} Seats`;
        availableSeatsElement.textContent = `${availableCount} Available`;

        const selectedSeat = localStorage.getItem("selectedSeat") || "";

        for (let rowIndex = 0; rowIndex < 4; rowIndex++) {
            const row = document.createElement("div");
            row.className = "seat-row";

            const rowLetter = String.fromCharCode(65 + rowIndex);

            const rowSeats = seats.filter(
                seat => seat.seat_number.startsWith(rowLetter)
            );

            rowSeats.forEach(seatData => {
                const seat = document.createElement("button");

                seat.type = "button";
                seat.className = "seat";
                seat.dataset.seat = seatData.seat_number;
                seat.textContent = seatData.seat_number;

                if (seatData.status === "Booked") {
                    seat.classList.add("booked");
                    seat.disabled = true;
                } else if (seatData.seat_number === selectedSeat) {
                    seat.classList.add("selected");
                } else {
                    seat.classList.add("available");
                }

                seat.addEventListener("click", function() {
                    seatsContainer.querySelectorAll(".seat").forEach(button => {
                        if (!button.classList.contains("booked")) {
                            button.classList.remove("selected");
                            button.classList.add("available");
                        }
                    });

                    seat.classList.remove("available");
                    seat.classList.add("selected");

                    localStorage.setItem("selectedSeat", seatData.seat_number);
                });

                row.appendChild(seat);
            });

            if (rowSeats.length > 0) {
                seatsContainer.appendChild(row);
            }
        }

        seatsLoading.style.display = "none";

    } catch (error) {
        seatsLoading.style.display = "none";
        seatsError.textContent = error.message;
        seatsError.style.display = "block";

        console.error("Seats API Error:", error);
    }
}


// =====================================
// My Bookings - Connect to Laravel API
// =====================================

const bookingsTableBody = document.getElementById("bookingsTableBody");

if (bookingsTableBody) {

    const token = localStorage.getItem("token");
    const currentUser = JSON.parse(
        localStorage.getItem("currentUser") || "null"
    );

    const loadingMessage = document.getElementById("bookingsLoading");
    const errorMessage = document.getElementById("bookingsError");
    const noBookingsMessage = document.getElementById("noBookingsMessage");

    const cancelBox = document.getElementById("cancelBox");
    const confirmCancelButton = document.getElementById("confirmCancel");
    const keepBookingButton = document.getElementById("keepBooking");

    let selectedBookingId = null;

    if (!token || !currentUser) {
        alert("Please log in first.");
        window.location.href = "/";
    } else {

        const welcomeMessage = document.getElementById("welcomeMessage");

        if (welcomeMessage) {
            welcomeMessage.textContent = `Welcome, ${currentUser.name}`;
        }

        // Load student's bookings
        async function loadMyBookings() {

            if (loadingMessage) loadingMessage.style.display = "block";
            if (errorMessage) errorMessage.style.display = "none";
            if (noBookingsMessage) noBookingsMessage.style.display = "none";

            bookingsTableBody.innerHTML = "";

            try {
                const response = await fetch(`${API_URL}/bookings/me`, {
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

                const bookings = result.data || [];

                if (bookings.length === 0) {
                    if (noBookingsMessage) {
                        noBookingsMessage.style.display = "block";
                    }
                    return;
                }

                bookings.forEach(booking => {

                    const row = document.createElement("tr");

                    const referenceCell = document.createElement("td");
                    referenceCell.textContent = booking.Reference_ID;

                    const movieCell = document.createElement("td");
                    movieCell.textContent =
                        `${booking.Movie_Title} - ${booking.Show_Date} ${booking.Show_Time}`;

                    const seatCell = document.createElement("td");
                    seatCell.textContent = booking.Seat_Number;

                    const statusCell = document.createElement("td");
                    statusCell.textContent = booking.Booking_Status;

                    const actionCell = document.createElement("td");

                    if (booking.Booking_Status === "Active") {
                        const cancelButton = document.createElement("button");
                        cancelButton.textContent = "Cancel";

                        cancelButton.addEventListener("click", () => {
                            selectedBookingId = booking.Booking_ID;

                            if (cancelBox) {
                                cancelBox.style.display = "block";
                            }
                        });

                        actionCell.appendChild(cancelButton);
                    } else {
                        actionCell.textContent = "-";
                    }

                    row.append(
                        referenceCell,
                        movieCell,
                        seatCell,
                        statusCell,
                        actionCell
                    );

                    bookingsTableBody.appendChild(row);
                });

            } catch (error) {
                if (errorMessage) {
                    errorMessage.textContent = error.message;
                    errorMessage.style.display = "block";
                }
            } finally {
                if (loadingMessage) loadingMessage.style.display = "none";
            }
        }

        // Confirm cancellation
        if (confirmCancelButton) {
            confirmCancelButton.addEventListener("click", async () => {

                if (!selectedBookingId) return;

                confirmCancelButton.disabled = true;

                try {
                    const response = await fetch(
                        `${API_URL}/bookings/${selectedBookingId}/cancel`,
                        {
                            method: "PATCH",
                            headers: {
                                "Accept": "application/json",
                                "Authorization": `Bearer ${token}`
                            }
                        }
                    );

                    const result = await response.json();

                    if (!response.ok) {
                        throw new Error(result.message || "Cancellation failed.");
                    }

                    alert("Booking cancelled successfully!");

                    selectedBookingId = null;

                    if (cancelBox) {
                        cancelBox.style.display = "none";
                    }

                    await loadMyBookings();

                } catch (error) {
                    alert(error.message);
                } finally {
                    confirmCancelButton.disabled = false;
                }
            });
        }

        // Keep booking
        if (keepBookingButton) {
            keepBookingButton.addEventListener("click", () => {
                selectedBookingId = null;

                if (cancelBox) {
                    cancelBox.style.display = "none";
                }
            });
        }

        loadMyBookings();
    }
}


// =====================================
// Logout - Connect to Laravel API
// =====================================

document.querySelectorAll('a[href="/"]').forEach(link => {
    if (link.textContent.trim() === "Log out") {

        link.addEventListener("click", async function(event) {
            event.preventDefault();

            const token = localStorage.getItem("token");

            try {
                if (token) {
                    await fetch(`${API_URL}/auth/logout`, {
                        method: "POST",
                        headers: {
                            "Accept": "application/json",
                            "Authorization": `Bearer ${token}`
                        }
                    });
                }
            } catch (error) {
                console.error("Logout error:", error);
            } finally {
                localStorage.removeItem("token");
                localStorage.removeItem("currentUser");
                localStorage.removeItem("selectedSeat");
                localStorage.removeItem("selectedShowtime");
                localStorage.removeItem("selectedShowtimeId");
                localStorage.removeItem("selectedMovie");

                window.location.href = "/";
            }
        });
    }
});
