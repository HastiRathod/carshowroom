# NAPP Automobile — Completion Batch 2

This folder contains the **remaining files** to finish improving your project,
on top of the first batch (includes/, vehicle.php, README.md, etc. — if you
already merged those, just add these on top).

## What's new in this batch

| File | What it does |
|---|---|
| `css/style.css` | **Complete CSS file.** Every original class preserved (so services.php, contact.php, about.html keep working) + new classes for the editorial homepage, login/register/booking/orders cards, and the admin panel. |
| `index.php`-compatible classes | `.classic-header`, `.hero-exhibition`, `.editorial-chapter`, `.classic-footer` etc. all styled — this fixes the unstyled homepage from your screenshot. |
| `login.php` | Prepared statements (no SQL injection), supports bcrypt + legacy plaintext passwords, new card-style UI matching the homepage. |
| `register.php` | Full server-side validation, bcrypt password hashing, duplicate email check, new card UI. |
| `booking.php` | Wrapped in a DB transaction with `SELECT ... FOR UPDATE` — prevents two users booking the last unit at the same time (race condition fix). Prepared statements throughout. |
| `orders.php` | Single JOIN query replaces the original's 3 nested loops. Prepared statements. |
| `indexlogin.php` | Redesigned member dashboard matching the new editorial style. |
| `admin/adminlogin.php` | **Critical fix** — prepared statements (the original concatenated `$user`/`$pass` directly into SQL). New card UI. |
| `admin/admin.php` | Dashboard with live stats (stock count, models, orders, customers) instead of an empty page. |
| `admin/adminaddcar.php` | Prepared statements, server-side validation, success/error messages instead of `alert()`. |
| `admin/admincars.php` | Styled inventory table with stock badges (green = in stock, red = out of stock). |
| `admin/adminorders.php` | Single JOIN query replaces 3 nested loops. Styled table. |
| `admin/includes_header.php` / `includes_footer.php` | Shared admin nav so you don't repeat the `<head>` and menu HTML in every admin file. |

## How to merge into your project

1. Copy `css/style.css` → overwrite `napp/css/style.css`
2. Copy each `.php` file to its matching location in your project (same filename, same folder)
3. For `admin/admincars.php`, `admin/adminorders.php`, `admin/admin.php`, `admin/adminaddcar.php` — these now use `admin/includes_header.php` and `admin/includes_footer.php`, so make sure those two new files are also copied into your `admin/` folder

## What's intentionally NOT changed

- Your ~40 individual vehicle pages (`bmw m3.php`, `audi r8.php`, etc.) — these still work as-is. If you want them replaced with a single dynamic page, see `vehicle.php` from the first improvement batch.
- `services.php`, `contact.php`, `about.html` — these already use original CSS classes which are preserved in the new `style.css`, so they'll render correctly without any code changes.
- `dbconnection.php` — still uses `mysqli` with hardcoded credentials. For an interview, mention you're aware this should move to `.env` + PDO (see the `includes/db.php` from the first batch for that pattern).

## Quick test checklist after merging

1. `index.php` — homepage should now show the styled hero, navy footer, and chapter sections (matches your screenshot but properly styled)
2. `login.php` / `register.php` — centered card UI, no more raw Bootstrap 3 forms
3. `booking.php` — try booking the same vehicle in two browser tabs quickly — only one should succeed (race condition fix)
4. `admin/adminlogin.php` — try `' OR '1'='1` as username — should now safely fail instead of logging in (proves SQL injection is fixed)
5. `admin/admin.php` — should show 4 stat cards with real numbers from your database
