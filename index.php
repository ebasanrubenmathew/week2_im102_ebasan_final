<?php
include "config.php";


$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$where = [];

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $where[] = "(p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}

if (!empty($category)) {
    $category = (int)$category;
    $where[] = "p.category_id = $category";
}

$whereSQL = '';

if (!empty($where)) {
    $whereSQL = "WHERE " . implode(" AND ", $where);
}


$sql = "
SELECT
    p.id,
    p.name,
    p.description,
    p.price,
    p.stock,
    c.name AS category,
    s.name AS supplier
FROM products p
JOIN categories c ON p.category_id = c.id
JOIN suppliers s ON p.supplier_id = s.id
$whereSQL
ORDER BY p.id
";

$result = mysqli_query($conn, $sql);

/* SUMMARY CARDS */
$summary_sql = "
SELECT
    COUNT(*) AS total_products,
    SUM(COALESCE(stock, 0)) AS total_stock,
    SUM(COALESCE(price, 0) * COALESCE(stock, 0)) AS total_value,
    SUM(CASE WHEN COALESCE(stock, 0) < 20 THEN 1 ELSE 0 END) AS low_stock
FROM products p
$whereSQL
";

$summary = mysqli_fetch_assoc(mysqli_query($conn, $summary_sql));

/* CATEGORY LIST */
$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<h2>Product Inventory</h2>

<div class="top-actions">
    <a href="add.php" class="btn">+ Add Product</a>
    <a href="report.php" class="btn">View Reports</a>
</div>

<!-- FILTER FORM -->
<form method="GET" class="filter-form">

    <input type="text" name="search"
        placeholder="Search product..."
        value="<?php echo htmlspecialchars($search); ?>">

    <select name="category">
        <option value="">All Categories</option>

        <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
            <option value="<?php echo $cat['id']; ?>"
                <?php if ($category == $cat['id']) echo 'selected'; ?>>
                <?php echo $cat['name']; ?>
            </option>
        <?php } ?>
    </select>

    <button type="submit">Filter</button>

</form>
<div class="cards">

    <div class="card">
        <h3>Total Products</h3>
        <p><?php echo $summary['total_products'] ?? 0; ?></p>
    </div>

    <div class="card">
        <h3>Total Stock</h3>
        <p><?php echo $summary['total_stock'] ?? 0; ?></p>
    </div>

    <div class="card">
        <h3>Inventory Value</h3>
        <p>₱<?php echo number_format($summary['total_value'] ?? 0, 2); ?></p>
    </div>

    <div class="card">
        <h3>Low Stock</h3>
        <p><?php echo $summary['low_stock'] ?? 0; ?></p>
    </div>

</div>

<table class="product-table" border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Product</th>
        <th>Description</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Category</th>
        <th>Supplier</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

    <tr class="<?php echo ((int)$row['stock'] < 20) ? 'low-stock' : ''; ?>">

        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['description']); ?></td>
        <td>₱<?php echo number_format($row['price'], 2); ?></td>
        <td><?php echo $row['stock']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td><?php echo $row['supplier']; ?></td>

    
        <td>
<a class="btn-edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

<a class="btn-delete"
   href="delete.php?id=<?php echo $row['id']; ?>"
   onclick="return confirm('Are you sure you want to delete this product?');">
   Delete
</a>
        </td>

    </tr>

    <?php } ?>

</table>

</body>
</html>