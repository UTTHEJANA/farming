# Local Farmer Information System

A PHP + MySQL website for farmers: crop guides, market prices, live weather, government schemes,
fertilizer/pesticide safety, farming tips, feedback, farmer dashboard and a full admin panel.
Stack: HTML5, CSS3, JavaScript, Bootstrap 5 (included locally - works offline), PHP 8, MySQL/MariaDB.

## Default logins (change them!)
| Role   | Login                         | Password     |
|--------|-------------------------------|--------------|
| Admin  | username `admin` (at `/admin/login.php`) | `Admin@123`  |
| Farmer | `farmer@example.com`          | `Farmer@123` |
Change the admin password after first login: Admin panel -> **Password**.

---
## A. Run on your computer with XAMPP (step by step)
1. Install **XAMPP** (https://www.apachefriends.org) and **VS Code**.
2. Extract this zip. You get a folder `Local_Farmer_Information_System`.
3. Copy that folder into XAMPP's `htdocs` folder:
   - Windows: `C:\xampp\htdocs\Local_Farmer_Information_System`
   - macOS: `/Applications/XAMPP/htdocs/Local_Farmer_Information_System`
4. Open the **XAMPP Control Panel** and click **Start** for **Apache** and **MySQL**.
5. Open http://localhost/phpmyadmin -> click the **Import** tab -> **Choose file** -> select
   `database/farmer_db.sql` -> click **Import**. (This creates the database `farmer_db`, all tables and sample data.)
6. Open http://localhost/Local_Farmer_Information_System/ - the home page should appear.
7. Admin panel: http://localhost/Local_Farmer_Information_System/admin/login.php

`config/db.php` already uses the XAMPP defaults (host `localhost`, user `root`, empty password).

## B. Put it on a real web host (shared hosting / cPanel)
1. Create a MySQL database + user in your host's control panel; note the host, DB name, username and password.
2. Open phpMyAdmin there, select your database, **Import** `database/farmer_db.sql`.
   (If your database name is not `farmer_db`, first delete the lines `CREATE DATABASE ...` and `USE farmer_db;` at the top of the .sql file.)
3. Edit `config/db.php` and enter your host's DB name, user and password.
4. Upload the **contents** of the folder (index.php, assets, admin, ...) into `public_html` (or a sub-folder) using File Manager or FTP.
5. Log in to `/admin/login.php`, change the admin password, and **delete the demo farmer** from "Farmers".
6. Turn on HTTPS (free SSL in most panels). Requirements: PHP 7.4+ (8.x recommended), MySQL 5.7+/MariaDB 10.3+.

## C. Project structure
```
index.php register.php login.php logout.php forgot_password.php dashboard.php
crops.php crop_details.php market.php weather.php schemes.php fertilizers.php farming_tips.php contact.php
config/db.php                 database connection
includes/                     header, footer, auth (security helpers), crud (admin engine), admin_header/footer
admin/                        login, dashboard, manage_crops/market/weather/schemes/fertilizers/tips/farmers/feedback/site, change_password
assets/css/ js/ images/       styling, scripts, images (Bootstrap files included)
database/farmer_db.sql        tables + sample data
docs/PROJECT_DOCUMENTATION.md report material
```

## D. How the code works (for beginners)
- **includes/auth.php** is loaded by every page. It starts the session, connects to MySQL, and provides helpers:
  `e()` escapes output (stops XSS), `q()/rows()/one()` run *prepared statements* (stops SQL injection),
  `csrf_field()/csrf_check()` protect forms, `require_farmer()/require_admin()` protect pages.
- **header.php / footer.php** hold the navbar and footer so all pages look the same.
- **register.php** validates input -> checks duplicate email -> `password_hash()` -> INSERT into `farmers`.
- **login.php** finds the farmer by email -> `password_verify()` -> `session_regenerate_id()` -> stores `farmer_id` in the session.
- **crud.php** is one reusable Create/Read/Update/Delete engine; each `admin/manage_*.php` file only lists its table and fields.
- **Market prices** have a `data_type`: `sample` (demo, yellow badge) or `verified` (from an official source, green badge + source note).
- **weather.php** shows stored records plus a "Get weather" button that calls the free Open-Meteo API (internet needed).
- To add real photos: put them in `assets/images/` and enter e.g. `assets/images/rice.jpg` in the crop's *Image path* in the admin panel.

## E. Testing checklist
| # | Test | Expected |
|---|------|----------|
| 1 | Open home page | Banner, services, crops, prices, weather, schemes, footer load |
| 2 | Register with a wrong mobile / weak password | Red error messages, nothing saved |
| 3 | Register correctly | Redirected to login with success message; row appears in `farmers` with a hashed password |
| 4 | Register same email again | "already registered" error |
| 5 | Login with wrong password | "Invalid email or password"; 5 failures lock for 5 minutes |
| 6 | Login correctly | Dashboard shows welcome message and profile |
| 7 | Open `dashboard.php` while logged out | Redirected to login |
| 8 | Crops -> search "tomato" | Only matching crops shown; "Full cultivation guide" opens details |
| 9 | Market -> filter by crop/market/type | Table updates; sample rows clearly marked |
| 10 | Weather -> choose a place -> Get weather | Live temperature, humidity, rain, wind, 5-day forecast |
| 11 | Schemes page | Each scheme shows eligibility, benefits, procedure and official link |
| 12 | Contact -> submit | Success message; message visible in Admin -> Feedback |
| 13 | Logout button | Session ends; dashboard needs login again |
| 14 | Admin login | Dashboard shows 5 totals |
| 15 | Admin add / edit / delete a crop, price, scheme, fertilizer | Changes appear on the public pages |
| 16 | Open an `/admin/` page as a farmer or visitor | Redirected to admin login |
| 17 | Resize browser / open on phone | Layout adapts, menu collapses |

## F. Security features included
`password_hash/password_verify`, prepared statements everywhere, server-side validation, output escaping,
CSRF tokens on all forms (including logout), session cookie flags (HttpOnly, SameSite), session ID regeneration on login,
role separation (farmer vs admin), login throttling, and `.htaccess` blocking direct access to `config/`, `includes/`, `database/`.

## G. Honest notes / limitations
- Market prices and stored weather are **sample data** until the admin enters verified ones (e.g. from AGMARKNET). The site labels them.
- "Forgot password" verifies email + registered mobile number. A production site should send an e-mail reset link.
- Scheme details can change - confirm on the official websites linked on the page.
