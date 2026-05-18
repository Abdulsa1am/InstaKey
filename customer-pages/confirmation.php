<?php


session_start();
require_once "../shared/functions.php";

if (!isset($_SESSION["last_order"]) || empty($_SESSION["last_order"]["items"])) {
    header("Location: index.php");
    exit;
}

$order   = $_SESSION["last_order"];
$orderId = (int) $order["order_id"];
$items   = $order["items"];
$date    = $order["date"];

$subtotal = 0.0;
foreach ($items as $item) {
    $subtotal += (float) $item["price"] * (int) $item["quantity"];
}

$cartCount = 0;

$userEmail = "you@example.com";
if (isset($_SESSION["user_id"])) {
    global $pdo;
    require_once "../shared/db.php";
    $stmt = $pdo->prepare("SELECT email FROM users WHERE user_id = ?");
    $stmt->execute([(int) $_SESSION["user_id"]]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row["email"])) {
        $userEmail = $row["email"];
    }
}

function e($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Confirmed — InstaKey</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/style.css">
  <link rel="stylesheet" href="../styles/confirmation.css">
</head>
<body>

  <div class="announce">
    Limited Time Offer: <strong>15%–70% Off</strong> storewide &mdash;
    <a href="./index.php#category-section">Shop Now &rarr;</a>
  </div>

  <!-- TEMP: header copied from HTML — replace with <?php include "../shared/header.php"; ?> when Student 1 delivers it -->
  <header>
    <a href="./index.php" class="header-logo">INSTA <span>KEY</span></a>

    <div class="header-search-bar">
      <form method="GET" action="./search.php" class="search-form">
        <input type="text" id="search-input" name="q" placeholder="Search game keys, softwares, gift cards..." />
        <button class="search-btn" type="submit" aria-label="Search">
          <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
          </svg>
        </button>
      </form>
    </div>

    <div class="header-action">
      <a href="./checkout.php" class="cart-btn" aria-label="Cart">
        <svg width="23" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M6.29977 5H21L19 12H7.37671M20 16H8L6 3H3M9 20C9 20.5523 8.55228 21 8 21C7.44772 21 7 20.5523 7 20C7 19.4477 7.44772 19 8 19C8.55228 19 9 19.4477 9 20ZM20 20C20 20.5523 19.5523 21 19 21C18.4477 21 18 20.5523 18 20C18 19.4477 18.4477 19 19 19C19.5523 19 20 19.4477 20 20Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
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

  <div class="breadcrumb">
    <a href="./index.php">Home</a>
    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
    <a href="./checkout.php">Checkout</a>
    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
    <span>Order Confirmation</span>
  </div>

  
  <div class="confirmation-section">

    
    <div class="success-banner">
      <div class="success-icon">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
      </div>
      <div class="success-text">
        <h1>Thank you for your order!</h1>
        <p>Your purchase was successful. Your digital keys and codes have been emailed to <strong><?= e($userEmail) ?></strong>. Check your inbox (and spam folder) within a few minutes.</p>
      </div>
    </div>

   
    <div class="order-meta">
      <div class="meta-card">
        <div class="meta-label">Order Number</div>
        <div class="meta-value">#INK-<?= date("Y") ?>-<?= str_pad($orderId, 5, "0", STR_PAD_LEFT) ?></div>
      </div>
      <div class="meta-card">
        <div class="meta-label">Date Placed</div>
        <div class="meta-value"><?= e($date) ?></div>
      </div>
      <div class="meta-card">
        <div class="meta-label">Delivery Method</div>
        <div class="meta-value gold">⚡ Instant — Email</div>
      </div>
    </div>

   
    <div class="order-card">
      <div class="order-card-header">
        <h2>Order Summary</h2>
      </div>

      <table id="order-summary">
        <thead>
          <tr>
            <th>Product</th>
            <th>Unit Price</th>
            <th>Qty</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($items as $pid => $item): ?>
            <?php
             
              $p = getProductById((int) $pid);
              $platform = $p ? $p["platform"] : "";
              $category = $p ? ($p["category_name"] ?? "") : "";
              $lineTotal = (float) $item["price"] * (int) $item["quantity"];
            ?>
            <tr>
              <td>
                <div class="table-product">
                  <img class="table-img"
                       src="../images/<?= e($item["image"]) ?>"
                       alt="<?= e($item["name"]) ?>">
                  <div>
                    <div class="table-product-name"><?= e($item["name"]) ?></div>
                    <div class="table-product-platform"><?= e($platform) ?> &mdash; <?= e($category) ?></div>
                  </div>
                </div>
              </td>
              <td class="price-cell">$<?= number_format((float) $item["price"], 2) ?></td>
              <td><span class="qty-badge"><?= (int) $item["quantity"] ?></span></td>
              <td class="subtotal-cell">$<?= number_format($lineTotal, 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div class="order-totals">
        <div class="totals-row">
          <div class="totals-line">
            <span class="tl-label">Subtotal</span>
            <span class="tl-value">$<?= number_format($subtotal, 2) ?></span>
          </div>
          <div class="totals-line">
            <span class="tl-label">Discount</span>
            <span class="tl-value tl-value--discount">− $0.00</span>
          </div>
          <div class="total-paid-line">
            <span class="tp-label">Total Paid</span>
            <span id="order-total">$<?= number_format($subtotal, 2) ?></span>
          </div>
        </div>
      </div>
    </div>

    <div class="delivery-notice">
      <div class="notice-icon">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
      </div>
      <div class="notice-text">
        <h4>How to Redeem Your Keys</h4>
        <p>Your activation codes were sent instantly to your registered email. Each code is unique and can only be used once. If you experience any issues redeeming, visit our <a href="./contact.php" class="notice-link">Contact Us</a> page for support.</p>
      </div>
    </div>

    <div class="confirmation-actions">
      <a href="./index.php" class="btn-continue">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
        Continue Shopping
      </a>
      <a href="./login.php" class="btn-history">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/>
        </svg>
        View Order History
      </a>
    </div>

  </div>

  <!-- TEMP: footer copied from HTML — replace with <?php include "../shared/footer.php"; ?> when Student 1 delivers it -->
  <footer id="footer">
    <div class="footer-grid">
      <div>
        <a href="./index.php" class="footer-logo">Insta <span>Key</span></a>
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
          <li><a href="./contact.php#contact-section">Affiliate Program</a></li>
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
