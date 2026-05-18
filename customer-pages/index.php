<?php
require_once __DIR__ . "/../shared/functions.php";
ensureSessionStarted();

$categoryImages = [
    "GameKeys" => "Cyberpunk_2077_box_art.jpg",
    "GamePoints" => "fc1050.jpg",
    "GiftCards" => "playstation--store.jpg",
    "SoftwareLicenses" => "adobe-cloud.jpg",
    "Subscription" => "xboxgamepass.jpg",
];

$categoryAnchors = [
    "GameKeys" => "game-keys-products",
    "GamePoints" => "game-points-products",
    "GiftCards" => "gift-cards-products",
    "SoftwareLicenses" => "software-products",
    "Subscription" => "subscriptions-products",
];

$categorySavings = [
    "GameKeys" => "SAVE UP TO 20%",
    "GamePoints" => "SAVE UP TO 15%",
    "GiftCards" => "SAVE UP TO 30%",
    "SoftwareLicenses" => "SAVE UP TO 70%",
    "Subscription" => "SAVE UP TO 15%",
];

$categories = getCategories();
$selectedCategory = cleanInput($_GET["category"] ?? "");
$productsByCategory = [];

foreach ($categories as $category) {
    $name = $category["category_name"];
    if ($selectedCategory !== "" && $selectedCategory !== $name) {
        continue;
    }
    $productsByCategory[$name] = getProductsByCategory((int) $category["category_id"]);
}

