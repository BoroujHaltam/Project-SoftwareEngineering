# Software Requirements Specification (Mini-SRS, final)

## 1. Purpose and scope
The system lets university students browse movies, see showtimes and seat availability, book one seat and receive a ticket reference. An administrator monitors the bookings log.

Out of scope for the MVP: online payment, mobile application, multiple cinema branches, recommendations, refunds, summary reports, and editing movies or showtimes through the interface (movies and showtimes are loaded as data with a seeder).

## 2. Actors
| Actor | Responsibilities |
|---|---|
| Visitor | Registers a new account or logs in. |
| Student | Browses and searches movies, views showtimes and seats, books a seat, views and cancels own bookings. |
| Administrator | Logs in and monitors the bookings log (read only) with filters. |

## 3. Functional requirements
| ID | Requirement | Actor |
|---|---|---|
| FR-1 | The system shall allow users to register an account and log in. New accounts are always Students; the role decides the landing page. | Visitor, Student, Admin |
| FR-2 | The system shall allow users to browse the available movies and search them by keyword (title or description). | Student |
| FR-3 | The system shall show the showtimes of a movie and the seat map of a showtime, marking each seat as Available or Booked. | Student |
| FR-4 | The system shall allow a student to book one available seat for a showtime and shall generate a ticket with a unique reference ID. The system shall prevent duplicate bookings of the same seat. | Student |
| FR-5 | The system shall let a student view and cancel their own bookings, and let the administrator monitor all bookings in a log that can be filtered by status and by showtime. | Student, Admin |

## 4. Non-functional requirements
| ID | Quality | Requirement |
|---|---|---|
| NFR-1 | Usability | The system shall provide a simple and user-friendly interface with clear confirmation and error messages. |
| NFR-2 | Performance | The system should display movie and showtime information within 3 seconds under normal conditions. |
| NFR-3 | Security | Only authorized users shall access protected functions (administrator functions are restricted to the Admin role) and user information shall be protected (hashed passwords, token authentication). |
| NFR-4 | Reliability | The system shall prevent duplicate seat bookings for the same showtime and preserve booking records correctly (a cancelled booking is kept and the seat becomes free again). |

## 5. Business rules
1. The seat map has rows A to D and seats 1 to 10 (40 seats, for example A1 to D10).
2. A seat can have only one Active booking per showtime. Cancelling a booking sets its status to Cancelled and frees the seat; the row is kept for history.
3. A booking has the status Active or Cancelled.
4. A student can cancel only their own bookings, and only while the booking is Active and the showtime has not started.
5. A booking cannot be made for a showtime that has already started.
6. The email address of an account is unique. Passwords are stored hashed and must have at least 8 characters.
7. A visitor cannot register as Administrator.
8. Students cannot open the admin log, and the Admin account cannot use the student booking functions.

## 6. Data (four tables)
| Table | Main fields |
|---|---|
| Users | User_ID (PK), Name, Email (unique), Password_Hash, Role |
| Movies | Movie_ID (PK), Title, Description, Duration |
| Showtimes | Showtime_ID (PK), Movie_ID (FK), Show_Date, Show_Time, Total_Seats |
| Bookings | Booking_ID (PK), User_ID (FK), Showtime_ID (FK), Seat_Number, Reference_ID (unique), Booking_Status |

Integrity: a generated column `Active_Seat` (equal to the seat number while the booking is Active, otherwise empty) with `UNIQUE(Showtime_ID, Active_Seat)` enforces one active booking per seat.
