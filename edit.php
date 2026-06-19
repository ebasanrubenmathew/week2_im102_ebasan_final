<?php
include "config.php";

if (!isset($_GET['id'])) {
    die("No product ID provided.");
}

$id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category = (int)$_POST['category'];
    $supplier = (int)$_POST['supplier'];

    mysqli_query($conn, "
        UPDATE products SET
            name='$name',
            description='$description',
            price=$price,
            stock=$stock,
            category_id=$category,
            supplier_id=$supplier
        WHERE id=$id
    ");

    header("Location: index.php");
    exit;
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
$suppliers = mysqli_query($conn, "SELECT * FROM suppliers");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="form-container">

<h2>Edit Product</h2>

<form method="POST">

    <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name"
            value="<?php echo htmlspecialchars($product['name']); ?>"
            required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
    </div>

    <div class="form-group">
        <label>Price</label>
        <input type="number" step="0.01" name="price"
            value="<?php echo $product['price']; ?>"
            required>
    </div>

    <div class="form-group">
        <label>Stock</label>
        <input type="number" name="stock"
            value="<?php echo $product['stock']; ?>"
            required>
    </div>

    <div class="form-group">
        <label>Category</label>
        <select name="category">
            <?php while($c = mysqli_fetch_assoc($categories)) { ?>
                <option value="<?php echo $c['id']; ?>"
                    <?php if($c['id'] == $product['category_id']) echo 'selected'; ?>>
                    <?php echo $c['name']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="form-group">
        <label>Supplier</label>
        <select name="supplier">
            <?php while($s = mysqli_fetch_assoc($suppliers)) { ?>
                <option value="<?php echo $s['id']; ?>"
                    <?php if($s['id'] == $product['supplier_id']) echo 'selected'; ?>>
                    <?php echo $s['name']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <button class="form-btn" type="submit">Update Product</button>

</form>

<a class="back-link" href="index.php">← Back to Inventory</a>

</div>
</body>
</html>