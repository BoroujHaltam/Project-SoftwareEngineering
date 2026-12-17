    CONSTRAINT fk_showtimes_movie
      FOREIGN KEY (Movie_ID) REFERENCES Movies (Movie_ID)
      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Bookings (
    Booking_ID INT UNSIGNED NOT NULL AUTO_INCREMENT,
    User_ID INT UNSIGNED NOT NULL,
    Showtime_ID INT UNSIGNED NOT NULL,
    Seat_Number VARCHAR(15) NOT NULL,
    Reference_ID VARCHAR(40) NOT NULL,
    Booking_Status VARCHAR(20) NOT NULL DEFAULT 'Active',
    Active_Seat VARCHAR(15)
      GENERATED ALWAYS AS (
        CASE WHEN Booking_Status = 'Active' THEN Seat_Number ELSE NULL END
      ) STORED,
    PRIMARY KEY (Booking_ID),
    UNIQUE KEY uq_bookings_reference_id (Reference_ID),
    UNIQUE KEY uq_bookings_active_seat (Showtime_ID, Active_Seat),
    KEY idx_bookings_user_id (User_ID),
    CONSTRAINT chk_bookings_status CHECK (Booking_Status IN ('Active', 'Cancelled')),
    CONSTRAINT fk_bookings_user
      FOREIGN KEY (User_ID) REFERENCES Users (User_ID)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_bookings_showtime
      FOREIGN KEY (Showtime_ID) REFERENCES Showtimes (Showtime_ID)
      ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Notes:
-- 1. The unique key on (Showtime_ID, Active_Seat) prevents two active bookings
--    for the same seat in the same showtime.
-- 2. Cancelled bookings remain in the table, while Active_Seat becomes NULL,
--    allowing that seat to be booked again without deleting booking history.
-- 3. This schema follows the four business tables in the Stage 2 design.
