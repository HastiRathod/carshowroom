# NAPP Automobile — Car & Bike Showroom

A full-stack PHP/MySQL web application for a multi-brand vehicle showroom supporting customer registration, vehicle browsing, booking, and admin management.

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.1+ |
| Database | MySQL 8.0+ (PDO) |
| Frontend | Bootstrap 5.3, Bootstrap Icons |
| Auth | Session-based with bcrypt password hashing |
| Security | Prepared statements, CSRF tokens, input validation |

## Features

**Customer side**
- Register & login with secure bcrypt passwords
- Browse vehicles with brand / type / search filters
- One-click booking with real-time stock check
- View order history

**Admin side**
- Secure admin login (separate session)
- Dashboard with live stats (stock, orders, customers)
- Add new vehicle models with price, year, type, specs
- Add individual stock units per model
- View all orders with customer details

## Local Setup

### 1. Requirements
- PHP 8.1 or higher
- MySQL 8.0 or higher
- A web server (Apache / Nginx) or PHP's built-in server

### 2. Clone / extract
```bash
unzip Car-Bike-Showroom-master.zip
cd DBMS-Car-Showroom
```

### 3. Database setup
```bash
# Create the database
mysql -u root -p -e "CREATE DATABASE car_showroom CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import the original schema + data
mysql -u root -p car_showroom < database/car_showroom.sql

# Apply improvements (adds price, type columns; migrates admin password to bcrypt)
mysql -u root -p car_showroom < database/migrate.sql
```

### 4. Environment variables
```bash
# Copy the example env file
cp .env.example .env

# Edit .env with your DB credentials
nano .env
```

`.env` contents:
```
DB_HOST=localhost
DB_USER=root
DB_PASS=your_password_here
DB_NAME=car_showroom
```

> ⚠️ **Never commit `.env` to git.** It's already in `.gitignore`.

### 5. Run
```bash
# PHP built-in server (development only)
php -S localhost:8000

# Then open: http://localhost:8000
```

### 6. Admin access
Default admin credentials (change immediately after first login):
- Username: `admin`
- Password: `admin`

Admin panel: `http://localhost:8000/admin/adminlogin.php`

## Project Structure

```
DBMS-Car-Showroom/
├── includes/
│   ├── db.php          ← PDO connection (reads from .env)
│   ├── auth.php        ← Session helpers, CSRF, flash messages
│   ├── header.php      ← Shared navbar (Bootstrap 5)
│   └── footer.php      ← Shared footer + Bootstrap JS
│
├── admin/
│   ├── adminlogin.php  ← Admin auth
│   ├── admin.php       ← Dashboard with stats
│   ├── adminaddcar.php ← Add model / add stock unit
│   ├── admincars.php   ← View all inventory
│   ├── adminorders.php ← View all orders
│   └── adminlogout.php
│
├── database/
│   ├── car_showroom.sql  ← Original schema + seed data
│   └── migrate.sql       ← Improvements (run after original)
│
├── css/
│   └── style.css         ← Custom styles
│
├── vehicle.php    ← Browse + detail (replaces 40+ individual pages)
├── booking.php    ← Book a vehicle (transactional, race-condition safe)
├── orders.php     ← Customer order history
├── login.php      ← Customer auth
├── register.php   ← Customer registration
├── logout.php
├── index.php      ← Landing page
├── .env           ← DB credentials (NOT committed to git)
├── .env.example   ← Template for env setup
└── .gitignore
```

## Security Improvements (vs original)

| Issue | Fix |
|---|---|
| SQL injection via string concatenation | PDO prepared statements everywhere |
| Plaintext passwords | `password_hash()` / `password_verify()` |
| Hardcoded DB credentials | `.env` file loaded at runtime |
| No CSRF protection | CSRF token on every POST form |
| Session fixation on login | `session_regenerate_id(true)` after auth |
| `alert()` for all feedback | Bootstrap 5 flash alerts |
| 40+ duplicate vehicle PHP files | Single `vehicle.php` with query parameter |
| Race condition on last unit booking | DB transaction + `SELECT ... FOR UPDATE` |
| No server-side validation | Full validation in all form handlers |
| Admin default `admin/admin` (plaintext) | bcrypt hash, migration script provided |

## .gitignore

```
.env
*.log
/vendor/
```
