# OnlineShopping

1. Import `create_database.sql` into your MySQL (via phpMyAdmin or CLI).
2. Place this folder under XAMPP `htdocs` (already in place).
3. Start Apache & MySQL in XAMPP.
4. Visit http://localhost/onlineshopping/

Default DB user: `root` with no password (XAMPP default). Edit `db.php` if different.

Seed admin (quick):
- Visit `http://localhost/onlineshopping/seed_admin.php` once to create an initial admin account (username `admin`, password `Admin@123`).
- After creating the account, delete `seed_admin.php` or move it outside the webroot.

Alternatively, create an admin manually via `create_admin.php`.

Security note: Change the admin password immediately after first login. For production, replace this simple auth with HTTPS, CSRF protection, and stronger account management.
