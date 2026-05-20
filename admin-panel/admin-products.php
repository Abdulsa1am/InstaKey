<?php
session_start();
require_once "../shared/functions.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../customer-pages/login.php");
    exit;
}

function getCategories()
{
    global $pdo;

    $stmt = $pdo->query("SELECT category_id, category_name FROM categories ORDER BY category_name");
    return $stmt->fetchAll();
}

function getProductById($productId)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = :product_id");
    $stmt->execute(["product_id" => $productId]);
    return $stmt->fetch();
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
        "category_id" => $categoryId === "" ? null : (int) $categoryId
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

$message = cleanInput($_GET["message"] ?? "");
$error = "";
$selectedProduct = null;

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action = $_POST["action"] ?? "";

        if ($action === "add") {
            $data = productDataFromPost();
            $errors = validateProductData($data);

            if (!isset($_FILES["image"]) || $_FILES["image"]["error"] === UPLOAD_ERR_NO_FILE) {
                $errors[] = "Product image is required.";
            }

            if ($errors) {
                throw new Exception(implode(" ", $errors));
            }

            $image = saveProductImage("image");

            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock, image, platform, region, category_id) VALUES (:name, :description, :price, :stock, :image, :platform, :region, :category_id)");
            $stmt->execute([
                "name" => $data["name"],
                "description" => $data["description"],
                "price" => $data["price"],
                "stock" => $data["stock"],
                "image" => $image,
                "platform" => $data["platform"],
                "region" => $data["region"],
                "category_id" => $data["category_id"]
            ]);

            header("Location: admin-products.php?message=Product added successfully");
            exit;
        }

        if ($action === "update") {
            $productId = (int) ($_POST["product_id"] ?? 0);
            $existingProduct = $productId > 0 ? getProductById($productId) : false;

            if (!$existingProduct) {
                throw new Exception("Product was not found.");
            }

            $data = productDataFromPost();
            $errors = validateProductData($data);

            if ($errors) {
                throw new Exception(implode(" ", $errors));
            }

            $image = saveProductImage("image", $existingProduct["image"]);

            $stmt = $pdo->prepare("UPDATE products SET name = :name, description = :description, price = :price, stock = :stock, image = :image, platform = :platform, region = :region, category_id = :category_id WHERE product_id = :product_id");
            $stmt->execute([
                "name" => $data["name"],
                "description" => $data["description"],
                "price" => $data["price"],
                "stock" => $data["stock"],
                "image" => $image,
                "platform" => $data["platform"],
                "region" => $data["region"],
                "category_id" => $data["category_id"],
                "product_id" => $productId
            ]);

            header("Location: admin-products.php?edit=" . $productId . "&message=Product updated successfully");
            exit;
        }

        if ($action === "delete") {
            $productId = (int) ($_POST["product_id"] ?? 0);

            if ($productId <= 0) {
                throw new Exception("Choose a valid product to delete.");
            }

            $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = :product_id");
            $stmt->execute(["product_id" => $productId]);

            header("Location: admin-products.php?message=Product deleted successfully");
            exit;
        }
    }
} catch (Exception $exception) {
    $error = $exception->getMessage();
}

$categories = getCategories();
$editId = (int) ($_GET["edit"] ?? 0);

if ($editId > 0) {
    $selectedProduct = getProductById($editId);
}

$search = cleanInput($_GET["search"] ?? "");

if ($search !== "") {
    $stmt = $pdo->prepare("SELECT p.*, c.category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id WHERE p.name LIKE :search OR CAST(p.product_id AS CHAR) = :product_id ORDER BY p.product_id DESC");
    $stmt->execute([
        "search" => "%" . $search . "%",
        "product_id" => $search
    ]);
} else {
    $stmt = $pdo->query("SELECT p.*, c.category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY p.product_id DESC LIMIT 50");
}

$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>InstaKey Admin Manage Products</title>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../styles/style.css">
  <link rel="stylesheet" href="../styles/admin.css">
