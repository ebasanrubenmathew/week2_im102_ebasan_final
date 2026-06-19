<?php
include "config.php";

if (!isset($_GET['id']) && !isset($_POST['id'])) {
    die("No product ID provided.");
}

$id = (int)($_POST['id'] ?? $_GET['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header("Location: index.php");
    exit;
}

$product_sql = "SELECT p.*, c.name AS category, s.name AS supplier
FROM products p
JOIN categories c ON p.category_id = c.id
JOIN suppliers s ON p.supplier_id = s.id
WHERE p.id = $id";

$result = mysqli_query($conn, $product_sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delete Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<h2>Delete Product</h2>

<div class="form-container">
    <p>Please confirm that you want to permanently delete this product.</p>

    <table>
        <tr><th>Product Name</th><td><?php echo htmlspecialchars($product['name']); ?></td></tr>
        <tr><th>Category</th><td><?php echo htmlspecialchars($product['category']); ?></td></tr>
        <tr><th>Supplier</th><td><?php echo htmlspecialchars($product['supplier']); ?></td></tr>
        <tr><th>Price</th><td>₱<?php echo number_format($product['price'], 2); ?></td></tr>
        <tr><th>Stock</th><td><?php echo $product['stock']; ?></td></tr>
        <tr><th>Description</th><td><?php echo htmlspecialchars($product['description']); ?></td></tr>
    </table>

    <form method="POST" class="confirm-actions">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <button class="form-btn delete" type="submit">Yes, Delete</button>
        <a class="back-link" href="index.php">Cancel</a>
    </form>
</div>
</body>
</html>
