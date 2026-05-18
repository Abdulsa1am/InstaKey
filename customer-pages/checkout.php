<?php


session_start();
require_once "../shared/functions.php";

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$flashMessage = "";
$flashType    = ""; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["update_qty"])) {
        $pid = (int) $_POST["product_id"];
        $qty = (int) $_POST["qty"];

        if (isset($_SESSION["cart"][$pid])) {
            $product = getProductById($pid);
            if (!$product) {
                $flashMessage = "Product no longer exists. Item removed.";
                $flashType = "error";
                unset($_SESSION["cart"][$pid]);
            } elseif ($qty < 1) {
                $flashMessage = "Quantity must be at least 1.";
                $flashType = "error";
            } elseif ($qty > (int) $product["stock"]) {
                $flashMessage = "Only " . $product["stock"] . " in stock for " . $product["name"] . ".";
                $flashType = "error";
            } else {
                $_SESSION["cart"][$pid]["quantity"] = $qty;
                $flashMessage = "Quantity updated.";
                $flashType = "success";
            }
        }
    }

    elseif (isset($_POST["delete_item"])) {
        $pid = (int) $_POST["product_id"];
        if (isset($_SESSION["cart"][$pid])) {
            unset($_SESSION["cart"][$pid]);
            $flashMessage = "Item removed from cart.";
            $flashType = "success";
        }
    }

    
    elseif (isset($_POST["empty_cart"])) {
        $_SESSION["cart"] = [];
        $flashMessage = "Your cart has been emptied.";
        $flashType = "success";
    }

    elseif (isset($_POST["buy_now"])) {
        if (empty($_SESSION["cart"])) {
            $flashMessage = "Your cart is empty.";
            $flashType = "error";
        } else {
           
            $userId = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : null;

           
            $orderId = createOrder($userId, $_SESSION["cart"]);

            if ($orderId !== false) {
               
                $_SESSION["last_order"] = [
                    "order_id" => $orderId,
                    "items"    => $_SESSION["cart"],
                    "date"     => date("F j, Y"),
                ];
                $_SESSION["cart"] = [];

                
                $past = [];
                if (isset($_COOKIE["past_purchases"])) {
                    $decoded = json_decode($_COOKIE["past_purchases"], true);
                    if (is_array($decoded)) $past = $decoded;
                }
                foreach ($_SESSION["last_order"]["items"] as $pid => $item) {
                    $past[] = (int) $pid;
                }
               
                $past = array_values(array_unique(array_slice($past, -20)));
                setcookie("past_purchases", json_encode($past), time() + (60 * 60 * 24 * 30), "/");

                
                header("Location: confirmation.php");
                exit;
            } else {
                $flashMessage = "Sorry, we could not complete your order. Stock may have changed — please review your cart.";
                $flashType = "error";
            }
        }
    }
}


