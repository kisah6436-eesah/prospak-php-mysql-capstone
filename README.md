# Prospak Academy PHP/MySQL Capstone

A beginner-friendly Task and Issue Tracking Platform built with PHP 8, PDO and MySQL/MariaDB.

> Learning project: complete the local setup and verification checklist before presenting or submitting it as finished. See `docs/` for module mapping and the presentation guide.

## Requirements
- PHP 8.1+ with `pdo_mysql`, `fileinfo` and `mbstring`
- MySQL 8+ or MariaDB 10.4+
- Apache (XAMPP) or PHP's built-in development server

## Setup
1. Create a database named `prospak_tracker` in phpMyAdmin or MySQL.
2. Import `database/schema.sql`.
3. Copy `.env.example` to `.env` and set your database credentials. This project uses a small PHP config loader; keep `.env` private and never commit real credentials.
4. Point the web server document root to the `public/` directory.
5. For local development, from the project root run `php -S 127.0.0.1:8000 -t public`.
6. Visit `http://127.0.0.1:8000` and register a user.

## Security included
PDO prepared statements, password hashing, session ID regeneration, CSRF tokens, output escaping, server-side validation, MIME detection with `finfo`, upload size limits, and guarded authenticated routes.

## Important limitations
This is an educational capstone starter. Configure HTTPS, secure session cookie settings, backups, production secrets and server-level upload restrictions before any real deployment. Do not upload real personal data. Run the test checklist in `docs/TESTING.md` before claiming the project is fully verified.
