<?php
require 'db_connect.php';

// Fetch all orders
$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Status</title>
    <link rel="stylesheet" href="status.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<a href="admin_dashboard.php" class="back-link">
    <i class="fas fa-arrow-left"></i> 
</a>
    <h2>Order Status List</h2>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($order = $result->fetch_assoc()): ?>
            <tr>
    <td data-label="Order ID"><?= $order['id'] ?></td>
    <td data-label="Customer"><?= $order['fullname'] ?></td>
    <td data-label="Status"><?= $order['status'] ?></td>
    <td data-label="Action">
        <a href="update.php?order_id=<?= $order['id'] ?>">Update</a> | 
        <a href="invoice.php?order_id=<?= $order['id'] ?>">Invoice</a>
    </td>
</tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
