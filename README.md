# Prospak Academy PHP/MySQL Capstone

A beginner-friendly Task Tracking Platform built with PHP 8, PDO and MySQL/MariaDB.

## Implemented in this baseline
- Registration and login with password hashing and verification
- PHP sessions with session ID regeneration
- Create, update and delete personal tasks
- PDO parameterized queries and server-side validation
- CSRF tokens on state-changing forms
- Output escaping with htmlspecialchars()
- Relational schema, foreign keys, audit log table and indexes
- Pagination (five tasks per page)
- UTC timestamps displayed in WAT (UTC+1)
- Responsive interface

## Local setup
Requirements: PHP 8.1+ with pdo_mysql and mbstring; MySQL 8+ or MariaDB 10.4+.
1. Import database/schema.sql in phpMyAdmin.
2. Copy .env.example to .env and enter local database credentials.
3. From the repository root run: php -S 127.0.0.1:8000 -t public
4. Visit http://127.0.0.1:8000 and register.

## Structure
- public/: web entry point and static assets
- app/: sessions and reusable security helpers
- config/: PDO connection and environment settings
- database/: SQL schema
- docs/: local test checklist and presentation guide

## Verification
Follow docs/TESTING.md. GitHub Actions checks PHP syntax. A live database is not available in GitHub Actions, so complete the manual local database checks before describing the app as fully tested.

## Known incomplete handbook exercises
This baseline does not yet implement the JavaScript fetch() contact form, secure finfo file uploads, or the full modular header/sidebar/footer template structure. Do not claim those exercises are complete. See docs/PRESENTATION.md for the concepts and honest demonstration guide.
