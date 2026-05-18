<?php
require_once "../shared/functions.php";
ensureSessionStarted();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us — InstaKey</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/style.css">
  <link rel="stylesheet" href="../styles/contact.css">
</head>
<body>

  <div class="announce" id="announce">
    Limited Time Offer: <strong>15%–70% Off</strong> storewide &mdash;
    <a href="./index.php">Shop Now &rarr;</a>
  </div>

  <!-- TEMP: header copied from HTML — replace with <?php include "../shared/header.php"; ?> when Student 1 delivers it -->
  <header id="header-section">
    <a href="./index.php" class="header-logo">INSTA <span>KEY</span></a>

    <div class="header-search-bar">
      <form method="GET" action="./search.php" class="search-form">
        <input type="text" id="search-input" name="q" placeholder="Search game keys, softwares, gift cards..." />
        <button class="search-btn" type="submit">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
          </svg>
        </button>
      </form>
    </div>

    <div class="header-action">
      <a href="./checkout.php" class="cart-btn">
        <svg width="23" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g><path d="M6.29977 5H21L19 12H7.37671M20 16H8L6 3H3M9 20C9 20.5523 8.55228 21 8 21C7.44772 21 7 20.5523 7 20C7 19.4477 7.44772 19 8 19C8.55228 19 9 19.4477 9 20ZM20 20C20 20.5523 19.5523 21 19 21C18.4477 21 18 20.5523 18 20C18 19.4477 18.4477 19 19 19C19.5523 19 20 19.4477 20 20Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></g></svg>
        <?php
          $cartCount = 0;
          if (isset($_SESSION["cart"])) {
              foreach ($_SESSION["cart"] as $item) {
                  $cartCount += (int) $item["quantity"];
              }
          }
        ?>
        <span class="cart-badge" id="cart-count"><?= $cartCount ?></span>
      </a>
      <a href="./login.php" class="login-btn">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
        </svg>
        Login
      </a>
    </div>
  </header>

  <!-- TEMP: nav copied from HTML — replace with <?php include "../shared/nav.php"; ?> when Student 1 delivers it -->
  <nav>
    <a href="./index.php">Home</a>
    <a href="./index.php#category-section">Categories</a>
    <a href="./index.php#game-keys-products">Products</a>
    <a href="./index.php#past-purchase-section">Past Purchases</a>
    <a href="./index.php#footer">Footer</a>
  </nav>

  <section id="contact-section">

    <div class="section-header">
      <h2 class="section-title">Contact Us</h2>
    </div>

    <div class="contact-grid">

      <div id="contact-info">

        <div>
          <div class="contact-brand">INSTA <span>KEY</span></div>
          <p class="contact-tagline">
            We're here to help — reach out any time and our team will get back to you
            within 24 hours.
          </p>
        </div>

        <hr class="contact-divider">

        <div class="contact-detail-list">

          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                <circle cx="12" cy="9" r="2.5"/>
              </svg>
            </div>
            <div>
              <p class="contact-detail-label">Address</p>
              <p class="contact-detail-value">
                King Fahd Road, Al Olaya District<br>
                Riyadh 12214, Saudi Arabia
              </p>
            </div>
          </div>

          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.09 5.18 2 2 0 0 1 5.07 3h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L9.09 10.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
              </svg>
            </div>
            <div>
              <p class="contact-detail-label">Phone</p>
              <p class="contact-detail-value">
                <a href="tel:+966112345678">+966 11 234 5678</a>
              </p>
            </div>
          </div>

          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
              </svg>
            </div>
            <div>
              <p class="contact-detail-label">Email</p>
              <p class="contact-detail-value">
                <a href="mailto:support@instakey.store">support@instakey.store</a>
              </p>
            </div>
          </div>

          <div class="contact-detail-item">
            <div class="contact-detail-icon">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
              </svg>
            </div>
            <div>
              <p class="contact-detail-label">Support Hours</p>
              <p class="contact-detail-value">Sunday – Thursday, 9 AM – 6 PM (AST)</p>
              <span class="hours-badge">
                <span class="hours-badge-dot"></span>
                Currently open
              </span>
            </div>
          </div>

        </div>

      </div>

      <div id="map-container">
        <div class="map-header">
          <div>
            <h3>Our Location</h3>
            <p>King Fahd Road, Al Olaya District, Riyadh</p>
          </div>
          <button class="map-reset-btn" onclick="resetMap()">
            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
              <path d="M3 3v5h5"/>
            </svg>
            Back to Store
          </button>
        </div>
        <iframe
          id="store-map"
          src="https://maps.google.com/maps?q=King+Fahd+Road+Al+Olaya+Riyadh+Saudi+Arabia&output=embed"
          width="100%"
          height="400"
          style="border:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          title="InstaKey store location">
        </iframe>
      </div>

    </div>

  </section>

  <script>
    const MAP_SRC = "https://maps.google.com/maps?q=King+Fahd+Road+Al+Olaya+Riyadh+Saudi+Arabia&output=embed";

    function resetMap() {
      const iframe = document.getElementById("store-map");
      iframe.src = "";
      iframe.src = MAP_SRC;
    }
  </script>

  <!-- TEMP: footer copied from HTML — replace with <?php include "../shared/footer.php"; ?> when Student 1 delivers it -->
  <footer id="footer">
    <div class="footer-grid">
      <div>
        <a href="#announce" class="footer-logo">Insta <span>Key</span></a>
        <p>Your ultimate gaming destination. Points, cards, Subscriptions — all in one Place.</p>
      </div>
      <div class="footer-col">
        <h4>Shop</h4>
        <ul>
          <li><a href="./index.php">All</a></li>
          <li><a href="./index.php?category=GiftCards">Gift Cards</a></li>
          <li><a href="./index.php?category=GameKeys">Game Keys</a></li>
          <li><a href="./index.php?category=SoftwareLicenses">Software Licenses</a></li>
          <li><a href="./index.php?category=GamePoints">Game Points</a></li>
          <li><a href="./index.php?category=Subscription">Subscription</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Support</h4>
        <ul>
          <li><a href="./contact.php#contact-section">FAQ</a></li>
          <li><a href="./contact.php#contact-section">Shipping</a></li>
          <li><a href="./contact.php#contact-section">Returns</a></li>
          <li><a href="./contact.php">Contact</a></li>
          <li><a href="./contact.php#contact-section">Direct chat</a></li>
          <li><a href="./contact.php#contact-section">Track Order</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="./index.php#footer">About</a></li>
          <li><a href="./index.php#footer">Blog</a></li>
          <li><a href="./index.php#footer">Privacy</a></li>
          <li><a href="./index.php#footer">Terms</a></li>
          <li><a href="./contact.php#contact-section">Career</a></li>
          <li><a href="../admin-panel/admin-login.php">Admin Login</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2026 InstaKey. All rights reserved. ZAYR</p>
      <div class="footer-socials">
        <a href="https://x.com" aria-label="X (Twitter)">&#120143;</a>
        <a href="https://instagram.com" aria-label="Instagram">ig</a>
      </div>
    </div>
  </footer>

</body>
</html>
