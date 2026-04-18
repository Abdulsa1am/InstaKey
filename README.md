# InstaKey - Digital Keys E-Commerce Platform

InstaKey is a storefront prototype for selling digital products such as game keys, gift cards, software licenses, and subscriptions.  
This milestone currently uses static HTML/CSS pages, with a planned migration to a dynamic PHP + MySQL backend in MS3.

## Project Status

- Current phase: MS2 (static front-end prototype)
- Next phase: MS3 (dynamic backend migration)
- Target stack for MS3: PHP, MySQL, session-based auth/cart, server-side rendering

## Core Features (Current)

- Customer storefront pages (home, product detail, search, cart/checkout, order confirmation)
- Admin interface mock pages (admin login, admin product management)
- Shared visual system with centralized styles
- Initial relational schema draft in SQL for migration planning

## Tech Stack

- HTML5
- CSS3
- Planned backend: PHP 8+
- Planned database: MySQL 8+

## Project Structure

```text
InstaKey/
├── admin-panel/
│   ├── admin-login.html
│   └── admin-products.html
├── customer-pages/
│   ├── index.html
│   ├── product.html
│   ├── search.html
│   ├── checkout.html
│   ├── confirmation.html
│   ├── contact.html
│   ├── login.html
│   └── signUp.html
├── database/
│   ├── ERD.drawio
│   └── Tabels.sql
├── images/
├── shared/
│   └── shared-layout.html
├── styles/
│   ├── style.css
│   ├── admin.css
│   ├── product.css
│   ├── contact.css
│   ├── checkout.css
│   ├── confirmation.css
│   └── search.css
├── refactor.md
└── README.md
```

## Customer Pages

- `index.html`: Home page with categories and featured products
- `product.html`: Product details and add-to-cart form
- `search.html`: Search results listing
- `checkout.html`: Cart and order summary
- `confirmation.html`: Order confirmation summary
- `contact.html`: Contact and support page
- `login.html`: Customer login placeholder
- `signUp.html`: Customer registration placeholder

## Admin Pages

- `admin-login.html`: Admin access page
- `admin-products.html`: Add/search/modify/delete product management UI (currently static)

## Database Schema (Planned)

The schema draft is available in `database/Tabels.sql` and includes:

- `categories`
- `products`
- `users`
- `admins`
- `keys`
- `orders`
- `order_items`

This schema supports product catalog management, key inventory, user/admin accounts, and order transactions.

## Run Locally (Current Static Version)

1. Clone the repository.
2. Open the project folder in VS Code.
3. Run with any static server (recommended) or open `customer-pages/index.html` directly in browser.

Optional using VS Code Live Server:

1. Install the Live Server extension.
2. Right-click `customer-pages/index.html`.
3. Select Open with Live Server.

## MS3 Migration Plan (PHP + MySQL)

### 1. Routing and Rendering

- Convert static pages to PHP templates (`.php`).
- Move repeated layout parts (header, nav, footer) to reusable includes.

### 2. Catalog Data

- Replace hardcoded product/category cards with MySQL queries.
- Load product detail by URL parameter (example: `product.php?id=...`).

### 3. Cart and Checkout

- Store cart state in `$_SESSION`.
- Compute subtotals/totals server-side.
- Persist order and order_items after checkout.

### 4. Authentication and Roles

- Customer login/signup with hashed passwords.
- Admin login with role-based page protection.

### 5. Key Delivery Flow

- On successful purchase, assign unsold key from `keys` table.
- Mark assigned key as sold and link it to order data.

## Data Audit Readiness

The current UI intentionally includes hardcoded placeholders (prices, stock, order data, admin sample values).  
These are expected to be replaced in MS3 by values from:

- MySQL result rows (catalog/admin)
- `$_SESSION` (cart and auth state)
- URL parameters (selected product/filter)
- Persisted order tables (confirmation page)

## Documentation and Change Tracking

- `refactor.md` is the single source of truth for refactor history.
- Every structural refactor should be logged there with date, reason, and impact.

## Notes

- File naming currently includes `signUp.html` and `Tabels.sql` exactly as committed.
- Keep naming consistent in links and scripts unless intentionally renamed in a dedicated refactor.

## Contributors

Project developed as part of milestone-based coursework for an e-commerce system prototype.


