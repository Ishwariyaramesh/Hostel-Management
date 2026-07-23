# Hostel Management System

A complete hostel/dormitory management web app built with **PHP + MySQL + HTML/CSS/JS**.

## Features
- 🔐 Admin login/logout (secure password hashing)
- 🎓 Student registration, editing, and listing
- 🛏️ Room management with live occupancy tracking (auto-marks rooms Full/Available)
- 💰 Fee tracking (Pending / Paid / Overdue, auto-flags overdue fees)
- 🛠️ Complaints & maintenance requests with status workflow (Open → In Progress → Resolved)
- 📊 Dashboard with live stats (students, room availability, pending fees, open complaints, total collected)

## Requirements
- A local server stack with PHP 7.4+ and MySQL — easiest is **XAMPP** (Windows/Mac/Linux) or **MAMP** (Mac).
- No extra libraries or Composer packages needed — pure PHP + PDO.

## Setup Instructions

1. **Install XAMPP** (https://www.apachefriends.org) and start **Apache** and **MySQL** from the control panel.

2. **Copy this folder** (`hostel-management`) into your XAMPP web root:
   - Windows: `C:\xampp\htdocs\hostel-management`
   - Mac: `/Applications/XAMPP/htdocs/hostel-management`
   - Linux: `/opt/lampp/htdocs/hostel-management`

3. **Create the database:**
   - Open `http://localhost/phpmyadmin`
   - Click **Import**, choose `database.sql` from this folder, and click **Go**.
   - This creates the `hostel_management` database with all tables and sample rooms.

4. **Check `config.php`** — the defaults (`localhost`, user `root`, no password) match a standard XAMPP install. Change `DB_USER` / `DB_PASS` if your MySQL setup is different.

5. **Run the one-time setup script:**
   - Visit `http://localhost/hostel-management/setup.php` in your browser.
   - This creates the default admin account with a correctly generated password hash.
   - **Delete `setup.php` after this step** (or block access to it) so no one else can reset the admin password.

6. **Log in:**
   - Go to `http://localhost/hostel-management/login.php`
   - Username: `admin`
   - Password: `admin123`
   - Immediately go to **Change Password** in the sidebar to set your own password.

## Folder Structure
```
hostel-management/
├── database.sql          # DB schema + sample rooms
├── config.php             # DB connection (edit credentials here)
├── setup.php              # Run once to create admin account, then delete
├── login.php / logout.php
├── change_password.php
├── index.php               # Dashboard
├── students/                # Register, list, edit, delete students
├── rooms/                    # Add, list, edit, delete rooms
├── fees/                       # Add fee records, mark paid, list
├── complaints/                  # File complaints, update status, list
├── includes/                     # Shared header/footer templates
├── css/style.css
└── js/script.js
```

## Notes
- All queries use **PDO prepared statements** to prevent SQL injection.
- Passwords are hashed with PHP's `password_hash()` (bcrypt) — never stored in plain text.
- Room status (`Available` / `Full`) updates automatically as students are assigned or removed.
- Fee records automatically flip to `Overdue` once their due date passes.
- This is a single-admin system by design (typical for a small hostel); you can add more rows to the `admins` table via phpMyAdmin if you need multiple staff logins.

## Extending It
Ideas if you want to keep building:
- Add student photo uploads
- Add a "leave/vacate" workflow that logs move-out dates
- Export fee reports to PDF/Excel
- Add email/SMS reminders for overdue fees
