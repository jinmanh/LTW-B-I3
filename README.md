# QLSV PTIT

PHP student-management website for student profiles, classes, subjects, grades, and reports.

## Setup

1. Use PHP with PDO MySQL and MySQL/MariaDB.
2. Create a database named `qlsv_db` and import `qlsv_db.sql`. The SQL file contains schema only; sample personal records and account hashes are intentionally excluded.
3. Copy `config/db.example.php` to `config/db.php`. Set `QLSV_DB_USER` and `QLSV_DB_PASS` in the PHP process environment. Optionally set `QLSV_DB_HOST`, `QLSV_DB_PORT`, and `QLSV_DB_NAME`.
4. Set a strong `QLSV_ADMIN_PASSWORD` environment variable before the first page request. The application creates the `admin` account only if it does not already exist; it does not reset an existing password.
5. Serve the project root with Apache/PHP or `php -S 127.0.0.1:8000`.

The local database configuration and `sync_pass.php` are excluded from Git. Do not commit credentials, real student data, or password hashes.