</head>
<body>
  <header class="admin-topbar">
    <a href="../customer-pages/index.php" class="admin-brand">INSTA <span>KEY</span></a>

    <div class="admin-topbar-right">
      <div class="admin-name">Admin: <?= h($_SESSION["name"] ?? "Admin") ?></div>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>
  </header>

  <main class="admin-page">
    <div class="admin-page-header">
      <h1 class="admin-page-title">Manage Products</h1>
      <p class="admin-page-subtitle">Add, search, modify, and delete products from the admin dashboard.</p>
    </div>

    <?php if ($message !== ""): ?>
      <div class="admin-alert admin-alert-success"><?= h($message) ?></div>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
      <div class="admin-alert admin-alert-error"><?= h($error) ?></div>
    <?php endif; ?>

    <div id="client-error" class="admin-alert admin-alert-error admin-hidden"></div>

    <div class="admin-grid">
      <section class="admin-card">
        <h2 class="admin-card-title">Add Product</h2>

        <form id="add-product-form" class="admin-form product-form" method="POST" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="action" value="add">

          <div class="admin-row">
            <div class="admin-field">
              <label for="add-name">Product Name</label>
              <input type="text" id="add-name" name="name" placeholder="Enter product name" required>
            </div>

            <div class="admin-field">
              <label for="add-category">Category</label>
              <select id="add-category" name="category_id">
                <option value="">Select category</option>
                <?php foreach ($categories as $category): ?>
                  <option value="<?= h($category["category_id"]) ?>"><?= h($category["category_name"]) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="admin-row">
            <div class="admin-field">
              <label for="add-price">Price</label>
              <input type="number" id="add-price" name="price" min="0" step="0.01" placeholder="0.00" required>
            </div>

            <div class="admin-field">
              <label for="add-stock">Stock</label>
              <input type="number" id="add-stock" name="stock" min="0" step="1" placeholder="0" required>
            </div>
          </div>

          <div class="admin-row">
            <div class="admin-field">
              <label for="add-platform">Platform</label>
              <input type="text" id="add-platform" name="platform" placeholder="PC, PlayStation, Xbox">
            </div>

            <div class="admin-field">
              <label for="add-region">Region</label>
              <input type="text" id="add-region" name="region" placeholder="Global, US, EU">
            </div>
          </div>

          <div class="admin-field">
            <label for="add-description">Description</label>
            <textarea id="add-description" name="description" placeholder="Enter product description"></textarea>
          </div>

          <div class="admin-field">
            <label for="product-image">Upload Image</label>
            <input type="file" id="product-image" name="image" accept=".jpg,.jpeg,.png,.gif,.webp" required>
          </div>

          <button type="submit" class="admin-main-btn">Add Product</button>
        </form>
      </section>

      <section class="admin-card">
        <h2 class="admin-card-title">Search Product</h2>

        <form id="search-form" class="admin-form" method="GET" action="admin-products.php" novalidate>
          <div class="admin-field">
            <label for="search-product">Search by Product Name or ID</label>
            <input type="text" id="search-product" name="search" value="<?= h($search) ?>" placeholder="Search for a product">
          </div>

          <div class="admin-actions">
            <button type="submit" class="admin-secondary-btn">Search Product</button>
            <a href="admin-products.php" class="admin-link-btn">Clear</a>
          </div>
        </form>

        <div class="admin-muted admin-spaced">
          Showing <?= count($products) ?> product<?= count($products) === 1 ? "" : "s" ?><?= $search !== "" ? " for \"" . h($search) . "\"" : "" ?>.
        </div>
      </section>

      <section class="admin-card">
        <h2 class="admin-card-title">Modify Product</h2>

        <?php if ($selectedProduct): ?>
          <form id="modify-form" class="admin-form product-form" method="POST" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="product_id" value="<?= h($selectedProduct["product_id"]) ?>">

            <div class="admin-row">
              <div class="admin-field">
                <label for="modify-name">Product Name</label>
                <input type="text" id="modify-name" name="name" value="<?= h($selectedProduct["name"]) ?>" required>
              </div>

              <div class="admin-field">
                <label for="modify-category">Category</label>
                <select id="modify-category" name="category_id">
                  <option value="">Select category</option>
                  <?php foreach ($categories as $category): ?>
                    <option value="<?= h($category["category_id"]) ?>" <?= (string) $selectedProduct["category_id"] === (string) $category["category_id"] ? "selected" : "" ?>><?= h($category["category_name"]) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="admin-row">
              <div class="admin-field">
                <label for="modify-price">Price</label>
                <input type="number" id="modify-price" name="price" min="0" step="0.01" value="<?= h($selectedProduct["price"]) ?>" required>
              </div>

              <div class="admin-field">
                <label for="modify-stock">Stock</label>
                <input type="number" id="modify-stock" name="stock" min="0" step="1" value="<?= h($selectedProduct["stock"]) ?>" required>
              </div>
            </div>

            <div class="admin-row">
              <div class="admin-field">
                <label for="modify-platform">Platform</label>
                <input type="text" id="modify-platform" name="platform" value="<?= h($selectedProduct["platform"]) ?>">
              </div>

              <div class="admin-field">
                <label for="modify-region">Region</label>
                <input type="text" id="modify-region" name="region" value="<?= h($selectedProduct["region"]) ?>">
              </div>
            </div>

            <div class="admin-field">
              <label for="modify-description">Description</label>
              <textarea id="modify-description" name="description"><?= h($selectedProduct["description"]) ?></textarea>
            </div>

            <div class="admin-field">
              <label for="modify-image">Upload New Image</label>
              <input type="file" id="modify-image" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">
            </div>

            <div class="admin-actions">
              <button type="submit" class="admin-main-btn">Update Product</button>
            </div>
          </form>
        <?php else: ?>
          <p class="admin-muted">Choose Edit from the products table to load a product here.</p>
        <?php endif; ?>
      </section>

      <section class="admin-card">
        <h2 class="admin-card-title">Delete Product</h2>

        <?php if ($selectedProduct): ?>
          <p class="admin-muted admin-bottom-spaced">Delete <?= h($selectedProduct["name"]) ?> from the catalog.</p>
          <form id="delete-form" method="POST" action="admin-products.php">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="product_id" value="<?= h($selectedProduct["product_id"]) ?>">
            <button type="submit" class="admin-danger-btn">Delete Product</button>
          </form>
        <?php else: ?>
          <p class="admin-muted">Choose a product from the table before deleting.</p>
        <?php endif; ?>
      </section>

      <section class="admin-card admin-card-wide">
        <h2 class="admin-card-title">Products</h2>

        <div class="admin-table-wrap">
          <table class="admin-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Platform</th>
                <th>Region</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($products): ?>
                <?php foreach ($products as $product): ?>
                  <tr>
                    <td><strong><?= h($product["product_id"]) ?></strong></td>
                    <td>
                      <?php if ($product["image"] !== ""): ?>
                        <img class="admin-product-img" src="../images/<?= h($product["image"]) ?>" alt="<?= h($product["name"]) ?>">
                      <?php else: ?>
                        <span>No image</span>
                      <?php endif; ?>
                    </td>
                    <td><strong><?= h($product["name"]) ?></strong></td>
                    <td><?= h($product["category_name"] ?? "No category") ?></td>
                    <td><?= h(number_format((float) $product["price"], 2)) ?></td>
                    <td><?= h($product["stock"]) ?></td>
                    <td><?= h($product["platform"]) ?></td>
                    <td><?= h($product["region"]) ?></td>
                    <td>
                      <div class="admin-actions">
                        <a href="admin-products.php?edit=<?= h($product["product_id"]) ?>" class="admin-link-btn">Edit</a>
                        <form class="admin-inline-form delete-row-form" method="POST" action="admin-products.php">
                          <input type="hidden" name="action" value="delete">
                          <input type="hidden" name="product_id" value="<?= h($product["product_id"]) ?>">
                          <button type="submit" class="admin-danger-btn">Delete</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="9">No products found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </main>

  <script>
    const clientError = document.getElementById("client-error");
    const productForms = document.querySelectorAll(".product-form");
    const deleteForms = document.querySelectorAll("#delete-form, .delete-row-form");

    function showClientError(message) {
      clientError.textContent = message;
      clientError.classList.remove("admin-hidden");
      window.scrollTo({ top: 0, behavior: "smooth" });
    }

    productForms.forEach(function (form) {
      form.addEventListener("submit", function (event) {
        const name = form.querySelector("[name='name']").value.trim();
        const price = Number(form.querySelector("[name='price']").value);
        const stock = Number(form.querySelector("[name='stock']").value);
        const fileInput = form.querySelector("[name='image']");

        clientError.classList.add("admin-hidden");
        clientError.textContent = "";

        if (name === "") {
          event.preventDefault();
          showClientError("Product name is required.");
          return;
        }

        if (!Number.isFinite(price) || price < 0) {
          event.preventDefault();
          showClientError("Price must be a valid number.");
          return;
        }

        if (!Number.isInteger(stock) || stock < 0) {
          event.preventDefault();
          showClientError("Stock must be a valid whole number.");
          return;
        }

        if (form.id === "add-product-form" && fileInput.files.length === 0) {
          event.preventDefault();
          showClientError("Product image is required.");
          return;
        }

        if (fileInput.files.length > 0 && fileInput.files[0].size > 5 * 1024 * 1024) {
          event.preventDefault();
          showClientError("Image size must be 5MB or less.");
        }
      });
    });

    deleteForms.forEach(function (form) {
      form.addEventListener("submit", function (event) {
        if (!confirm("Delete this product?")) {
          event.preventDefault();
        }
      });
    });
  </script>
</body>
</html>
