# InstaKey Project Checklist

## Setup: Milestone Tracking
- status: Done
- completed tasks:
  - Created feature branch `complete-php-shopping-cart`.
  - Added project checklist file before implementation work.
- remaining tasks:
  - None.
- files changed:
  - `checklist.md`
- known issues or risks:
  - Existing local change in `customer-pages/product.php` must be preserved.
  - PHP is available at `C:\xampp\php\php.exe`, not as `php` on PATH.
  - Database/manual browser testing depends on local XAMPP services and `instakey_db`.
- manual tests completed:
  - Committed and pushed setup checklist on `complete-php-shopping-cart`.

## Milestone 1: Normalize Shared Backend Foundation
- status: Done
- completed tasks:
  - Standardized `shared/db.php` to use PDO with utf8mb4, exception mode, and associative fetches.
  - Added shared escaping, input cleaning, session, cart, catalog, auth, admin, upload, and order helpers to `shared/functions.php`.
  - Fixed broken require paths in search and signup pages.
  - Removed duplicate admin `getProductById()` and moved admin helper usage to shared functions.
  - Replaced local duplicate escaping helpers in product, checkout, and confirmation pages with shared `h()`.
- remaining tasks:
  - Shared layout replacement continues in Milestone 2.
- files changed:
  - `shared/db.php`
  - `shared/functions.php`
  - `admin-panel/admin-products.php`
  - `customer-pages/search.php`
  - `customer-pages/signUp.php`
  - `customer-pages/contact.php`
  - `customer-pages/product.php`
  - `customer-pages/checkout.php`
  - `customer-pages/confirmation.php`
- known issues or risks:
  - Passwords intentionally remain plain text to match seeded admin credentials.
  - Runtime DB tests still require XAMPP MySQL and seeded `instakey_db`.
- manual tests completed:
  - Ran `C:\xampp\php\php.exe -l` on all PHP files successfully.

## Milestone 2: Build Shared Layout Includes
- status: Done
- completed tasks:
  - Created reusable `shared/header.php`, `shared/nav.php`, and `shared/footer.php`.
  - Header now shows logo, search, cart count, cart total, and login/account/admin state.
  - Replaced copied customer-page header, nav, and footer blocks with includes.
  - Removed temporary HTML layout comments from active PHP pages.
  - Added small shared style for the header cart total.
- remaining tasks:
  - Home page product sections still need dynamic database rendering in Milestone 3.
- files changed:
  - `shared/header.php`
  - `shared/nav.php`
  - `shared/footer.php`
  - `styles/style.css`
  - Customer PHP pages under `customer-pages/`
- known issues or risks:
  - Old `.html` links still remain inside home page content and will be removed in later milestones.
  - Runtime visual check still depends on local Apache/MySQL.
- manual tests completed:
  - Ran `C:\xampp\php\php.exe -l` on all PHP files successfully.

## Milestone 3: Convert and Finish Home Page
- status: Done
- completed tasks:
  - Rebuilt `customer-pages/index.php` as the public PHP home page.
  - Loaded categories and product cards from the database.
  - Linked product cards to `product.php?id=PRODUCT_ID`.
  - Kept the existing hero, category, product-card, and past-purchase visual classes.
  - Added category filtering through the existing `category` query parameter.
  - Kept past purchases based on the `past_purchases` cookie and database product IDs.
  - Removed active `.html` links from the home page.
- remaining tasks:
  - Product/contact page behavior continues in Milestone 4.
- files changed:
  - `customer-pages/index.php`
- known issues or risks:
  - Category counts reflect current seeded database data, so empty categories show zero products.
  - Runtime DB/manual browser tests still require local XAMPP services and seeded data.
- manual tests completed:
  - Ran `C:\xampp\php\php.exe -l` on all PHP files successfully.

## Milestone 4: Finish Product and Contact Pages Integration
- status: Done
- completed tasks:
  - Confirmed `product.php` loads products from the database by ID only.
  - Updated product-not-found output to use the shared header, nav, and footer.
  - Kept add-to-cart in `$_SESSION["cart"]` without reducing stock.
  - Added server handling for out-of-stock products and retained JS quantity validation.
  - Removed duplicate quantity error markup on the product page.
  - Confirmed `contact.php` uses shared includes and keeps address, phone, email, and Google Map.
- remaining tasks:
  - Search and signup are completed in Milestone 5.
- files changed:
  - `customer-pages/product.php`
  - `customer-pages/contact.php`
- known issues or risks:
  - Product/contact manual browser checks still require local Apache.
- manual tests completed:
  - Ran `C:\xampp\php\php.exe -l` on all PHP files successfully.

## Milestone 5: Finish Search and Signup
- status: Done
- completed tasks:
  - Rebuilt `search.php` to use the `q` parameter and shared `searchProducts()`.
  - Updated search results to use the same product-card style as the home page.
  - Ensured search result links point to `product.php?id=PRODUCT_ID`.
  - Updated `signUp.php` to use shared functions and shared layout.
  - Added PHP validation for required fields, valid email, minimum password length, and duplicate email checks.
  - Kept signup password storage consistent with current plain-text login/admin seed data.
