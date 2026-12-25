# Requirements Traceability Matrix

| Requirement | Use cases | Screen | API endpoint | Tables |
|---|---|---|---|---|
| FR-1 Accounts | UC-01, UC-02, UC-03 | Login and Register | POST /api/auth/register, POST /api/auth/login, POST /api/auth/logout | Users |
| FR-2 Browse and search movies | UC-04 | Movies | GET /api/movies?search=, GET /api/movies/{id} | Movies |
| FR-3 Showtimes and seats | UC-05, UC-06 | Movies, Seats | GET /api/movies/{id}/showtimes, GET /api/showtimes/{id}/seats | Showtimes, Bookings |
| FR-4 Book a seat and ticket | UC-07, UC-08 | Seats, Booking | POST /api/bookings | Bookings, Showtimes, Users |
| FR-5 Manage bookings | UC-09, UC-10, UC-11 | My Bookings, Admin Log | GET /api/bookings/me, PATCH /api/bookings/{id}/cancel, GET /api/admin/bookings | Bookings (joined with Users, Movies, Showtimes) |

## Non-functional requirements
| NFR | Where it is addressed |
|---|---|
| NFR-1 Usability | One main action per page; confirmation and error messages on every screen. |
| NFR-2 Performance | Movie list and showtimes are single indexed queries. |
| NFR-3 Security | Hashed passwords, token authentication, role checks on student and admin endpoints. |
| NFR-4 Reliability | Database constraint `UNIQUE(Showtime_ID, Active_Seat)`; cancelling keeps the record. |
