<?php
require_once __DIR__ . "/../shared/functions.php";
ensureSessionStarted();

$message = "";
$error = "";
$name = "";
$email = "";

if (isset($_POST["signup"])) {

    $name = cleanInput($_POST["name"] ?? "");
    $email = cleanInput($_POST["email"] ?? "");
    $password = trim((string) ($_POST["password"] ?? ""));

    if ($name === "" || $email === "" || $password === "") {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        try {
            if (getUserByEmail($email)) {
                $error = "This email is already registered.";
            } else {
                createUser($name, $email, $password);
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
<?php include __DIR__ . "/../shared/header.php"; ?>
<?php include __DIR__ . "/../shared/nav.php"; ?>

<main class="login-page">

  <section class="login-card">

    <div class="login-card-header">
      <h1 class="section-title">Create Account</h1>
      <p class="login-subtitle">Create a customer account to buy digital products.</p>
    </div>

    <?php if ($message !== ""): ?>
      <p style="color: green; margin-bottom: 1rem;">
        <?= h($message) ?>
      </p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
      <p style="color: red; margin-bottom: 1rem;">
        <?= h($error) ?>
      </p>
    <?php endif; ?>

    <form class="login-form" method="POST" action="signUp.php" onsubmit="return validateSignup();">

      <div class="login-field">
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" value="<?= h($name) ?>" placeholder="Enter your full name">
      </div>

      <div class="login-field">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?= h($email) ?>" placeholder="Enter your email">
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
<?php include __DIR__ . "/../shared/footer.php"; ?>
</body>
</html>
