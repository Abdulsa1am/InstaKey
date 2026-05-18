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
- status: Not started
- completed tasks:
  - None.
- remaining tasks:
  - Make home page fully dynamic from database products.
  - Fix active home links and past purchases.
- files changed:
  - None yet.
- known issues or risks:
  - Current home page still contains hardcoded product cards and `.html` links.
- manual tests completed:
  - Not tested locally: not implemented yet.

## Milestone 4: Finish Product and Contact Pages Integration
- status: Not started
- completed tasks:
  - None.
- remaining tasks:
  - Integrate product/contact pages with shared layout and helpers.
- files changed:
  - None yet.
- known issues or risks:
  - Product page currently has duplicated layout and local escaping helper.
- manual tests completed:
  - Not tested locally: not implemented yet.

## Milestone 5: Finish Search and Signup
- status: Not started
- completed tasks:
  - None.
- remaining tasks:
  - Fix search and signup backend/layout integration.
- files changed:
  - None yet.
- known issues or risks:
  - Signup/login must keep password handling consistent with seeded admin credentials.
- manual tests completed:
  - Not tested locally: not implemented yet.

## Milestone 6: Fix Unified Login and Admin Protection
- status: Not started
- completed tasks:
  - None.
- remaining tasks:
  - Fix login redirects, admin guard, admin CRUD, and image upload validation.
- files changed:
  - None yet.
- known issues or risks:
  - Active login redirects currently point to `index.html`.
- manual tests completed:
  - Not tested locally: not implemented yet.

## Milestone 7: Finish Checkout, Buy Flow, and Confirmation
- status: Not started
- completed tasks:
  - None.
- remaining tasks:
  - Complete session cart checkout, order creation, stock update, and confirmation.
- files changed:
  - None yet.
- known issues or risks:
  - Checkout must not reduce stock until successful order creation.
- manual tests completed:
  - Not tested locally: not implemented yet.

## Milestone 8: Link Cleanup and Final Integration
- status: Not started
- completed tasks:
  - None.
- remaining tasks:
  - Clean active `.html` links, README, paths, and temporary comments.
- files changed:
  - None yet.
- known issues or risks:
  - Old `.html` files may remain, but active PHP site must not depend on them.
- manual tests completed:
  - Not tested locally: not implemented yet.

## Milestone 9: Final Test Pass
- status: Not started
- completed tasks:
  - None.
- remaining tasks:
  - Run final customer, user, admin, and technical checks.
- files changed:
  - None yet.
- known issues or risks:
  - Manual tests require running XAMPP Apache/MySQL and seeded database.
- manual tests completed:
  - Not tested locally: not implemented yet.
