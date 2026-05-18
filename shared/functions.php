<?php
require_once __DIR__ . "/db.php";

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function cleanInput($value)
{
    return trim(strip_tags((string) $value));
}

function ensureSessionStarted()
{
    if (session_status() === PHP_SESSION_NONE) {
        $sessionPath = __DIR__ . "/../var/sessions";
        if (!is_dir($sessionPath)) {
            mkdir($sessionPath, 0777, true);
        }
        if (is_dir($sessionPath) && is_writable($sessionPath)) {
            session_save_path($sessionPath);
        }
        session_start();
    }
}

function cartItems()
{
    ensureSessionStarted();
    return $_SESSION["cart"] ?? [];
}

function cartCount()
{
    $count = 0;
    foreach (cartItems() as $item) {
        $count += (int) ($item["quantity"] ?? 0);
    }
    return $count;
}

function cartTotal()
{
    $total = 0.0;
    foreach (cartItems() as $item) {
        $total += (float) ($item["price"] ?? 0) * (int) ($item["quantity"] ?? 0);
    }
    return $total;
}

function getAllProducts()
{
    global $pdo;

    $sql = "SELECT products.*, categories.category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            ORDER BY products.product_id DESC";

    return $pdo->query($sql)->fetchAll();
}

function getProductById($id)
{
    global $pdo;

    $sql = "SELECT products.*, categories.category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            WHERE products.product_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([(int) $id]);
    return $stmt->fetch();
}

function searchProducts($keyword)
{
    global $pdo;

    $sql = "SELECT products.*, categories.category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            WHERE products.name LIKE ?
               OR products.description LIKE ?
               OR products.platform LIKE ?
               OR products.region LIKE ?
               OR categories.category_name LIKE ?
            ORDER BY products.product_id DESC";

    $searchTerm = "%" . $keyword . "%";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
    return $stmt->fetchAll();
}

function getProductsByCategory($categoryId)
{
    global $pdo;

    $sql = "SELECT products.*, categories.category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            WHERE products.category_id = ?
            ORDER BY products.product_id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([(int) $categoryId]);
    return $stmt->fetchAll();
}

function getProductsByCategoryName($categoryName)
{
    global $pdo;

    $sql = "SELECT products.*, categories.category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            WHERE categories.category_name = ?
            ORDER BY products.product_id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$categoryName]);
    return $stmt->fetchAll();
}

function getCategories()
{
    global $pdo;

    return $pdo->query("SELECT category_id, category_name FROM categories ORDER BY category_name")->fetchAll();
}

function getUserById($userId)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([(int) $userId]);
    return $stmt->fetch();
}

function getUserByEmail($email)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function loginUser($email, $password)
{
    $user = getUserByEmail($email);
    if ($user && hash_equals((string) $user["password"], (string) $password)) {
        return $user;
    }
    return false;
}

function loginAdmin($email, $password)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && hash_equals((string) $admin["password"], (string) $password)) {
        return $admin;
    }
    return false;
}

function createUser($name, $email, $password)
{
    global $pdo;

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $password]);
    return (int) $pdo->lastInsertId();
}

function requireAdmin()
{
    ensureSessionStarted();
    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
        header("Location: ../customer-pages/login.php");
        exit;
    }
}

function productDataFromPost()
{
    $categoryId = cleanInput($_POST["category_id"] ?? "");

    return [
        "name" => cleanInput($_POST["name"] ?? ""),
        "description" => cleanInput($_POST["description"] ?? ""),
        "price" => cleanInput($_POST["price"] ?? ""),
        "stock" => cleanInput($_POST["stock"] ?? ""),
        "platform" => cleanInput($_POST["platform"] ?? ""),
        "region" => cleanInput($_POST["region"] ?? ""),
        "category_id" => $categoryId === "" ? null : (int) $categoryId,
    ];
}

function validateProductData($data)
{
    $errors = [];

    if ($data["name"] === "") {
        $errors[] = "Product name is required.";
    }
    if ($data["price"] === "" || !is_numeric($data["price"]) || (float) $data["price"] < 0) {
        $errors[] = "Price must be a valid number.";
    }
    if ($data["stock"] === "" || filter_var($data["stock"], FILTER_VALIDATE_INT) === false || (int) $data["stock"] < 0) {
        $errors[] = "Stock must be a valid whole number.";
    }
    if ($data["category_id"] !== null && $data["category_id"] <= 0) {
        $errors[] = "Choose a valid category.";
    }

    return $errors;
}

function saveProductImage($fieldName, $oldImage = "")
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]["error"] === UPLOAD_ERR_NO_FILE) {
        return $oldImage;
    }
    if ($_FILES[$fieldName]["error"] !== UPLOAD_ERR_OK) {
        throw new Exception("Image upload failed.");
    }

    $allowedExtensions = ["jpg", "jpeg", "png", "gif", "webp"];
    $extension = strtolower(pathinfo($_FILES[$fieldName]["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions, true)) {
        throw new Exception("Image must be JPG, PNG, GIF, or WEBP.");
    }
    if ($_FILES[$fieldName]["size"] > 5 * 1024 * 1024) {
        throw new Exception("Image size must be 5MB or less.");
    }

    $directory = __DIR__ . "/../images/";
    $fileName = uniqid("product_", true) . "." . $extension;
    $target = $directory . $fileName;

    if (!move_uploaded_file($_FILES[$fieldName]["tmp_name"], $target)) {
        throw new Exception("Could not save uploaded image.");
    }

    return $fileName;
}

function createOrder($userId, $cart)
{
    global $pdo;

    try {
        $pdo->beginTransaction();

        $totalPrice = 0.0;
        $validatedItems = [];

        foreach ($cart as $productId => $item) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ? FOR UPDATE");
            $stmt->execute([(int) $productId]);
            $product = $stmt->fetch();

            if (!$product) {
                throw new Exception("Product not found.");
            }

            $quantity = (int) ($item["quantity"] ?? 0);
            if ($quantity < 1 || (int) $product["stock"] < $quantity) {
                throw new Exception("Not enough stock for " . $product["name"] . ".");
            }

            $price = (float) $product["price"];
            $totalPrice += $price * $quantity;
            $validatedItems[(int) $productId] = [
                "quantity" => $quantity,
                "price" => $price,
                "name" => $product["name"],
                "image" => $product["image"],
            ];
        }

        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'Completed')");
        $stmt->execute([$userId, $totalPrice]);
        $orderId = (int) $pdo->lastInsertId();

        foreach ($validatedItems as $productId => $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$orderId, $productId, $item["quantity"], $item["price"]]);

            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");
            $stmt->execute([$item["quantity"], $productId]);
        }

        $pdo->commit();
        return [
            "order_id" => $orderId,
            "items" => $validatedItems,
            "total" => $totalPrice,
        ];
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return false;
    }
}
