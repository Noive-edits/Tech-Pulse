# ⚡ TechPulse — Tech News Portal

**Grade 3 Programming Project**  
**Student:** Novier Emad | **School:** WE Applied Technology School | **Stack:** PHP + MySQL + Bootstrap

TechPulse is a dynamic technology and programming news portal built with **PHP (PDO)**, **MySQL**, **Bootstrap 5**, and **Vanilla JavaScript**. It provides a clean public reading experience with live search and category filtering, paired with a session-protected admin panel for managing articles and categories.

## ✨ Features

### Public Portal (`index.php`, `post.php`)
- **Live Search & Filtering:** Instant client-side search (press `/` to focus), category filter chips with article counts, and sorting (*Newest first*, *Oldest first*, *Title A → Z*).
- **Article Reader:** Reading-time estimates, top scroll progress bar, adjustable font size (`A−` / `A+` saved in `localStorage`), one-click link copy, and related articles from the same category.
- **Dark / Light Theme:** Toggleable theme persisted in `localStorage` with system-preference detection.
- **Responsive UI:** Built with Bootstrap 5.3, Bootstrap Icons, scroll-reveal animations, animated stat counters, and toast notifications.

### Admin Panel (`/admin`)
- **Authentication:** Session-based admin login (`admin/login.php`) using `password_verify()` and CSRF token validation on all `POST` forms.
- **Dashboard (`admin/index.php`):** Overview stats (total posts, published, drafts, categories), posts-per-category bar breakdown, and recent posts list.
- **Post Management (`admin/posts.php`, `admin/add_post.php`, `admin/edit_post.php`, `admin/delete_post.php`):**
  - Create, edit, publish/save as draft, and delete posts (with confirmation modal and non-JS fallback).
  - Real-time **Live Preview** card with character, word, and reading-time counters while writing.
  - Table search and status filtering (`Published` / `Draft`).
- **Category Management (`admin/categories.php`):** Add, filter, rename, and delete categories (with cascade-delete warning showing affected post counts).

### Security Basics
- **PDO Prepared Statements** (`ATTR_EMULATE_PREPARES => false`) to prevent SQL injection.
- **Output Escaping** via `e()` (`htmlspecialchars`) to prevent XSS.
- **CSRF Protection** (`csrf_token()`, `csrf_field()`, `csrf_check()`) across login, post, and category forms.

## 🗂️ Project Structure

```text
├── admin/              # Protected admin dashboard, login, post & category CRUD
├── assets/
│   ├── css/style.css   # Custom styles & theme variables
│   └── js/app.js       # Search, filtering, theme toggle, live preview & UI helpers
├── config/db.php       # PDO MySQL connection, admin credentials & helper functions
├── includes/           # Shared header and footer templates
├── database.sql        # MySQL schema (categories & posts) + sample articles
├── index.php           # Public homepage with search, filter chips & article grid
└── post.php            # Single article reader & related posts
```

## 🚀 How to Run (XAMPP)

1. Copy this whole folder into `C:\xampp\htdocs\` (e.g., `C:\xampp\htdocs\G3_Project_NovierEmad\`).
2. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin` > **Import** tab > choose `database.sql` > **Go**.
4. Open `http://localhost/G3_Project_NovierEmad/` in your browser.
5. Access the admin area at `http://localhost/G3_Project_NovierEmad/admin/`:
   - **Username:** `admin`
   - **Password:** `Novier@2026`

## 🔐 Configuration & Password Change

- **Change the Admin Password:**
  1. Generate a new hash (run once in any PHP file):
     ```php
     echo password_hash('YourNewPassword', PASSWORD_DEFAULT);
     ```
  2. Paste the generated hash into `ADMIN_PASS_HASH` inside `config/db.php`.
- **MySQL Password:** If your MySQL `root` user has a password, edit `$pass` in `config/db.php`.

## ⚠️ Notes

- **Internet on First Load:** The pages load Bootstrap, Bootstrap Icons, and Google Fonts from a CDN, so the first load requires an internet connection.
- **Local Use Only:** Keep this project local. Do not publish or deploy it online without additional security hardening.