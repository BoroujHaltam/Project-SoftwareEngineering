# Use Cases

## 1. Use case diagram
The diagram below renders automatically on GitHub.

```mermaid
flowchart LR
    V([Visitor])
    S([Student])
    A([Administrator])

    subgraph SYS[University Cinema Booking System]
        UC1(Register)
        UC2(Log in)
        UC3(Log out)
        UC4(Browse and search movies)
        UC5(View showtimes)
        UC6(View seat map)
        UC7(Book a seat)
        UC8(Generate ticket)
        UC9(View my bookings)
        UC10(Cancel my booking)
        UC11(Monitor bookings log)
    end

    V --- UC1
    V --- UC2
    S --- UC2
    S --- UC3
    S --- UC4
    S --- UC5
    S --- UC6
    S --- UC7
    S --- UC9
    S --- UC10
    A --- UC2
    A --- UC3
    A --- UC11
    UC7 -. include .-> UC6
    UC8 -. extend .-> UC7
```

Relationships: *Book a seat* **includes** *View seat map* (availability must be checked before confirming). *Generate ticket* **extends** *Book a seat* (the ticket is generated only after a successful booking).

## 2. Use case list
| ID | Use case | Actor | Requirement |
|---|---|---|---|
| UC-01 | Register | Visitor | FR-1 |
| UC-02 | Log in | Visitor, Student, Admin | FR-1 |
| UC-03 | Log out | Student, Admin | FR-1 |
| UC-04 | Browse and search movies | Student | FR-2 |
| UC-05 | View showtimes | Student | FR-3 |
| UC-06 | View seat map | Student | FR-3 |
| UC-07 | Book a seat | Student | FR-4 |
| UC-08 | Generate ticket | System | FR-4 |
| UC-09 | View my bookings | Student | FR-5 |
| UC-10 | Cancel my booking | Student | FR-5 |
| UC-11 | Monitor bookings log | Admin | FR-5 |

## 3. Use case descriptions

### UC-01 Register
- **Actor:** Visitor. **Precondition:** none.
- **Main flow:** 1. The visitor opens Register. 2. Enters name, university email, password and password confirmation. 3. The system validates the data and creates a Student account. 4. The system shows "Account created successfully" and asks the user to log in.
- **Alternative flows:** a) Passwords differ: "Passwords do not match!". b) Email already registered: the system rejects the request (409). c) Invalid data, for example a password shorter than 8 characters: the system rejects the request (422). d) The visitor tries to choose the Admin role: the role is ignored and the account is a Student.
- **Postcondition:** a Student account exists with a hashed password.

### UC-02 Log in
- **Actor:** Visitor, Student, Admin. **Precondition:** the account exists.
- **Main flow:** 1. The user enters email and password. 2. The system verifies them and returns a session token. 3. "Login successful!" is shown. 4. A Student is taken to Movies; the Admin is taken to the Admin Bookings Log.
- **Alternative flows:** wrong password or unknown email: the system answers 401 and shows an error message.

### UC-03 Log out
- **Actor:** Student, Admin. **Main flow:** the user presses Log out; the token is deleted and the user returns to the login page.

### UC-04 Browse and search movies
- **Actor:** Student. **Precondition:** logged in.
- **Main flow:** 1. The Movies page lists all movies. 2. The student types a keyword and searches. 3. The system returns the movies whose title or description matches.
- **Alternative flow:** no match: "No movies found. Try another keyword."
- **Quality:** the list is shown within 3 seconds (NFR-2).

### UC-05 View showtimes
- **Actor:** Student. **Main flow:** the student selects a movie; the system lists its showtimes (date, time). A movie without showtimes shows an empty list. An unknown movie returns 404.

### UC-06 View seat map
- **Actor:** Student. **Main flow:** the student presses View Seats on a showtime; the system shows the 40-seat map (A1 to D10), with booked seats disabled (grey) and free seats selectable. An unknown showtime returns 404.

### UC-07 Book a seat
- **Actor:** Student. **Precondition:** logged in as Student; the showtime has not started. **Includes:** UC-06.
- **Main flow:** 1. The student selects a free seat and presses Continue. 2. The booking page shows the details. 3. The student presses Confirm Booking. 4. The system validates the seat and the showtime, creates an Active booking and runs UC-08. 5. The page shows "Booking confirmed. Your ticket is shown below."
- **Alternative flows:** a) No seat selected: "Please select a seat first." b) The seat is already booked: the system rejects the request (409) and the student chooses another seat. c) Malformed seat number or a seat outside the map: rejected (422). d) The showtime has already started: rejected (400). e) Not logged in: "Please log in before confirming a booking." f) An Admin account cannot book (403).
- **Postcondition:** the seat is Booked for that showtime.

### UC-08 Generate ticket
- **Actor:** System (extends UC-07). **Main flow:** after a successful booking the system creates a unique reference ID (prefix CIN-) and shows the ticket with movie, showtime, seat and reference.

### UC-09 View my bookings
- **Actor:** Student. **Main flow:** the student opens My Bookings; the system lists only their own bookings with reference, movie, showtime, seat and status. **Alternative flow:** no bookings: a friendly empty message.

### UC-10 Cancel my booking
- **Actor:** Student. **Precondition:** the booking belongs to the student, is Active, and the showtime has not started.
- **Main flow:** 1. The student presses Cancel on an Active booking. 2. The system asks for confirmation. 3. The student confirms ("Yes, cancel"). 4. The booking becomes Cancelled and the seat is free again.
- **Alternative flows:** a) The booking belongs to another student: rejected (403). b) Already Cancelled or the showtime has started: rejected (409). c) Unknown booking: 404.

### UC-11 Monitor bookings log
- **Actor:** Administrator. **Precondition:** logged in as Admin.
- **Main flow:** 1. The Admin logs in and the Admin Bookings Log opens. 2. The system lists every booking with reference, student name and email, movie, showtime, seat and status. 3. The Admin filters by status (Active or Cancelled) or by showtime.
- **Alternative flows:** an invalid status value is rejected (422); a Student who opens the admin log is refused (403).
- The log is read only.
