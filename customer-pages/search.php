<?php
require_once __DIR__ . "/../shared/functions.php";
ensureSessionStarted();

$keyword = cleanInput($_GET["q"] ?? "");
$products = $keyword !== "" ? searchProducts($keyword) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search Results - InstaKey</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/style.css">
  <link rel="stylesheet" href="../styles/search.css">
</head>
<body>
<?php include __DIR__ . "/../shared/header.php"; ?>
<?php include __DIR__ . "/../shared/nav.php"; ?>

  <div class="search-box">
    <form method="GET" action="search.php">
      <input type="text" name="q" placeholder="Search game keys..." value="<?= h($keyword) ?>">
      <button type="submit">Search</button>
    </form>
  </div>

  <section class="results">
    <div class="section-header">
      <h2 class="section-title">
        Search Results<?= $keyword !== "" ? " for: " . h($keyword) : "" ?>
      </h2>
      <a href="./index.php#category-section" class="see-all">Browse Categories &rarr;</a>
    </div>

    <?php if ($keyword === ""): ?>
      <p>Please enter a keyword to search for products.</p>
    <?php elseif (empty($products)): ?>
      <p>No products found.</p>
    <?php else: ?>
      <div class="products-container">
        <?php foreach ($products as $product): ?>
          <div class="product-card">
            <a href="./product.php?id=<?= (int) $product["product_id"] ?>" class="product-img-link">
              <div class="product-img">
                <span class="product-badge badge-trend">result</span>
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
