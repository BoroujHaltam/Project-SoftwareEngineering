# University Cinema & Theater Booking System

A web-based cinema and theater ticket booking system developed as a Software Engineering project at Al al-Bayt University.

## Project Overview

The University Cinema & Theater Booking System enables students to browse movies, view showtimes, check seat availability, book tickets, and manage their reservations. It also provides an administrative interface to view and filter booking records.

## Main Features

### Student Features
- Register and log in.
- Browse and search movies by title or description.
- View movie details and showtimes.
- Check available and booked seats.
- Book an available seat.
- Receive a unique booking reference.
- View personal bookings.
- Cancel active bookings.

### Admin Features
- Admin login and role-based access.
- View all booking records.
- Filter bookings by showtime and booking status.

## Technologies Used

- Backend: PHP and Laravel
- Frontend: HTML, CSS, JavaScript
- Database: MySQL 8
- API: Laravel RESTful API
- Authentication: Laravel Sanctum
- Testing: Pest / PHPUnit
- Version Control: Git and GitHub

## System Architecture

The project follows a Three-Tier Architecture, aligned with system analysis outputs (use cases, entities, and workflow boundaries) to keep responsibilities clearly separated and guide how the codebase is structured:

1. Presentation Layer: HTML, CSS, JavaScript, and Laravel Blade views.
2. Application Layer: Laravel controllers, models, API endpoints, and business logic.
3. Data Layer: MySQL relational database.

## Database Structure

The system uses four main database tables, with schema review and database support collaboratively assisted by Maria Rashad Mahmoud Al Marabeh alongside the team lead:

- Users: Stores student and administrator account information.
- Movies: Stores movie details such as title, description, and duration.
- Showtimes: Stores screening dates, times, and seat capacity.
- Bookings: Stores reservations, seat numbers, booking status, and reference IDs.

The database schema is available in the `database/sql` directory.

## Project Structure

university-cinema/
|
|-- app/
|   |-- Http/
|   |   |-- Controllers/
|   |-- Models/
|
|-- database/
|   |-- sql/
|
|-- public/
|   |-- css/
|   |-- js/
|
|-- resources/
|   |-- views/
|
|-- routes/
|   |-- api.php
|   |-- web.php
|
|-- tests/
|   |-- Feature/
|   |-- Unit/
|
|-- .env.example
|-- composer.json
|-- phpunit.xml
|-- README.md

## Installation and Setup

### Requirements

- PHP 8.3 or higher
- Composer
- MySQL 8
- Web browser

### 1. Clone the Repository

git clone https://github.com/BoroujHaltam/Project-SoftwareEngineering.git

Navigate to the project directory:

cd Project-SoftwareEngineering/university-cinema

### 2. Install Dependencies

composer install

### 3. Configure Environment

Copy the example environment file:

copy .env.example .env

Generate the application key:

php artisan key:generate

### 4. Configure the Database

1. Create a MySQL database for the project.
2. Open the `.env` file.
3. Update the database settings:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=university_cinema
DB_USERNAME=root
DB_PASSWORD=

4. Import the SQL schema from the `database/sql` directory into the database.

Make sure the database credentials match your local MySQL configuration.

### 5. Run the Application

Start the Laravel development server:

php artisan serve

Open the following address in your browser:

http://127.0.0.1:8000

## Running Tests

The project includes automated tests for authentication, movies, showtimes, seat availability, bookings, cancellations, and admin booking access.

To run the tests:

php artisan test

Latest test results:

- Tests passed: 37
- Assertions: 130
- Failed tests: 0
- Execution time: 2.12 seconds

## User Guide

### Student

1. Open the application.
2. Register a new account or log in.
3. Browse the available movies.
4. Search for movies by title or description.
5. Select a movie and view its showtimes.
6. Select a showtime to view available seats.
7. Choose an available seat.
8. Confirm the booking.
9. View the ticket and its reference ID.
10. Open personal bookings to review or cancel a reservation.

### Admin

1. Log in using an administrator account.
2. Open the admin bookings page.
3. View booking records.
4. Filter bookings by showtime or booking status.

## Project Scope

The project focuses on the main functions of a university cinema and theater booking system, including user authentication, movie browsing, showtime management, seat availability, ticket booking, cancellation, and administrative booking records.

## Academic Information

- University: Al al-Bayt University
- Department: Computer Science
- Course: Software Engineering (901341)
- Academic Year: 2026/2027
- Semester: First Semester
- Project: University Cinema or Theater Ticket Booking System
- Idea Number: 6
- Section: S1

## Team Members

- Awos Kutaiba Fahim Ahmad (Team Leader): System architecture, database design, testing, QA, and documentation.
- Maria Rashad Mahmoud Al Marabeh: Requirements analysis, use-case modeling, database assistance, and applying systems analysis to help organize and structure the codebase.
- Borouj Wael Mohammad Abu Haltam: Backend development and business logic.
- Heba ezzeldeen waheed mutlaq: Frontend interface and user flows.

## GitHub Repository

https://github.com/BoroujHaltam/Project-SoftwareEngineering
