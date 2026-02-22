# Elite Chauffeur Service System

A full-featured chauffeur booking system with landing page, booking form, newsletter subscription, and admin panel.

## Features

- **Landing Page** – Hero, services, newsletter signup
- **Pages** – About, Services, Contact
- **Booking System** – Full booking form with pickup/dropoff, tier selection, confirmation
- **Newsletter Subscribe** – AJAX subscription with email validation
- **Admin Panel** – Dashboard, manage bookings, subscribers, contact messages
- **Contact Form** – Saves messages to database for admin review

## Tech Stack

- HTML, CSS, JavaScript
- PHP 7.4+
- MySQL 5.7+

## Setup

1. **Start XAMPP** – Apache and MySQL

2. **Run setup** (creates database and admin user):
   ```
   http://localhost/chauffeur_system/install/setup.php
   ```
   **Delete the `install` folder after setup for security.**

3. **Configure database** – Edit `includes/db.php` if needed (default: root/root, chauffeur_system)

4. **Admin login**
   - URL: `http://localhost/chauffeur_system/admin/login.php`
   - Email: `admin@chauffeur.com`
   - Password: `admin123`

## Structure

```
chauffeur_system/
├── admin/           # Admin panel (login, dashboard, bookings, subscribers, messages)
├── api/             # subscribe.php (newsletter API)
├── assets/
│   ├── css/         # style.css
│   └── js/          # main.js
├── includes/        # config, db, header, footer, auth
├── install/         # setup.php (run once, then delete)
├── sql/             # schema.sql
├── index.php        # Landing page
├── about.php
├── services.php
├── contact.php
├── booking.php
├── process_booking.php
└── booking_confirmation.php
```
