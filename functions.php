<?php

require_once __DIR__ . "/db.php";
// Get all products for home page
function getAllProducts()
{
    global $pdo;

    $sql = "SELECT products.*, categories.category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            ORDER BY products.product_id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get one product by ID for product.php
function getProductById($id)
{
    global $pdo;

    $sql = "SELECT products.*, categories.category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            WHERE products.product_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Search products by keyword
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
               OR categories.category_name LIKE ?";

    $searchTerm = "%" . $keyword . "%";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get products by category
function getProductsByCategory($categoryId)
{
    global $pdo;

    $sql = "SELECT products.*, categories.category_name
            FROM products
            LEFT JOIN categories ON products.category_id = categories.category_id
            WHERE products.category_id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$categoryId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Login normal user
function loginUser($email, $password)
{
    global $pdo;

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $password === $user["password"]) {
        return $user;
    }

    return false;
}

// Login admin
function loginAdmin($email, $password)
{
    global $pdo;

    $sql = "SELECT * FROM admins WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && $password === $admin["password"]) {
        return $admin;
    }

    return false;
}

// Create order and order items
function createOrder($userId, $cart)
{
    global $pdo;

    try {
        $pdo->beginTransaction();

        $totalPrice = 0;

        foreach ($cart as $productId => $item) {
            $stmt = $pdo->prepare("SELECT stock FROM products WHERE product_id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                throw new Exception("Product not found.");
            }

            if ($product["stock"] < $item["quantity"]) {
                throw new Exception("Not enough stock for product ID: " . $productId);
            }

            $totalPrice += $item["price"] * $item["quantity"];
        }

        $sql = "INSERT INTO orders (user_id, total_price, status)
                VALUES (?, ?, 'Completed')";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId, $totalPrice]);

        $orderId = $pdo->lastInsertId();

        foreach ($cart as $productId => $item) {
            $sql = "INSERT INTO order_items (order_id, product_id, quantity, unit_price)
                    VALUES (?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $orderId,
                $productId,
                $item["quantity"],
                $item["price"]
            ]);

            $sql = "UPDATE products
                    SET stock = stock - ?
                    WHERE product_id = ?";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $item["quantity"],
                $productId
            ]);
        }

        $pdo->commit();

        return $orderId;

    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
} ?>