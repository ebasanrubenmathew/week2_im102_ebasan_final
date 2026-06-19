<?php
include "config.php";

$category_sql = "
SELECT c.name AS category,
       COUNT(p.id) AS products,
       SUM(COALESCE(p.stock, 0)) AS total_stock,
       SUM(COALESCE(p.price, 0) * COALESCE(p.stock, 0)) AS total_value,
       AVG(p.price) AS avg_price
FROM categories c
LEFT JOIN products p ON c.id = p.category_id
GROUP BY c.id, c.name
ORDER BY total_value DESC
";

$category_report = mysqli_query($conn, $category_sql);

$supplier_sql = "
SELECT s.name AS supplier,
       COUNT(p.id) AS products,
       SUM(p.stock) AS total_stock
FROM suppliers s
LEFT JOIN products p ON s.id = p.supplier_id
GROUP BY s.id, s.name
ORDER BY products DESC
";

$supplier_report = mysqli_query($conn, $supplier_sql);

$summary_sql = "
SELECT
    COUNT(*) AS total_products,
    SUM(COALESCE(stock, 0)) AS total_stock,
    SUM(COALESCE(price, 0) * COALESCE(stock, 0)) AS total_value
FROM products
";

$summary = mysqli_fetch_assoc(mysqli_query($conn, $summary_sql));

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inventory Reports</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<h2>Inventory Reports</h2>

<div class="top-actions">
    <a href="index.php" class="btn">← Back to Inventory</a>
</div>

<div class="report-summary">
    <div class="card">
        <h3>Total Products</h3>
        <p><?php echo $summary['total_products'] ?? 0; ?></p>
    </div>
    <div class="card">
        <h3>Total Stock</h3>
        <p><?php echo $summary['total_stock'] ?? 0; ?></p>
    </div>
    <div class="card">
        <h3>Total Value</h3>
        <p>₱<?php echo number_format($summary['total_value'] ?? 0, 2); ?></p>
    </div>
</div>

<div class="report-section">
    <h3>Category Breakdown</h3>
    <table class="report-table">
        <tr>
            <th>Category</th>
            <th>Products</th>
            <th>Total Stock</th>
            <th>Total Value</th>
            <th>Average Price</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($category_report)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['category']); ?></td>
            <td><?php echo $row['products']; ?></td>
            <td><?php echo $row['total_stock'] ?? 0; ?></td>
            <td>₱<?php echo number_format($row['total_value'] ?? 0, 2); ?></td>
            <td>₱<?php echo number_format($row['avg_price'] ?? 0, 2); ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<div class="report-section">
    <h3>Supplier Breakdown</h3>
    <table class="report-table">
        <tr>
            <th>Supplier</th>
            <th>Products</th>
            <th>Total Stock</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($supplier_report)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['supplier']); ?></td>
            <td><?php echo $row['products']; ?></td>
            <td><?php echo $row['total_stock'] ?? 0; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
