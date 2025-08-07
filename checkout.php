<?php
session_start();
$cart = $_SESSION['cart'] ?? [];

function formatPrice($amount) {
    return "₱" . number_format($amount, 2);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="checkout.css">
    <link rel="icon" href="images/floweshop-modified.png" type="image/x-icon">
</head>
<body>

<!-- Header Section -->
<header>
    <img src="images/floweshop-modified.png" alt="FlowerShop Logo" style="width: 150px; height: auto;">
    <nav class="navbar"></nav>
    <h1>Checkout</h1>
</header>

<form action="place_order.php" method="post">
    <a href="Home.php" class="back-link"><i class="fas fa-arrow-left"></i></a>
    <div class="container">
        <!-- Shipping Address -->
        <section class="section">
            <h2>Shipping Address</h2>
            <label>Full Name:<input type="text" name="fullname" required></label>
            <label>Phone Number:<input type="tel" name="phone" required></label>
            <label>Address:<textarea name="address" required></textarea></label>
        </section>

        <!-- Delivery Method -->
        <section class="section">
            <h2>Delivery Method</h2>
            <select name="delivery_method" required onchange="updateTotals(this)">
                <option value="250">Same Day Delivery (₱250)</option>
                <option value="150">Next Day Delivery (₱150)</option>
                <option value="0">Store Pickup (Free)</option>
            </select>
        </section>

        <!-- Delivery Date -->
        <section class="section">
            <h2>Delivery Date</h2>
            <input type="date" name="delivery_date" required>
        </section>

        <!-- Payment Option -->
        <section class="section">
            <h2>Payment Method</h2>
            <label><input type="radio" name="payment_method" value="Cash on Delivery" checked> Cash on Delivery</label>
        </section>

        <!-- Order Summary -->
        <section class="section">
            <h2>Order Summary</h2>
            <?php if (!empty($cart)): ?>
                <table>
                    <tr><th>Product</th><th>Qty</th><th>Subtotal</th></tr>
                    <?php $subtotal = 0; ?>
                    <?php foreach ($cart as $item): ?>
                        <?php $item_total = $item['total_price']; $subtotal += $item_total; ?>
                        <tr>
                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= formatPrice($item_total) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="total">
                        <td colspan="2">Subtotal:</td>
                        <td><?= formatPrice($subtotal) ?></td>
                    </tr>
                </table>
                <!-- Hidden Fields -->
                <input type="hidden" name="subtotal" value="<?= $subtotal ?>">
                <input type="hidden" name="delivery_fee" id="delivery_fee" value="250">
                <input type="hidden" name="grand_total" id="grand_total" value="<?= $subtotal + 250 ?>">
            <?php else: ?>
                <p>Your cart is empty.</p>
            <?php endif; ?>
        </section>

        <?php if (!empty($cart)): ?>
            <button type="submit" class="btn">Place Order</button>
        <?php endif; ?>
    </div>
</form>

<script>
function updateTotals(select) {
    const deliveryFee = parseFloat(select.value);
    const baseTotal = <?= $subtotal ?>;
    const newGrandTotal = baseTotal + deliveryFee;

    document.getElementById('delivery_fee').value = deliveryFee.toFixed(2);
    document.getElementById('grand_total').value = newGrandTotal.toFixed(2);
}
</script>

</body>
</html>
