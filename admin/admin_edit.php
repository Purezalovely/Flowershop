<?php
require 'db_connect.php';
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $img = $_POST['image1'];
    $badge = $_POST['badge'];

    $stmt = $conn->prepare("UPDATE flowers SET name=?, description=?, price=?, image1=?, badge=? WHERE id=?");
    $stmt->bind_param("ssissi", $name, $desc, $price, $img, $badge, $id);
    $stmt->execute();
    header("Location: admin_dashboard.php");
}

$result = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <h2>Edit Product</h2>
    <a href="admin_dashboard.php" class="back-arrow"><i class=""></i> Back</a>
    <form method="post">
        <input type="text" name="name" value="<?= $product['name'] ?>" required>
        <textarea name="description" required><?= $product['description'] ?></textarea>
        <input type="number" name="price" value="<?= $product['price'] ?>" required>
        <input type="text" name="image" value="<?= $product['image'] ?>" required>
        <input type="text" name="badge" value="<?= $product['badge'] ?>">
        <button type="submit">Update Product</button>
    </form>
</body>
</html>
