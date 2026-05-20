<?php
$cartCount = 0;
if (isset($_SESSION["cart"]) && is_array($_SESSION["cart"])) {
    foreach ($_SESSION["cart"] as $item) {
        $cartCount += (int) ($item["quantity"] ?? 0);
    }
}
?>
<div class="announce" id="announce">
  Limited Time Offer: <strong>15%&ndash;70% Off</strong> storewide &mdash;
  <a href="./index.php#category-section">Shop Now &rarr;</a>
</div>

<header id="header-section">
  <a href="./index.php" class="header-logo">INSTA <span>KEY</span></a>

  <div class="header-search-bar">
    <form method="GET" action="./search.php" class="search-form">
      <input type="text" id="search-input" name="q" placeholder="Search game keys, softwares, gift cards..." aria-label="Search">
      <button class="search-btn" type="submit" aria-label="Submit search">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
          <circle cx="11" cy="11" r="8"></circle>
          <path d="m21 21-4.35-4.35"></path>
        </svg>
      </button>
    </form>
  </div>

  <div class="header-action">
    <a href="./checkout.php" class="cart-btn" aria-label="Cart">
      <svg width="23" height="26" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M6.29977 5H21L19 12H7.37671M20 16H8L6 3H3M9 20C9 20.5523 8.55228 21 8 21C7.44772 21 7 20.5523 7 20C7 19.4477 7.44772 19 8 19C8.55228 19 9 19.4477 9 20ZM20 20C20 20.5523 19.5523 21 19 21C18.4477 21 18 20.5523 18 20C18 19.4477 18.4477 19 19 19C19.5523 19 20 19.4477 20 20Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
      </svg>
      <span class="cart-badge" id="cart-count"><?= $cartCount ?></span>
    </a>
    <a href="./login.php" class="login-btn">
      <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
        <circle cx="12" cy="8" r="4"></circle>
        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"></path>
      </svg>
      Login
    </a>
  </div>
</header>
