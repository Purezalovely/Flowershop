<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

require 'db_connect.php';
$result = $conn->query("SELECT * FROM products");

function isActive($page) {
    return basename($_SERVER['PHP_SELF']) === $page ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

    <aside class="sidebar">
        <div class="logo">
            <span>Flower Admin</span>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="admin_dashboard.php" class="<?= isActive('admin_dashboard.php') ?>"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="status.php" class="<?= isActive('status.php') ?>"><i class="fas fa-clipboard-check"></i> Status</a></li>
                <li><a href="min_logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">
        <div class="top-bar">
            <h1>Dashboard</h1>
            <a href="admin_add.php" class="btn-primary"><i class="fas fa-plus"></i> Add Product</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td>₱<?= number_format($row['price'], 2) ?></td>
                        <td>
                            <img src="../images/<?= htmlspecialchars($row['image']) ?>" alt="Product" class="product-img">
                        </td>
                        <td class="action-cell">
                            <a href="admin_edit.php?id=<?= urlencode($row['id']) ?>" class="action-btn edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="admin_delete.php?id=<?= urlencode($row['id']) ?>" onclick="return confirm('Delete this product?')" class="action-btn delete">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>

