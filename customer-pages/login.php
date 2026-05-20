<?php
session_start();
require_once "../shared/functions.php";

if (isset($_SESSION["role"]) && $_SESSION["role"] === "admin") {
    header("Location: ../admin-panel/admin-products.php");
    exit;
}

if (isset($_SESSION["role"]) && $_SESSION["role"] === "user") {
    header("Location: ./index.php");
    exit;
}

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = cleanInput($_POST["email"] ?? "");
    $password = (string) ($_POST["password"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
        $error = "Enter a valid email and password.";
    } else {
        $admin = loginAdmin($email, $password);

        if ($admin) {
            $_SESSION["role"] = "admin";
            $_SESSION["admin_id"] = $admin["admin_id"];
            $_SESSION["name"] = $admin["name"];
            unset($_SESSION["user_id"]);
            header("Location: ../admin-panel/admin-products.php");
            exit;
        }

        $user = loginUser($email, $password);

        if ($user) {
            $_SESSION["role"] = "user";
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["name"] = $user["name"];
            unset($_SESSION["admin_id"]);
            header("Location: ./index.php");
            exit;
        }

        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>InstaKey Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/style.css">
  <link rel="stylesheet" href="../styles/admin.css">
</head>
<body>
  <?php $activePage = ""; require __DIR__ . "/../shared/header.php"; require __DIR__ . "/../shared/nav.php"; ?>
  <main class="admin-login-page">
    <div class="admin-login-card">
      <a href="./index.php" class="admin-login-logo">INSTA <span>KEY</span></a>
      <p class="admin-login-subtitle">Login to your account</p>

      <?php if ($error !== ""): ?>
        <div class="admin-alert admin-alert-error"><?= h($error) ?></div>
      <?php endif; ?>

      <form id="login-form" class="admin-login-form" method="POST" action="login.php" novalidate>
        <div class="admin-field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="<?= h($email) ?>" placeholder="Enter your email" required>
        </div>

        <div class="admin-field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>

        <div id="login-error" class="admin-alert admin-alert-error admin-hidden"></div>

        <button type="submit" class="admin-login-btn">Login</button>
      </form>

      <div class="admin-back-link">
        <a href="./index.php">&larr; Back to Store</a>
      </div>
    </div>
  </main>

  <script>
    const loginForm = document.getElementById("login-form");
    const loginError = document.getElementById("login-error");

    loginForm.addEventListener("submit", function (event) {
      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value;
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      loginError.classList.add("admin-hidden");
      loginError.textContent = "";

      if (!emailPattern.test(email) || password.length === 0) {
        event.preventDefault();
        loginError.textContent = "Enter a valid email and password.";
        loginError.classList.remove("admin-hidden");
      }
    });
  </script>
  <?php require __DIR__ . "/../shared/footer.php"; ?>
</body>
</html>
