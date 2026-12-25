# Team Contributions

University Cinema or Theater Ticket Booking System, Software Engineering (901341), Section S1.

This file records who did what. The roles match the table in the main README and Annex 1 of the Stage 4 document. The GitHub activity column lists commits visible in the repository history (as of 2026-12-25); work done outside GitHub (analysis documents, design documents) is listed separately.

## Summary
| Member | Role | Main areas |
|---|---|---|
| Aws Kutaiba Fahim Ahmad (2300902137), GitHub `awsaqrb` | Team Leader | System architecture, database design, testing, QA, documentation |
| Maria Rashad Al-Maraeba (2300901054), GitHub `mariaalmarabeh-alt` | Member 2 | Requirements analysis and use case modeling |
| Burooj Wael Abu-Haltam (2300902065), GitHub `BoroujHaltam` | Member 3 | Backend development and business logic |
| Heba Ezzeddin Mutlaq (2500901072), GitHub `mutlaqheba-glitch` | Member 4 | Frontend interface and user flows |

## Details by member

### Aws (Team Leader)
- Designed the MySQL schema (Users, Movies, Showtimes, Bookings) with keys and the one-active-booking-per-seat rule; Stage 2 architecture and ER diagram.
- GitHub: database schema file `university_cinema.sql` (4 commits), demo-data seeder `CinemaDemoSeeder.php`, feature tests (`AuthenticationTest`, `MovieTest`, `ShowtimeTest`, `BookingTest`, `AdditionalCoverageTest`), main `README.md` update, pull request merge `testing-and-documentation`.

### Maria (Member 2)
- Stage 1: mini-SRS and use cases. Stage 2: verification against Stage 1, unified FR-1 to FR-5 numbering, requirements traceability. Stage 4: user guide and final document.
- GitHub: `docs/analysis/` (SRS, use cases with diagram, traceability matrix, Stage 1 alignment) and the Stage 2 document.

### Burooj (Member 3)
- Laravel backend: authentication with Sanctum, movies and search, showtimes, seat map, booking with duplicate prevention, cancellation, admin bookings log, role checks.
- GitHub: initial backend implementation, booking features, front-end and back-end integration, project README (6 commits).

### Heba (Member 4)
- Front end: login and register, movies and search, seat selection, booking and ticket, my bookings, admin log pages with CSS and JavaScript; Confirm Booking handler.
- GitHub: front-end pages and assets, "enhance and fix the frontend" (2 commits).

## Notes
- Contribution can be verified in the commit history of this repository (Insights, then Contributors, or the Commits page).
- Each member should check their own section and correct it by pull request or by telling the team leader.
