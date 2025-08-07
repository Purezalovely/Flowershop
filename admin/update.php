<?php
require 'db_connect.php';
$order_id = $_GET['order_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    header("Location: status.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Order #<?= $order_id ?></title>
    <link rel="stylesheet" href="status.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<a href="status.php" class="back-link">
    <i class="fas fa-arrow-left"></i> 
</a>
    <?php if ($order): ?>
    <h2>Update Order #<?= $order['id'] ?></h2>
    <form method="post">
        <label for="status">Status:</label>
        <select name="status" id="status">
            <option value="Pending" <?= $order['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Processing" <?= $order['status'] == 'Processing' ? 'selected' : '' ?>>Processing</option>
            <option value="Delivered" <?= $order['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
        </select>
        <button type="submit">Update</button>
    </form>
    <?php else: ?>
    <p>Order not found.</p>
    <?php endif; ?>
</body>
</html>