$cart       = $_SESSION["cart"];
$cartCount  = 0;       
$subtotal   = 0.0;     
foreach ($cart as $item) {
    $cartCount += (int) $item["quantity"];
    $subtotal  += (float) $item["price"] * (int) $item["quantity"];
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
  <title>Checkout — InstaKey</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/style.css">
  <link rel="stylesheet" href="../styles/checkout.css">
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
    <span>Cart &amp; Checkout</span>
  </div>

  <?php if ($flashMessage !== ""): ?>
    <div style="max-width:1200px;margin:16px auto;padding:12px 18px;border-radius:8px;
                font-weight:600;
                background:<?= $flashType === 'success' ? '#e7f7ec' : '#fdeaea' ?>;
                color:<?= $flashType === 'success' ? '#1b6b35' : '#9b1c1c' ?>;">
      <?= e($flashMessage) ?>
    </div>
  <?php endif; ?>

 
  <div class="checkout-section">

  
    <div>
      <h2 class="section-title">Your Cart</h2>

      <div class="cart-card">
        <div class="cart-card-header">
          <span class="cart-items-label">Cart Items</span>
          <span class="cart-count-pill"><?= count($cart) ?> item<?= count($cart) === 1 ? '' : 's' ?></span>
        </div>

        <?php if (empty($cart)): ?>
          <div style="padding:40px;text-align:center;color:#666;">
            <p style="font-size:18px;margin-bottom:12px;">Your cart is empty.</p>
            <a href="./index.php" class="btn-continue-shop">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
              Continue Shopping
            </a>
          </div>
        <?php else: ?>
          <table id="cart-table">
            <thead>
              <tr>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Quantity</th>
                <th class="subtotal-col">Subtotal</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>

              <?php foreach ($cart as $pid => $item): ?>
                <?php
                
                  $p = getProductById((int) $pid);
                  $maxStock = $p ? (int) $p["stock"] : 99;
                  $platform = $p ? $p["platform"] : "";
                  $category = $p ? ($p["category_name"] ?? "") : "";
                  $lineTotal = (float) $item["price"] * (int) $item["quantity"];
                ?>
                <tr data-product-id="<?= (int) $pid ?>">
                  <td>
                    <div class="table-product">
                      <img class="table-img" src="../images/<?= e($item["image"]) ?>" alt="<?= e($item["name"]) ?>">
                      <div>
                        <div class="table-product-name"><?= e($item["name"]) ?></div>
                        <div class="table-product-meta"><?= e($platform) ?> &mdash; <?= e($category) ?></div>
                      </div>
                    </div>
                  </td>
                  <td class="price-cell">$<?= number_format((float) $item["price"], 2) ?></td>
                  <td>
                    <form method="POST" action="checkout.php" class="qty-form">
                      <input type="hidden" name="product_id" value="<?= (int) $pid ?>">
                      <input class="qty-input" type="number" name="qty"
                             value="<?= (int) $item["quantity"] ?>"
                             min="1" max="<?= $maxStock ?>" required>
                      <button type="submit" name="update_qty" value="1" class="btn-update" title="Update quantity">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Update
                      </button>
                    </form>
                  </td>
                  <td class="subtotal-col"><span class="subtotal-cell">$<?= number_format($lineTotal, 2) ?></span></td>
                  <td class="actions-col">
                    <div class="action-group">
                      <form method="POST" action="checkout.php" style="display:inline;"
                            onsubmit="return confirm('Remove this item from your cart?');">
                        <input type="hidden" name="product_id" value="<?= (int) $pid ?>">
                        <button type="submit" name="delete_item" value="1" class="btn-delete"
                                style="background:none;border:none;cursor:pointer;color:inherit;font:inherit;">
                          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                          Delete
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>

            </tbody>
          </table>

          <div class="cart-footer">
            <form method="POST" action="checkout.php" style="display:inline;"
                  onsubmit="return confirm('Empty the entire cart?');">
              <button type="submit" name="empty_cart" value="1" class="btn-empty"
                      style="background:none;border:none;cursor:pointer;color:inherit;font:inherit;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M9 6V4h6v2"/>
                </svg>
                Empty Cart
              </button>
            </form>
            <a href="./index.php" class="btn-continue-shop">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
              Continue Shopping
            </a>
          </div>
        <?php endif; ?>

      </div>
    </div>

   
    <div>
      <h2 class="section-title">Summary</h2>

      <div class="order-summary-card">

        <div class="summary-header">
          <h2>Order Summary</h2>
        </div>

        <div class="summary-lines">
          <?php if (empty($cart)): ?>
            <div class="summary-line">
              <span class="s-label">No items yet</span>
              <span class="s-value">—</span>
            </div>
          <?php else: ?>
            <?php foreach ($cart as $pid => $item): ?>
              <div class="summary-line">
                <span class="s-label"><?= e($item["name"]) ?> × <?= (int) $item["quantity"] ?></span>
                <span class="s-value">$<?= number_format((float) $item["price"] * (int) $item["quantity"], 2) ?></span>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>

          <div class="summary-line">
            <span class="s-label">Subtotal</span>
            <span class="s-value">$<?= number_format($subtotal, 2) ?></span>
          </div>
          <div class="summary-line">
            <span class="s-label">Discount</span>
            <span class="s-value discount">− $0.00</span>
          </div>
          <div class="summary-line">
            <span class="s-label">Delivery</span>
            <span class="s-value discount">Free ⚡</span>
          </div>
          <div class="summary-line total-line">
            <span class="s-label">Total</span>
            <span id="grand-total">$<?= number_format($subtotal, 2) ?></span>
          </div>
        </div>

        <div class="promo-strip">
          <input class="promo-input" type="text" name="promo_code" placeholder="Promo code…">
          <button type="button" class="btn-promo">Apply</button>
        </div>

        <div class="buy-section">
          <form id="buy-form" method="POST" action="checkout.php">
            <button type="submit" name="buy_now" value="1" class="btn-buy"
                    <?= empty($cart) ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : '' ?>>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
              </svg>
              Place Order — $<?= number_format($subtotal, 2) ?>
            </button>
          </form>

          <div class="secure-note">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            Secured &amp; encrypted checkout
          </div>

          <div class="payment-icons">
            <span class="payment-icon">Visa</span>
            <span class="payment-icon">Mastercard</span>
            <span class="payment-icon">PayPal</span>
            <span class="payment-icon">Apple Pay</span>
          </div>
        </div>

      </div>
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
