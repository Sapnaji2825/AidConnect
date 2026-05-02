# AidConnect Material Donation Management System

A beginner-friendly PHP + MySQL material donation management system for clothes, accessories, books, footwear, electronics, household items, toys, stationery, furniture, and other reusable materials. It includes Bootstrap 5 UI, secure authentication, prepared statements, reusable components, admin CRUD screens, donation offers, material requests, search, collection centers, and donation records.

## Updated File Structure

```text
AidConnect-Material-Donation-UPDATED/
  assets/
    css/
      styles.css
  config/
    database.php
  database/
    materialdb.sql
  includes/
    auth.php
    footer.php
    functions.php
    header.php
  images/
    existing project images
  available_to_donate.php
  connect.php
  connect_login.php
  dashboard.php
  delete.php
  donation_record.php
  donor_register.php
  FAQ.php
  index.php
  logged_in.php
  login.php
  logout.php
  materialdb.sql
  material_requests.php
  registration.php
```

## Features

- Modern responsive Bootstrap 5 UI
- Public landing page and material search
- User registration and login
- Password hashing with bcrypt
- Session-based authentication
- CSRF protection for form submissions
- Prepared statements for database queries
- Material donation offer create/update/delete
- Search materials by category and item name
- Material request create/read/delete for users
- Donation record create/read
- Admin dashboard for users, material offers, requests, collection centers, and records
- Collection center create/read/update/delete
- Sample database data for quick testing

## How To Run On XAMPP

1. Copy this project folder to:

```text
C:\xampp\htdocs\
```

Example final path:

```text
C:\xampp\htdocs\AidConnect-Material-Donation-UPDATED\
```

2. Start XAMPP and enable:

- Apache
- MySQL

3. Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

4. Import either SQL file:

```text
database/materialdb.sql
```

or:

```text
materialdb.sql
```

This creates the `materialdb` database, tables, relationships, and sample data.

5. Check database settings in:

```text
config/database.php
```

Default XAMPP settings are already used:

```php
DB_HOST = localhost
DB_NAME = materialdb
DB_USER = root
DB_PASS = empty
```

6. Open the project:

```text
http://localhost/AidConnect-Material-Donation-UPDATED/
```

## Sample Logins

All sample accounts use this password:

```text
password
```

Admin:

```text
admin@aidconnect.local
```

Users:

```text
aarav@example.com
priya@example.com
rahul@example.com
meera@example.com
```

## Main Pages

- `index.php`: landing page
- `registration.php`: user signup
- `login.php`: user login
- `logged_in.php`: member dashboard
- `donor_register.php`: material donation offer form
- `available_to_donate.php`: material search
- `material_requests.php`: create and manage material requests
- `donation_record.php`: donation record entry and history
- `dashboard.php`: admin dashboard
- `FAQ.php`: FAQ page

## Security Notes

- Change the sample admin password after importing the database.
- Keep `config/database.php` outside public version control for real deployments.
- This project is designed for XAMPP/local learning. For production, also add HTTPS, audit logging, stricter role permissions, backups, and deployment-level secrets.
