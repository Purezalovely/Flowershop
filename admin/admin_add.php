<?php
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $badge = $_POST['badge'];

    $imgName = $_FILES['image1']['name'];
    $imgTmp = $_FILES['image1']['tmp_name'];
    $targetDir = 'uploads/';
    $targetFile = $targetDir . basename($imgName);

    // Ensure uploads directory exists
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    if (move_uploaded_file($imgTmp, $targetFile)) {
        $stmt = $conn->prepare("INSERT INTO flowers (name, description, price, image1, badge) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $name, $desc, $price, $targetFile, $badge);
        $stmt->execute();
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Failed to upload image.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="admin_style1.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">
            <span>Flower Admin</span>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="admin_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="invoice.php"><i class="fas fa-file-invoice"></i> Invoices</a></li>
                <li><a href="status.php"><i class="fas fa-clipboard-check"></i> Status</a></li>
                <li><a href="update.php"><i class="fas fa-sync-alt"></i> Update Orders</a></li>
                <li><a href="logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">
        <div class="form-container">
            <h2>Add New Product</h2>
            <form method="post" class="product-form" enctype="multipart/form-data">
            <form method="post" class="product-form" enctype="multipart/form-data">
    <label for="name">Product Name</label>
    <input type="text" id="name" name="name" placeholder="e.g. Red Roses" required>

    <label for="description">Product Description</label>
    <textarea id="description" name="description" placeholder="Write a short description..." rows="4" required></textarea>

    <label for="price">Price (₱)</label>
    <input type="number" id="price" name="price" placeholder="e.g. 199" required>

    <div class="image-upload">
    <input type="file" name="image1" id="image1" accept="image/*" required hidden>
    <label for="image1" class="custom-file-upload">
        <i class="fas fa-upload"></i> Insert Image
    </label>
    <span id="file-name">No file chosen</span>
    <p class="image-desc">Please upload a clear product image (JPEG, PNG, max 2MB).</p>
</div>

    <label for="badge">Badge (optional)</label>
    <input type="text" id="badge" name="badge" placeholder="e.g. Best Seller">

    <div class="form-buttons">
        <button type="submit">Add Product</button>
        <a href="admin_dashboard.php" class="cancel-btn">Cancel</a>
    </div>
</form>
    </main>
</body>
</html>
