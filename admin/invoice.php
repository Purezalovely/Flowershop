<?php
require 'db_connect.php';
$order_id = $_GET['order_id'] ?? 0;

$sql = "SELECT * FROM orders WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?= $order_id ?></title>
    <link rel="stylesheet" href="status.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<a href="status.php" class="back-link">
    <i class="fas fa-arrow-left"></i> 
</a>
<?php if ($order): ?>
    <div class="invoice-box">
        <h2>Invoice #<?= $order['id'] ?></h2>
        <p><strong>Customer:</strong> <?= htmlspecialchars($order['fullname']) ?></p>
        <p><strong>Total:</strong> ₱<?= number_format($order['grand_total'], 2) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($order['status']) ?></p>
    </div>
<?php else: ?>
    <p>Order not found.</p>
<?php endif; ?>
</body>
</html>
