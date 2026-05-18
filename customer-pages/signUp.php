<?php
require_once __DIR__ . "/../db.php";

// Student 6 - Signup page
// Converted from signUp.html to signUp.php

$message = "";
$error = "";

if (isset($_POST["signup"])) {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if ($name === "" || $email === "" || $password === "") {
        $error = "All fields are required.";
    } else {
        try {
            // Check if email already exists
            $checkSql = "SELECT * FROM users WHERE email = ?";
            $checkStmt = $pdo->prepare($checkSql);
            $checkStmt->execute([$email]);

            if ($checkStmt->rowCount() > 0) {
                $error = "This email is already registered.";
            } else {
                // Important:
                // Password is stored as plain text here because current loginUser()
                // compares plain text passwords. Later, the team can upgrade to password_hash().
                $sql = "INSERT INTO users (name, email, password)
                        VALUES (?, ?, ?)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([$name, $email, $password]);

                $message = "Account created successfully. You can now login.";
            }

        } catch (PDOException $e) {
            $error = "Signup failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - InstaKey</title>

  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/style.css">

  <script>
    function validateSignup() {
      let name = document.getElementById("name").value.trim();
      let email = document.getElementById("email").value.trim();
      let password = document.getElementById("password").value.trim();

      if (name === "") {
        alert("Name is required.");
        return false;
      }

      if (email === "") {
        alert("Email is required.");
        return false;
      }

      if (!email.includes("@")) {
        alert("Please enter a valid email address.");
        return false;
      }

      if (password === "") {
        alert("Password is required.");
        return false;
      }

      if (password.length < 6) {
        alert("Password must be at least 6 characters.");
        return false;
      }

      return true;
    }
  </script>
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

<main class="login-page">

  <section class="login-card">

    <div class="login-card-header">
      <h1 class="section-title">Create Account</h1>
      <p class="login-subtitle">Create a customer account to buy digital products.</p>
    </div>

    <?php if ($message !== ""): ?>
      <p style="color: green; margin-bottom: 1rem;">
        <?php echo htmlspecialchars($message); ?>
      </p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
      <p style="color: red; margin-bottom: 1rem;">
        <?php echo htmlspecialchars($error); ?>
      </p>
    <?php endif; ?>

    <form class="login-form" method="POST" action="signUp.php" onsubmit="return validateSignup();">

      <div class="login-field">
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" placeholder="Enter your full name">
      </div>

      <div class="login-field">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" placeholder="Enter your email">
      </div>

      <div class="login-field">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Enter your password">
      </div>

      <button type="submit" name="signup" class="login-submit-btn">
        Sign Up
      </button>

    </form>

    <div class="login-divider">
      <span>or</span>
    </div>

    <div class="login-signup-row">
      <span>Already have an account?</span>
      <a href="./login.php" class="login-signup-link">Login</a>
    </div>

    <p style="margin-top:1rem;text-align:center;">
      <a href="./index.php" style="text-decoration:none;">Back to Home</a>
    </p>

  </section>

</main>

</body>
</html>