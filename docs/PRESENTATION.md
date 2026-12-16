# Presentation guide

## What the project does
A registered user can sign in, create personal tasks, change each task's status and delete tasks. PHP handles server requests and MySQL stores the records.

## Folder roles
- public/index.php: page routing, form handling and HTML output.
- app/functions.php: session, login, CSRF, output escaping and reusable helpers.
- config/database.php: reads .env and creates a PDO connection.
- database/schema.sql: users, tasks and audit log tables.
- public/assets/style.css: responsive styling.
- .env: local database settings; never commit this private file.

## Concepts to explain in your own words
- PHP executes on the server; the browser receives HTML.
- $_GET reads URL values and $_POST reads submitted form fields.
- PDO connects PHP to MySQL. Prepared statements send values separately from SQL.
- password_hash() stores a one-way hash; password_verify() checks it.
- Sessions remember which user is signed in; regenerating the session ID after login improves security.
- htmlspecialchars() escapes output to reduce cross-site scripting risk.
- CSRF tokens are checked before processing state-changing forms.
- Foreign keys connect each task to its owner; queries include user_id so users only manage their own tasks.
- LIMIT and OFFSET display tasks in pages.
- Dates are stored in UTC and displayed as WAT (UTC+1).

## Demonstration order
1. Register and sign in.
2. Create a task, change its status and delete it.
3. Create six tasks and demonstrate pagination.
4. Show the users and tasks tables in phpMyAdmin.
5. Explain prepared statements, password hashing, sessions, CSRF and escaping.
6. Explain which parts you wrote or understand and disclose AI assistance.

This is a learning baseline, not a production deployment. File uploads and the JavaScript fetch exercise are still outstanding.