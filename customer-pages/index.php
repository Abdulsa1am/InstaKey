<?php
require_once '../shared/functions.php';

$pastPurchases = [];
if (isset($_COOKIE['past_purchases'])) {
    $pastIds = json_decode($_COOKIE['past_purchases'], true);
    if (is_array($pastIds)) {
        foreach ($pastIds as $pid) {
            $prod = getProductById($pid);
            if ($prod) {
                $pastPurchases[] = $prod;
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

  <!-- 1. Announcement Bar -->

  <div class="announce" id="announce">
    Limited Time Offer: <strong>15%–70% Off</strong> storewide &mdash;
    <a href="./index.html#category-section">Shop Now &rarr;</a>
  </div>

  <!-- 2. Main Header -->
  <?php include '../shared/header.php'; ?>

  <!-- 3. Navigation -->
  <?php include '../shared/nav.php'; ?>


 <!-- 4. Hero -->
 <section class="hero-section">
    <div class="hero">
      <img src="../images/noMansSky11.png" alt="noMansSky">
      <div class="hero-btns">
        <a href="./index.html?category=GameKeys" class="btn-primary">Shop Now</a>
        <a href="./index.html" class="btn-secondary">Learn More &rarr;</a>
      </div>
    </div>
 </section>

 <!-- 5. Categories -->
  <section id="category-section">

    <div class="section-header"">
      <h2 class="section-title">Shop by Category</h2>
      <a href="./index.html" class="see-all">See All &rarr;</a>
    </div>
    
    <div class="categories-container">

      <a href="#game-keys-products" class="category-card">
        <div class="category-img-wrap">
          <img src="../images/Cyberpunk_2077_box_art.jpg" alt="game-key">
        </div>
        <h3 class="category-name">Game Keys</h3>
        <p class="category-count">67 items</p>
        <span class="category-save">SAVE UP TO 20%</span>
      </a>

      <a href="#game-points-products" class="category-card">
        <div class="category-img-wrap">
          <img src="../images/fc1050.jpg" alt="fc1050">
        </div>
        <h3 class="category-name">Game Points</h3>
        <p class="category-count">52 items</p>
        <span class="category-save">SAVE UP TO 15%</span>
      </a>

      <a href="#gift-cards-products" class="category-card">
        <div class="category-img-wrap">
          <img src="../images/playstation--store.jpg" alt="playstation--store">
        </div>
        <h3 class="category-name">Gift Cards</h3>
        <p class="category-count">88 items</p>
        <span class="category-save">SAVE UP TO 30%</span>
      </a>

      <a href="#software-products" class="category-card">
        <div class="category-img-wrap">
          <img src="../images/adobe-cloud.jpg" alt="adobe-cloud">
        </div>
        <h3 class="category-name">Software Licenses</h3>
        <p class="category-count">71 items</p>
        <span class="category-save">SAVE UP TO 70%</span>
      </a>

      <a href="#subscriptions-products" class="category-card">
        <div class="category-img-wrap">
          <img src="../images/SPOTIFY.png" alt="Spotify">
        </div>
        <h3 class="category-name">Subscriptions</h3>
        <p class="category-count">42 items</p>
        <span class="category-save">SAVE UP TO 15%</span>
      </a>

    </div>

  </section>

  <!-- 6. Products by Category -->
  <div class="products-block">

  <!-- Game Keys -->
  <section id="game-keys-products" class="category-products-section">
    <div class="section-header">
      <h2 class="section-title">Game Keys</h2>
      <a href="#category-section" class="see-all">&uarr; Back to Categories</a>
    </div>
    <div class="products-container">

      <div class="product-card"> <!-- Black Ops 7 -->
        <a href="./product.html" class="product-img-link">
          <div class="product-img">
            <span class="product-badge badge-trend">trending</span>
            <img src="../images/blackops7.jpeg" alt="Call of Duty: Black Ops 7">
          </div>
        </a>
        <div class="product-info">
          <span class="product-platform">PC</span>
          <h3 class="product-name">Call of Duty: Black Ops 7</h3>
          <div class="product-footer">
            <div class="price-wrap">
              <span class="product-price">69.99$</span>
            </div>
            <div class="btns-container">
              <a href="./product.html" class="add-btn">+</a>
              <a href="./product.html" class="wishlist-btn">&#10084;</a>
            </div>
          </div>
        </div>
      </div>

      <div class="product-card"> <!-- Forza -->
        <a href="./product.html" class="product-img-link">
          <div class="product-img">
            <span class="product-badge badge-trend">trending</span>
            <img src="../images/forza.jpg" alt="Forza Horizon 5">
          </div>
        </a>
        <div class="product-info">
          <span class="product-platform">PC</span>
          <h3 class="product-name">Forza Horizon 5</h3>
          <div class="product-footer">
            <div class="price-wrap">
              <span class="product-price">60.00$</span>
            </div>
            <div class="btns-container">
              <a href="./product.html" class="add-btn">+</a>
              <a href="./product.html" class="wishlist-btn">&#10084;</a>
            </div>
          </div>
        </div>
      </div>

      <div class="product-card"> <!-- Resident Evil -->
        <a href="./product.html" class="product-img-link">
          <div class="product-img">
            <span class="product-badge badge-trend">trending</span>
            <img src="../images/residentreqq.jpg" alt="Resident Evil Requiem">
          </div>
        </a>
        <div class="product-info">
          <span class="product-platform">PC</span>
          <h3 class="product-name">Resident Evil Requiem</h3>
          <div class="product-footer">
            <div class="price-wrap">
              <span class="product-price">63.00$</span>
            </div>
            <div class="btns-container">
              <a href="./product.html" class="add-btn">+</a>
              <a href="./product.html" class="wishlist-btn">&#10084;</a>
            </div>
          </div>
        </div>
      </div>

      <div class="product-card"> <!-- Minecraft -->
        <a href="./product.html" class="product-img-link">
          <div class="product-img">
            <span class="product-badge badge-sale">sale</span>
            <img src="../images/minecraftjavanbedrock.jpg" alt="Minecraft: Java & Bedrock Edition">
          </div>
        </a>
        <div class="product-info">
          <span class="product-platform">PC</span>
          <h3 class="product-name">Minecraft: Java &amp; Bedrock Edition</h3>
          <div class="product-footer">
            <div class="price-wrap">
              <span class="product-price-old">25.00$</span>
              <span class="product-price">19.99$</span>
            </div>
            <div class="btns-container">
              <a href="./product.html" class="add-btn">+</a>
              <a href="./product.html" class="wishlist-btn">&#10084;</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Gift Cards | Game Points | Software Licenses — combined 3-column row -->
  <div class="combined-section-row">

    <section id="gift-cards-products" class="category-mini-section">
      <div class="section-header">
        <h2 class="section-title">Gift Cards</h2>
        <a href="#category-section" class="see-all">&uarr; Back</a>
      </div>
      <div class="products-container">

        <div class="product-card"> <!-- Steam 50 -->
          <a href="./product.html" class="product-img-link">
            <div class="product-img">
              <span class="product-badge badge-trend">trending</span>
              <img src="../images/steam50.jpg" alt="Steam 50$ Card">
            </div>
          </a>
          <div class="product-info">
            <span class="product-platform">PC</span>
            <h3 class="product-name">Steam 50$ Card</h3>
            <div class="product-footer">
              <div class="price-wrap">
                <span class="product-price">50.00$</span>
              </div>
              <div class="btns-container">
                <a href="./product.html" class="add-btn">+</a>
                <a href="./product.html" class="wishlist-btn">&#10084;</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

    <section id="game-points-products" class="category-mini-section">
      <div class="section-header">
        <h2 class="section-title">Game Points</h2>
        <a href="#category-section" class="see-all">&uarr; Back</a>
      </div>
      <div class="products-container">

        <div class="product-card"> <!-- FC 1050 -->
          <a href="./product.html" class="product-img-link">
            <div class="product-img">
              <span class="product-badge badge-trend">trending</span>
              <img src="../images/fc1050.jpg" alt="FC 1050 Points">
            </div>
          </a>
          <div class="product-info">
            <span class="product-platform">PS5 | PC</span>
            <h3 class="product-name">FC Points 1050</h3>
            <div class="product-footer">
              <div class="price-wrap">
                <span class="product-price">9.99$</span>
              </div>
              <div class="btns-container">
                <a href="./product.html" class="add-btn">+</a>
                <a href="./product.html" class="wishlist-btn">&#10084;</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

    <section id="software-products" class="category-mini-section">
      <div class="section-header">
        <h2 class="section-title">Software Licenses</h2>
        <a href="#category-section" class="see-all">&uarr; Back</a>
      </div>
      <div class="products-container">

        <div class="product-card"> <!-- Windows 11 -->
          <a href="./product.html" class="product-img-link">
            <div class="product-img">
              <span class="product-badge badge-sale">sale</span>
              <img src="../images/wind11.jpg" alt="Microsoft Windows 11">
            </div>
          </a>
          <div class="product-info">
            <span class="product-platform">PC</span>
            <h3 class="product-name">Microsoft Windows 11</h3>
            <div class="product-footer">
              <div class="price-wrap">
                <span class="product-price-old">150.00$</span>
                <span class="product-price">89.99$</span>
              </div>
              <div class="btns-container">
                <a href="./product.html" class="add-btn">+</a>
                <a href="./product.html" class="wishlist-btn">&#10084;</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>


    <section id="subscriptions-products" class="category-mini-section">
      <div class="section-header">
        <h2 class="section-title">Subscriptions</h2>
        <a href="#category-section" class="see-all">&uarr; Back</a>
      </div>
      <div class="products-container">

        <div class="product-card"> <!-- Xbox Game Pass -->
          <a href="./product.html" class="product-img-link">
            <div class="product-img">
              <span class="product-badge badge-limit">limited</span>
              <img src="../images/xboxgamepass.jpg" alt="Xbox Game Pass">
            </div>
          </a>
          <div class="product-info">
            <span class="product-platform">PC | XBOX</span>
            <h3 class="product-name">Xbox Game Pass</h3>
            <div class="product-footer">
              <div class="price-wrap">
                <span class="product-price">13.00$</span>
              </div>
              <div class="btns-container">
                <a href="./product.html" class="add-btn">+</a>
                <a href="./product.html" class="wishlist-btn">&#10084;</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

  </div><!-- /combined-section-row -->

  </div><!-- /products-block -->


  <!-- Login / SignUp -->
  <section id="past-purchase-section">

    <div class="section-header">
      <h2 class="section-title"> Past Purchases</h2>
      <?php if (empty($pastPurchases)): ?>
        <a href="./login.php" class="see-all">View History &rarr;</a>
      <?php else: ?>
        <a href="#past-purchase-section" class="see-all">Your History &rarr;</a>
      <?php endif; ?>
    </div>

    <?php if (empty($pastPurchases)): ?>
    <div class="past-purchase-container">
      <div class="past-purchase-icon"> <svg fill="#CBA135" width="100px" height="100px" viewBox="0 0 36 36" version="1.1"  preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
    <title>lock-line</title>
    <path class="clr-i-outline clr-i-outline-path-1" d="M18.09,20.59A2.41,2.41,0,0,0,17,25.14V28h2V25.23a2.41,2.41,0,0,0-.91-4.64Z"></path><path class="clr-i-outline clr-i-outline-path-2" d="M26,15V10.72a8.2,8.2,0,0,0-8-8.36,8.2,8.2,0,0,0-8,8.36V15H7V32a2,2,0,0,0,2,2H27a2,2,0,0,0,2-2V15ZM12,10.72a6.2,6.2,0,0,1,6-6.36,6.2,6.2,0,0,1,6,6.36V15H12ZM9,32V17H27V32Z"></path>
    <rect x="0" y="0" width="36" height="36" fill-opacity="0"/>
</svg></div>
      <h3>Sign in to see your purchase history</h3>
      <p>Track your orders, re-download digital products, and quickly reorder your favorites.</p>
      <div class="past-purchase-btns">
        <a href="./login.php" class="past-login-btn">Login</a>
        <a href="./signUp.php" class="past-signup-btn">Create Account</a>
      </div>
    </div>
    <?php else: ?>
    <div class="products-container" style="padding: 0 5%; gap: 20px; display: flex; flex-wrap: wrap;">
      <?php foreach ($pastPurchases as $p): ?>
      <div class="product-card" style="min-width: 200px;">
        <a href="./product.php?id=<?= $p['product_id'] ?>" class="product-img-link">
          <div class="product-img">
            <img src="../images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
          </div>
        </a>
        <div class="product-info">
          <span class="product-platform"><?= htmlspecialchars($p['platform']) ?></span>
          <h3 class="product-name"><?= htmlspecialchars($p['name']) ?></h3>
          <div class="product-footer">
            <div class="price-wrap">
              <span class="product-price"><?= htmlspecialchars($p['price']) ?>$</span>
            </div>
            <div class="btns-container">
              <a href="./product.php?id=<?= $p['product_id'] ?>" class="add-btn">+</a>
              <a href="#" class="wishlist-btn">&#10084;</a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

  </section>

  <!-- Footer -->
  <?php include '../shared/footer.php'; ?> 

</body>
</html>