# Alignment between Stage 1 and the final requirements

Stage 1 was submitted before the team unified the requirement numbering. Stages 2 to 4 use the numbering in [SRS.md](SRS.md). This file records every difference so that no feature is claimed that does not exist.

| Stage 1 | Stages 2 to 4 |
|---|---|
| FR-1 View movies and showtimes | FR-2 Browse and search movies; FR-3 Showtimes and seats |
| FR-2 View available seats | FR-3 Showtimes and seats |
| FR-3 Book a seat; FR-4 Generate ticket | FR-4 Book a seat and get a ticket |
| (no account requirement; the Users table existed) | FR-1 Accounts: register and log in (added) |
| FR-5 Manage movies and showtimes (admin adds, updates and deletes) | FR-5 Manage bookings (student views and cancels own bookings; admin monitors the log). Movies and showtimes are loaded from the database through a seeder and are not edited from the interface. |
| NFR-1 to NFR-4 | Unchanged |

Reason: the team agreed that the MVP should center on the student booking flow. The admin function that remains is the read-only bookings log with filters.
