-- University Cinema or Theater Ticket Booking System
-- Database: university_cinema
-- DBMS: MySQL 8

CREATE DATABASE IF NOT EXISTS university_cinema
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE university_cinema;



-- Users Table

CREATE TABLE IF NOT EXISTS Users (
    User_ID INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Name VARCHAR(100) NOT NULL,
    Email VARCHAR(150) NOT NULL,
    Password_Hash VARCHAR(255) NOT NULL,
    Role VARCHAR(20) NOT NULL DEFAULT 'Student',

    PRIMARY KEY (User_ID),
    UNIQUE KEY uq_users_email (Email),

    CONSTRAINT chk_users_role
        CHECK (Role IN ('Student', 'Admin'))
) ENGINE=InnoDB;


--  Movies Table
CREATE TABLE IF NOT EXISTS Movies (
    Movie_ID INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Title VARCHAR(150) NOT NULL,
    Description TEXT NULL,
    Duration INT NOT NULL,

    PRIMARY KEY (Movie_ID),

    CONSTRAINT chk_movies_duration
        CHECK (Duration > 0)
) ENGINE=InnoDB;

-- Showtimes Table

CREATE TABLE IF NOT EXISTS Showtimes (
    Showtime_ID INT UNSIGNED NOT NULL AUTO_INCREMENT,
    Movie_ID INT UNSIGNED NOT NULL,
    Show_Date DATE NOT NULL,
    Show_Time TIME NOT NULL,
    Total_Seats INT NOT NULL,

    PRIMARY KEY (Showtime_ID),

    KEY idx_showtimes_movie_id (Movie_ID),

    CONSTRAINT chk_showtimes_total_seats
        CHECK (Total_Seats > 0),

    CONSTRAINT fk_showtimes_movie
        FOREIGN KEY (Movie_ID)
        REFERENCES Movies (Movie_ID)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;


-- Bookings Table

CREATE TABLE IF NOT EXISTS Bookings (
    Booking_ID INT UNSIGNED NOT NULL AUTO_INCREMENT,
    User_ID INT UNSIGNED NOT NULL,
    Showtime_ID INT UNSIGNED NOT NULL,
    Seat_Number VARCHAR(15) NOT NULL,
    Reference_ID VARCHAR(40) NOT NULL,
    Booking_Status VARCHAR(20) NOT NULL DEFAULT 'Active',

    Active_Seat VARCHAR(15)
        GENERATED ALWAYS AS (
            CASE
                WHEN Booking_Status = 'Active'
                THEN Seat_Number
                ELSE NULL
            END
        ) STORED,

    PRIMARY KEY (Booking_ID),

    UNIQUE KEY uq_bookings_reference_id (Reference_ID),

    UNIQUE KEY uq_bookings_active_seat
        (Showtime_ID, Active_Seat),

    KEY idx_bookings_user_id (User_ID),

    CONSTRAINT chk_bookings_status
        CHECK (Booking_Status IN ('Active', 'Cancelled')),

    CONSTRAINT fk_bookings_user
        FOREIGN KEY (User_ID)
        REFERENCES Users (User_ID)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_bookings_showtime
        FOREIGN KEY (Showtime_ID)
        REFERENCES Showtimes (Showtime_ID)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Database Relationships and Constraints
-- Users 1 : N Bookings
 -- Movies 1 : N Showtimes
-- Showtimes 1 : N Bookings
-- The unique key on (Showtime_ID, Active_Seat)
-- prevents two active bookings for the same seat
-- in the same showtime.
-- When a booking is cancelled, Active_Seat becomes NULL.
-- This allows the seat to be booked again while
-- preserving the cancelled booking history.
