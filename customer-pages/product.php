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
  <?php include '../shared/header.php';?>

  <!-- TEMP: nav copied from HTML — replace with <?php include "../shared/nav.php"; ?> when Student 1 delivers it -->
  <?php include '../shared/nav.php';?>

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
  <?php include '../shared/footer.php';?>

</body>
</html>
