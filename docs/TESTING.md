# Local verification checklist
This repository cannot execute PHP/MySQL on GitHub. Run these checks locally with PHP 8+, pdo_mysql, mbstring, and MySQL/MariaDB.

1. Copy .env.example to .env and configure local credentials.
2. Import database/schema.sql in phpMyAdmin.
3. Start the app from the repository root: php -S 127.0.0.1:8000 -t public
4. Register; try duplicate registration; sign out; test correct and incorrect login.
5. Visit ?page=tasks while signed out; expect login redirect.
6. Create, update and delete tasks. Confirm one account cannot change another user's tasks.
7. Create six or more tasks and confirm pagination.
8. Inspect users.password_hash; it must not contain the original password.
9. Check that forms have CSRF tokens, output is escaped, and SQL uses PDO parameters.
10. Check WAT timestamp display (UTC+1).

PowerShell syntax check:
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }

Known omissions: secure file upload exercise, JavaScript fetch() contact form, complete modular templates, and live database integration tests are not implemented yet. Do not claim full handbook completion.