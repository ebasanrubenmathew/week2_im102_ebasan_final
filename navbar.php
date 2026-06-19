<?php
$activePage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <a href="index.php" class="<?php echo $activePage === 'index.php' ? 'active' : ''; ?>">Products</a>
    <a href="report.php" class="<?php echo $activePage === 'report.php' ? 'active' : ''; ?>">Reports</a>
    <a href="add.php" class="<?php echo $activePage === 'add.php' ? 'active' : ''; ?>">Add Product</a>
</nav>
