# Internship Portal

A PHP and MySQL internship management portal with admin, mentor, and student dashboards.

## Demo Test Accounts

Use these credentials to test each role after the corresponding user records are created in the database.

| Role | Username / Email | Password |
| --- | --- | --- |
| Admin | admin@internportal.local | admin123 |
| Mentor | mentor@internportal.local | mentor123 |
| Student | student@internportal.local | student123 |

## Notes

- The app logs in with email address and password.
- If these accounts are not yet in your database, create them once and reuse the same credentials for testing.
- After login, each role is redirected to its own dashboard.

## Quick Start

1. Import the database schema from `database/schema.sql`.
2. Configure your database connection in `config/database.php`.
3. Start Apache and MySQL in XAMPP.
4. Open the app in your browser and sign in with one of the demo accounts above.