$pastPurchases = [];
if (isset($_COOKIE["past_purchases"])) {
    $pastIds = json_decode($_COOKIE["past_purchases"], true);
    if (is_array($pastIds)) {
        foreach (array_reverse($pastIds) as $pid) {
            $product = getProductById((int) $pid);
            if ($product) {
                $pastPurchases[] = $product;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>InstaKey - Digital Product Store</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&family=Tajawal:wght@300;400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/style.css">
</head>
<body>
<?php include __DIR__ . "/../shared/header.php"; ?>
<?php include __DIR__ . "/../shared/nav.php"; ?>

  <section class="hero-section">
    <div class="hero">
      <img src="../images/noMansSky11.png" alt="No Man's Sky">
      <div class="hero-btns">
        <a href="./index.php?category=GameKeys" class="btn-primary">Shop Now</a>
        <a href="#category-section" class="btn-secondary">Learn More &rarr;</a>
      </div>
    </div>
  </section>

  <section id="category-section">
    <div class="section-header">
      <h2 class="section-title">Shop by Category</h2>
      <a href="./index.php" class="see-all">See All &rarr;</a>
    </div>

    <div class="categories-container">
      <?php foreach ($categories as $category): ?>
        <?php
          $name = $category["category_name"];
          $anchor = $categoryAnchors[$name] ?? "category-" . (int) $category["category_id"];
          $categoryProducts = getProductsByCategory((int) $category["category_id"]);
        ?>
        <a href="./index.php?category=<?= h($name) ?>#<?= h($anchor) ?>" class="category-card">
          <div class="category-img-wrap">
            <img src="../images/<?= h($categoryImages[$name] ?? "Cyberpunk_2077_box_art.jpg") ?>" alt="<?= h($name) ?>">
          </div>
          <h3 class="category-name"><?= h($name) ?></h3>
          <p class="category-count"><?= count($categoryProducts) ?> item<?= count($categoryProducts) === 1 ? "" : "s" ?></p>
          <span class="category-save"><?= h($categorySavings[$name] ?? "NEW PRODUCTS") ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="products-block">
    <?php foreach ($productsByCategory as $categoryName => $products): ?>
      <?php $anchor = $categoryAnchors[$categoryName] ?? "category-" . preg_replace("/[^a-z0-9]+/", "-", strtolower($categoryName)); ?>
      <section id="<?= h($anchor) ?>" class="category-products-section">
        <div class="section-header">
          <h2 class="section-title"><?= h($categoryName) ?></h2>
          <a href="#category-section" class="see-all">&uarr; Back to Categories</a>
        </div>

        <?php if (empty($products)): ?>
          <p style="padding:0 5rem 2rem;color:var(--muted);">No products available in this category yet.</p>
        <?php else: ?>
          <div class="products-container">
            <?php foreach ($products as $product): ?>
              <div class="product-card">
                <a href="./product.php?id=<?= (int) $product["product_id"] ?>" class="product-img-link">
                  <div class="product-img">
                    <span class="product-badge badge-trend">trending</span>
                    <img src="../images/<?= h($product["image"]) ?>" alt="<?= h($product["name"]) ?>">
                  </div>
                </a>
                <div class="product-info">
                  <span class="product-platform"><?= h($product["platform"]) ?></span>
                  <h3 class="product-name"><?= h($product["name"]) ?></h3>
                  <div class="product-footer">
                    <div class="price-wrap">
                      <span class="product-price"><?= h(number_format((float) $product["price"], 2)) ?>$</span>
                    </div>
                    <div class="btns-container">
                      <a href="./product.php?id=<?= (int) $product["product_id"] ?>" class="add-btn">+</a>
                      <a href="./product.php?id=<?= (int) $product["product_id"] ?>" class="wishlist-btn">&#10084;</a>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>
  </div>

  <section id="past-purchase-section">
    <div class="section-header">
      <h2 class="section-title">Past Purchases</h2>
      <?php if (empty($pastPurchases)): ?>
        <a href="./login.php" class="see-all">View History &rarr;</a>
      <?php else: ?>
        <a href="#past-purchase-section" class="see-all">Your History &rarr;</a>
      <?php endif; ?>
    </div>

    <?php if (empty($pastPurchases)): ?>
      <div class="past-purchase-container">
        <div class="past-purchase-icon">
          <svg fill="#CBA135" width="100px" height="100px" viewBox="0 0 36 36" preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
            <title>lock-line</title>
            <path class="clr-i-outline clr-i-outline-path-1" d="M18.09,20.59A2.41,2.41,0,0,0,17,25.14V28h2V25.23a2.41,2.41,0,0,0-.91-4.64Z"></path>
            <path class="clr-i-outline clr-i-outline-path-2" d="M26,15V10.72a8.2,8.2,0,0,0-8-8.36,8.2,8.2,0,0,0-8,8.36V15H7V32a2,2,0,0,0,2,2H27a2,2,0,0,0,2-2V15ZM12,10.72a6.2,6.2,0,0,1,6-6.36,6.2,6.2,0,0,1,6,6.36V15H12ZM9,32V17H27V32Z"></path>
            <rect x="0" y="0" width="36" height="36" fill-opacity="0"></rect>
          </svg>
        </div>
        <h3>Sign in to see your purchase history</h3>
        <p>Track your orders, re-download digital products, and quickly reorder your favorites.</p>
        <div class="past-purchase-btns">
          <a href="./login.php" class="past-login-btn">Login</a>
          <a href="./signUp.php" class="past-signup-btn">Create Account</a>
        </div>
      </div>
    <?php else: ?>
      <div class="products-container" style="padding: 0 5%; gap: 20px; display: flex; flex-wrap: wrap;">
        <?php foreach ($pastPurchases as $product): ?>
          <div class="product-card" style="min-width: 200px;">
            <a href="./product.php?id=<?= (int) $product["product_id"] ?>" class="product-img-link">
              <div class="product-img">
                <img src="../images/<?= h($product["image"]) ?>" alt="<?= h($product["name"]) ?>">
              </div>
            </a>
            <div class="product-info">
              <span class="product-platform"><?= h($product["platform"]) ?></span>
              <h3 class="product-name"><?= h($product["name"]) ?></h3>
              <div class="product-footer">
                <div class="price-wrap">
                  <span class="product-price"><?= h(number_format((float) $product["price"], 2)) ?>$</span>
                </div>
                <div class="btns-container">
                  <a href="./product.php?id=<?= (int) $product["product_id"] ?>" class="add-btn">+</a>
                  <a href="./product.php?id=<?= (int) $product["product_id"] ?>" class="wishlist-btn">&#10084;</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

<?php include __DIR__ . "/../shared/footer.php"; ?>
</body>
</html>