- remaining tasks:
  - Login and admin protection continue in Milestone 6.
- files changed:
  - `customer-pages/search.php`
  - `customer-pages/signUp.php`
- known issues or risks:
  - Signup was syntax-checked but not manually submitted against the database yet.
- manual tests completed:
  - Ran `C:\xampp\php\php.exe -l` on all PHP files successfully.

## Milestone 6: Fix Unified Login and Admin Protection
- status: Done
- completed tasks:
  - Kept `customer-pages/login.php` as the unified login page for users and admins.
  - Fixed user login/session redirects to `customer-pages/index.php`.
  - Kept admin login redirect to `admin-panel/admin-products.php`.
  - Confirmed `admin-panel/admin-login.php` redirects to the unified login page.
  - Confirmed admin pages use `requireAdmin()` and `$_SESSION["role"] === "admin"` protection.
  - Removed the active admin brand link to `index.html`.
  - Kept add, edit, search, and delete product management in `admin-products.php`.
  - Added client-side image extension validation to match server upload validation.
- remaining tasks:
  - Checkout and confirmation purchase flow continue in Milestone 7.
- files changed:
  - `customer-pages/login.php`
  - `admin-panel/admin-products.php`
- known issues or risks:
  - Admin CRUD has syntax validation only so far; database/browser manual checks are part of the final pass.
- manual tests completed:
  - Ran `C:\xampp\php\php.exe -l` on all PHP files successfully.
  - Searched active PHP files under `customer-pages`, `admin-panel`, and `shared` for `.html` links; none found.

## Milestone 7: Finish Checkout, Buy Flow, and Confirmation
- status: Done
- completed tasks:
  - Kept checkout cart state in `$_SESSION`.
  - Confirmed checkout displays product, quantity, unit price, item totals, and overall totals.
  - Kept update quantity, delete one item, empty cart, and place order actions.
  - Updated `createOrder()` to validate stock inside a transaction and return the final order summary.
  - Reduced stock only after successful order and order item inserts.
  - Stored the validated last order summary in session for confirmation.
  - Cleared the cart after purchase and updated the `past_purchases` cookie.
  - Removed fake guest email text from confirmation.
- remaining tasks:
  - Final link/docs cleanup continues in Milestone 8.
- files changed:
  - `shared/functions.php`
  - `customer-pages/checkout.php`
  - `customer-pages/confirmation.php`
- known issues or risks:
  - Purchase flow has syntax validation only so far; database-backed manual purchase testing is part of the final pass.
- manual tests completed:
  - Ran `C:\xampp\php\php.exe -l` on all PHP files successfully.

## Milestone 8: Link Cleanup and Final Integration
- status: Done
- completed tasks:
  - Searched the repo for `.html` references.
  - Confirmed active PHP files under `customer-pages`, `admin-panel`, and `shared` no longer link to `.html` pages.
  - Left old static `.html` reference files in place because they are no longer used by the working PHP site.
  - Updated README with PHP/MySQL run instructions and `customer-pages/index.php` as the public entry point.
  - Confirmed no duplicate active `getProductById()` declarations remain outside `shared/functions.php`.
  - Confirmed no temporary HTML comments remain in active PHP pages.
- remaining tasks:
  - Final manual and technical verification continues in Milestone 9.
- files changed:
  - `README.md`
  - `checklist.md`
- known issues or risks:
  - Old static `.html` files and `shared/shared-layout.html` still contain `.html` references but are inactive reference files.
- manual tests completed:
  - Ran `C:\xampp\php\php.exe -l` on all PHP files successfully.
  - Ran repo searches for active `.html` links, temporary comments, broken old requires, and duplicate `getProductById()`.

## Milestone 9: Final Test Pass
- status: Blocked
- completed tasks:
  - Ran PHP syntax checks on all PHP files with `C:\xampp\php\php.exe -l`.
  - Confirmed MySQL is reachable.
  - Confirmed `instakey_db` exists with expected tables.
  - Confirmed seeded database has 11 products and 2 admins.
  - Tried HTTP checks through `http://localhost/InstaKey/customer-pages/index.php`.
  - Tried a temporary PHP server at `http://127.0.0.1:8088`.
- remaining tasks:
  - Manually test the full customer flow in a browser.
  - Manually test signup and user login.
  - Manually test seeded admin login and admin product CRUD.
  - Check browser console for JavaScript errors.
- files changed:
  - `checklist.md`
- known issues or risks:
  - Local HTTP requests timed out in this environment, so browser/manual flow could not be completed here.
  - Manual testing should use `http://localhost/InstaKey/customer-pages/index.php` after starting Apache and MySQL in XAMPP.
- manual tests completed:
  - Not tested locally: Apache and temporary PHP server requests timed out before pages returned.
  - Technical checks completed: PHP syntax passed, database and seed data confirmed.
