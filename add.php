<?php
include "config.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $category = (int)$_POST['category'];
    $supplier = (int)$_POST['supplier'];

    if ($name && $description) {

        mysqli_query($conn, "
            INSERT INTO products (name, description, price, stock, category_id, supplier_id)
            VALUES ('$name', '$description', $price, $stock, $category, $supplier)
        ");

        header("Location: index.php");
        exit;
    }
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
$suppliers = mysqli_query($conn, "SELECT * FROM suppliers");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="form-container">

<h2>Add Product</h2>

<form method="POST">

    <div class="form-group">
        <label>Product Name</label>
        <input type="text" name="name" required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" required></textarea>
    </div>

    <div class="form-group">
        <label>Price</label>
        <input type="number" step="0.01" name="price" required>
    </div>

    <div class="form-group">
        <label>Stock</label>
        <input type="number" name="stock" required>
    </div>

    <div class="form-group">
        <label>Category</label>
        <select name="category" required>
            <?php while($c = mysqli_fetch_assoc($categories)) { ?>
                <option value="<?php echo $c['id']; ?>">
                    <?php echo $c['name']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="form-group">
        <label>Supplier</label>
        <select name="supplier" required>
            <?php while($s = mysqli_fetch_assoc($suppliers)) { ?>
                <option value="<?php echo $s['id']; ?>">
                    <?php echo $s['name']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <button class="form-btn" type="submit">Save Product</button>

</form>

<a class="back-link" href="index.php">← Back to Inventory</a>

</div>
</body>
</html>