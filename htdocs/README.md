# Employee Attendance PHP (MySQL) - Starter

## Quick start

1. Create a MySQL database named `attendance` (or change DB credentials).
2. Import `database/schema.sql` into your MySQL server:
   ```
   mysql -u root -p attendance < database/schema.sql
   ```
3. Adjust DB credentials in `config/db.php` or set environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
4. Place the project folder under your web server root (e.g., `/var/www/html/employee-attendance-php`).
5. Ensure `public/` is served as the web root, or open `public/index.php` via browser.
6. Register a user, then go to Dashboard. The app will auto-create attendance rows for the month.
7. Use the month picker or Prev/Next links to navigate months. Changes are tracked:
   - You can change rows (P/A and Overtime) — changes mark the row as unsaved.
   - Use **Save** button on a row to save that day's data.
   - Use **Save All** to save all unsaved changes at once (bulk API).
   - **Refresh** reloads the month from the server.
8. Notes:
   - Passwords are hashed.
   - Overtime counts only when status is Present (P).
   - Daily salary and overtime options are in `config/constants.php`.

If you want, I can:
- Add CSRF protection and input sanitization.
- Add prettier UI with Bootstrap.
- Add export (CSV/PDF), admin panel, or Laravel conversion.
