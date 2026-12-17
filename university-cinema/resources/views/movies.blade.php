
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies - University Cinema</title>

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

    <main class="movies-container">

        <div class="movies-heading">
            <h2>Student Portal: Movies</h2>
            <p>Discover movies and university theater shows</p>
        </div>

        <section class="search-section">
            <input
                type="text"
                id="searchInput"
                placeholder="Search movie..."
            >

            <button id="searchButton">search</button>
        </section>

        <section class="movies-table">
            <table>
                <thead>
                    <tr>
                        <th>Movie</th>
                        <th>Duration</th>
                        <th>Showtimes</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="moviesTableBody">
                    <!-- Movies will be loaded from Laravel API -->
                </tbody>
            </table>

            <p class="no-results" id="noMoviesMessage" style="display: none;">
                No movies found. Try another keyword.
            </p>

            <p id="moviesLoading">Loading movies...</p>
            <p id="moviesError" style="display: none;"></p>
        </section>

    </main>

    <footer>
        University Cinema or Theater Ticket Booking System
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>

</body>
</html>

