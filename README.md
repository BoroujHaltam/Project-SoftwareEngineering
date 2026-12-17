# University Cinema & Theater Booking System

A web-based cinema and theater ticket booking system developed as a Software Engineering project at Al al-Bayt University.

## Project Overview

The University Cinema & Theater Booking System allows students to browse available movies, view showtimes, check seat availability, book tickets, and manage their reservations.

The system also provides an Admin interface to view and manage booking records.

## Main Features

### Student Features
- Register and log in.
- Browse and search movies.
- View movie details and available showtimes.
- Check available and booked seats.
- Book an available seat.
- Generate a unique booking reference.
- View personal bookings.
- Cancel active bookings.

### Admin Features
- Admin login and role-based access.
- View all booking records.
- Filter bookings by movie and booking status.

## Technologies Used

- **Backend:** PHP, Laravel
- **Frontend:** HTML, CSS, JavaScript
- **Database:** MySQL
- **API:** Laravel RESTful API
- **Authentication:** Laravel Sanctum
- **Version Control:** Git & GitHub

## System Architecture

The project follows a three-tier architecture:

1. **Presentation Layer:** User interface built with HTML, CSS, and JavaScript.
2. **Application Layer:** Backend logic and RESTful APIs developed using Laravel.
3. **Data Layer:** MySQL relational database.

## Project Structure

```text
university-cinema/
│
├── app/
│   ├── Http/Controllers/
│   └── Models/
│
├── database/
│   └── sql/
│
├── public/
│   ├── css/
│   └── js/
│
├── resources/
│   └── views/
│
├── routes/
│   ├── api.php
│   └── web.php
│
└── README.md
```

## Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/BoroujHaltam/Project-SoftwareEngineering.git
```

### 2. Navigate to the Laravel Project

```bash
cd Project-SoftwareEngineering/university-cinema
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Configure Environment

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

Configure the database settings in the `.env` file.

### 5. Run the Application

```bash
php artisan serve
```

Open the application at:

http://127.0.0.1:8000

## Project Scope

This project focuses on the essential functionality of a university cinema and theater booking system, including authentication, movie browsing, seat availability, booking management, and role-based access.

## Academic Information

- **University:** Al al-Bayt University
- **Course:** Software Engineering (901341)
- **Academic Year:** 2026/2027
- **Semester:** First Semester
- **Project:** University Cinema & Theater Booking System
- **Section:** S1

## Team Project

Developed collaboratively as part of the Software Engineering course.

---

**University Cinema & Theater Booking System**  
*Making university movie and theater reservations easier.*