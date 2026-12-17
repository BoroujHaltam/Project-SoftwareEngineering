// Register new student
const registerForm = document.getElementById("register-form");

if (registerForm) {
    registerForm.addEventListener("submit", function(event) {
        event.preventDefault();

        const name = document.getElementById("full-name").value;
        const email = document.getElementById("register-email").value;
        const password = document.getElementById("register-password").value;
        const confirmPassword = document.getElementById("confirm-password").value;

        if (password !== confirmPassword) {
            alert("Passwords do not match!");
            return;
        }

        let users = JSON.parse(localStorage.getItem("users")) || [];
        const existingUser = users.find(user => user.email === email);

        if (existingUser) {
            alert("This email is already registered.");
            return;
        }

        users.push({ name, email, password });
        localStorage.setItem("users", JSON.stringify(users));

        alert("Registration successful! You can now log in.");
        registerForm.reset();
    });
}

// Student login
const loginForm = document.getElementById("login-form");

if (loginForm) {
    loginForm.addEventListener("submit", function(event) {
        event.preventDefault();

        const email = document.getElementById("login-email").value;
        const password = document.getElementById("login-password").value;
        const users = JSON.parse(localStorage.getItem("users")) || [];

        const user = users.find(
            user => user.email === email && user.password === password
        );

        if (user) {
            localStorage.setItem("currentUser", JSON.stringify(user));
            window.location.href = "movies.html";
        } else {
            return alert("Invalid email or password. Please try again.");
        }
    });
}

// Movie search
const searchInput = document.querySelector("#searchInput");
const searchButton = document.querySelector("#searchButton");

if (searchInput && searchButton) {
    searchButton.addEventListener("click", function() {
        const searchValue = searchInput.value.toLowerCase().trim();
        const movieRows = document.querySelectorAll(".movie-row");

        movieRows.forEach(function(row) {
            row.style.display = row.innerText.toLowerCase().includes(searchValue)
                ? "" : "none";
        });
    });
}

// Get selected movie information
const movieParams = new URLSearchParams(window.location.search);

if (movieParams.has("movie")) {
    localStorage.setItem("selectedMovie", movieParams.get("movie"));
    localStorage.setItem("selectedShowtime", movieParams.get("showtime") || "");
    localStorage.removeItem("selectedSeat");
}

// Display selected movie on seats page
const movieTitle = document.getElementById("selectedMovieTitle");
const movieTime = document.getElementById("selectedMovieTime");

if (movieTitle) {
    movieTitle.textContent =
        localStorage.getItem("selectedMovie") || "Campus Drama Night";
    movieTime.textContent =
        localStorage.getItem("selectedShowtime") || "December 5, 2026 | 18:00";
}

// Display selected movie on booking page
const bookingMovieTitle = document.getElementById("bookingMovie");
const bookingShowtimeText = document.getElementById("bookingShowtime");

if (bookingMovieTitle) {
    bookingMovieTitle.textContent =
        localStorage.getItem("selectedMovie") || "Campus Drama Night";
    bookingShowtimeText.textContent =
        localStorage.getItem("selectedShowtime") || "December 5, 2026 | 18:00";
}

// Seat selection
const seatButtons = document.querySelectorAll(".seat");

if (seatButtons.length > 0) {
    let selectedSeat = localStorage.getItem("selectedSeat") || "";

    const currentMovie = localStorage.getItem("selectedMovie");
    const currentShowtime = localStorage.getItem("selectedShowtime");
    const bookings = JSON.parse(localStorage.getItem("bookings")) || [];

    seatButtons.forEach(function(seat) {
        const seatNumber = seat.dataset.seat;

        const isBooked = bookings.some(function(booking) {
            return booking.seat === seatNumber &&
                booking.movie === currentMovie &&
                booking.showtime === currentShowtime &&
                booking.status === "Active";
        });

        if (isBooked) {
            seat.classList.remove("available", "selected");
            seat.classList.add("booked");
            seat.disabled = true;
        } else {
            seat.classList.remove("booked");
            seat.disabled = false;

            if (seatNumber === selectedSeat) {
                seat.classList.add("selected");
                seat.classList.remove("available");
            } else {
                seat.classList.add("available");
                seat.classList.remove("selected");
            }
        }

        seat.addEventListener("click", function() {
            if (seat.classList.contains("booked")) return;

            seatButtons.forEach(function(button) {
                if (!button.classList.contains("booked")) {
                    button.classList.remove("selected");
                    button.classList.add("available");
                }
            });

            seat.classList.remove("available");
            seat.classList.add("selected");

            selectedSeat = seatNumber;
            localStorage.setItem("selectedSeat", selectedSeat);
        });
    });
}

// Confirm booking
const confirmButton = document.getElementById("confirmBooking");
const ticket = document.getElementById("ticket");

if (confirmButton) {
    confirmButton.addEventListener("click", function() {
        const seat = localStorage.getItem("selectedSeat");

        if (!seat) {
            alert("Please select a seat first!");
            return;
        }

        const bookings = JSON.parse(localStorage.getItem("bookings")) || [];
        const movie = localStorage.getItem("selectedMovie") || "Campus Drama Night";
        const showtime = localStorage.getItem("selectedShowtime") || "2026-12-05, 18:00";

        const alreadyBooked = bookings.some(function(booking) {
            return booking.seat === seat &&
                booking.movie === movie &&
                booking.showtime === showtime &&
                booking.status === "Active";
        });

        if (alreadyBooked) {
            alert("This seat is already booked!");
            return;
        }

        const currentUser = JSON.parse(localStorage.getItem("currentUser"));

        const newBooking = {
            reference: "TKT-" + Date.now(),
            name: currentUser ? currentUser.name : "Student",
            movie: movie,
            showtime: showtime,
            seat: seat,
            status: "Active"
        };

        bookings.push(newBooking);
        localStorage.setItem("bookings", JSON.stringify(bookings));

        const referenceElement = document.getElementById("ticketReference");
        const seatElement = document.getElementById("ticketSeat");
        const nameElement = document.getElementById("ticketName");
        const movieElement = document.getElementById("ticketMovie");
        const showtimeElement = document.getElementById("ticketShowtime");

        if (referenceElement) referenceElement.textContent = newBooking.reference;
        if (seatElement) seatElement.textContent = newBooking.seat;
        if (nameElement) nameElement.textContent = newBooking.name;
        if (movieElement) movieElement.textContent = newBooking.movie;
        if (showtimeElement) showtimeElement.textContent = newBooking.showtime;

        if (ticket) {
            ticket.style.display = "block";
        }

        localStorage.removeItem("selectedSeat");
        confirmButton.disabled = true;

        alert("Booking confirmed successfully!");
    });
}