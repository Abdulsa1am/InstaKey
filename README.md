# InstaKey

**InstaKey** is a PHP/MySQL digital storefront for selling game keys, gift cards, software licenses, and subscriptions. It features a fully dynamic customer-facing storefront, a session-based cart and checkout flow with transactional stock management, and a protected admin panel for product management.

---

## Table of Contents

- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Run Locally With XAMPP](#run-locally-with-xampp)
- [Seeded Accounts](#seeded-accounts)
- [Pages Reference](#pages-reference)
- [Architecture Notes](#architecture-notes)

---

## Tech Stack

| Layer       | Technology                        |
|-------------|-----------------------------------|
| Backend     | PHP 8+                            |
| Database    | MySQL / MariaDB via PDO           |
| Sessions    | PHP native sessions (`var/sessions/`) |
| Frontend    | HTML, CSS, JavaScript             |
| Local server | XAMPP (Apache + MySQL)           |

---

## Project Structure

```
InstaKey/
├── admin-panel/
│   ├── admin-login.php         # Redirects to unified login
│   ├── admin-products.php      # Protected admin product CRUD
│   └── logout.php              # Destroys session and redirects
├── customer-pages/
│   ├── index.php               # Home page — hero, categories, product cards
│   ├── product.php             # Product detail and add-to-cart
│   ├── search.php              # Full-text product search results
│   ├── checkout.php            # Session cart, quantity update, place order
│   ├── confirmation.php        # Last order summary and key delivery
│   ├── contact.php             # Contact info and embedded map
│   ├── login.php               # Unified login for customers and admins
│   └── signUp.php              # Customer registration
├── database/
│   └── Tabels.sql              # Full schema + seed data (25 products, 5 categories)
├── images/                     # Product images (served statically)
├── shared/
│   ├── db.php                  # PDO connection (utf8mb4, exception mode)
│   ├── functions.php           # All shared helpers (auth, cart, catalog, orders, upload)
│   ├── header.php              # Sitewide header with logo, search, cart badge
│   ├── nav.php                 # Sitewide navigation bar
│   └── footer.php              # Sitewide footer
├── styles/
│   └── style.css               # Global stylesheet
├── var/
│   └── sessions/               # Custom session storage directory
└── checklist.md                # Milestone-by-milestone development log
```

---

## Database Schema

Six tables are created by `database/Tabels.sql`:

| Table           | Purpose                                          |
|-----------------|--------------------------------------------------|
| `categories`    | Product categories (GameKeys, GiftCards, etc.)   |
| `products`      | Product catalogue with price, stock, image, platform, region |
| `product_keys`  | Individual redeemable keys linked to a product   |
| `users`         | Registered customer accounts                     |
| `admins`        | Admin accounts (separate table, same login page) |
| `orders`        | Order header with total price and status         |
| `order_items`   | Line items per order with quantity and unit price |

**Product categories seeded:** GameKeys · GamePoints · GiftCards · SoftwareLicenses · Subscription

**Products seeded:** 25 products across all categories (Cyberpunk 2077, Forza Horizon 5, Steam cards, PlayStation Plus, Discord Nitro, NordVPN, and more). Each product ships with 3 demo keys (`IK-XXX-XX-2026-DEMO`).

---

## Run Locally With XAMPP

1. Clone or copy the repository into `C:\xampp\htdocs\InstaKey`.
2. Open the **XAMPP Control Panel** and start **Apache** and **MySQL**.
3. Open **phpMyAdmin** at `http://localhost/phpmyadmin`.
4. Create a new database named `instakey_db` (or let the SQL script create it).
5. Import `database/Tabels.sql` into `instakey_db`.
6. Navigate to the storefront:

```
http://localhost/InstaKey/customer-pages/index.php
```

The database connection is configured in `shared/db.php` for the default XAMPP credentials (`root` / empty password). Edit that file if your setup differs.

---

## Seeded Accounts

### Admin accounts

| Email                      | Password      |
|----------------------------|---------------|
| `admin1@instakey.com`      | `admin123`    |
| `admin2@instakey.com`      | `password456` |
| `student5@instakey.com`    | `student5123` |

### Customer accounts

| Email                      | Password      |
|----------------------------|---------------|
| `customer1@instakey.com`   | `test123`     |
| `sara@instakey.com`        | `sara123`     |
| `khalid@instakey.com`      | `khalid123`   |
| `maha@instakey.com`        | `maha123`     |
| `tester@instakey.com`      | `tester123`   |

> **Note:** Passwords are stored as plain text to match the seeded credentials. This is intentional for a local demo environment and should not be used in production.

---

## Pages Reference

### Customer-facing

| Page                              | Description                                                |
|-----------------------------------|------------------------------------------------------------|
| `customer-pages/index.php`        | Home page with hero banner, category filters, and product cards |
| `customer-pages/product.php`      | Product detail with image, description, platform/region, and add-to-cart |
| `customer-pages/search.php`       | Search results matching name, description, platform, region, or category |
| `customer-pages/checkout.php`     | Cart overview with quantity controls, item totals, and place order |
| `customer-pages/confirmation.php` | Post-purchase summary with order ID and purchased items    |
| `customer-pages/contact.php`      | Store contact details and embedded Google Map              |
| `customer-pages/login.php`        | Unified login — redirects customers to index, admins to admin panel |
| `customer-pages/signUp.php`       | Customer registration with server-side validation          |

### Admin panel

| Page                              | Description                                                |
|-----------------------------------|------------------------------------------------------------|
| `admin-panel/admin-products.php`  | Full product CRUD: add, edit, delete, search, image upload |
| `admin-panel/admin-login.php`     | Redirects to the unified login page                        |
| `admin-panel/logout.php`          | Clears session and redirects to login                      |

---

## Architecture Notes

- **Shared PDO** — `shared/db.php` creates a single `$pdo` instance configured with `utf8mb4`, `ERRMODE_EXCEPTION`, and `FETCH_ASSOC`.
- **Shared helpers** — All business logic lives in `shared/functions.php`: `h()` (XSS escaping), `cleanInput()`, cart helpers (`cartItems`, `cartCount`, `cartTotal`), catalog queries, auth functions (`loginUser`, `loginAdmin`, `requireAdmin`), and `createOrder()`.
- **Layout includes** — Every page includes `shared/header.php`, `shared/nav.php`, and `shared/footer.php` for a consistent layout.
- **Session cart** — Cart state is kept in `$_SESSION["cart"]`; no database cart table is used. Sessions are stored in `var/sessions/`.
- **Past purchases cookie** — Product IDs from completed orders are tracked in a `past_purchases` cookie and shown on the home page.
- **Transactional checkout** — `createOrder()` uses a `BEGIN … COMMIT` transaction with `SELECT … FOR UPDATE` row locks to prevent overselling. Stock is decremented only after all inserts succeed.
- **Image uploads** — Admin product images are validated by extension (JPG, PNG, GIF, WEBP) and size (≤ 5 MB), then saved to `images/` with a unique filename.
- **Role separation** — Users and admins are stored in separate tables. The unified `login.php` checks both tables and sets `$_SESSION["role"]` to `"user"` or `"admin"`. Admin pages call `requireAdmin()` which redirects unauthenticated visitors to the login page.
