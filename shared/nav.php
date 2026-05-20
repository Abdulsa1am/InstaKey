<?php
$activePage = $activePage ?? "";
?>
<nav>
  <a href="./index.php" class="<?= $activePage === "home" ? "active" : "" ?>">Home</a>
  <a href="./index.php#category-section">Categories</a>
  <a href="./index.php#game-keys-products" class="<?= $activePage === "products" ? "active" : "" ?>">Products</a>
  <a href="./index.php#past-purchase-section">Past Purchases</a>
  <a href="./index.php#footer">Footer</a>
</nav>
