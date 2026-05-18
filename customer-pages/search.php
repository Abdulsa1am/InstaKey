<?php
require_once __DIR__ . "/../functions.php";

// Student 6 - Search page
// Get keyword from the header search bar

$keyword = "";

if (isset($_GET["q"])) {
    $keyword = trim($_GET["q"]);
}

$products = [];

if ($keyword !== "") {
    $products = searchProducts($keyword);
}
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

<header>
  <a href="./index.php" class="header-logo">INSTA <span>KEY</span></a>
</header>

<nav>
  <a href="./index.php">Home</a>
  <a href="./index.php#category-section">Categories</a>
  <a href="./index.php#game-keys-products">Products</a>
  <a href="./index.php#past-purchase-section">Past Purchases</a>
  <a href="./index.php#footer">Footer</a>
</nav>

<div class="search-box">
  <form method="GET" action="search.php">
    <input 
      type="text" 
      name="q" 
      placeholder="Search game keys..."
      value="<?php echo htmlspecialchars($keyword); ?>"
    >
    <button type="submit">Search</button>
  </form>
</div>

<div class="results">

  <h2>
    Search Results
    <?php if ($keyword !== ""): ?>
      for: <?php echo htmlspecialchars($keyword); ?>
    <?php endif; ?>
  </h2>

  <?php if ($keyword === ""): ?>

    <p>Please enter a keyword to search for products.</p>

  <?php elseif (empty($products)): ?>

    <p>No products found.</p>

  <?php else: ?>

    <div class="products">

      <?php foreach ($products as $product): ?>

        <a href="./product.php?id=<?php echo $product['product_id']; ?>" class="card">

          <img 
            src="../images/<?php echo htmlspecialchars($product['image']); ?>" 
            alt="<?php echo htmlspecialchars($product['name']); ?>"
          >

          <div class="card-body">
            <h4><?php echo htmlspecialchars($product['name']); ?></h4>

            <div class="price">
              $<?php echo htmlspecialchars($product['price']); ?>
            </div>
          </div>

        </a>

      <?php endforeach; ?>

    </div>

  <?php endif; ?>

</div>

</body>
</html>