# InstaKey - PHP Shopping Cart

InstaKey is a PHP and MySQL storefront for selling digital products such as game keys, gift cards, software licenses, and subscriptions. The current working version uses the original visual design with dynamic products, session cart state, checkout/orders, signup/login, and protected admin product management.

## Project Status

- Current phase: completed PHP/MySQL integration
- Public entry point: `customer-pages/index.php`
- Admin entry point: `admin-panel/admin-products.php`
- Database schema and seed data: `database/Tabels.sql`

## Tech Stack

- PHP 8+
- MySQL/MariaDB
- PDO
- PHP sessions
- HTML/CSS/JavaScript

## Run Locally With XAMPP

1. Copy or clone the repository into `C:\xampp\htdocs\InstaKey`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Create a MySQL database named `instakey_db`.
4. Import `database/Tabels.sql` into `instakey_db`.
5. Open `http://localhost/InstaKey/customer-pages/index.php`.

The shared database connection is configured in `shared/db.php` for the default XAMPP user `root` with an empty password.

## Main Pages

- `customer-pages/index.php`: dynamic home page and category/product listing
- `customer-pages/product.php`: product details and add to cart
- `customer-pages/search.php`: product search results
- `customer-pages/checkout.php`: session cart and purchase flow
- `customer-pages/confirmation.php`: last order confirmation
- `customer-pages/contact.php`: contact page and map
- `customer-pages/login.php`: unified user/admin login
- `customer-pages/signUp.php`: customer signup
- `admin-panel/admin-products.php`: protected admin product management

## Seeded Admin Login

Use one of the admin accounts from `database/Tabels.sql`:

- `admin1@instakey.com` / `admin123`
- `admin2@instakey.com` / `password456`

## Implementation Notes

- Shared PDO setup lives in `shared/db.php`.
- Reusable helpers live in `shared/functions.php`.
- Shared layout includes live in `shared/header.php`, `shared/nav.php`, and `shared/footer.php`.
- Cart state is stored in `$_SESSION["cart"]`; no cart table is used.
- Users and admins remain in separate database tables.
- Old static `.html` files may still exist for reference, but the working site uses PHP pages.
