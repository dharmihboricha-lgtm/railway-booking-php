# railway-booking-php
A full-featured Online Railway Ticket Booking System built with PHP, MySQL, HTML, CSS, and JavaScript. Includes user registration/login, profile management, train search, seat booking, PNR status checking, printable tickets, cancellation, and a complete admin dashboard to manage trains, stations, routes, bookings, and registered users.
# 🚆 Online Railway Ticket Booking System

A complete web-based railway reservation portal developed using **HTML, CSS, JavaScript, PHP, and MySQL**. The system provides a seamless booking experience for passengers along with a comprehensive admin dashboard for managing railway operations.

## ✨ Key Features

### 👤 Passenger Module
- **Authentication & Profile:** User registration (`register.php`), login (`login.php`), and profile management (`user_profile.php`).
- **Train Search & Details:** Search trains (`Search.php`) and view detailed schedules (`Trains_details.php`).
- **Ticket Booking & Printing:** Book seats (`book1.php`), view booking confirmation (`booking_confirmation.php`), and generate printable tickets (`print.php`).
- **PNR Status & Cancellation:** Check live PNR status (`pnr_status.php`), view booking history (`my_bookings.php`), and cancel tickets (`cancel_ticket.php`).

### 🛠️ Admin Module
- **Admin Dashboard:** Secure admin login (`admin_login.php`) and control panel (`admin_dashboard.php`).
- **Resource Management:** Add and manage trains (`add_train.php`, `manage_trains.php`) and railway stations (`manage_stations.php`).
- **User & Booking Oversight:** Monitor and manage all passenger reservations (`manage_bookings.php`) and registered users (`manage_users.php`).

## 🧰 Tech Stack
- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP
- **Database:** MySQL (`database.sql`)

## ⚙️ Setup & Installation
1. Install **XAMPP** and start **Apache** and **MySQL**.
2. Extract this project folder into `C:/xampp/htdocs/railway_booking`.
3. Open `http://localhost/phpmyadmin`, create a new database, and import `database.sql`.
4. Update database credentials in `config.php` if required.
5. Open `http://localhost/railway_booking/index.php` in your browser.
