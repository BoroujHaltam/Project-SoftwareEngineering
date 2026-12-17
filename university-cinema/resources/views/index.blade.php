
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>university cinema & theater</title>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    </head>

    <body>
        <header class="header">
            <h1>university cinema & theater</h1>
            <span>FR-1</span>
        </header>

        <main class="container">
            <div class="page-title">
                <h2>Welcome to University Cinema</h2>
                <p>Login or create your student account</p>
            </div>

            <div class="forms-container">

                <!-- Login Form -->
                <section class="form-card">
                    <h2>Log in</h2>

                    <form id="login-form">
                        <label for="login-email">University email</label>
                        <input
                            type="email"
                            id="login-email"
                            placeholder="student@aabu.edu.jo"
                            required
                        >

                        <label for="login-password">Password</label>
                        <input
                            type="password"
                            id="login-password"
                            placeholder="Enter your password"
                            required
                        >

                        <button type="submit">Log In</button>
                        <p class="error-message">Incorrect email or password.</p>
                    </form>
                </section>

                <!-- Register Form -->
                <section class="form-card">
                    <h2>Register (new student)</h2>

                    <form id="register-form">
                        <label for="full-name">Full name</label>
                        <input
                            type="text"
                            id="full-name"
                            placeholder="enter your full name"
                            required
                        >

                        <label for="register-email">University email</label>
                        <input
                            type="email"
                            id="register-email"
                            placeholder="student@aabu.edu.jo"
                            required
                        >

                        <label for="register-password">Password</label>
                        <input
                            type="password"
                            id="register-password"
                            placeholder="Enter your password"
                            required
                        >

                        <label for="confirm-password">Confirm password</label>
                        <input
                            type="password"
                            id="confirm-password"
                            placeholder="Confirm your password"
                            required
                        >

                        <button type="submit">Register</button>
                    </form>
                </section>

            </div>
        </main>

        <footer>
            University Cinema or Theater Ticket Booking System
        </footer>

        <script src="{{ asset('js/script.js') }}"></script>
    </body>
</html>



