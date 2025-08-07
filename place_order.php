<?php
session_start();
include('admin/db_connect.php');

if (!isset($_SESSION['user_id'])) {
    exit("You must be logged in to place an order.");
}

$user_id = $_SESSION['user_id'];

$fullname = $_POST['fullname'] ?? '';
$address = $_POST['address'] ?? '';
$phone = $_POST['phone'] ?? '';
$delivery_method = $_POST['delivery_method'] ?? '';
$delivery_fee = floatval($_POST['delivery_fee'] ?? 0);
$delivery_date = $_POST['delivery_date'] ?? null;
$payment_method = $_POST['payment_method'] ?? '';
$subtotal = floatval($_POST['subtotal'] ?? 0);
$grand_total = floatval($_POST['grand_total'] ?? 0);
$status = 'Pending';

function formatPrice($amount) {
    return "₱" . number_format($amount, 2);
}

$showConfirmation = false;

$sql = "INSERT INTO orders (
    fullname, address, phone, delivery_method, delivery_fee,
    delivery_date, payment_method, subtotal, grand_total, status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "sssssddsss",
    $fullname,
    $address,
    $phone,
    $delivery_method,
    $delivery_fee,
    $delivery_date,
    $payment_method,
    $subtotal,
    $grand_total,
    $status
);

if ($stmt->execute()) {
    $showConfirmation = true;
    $_SESSION['cart'] = []; // Clear cart
} else {
    echo "Error placing order: " . $stmt->error;
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="order_confirmation.css">
    <link rel="icon" href="images/floweshop-modified.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php if ($showConfirmation): ?>
        <div class="confirmation-box">
            <h1>Thank You for Your Order!</h1>
            <p><strong>Name:</strong> <?= htmlspecialchars($fullname) ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($address) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($phone) ?></p>
            <p><strong>Delivery Method:</strong> <?= htmlspecialchars($delivery_method) ?></p>
            <p><strong>Delivery Date:</strong> <?= htmlspecialchars($delivery_date) ?></p>
            <p><strong>Payment:</strong> <?= htmlspecialchars($payment_method) ?></p>
            <p><strong>Subtotal:</strong> <?= formatPrice($subtotal) ?></p>
            <p><strong>Delivery Fee:</strong> <?= formatPrice($delivery_fee) ?></p>
            <h2>Grand Total: <?= formatPrice($grand_total) ?></h2>

            <a href="Home.php" class="back-to-shop">
                <i class="fas fa-arrow-left"></i> Back to Shop
            </a>
        </div>
    <?php endif; ?>
</body>
</html>
