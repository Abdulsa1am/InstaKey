<?php
session_start();
require_once "../shared/functions.php";

$productId = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$product = getProductById($productId);

if (!$product) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>Product Not Found — InstaKey</title>
      <link rel="stylesheet" href="../styles/style.css">
    </head>
    <body>
      <div style="padding:60px;text-align:center;">
        <h2>Product not found</h2>
        <p>Sorry, this product does not exist or has been removed.</p>
        <a href="./index.php">&larr; Back to Home</a>
      </div>
    </body>
    </html>
    <?php
    exit;
}

$addToCartError = "";
$addToCartSuccess = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {
    $qty = isset($_POST["qty"]) ? (int) $_POST["qty"] : 0;

    if ($qty < 1) {
        $addToCartError = "Please enter a quantity of at least 1.";
    } elseif ($qty > (int) $product["stock"]) {
        $addToCartError = "Not enough stock. Only " . $product["stock"] . " available.";
    } else {
        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = [];
        }

        $pid = (int) $product["product_id"];

        if (isset($_SESSION["cart"][$pid])) {
            $newQty = $_SESSION["cart"][$pid]["quantity"] + $qty;
            if ($newQty > (int) $product["stock"]) {
                $addToCartError = "You already have " . $_SESSION["cart"][$pid]["quantity"]
                    . " in your cart. Adding " . $qty . " exceeds stock (" . $product["stock"] . ").";
            } else {
                $_SESSION["cart"][$pid]["quantity"] = $newQty;
                $addToCartSuccess = "Cart updated! You now have " . $newQty . " in your cart.";
            }
        } else {
            $_SESSION["cart"][$pid] = [
                "quantity" => $qty,
                "price"    => (float) $product["price"],
                "name"     => $product["name"],
                "image"    => $product["image"],
            ];
            $addToCartSuccess = "Added to cart!";
        }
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
  <title><?= e($product["name"]) ?> — InstaKey</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/style.css">
  <link rel="stylesheet" href="../styles/product.css">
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

  <div class="breadcrumb">
    <a href="./index.php">Home</a>
    <span>&rsaquo;</span>
    <a href="./index.php#category-section"><?= e($product["category_name"] ?? "Products") ?></a>
    <span>&rsaquo;</span>
    <?= e($product["name"]) ?>
  </div>

  <section id="product-detail-section">
    <div class="product-detail-grid">

      <div class="product-detail-img-wrap">
        <img src="../images/<?= e($product["image"]) ?>" alt="<?= e($product["name"]) ?>">
      </div>

      <div class="product-detail-info">

        <div>
          <p class="product-detail-category"><?= e($product["category_name"] ?? "") ?></p>
          <h1 class="product-detail-name"><?= e($product["name"]) ?></h1>
        </div>

        <span class="product-detail-platform"><?= e($product["platform"]) ?></span>

        <div class="product-detail-price-row">
          <span class="product-detail-price"><?= e(number_format((float) $product["price"], 2)) ?>$</span>
        </div>

        <hr class="product-detail-divider">

        <div class="stock-row">
          <span class="stock-dot"></span>
          In stock:&nbsp;<span id="stock-display"><?= (int) $product["stock"] ?> units available</span>
        </div>

        <p class="product-detail-description">
          <?= e($product["description"]) ?>
        </p>

        <hr class="product-detail-divider">

        <form id="add-to-cart-form" method="POST" action="product.php?id=<?= (int) $product["product_id"] ?>" onsubmit="return validateQty();">
          <input type="hidden" name="add_to_cart" value="1">

          <p class="qty-label">Quantity</p>
          <div class="qty-row">
            <input type="number" id="qty" name="qty"
                   min="1"
                   max="<?= (int) $product["stock"] ?>"
                   value="1"
                   required>
            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
          </div>

          <div id="qty-error" style="display:none;">
            Not enough stock. Please enter a quantity of <?= (int) $product["stock"] ?> or less.
          </div>

          <?php if ($addToCartError !== ""): ?>
            <div id="qty-error" style="display:block;"><?= e($addToCartError) ?></div>
          <?php endif; ?>
          <?php if ($addToCartSuccess !== ""): ?>
            <div class="cart-success-msg"
                 style="margin-top:10px;padding:10px 14px;background:#e7f7ec;color:#1b6b35;border-radius:6px;font-weight:600;">
              <?= e($addToCartSuccess) ?>
            </div>
          <?php endif; ?>
        </form>

        <input type="checkbox" id="help-toggle">
        <label for="help-toggle" class="help-toggle-label">
          <span class="help-icon">?</span>
          How does it work?
        </label>

        <div id="help-box">
          <h4>How to redeem your key</h4>
          <ul>
            <li>After purchase, your activation key is emailed instantly.</li>
            <li>Download and install the relevant launcher (e.g. Steam, Battle.net) on your PC.</li>
            <li>Go to <strong>Games &rarr; Redeem a Code</strong> in the launcher.</li>
            <li>Enter your key — the product will be added to your library.</li>
            <li>Click Install and enjoy!</li>
          </ul>
        </div>

      </div>
    </div>
  </section>

  <script>
    const MAX_STOCK = <?= (int) $product["stock"] ?>;

    function validateQty() {
      const qtyInput = document.getElementById("qty");
      const errBox   = document.getElementById("qty-error");
      const qty      = parseInt(qtyInput.value, 10);

      if (isNaN(qty) || qty < 1) {
        errBox.textContent = "Please enter a valid quantity (1 or more).";
        errBox.style.display = "block";
        return false;
      }
      if (qty > MAX_STOCK) {
        errBox.textContent = "Not enough stock. Please enter a quantity of " + MAX_STOCK + " or less.";
        errBox.style.display = "block";
        return false;
      }

      errBox.style.display = "none";
      return true;
    }

    document.getElementById("qty").addEventListener("input", validateQty);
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
