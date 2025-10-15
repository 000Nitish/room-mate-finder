
# Roommate Finder (PHP + MySQL)

A minimal, ready-to-run PHP web app for posting and finding roommates.

## Features
- User registration & login (password hashing with `password_hash`)
- Create & browse roommate listings (search by city, budget)
- Simple messaging between users (inbox/outbox)
- Clean, single-DB setup (MySQL via PDO)

## Requirements
- PHP 8.1+ with PDO MySQL extension
- MySQL 5.7+ / MariaDB 10.4+
- Apache/Nginx configured to serve PHP
- Composer is **not** required

## Quick Start
1. Create a MySQL database (e.g. `roommate_finder`) and a user with privileges.
2. Import the schema:
   ```sql
   -- in MySQL client:
   SOURCE db.sql;
   ```
3. Update DB credentials in `config.php`.
4. Put this folder in your web root and open in your browser:
   - `http://localhost/roommate-finder/index.php`

## Default Pages
- `/index.php` — Browse & search listings
- `/register.php` — Create an account
- `/login.php` — Log in
- `/post_create.php` — Create a listing (requires login)
- `/post_view.php?id=...` — View listing, message owner
- `/messages.php` — Inbox/Outbox (requires login)
- `/logout.php` — Log out

## Notes
- This is an educational starter project. For production, add CSRF protection, stricter validation, rate limiting, image uploads, pagination, etc.
- Feel free to customize the schema and UI.
