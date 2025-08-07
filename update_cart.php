<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['quantity'])) {
    $product_id = $_POST['product_id'];
    $new_qty = max(1, intval($_POST['quantity'])); // Ensure quantity is at least 1

    if (!isset($_SESSION['cart'][$product_id]) || !is_array($_SESSION['cart'][$product_id])) {
        header('Location: cart.php');
        exit;
    }

    $_SESSION['cart'][$product_id]['quantity'] = $new_qty;

    // Recalculate subtotal
    $base_price = floatval($_SESSION['cart'][$product_id]['base_price'] ?? 0);
    $delivery_fee = floatval($_SESSION['cart'][$product_id]['delivery_fee'] ?? 0);
    $addons = $_SESSION['cart'][$product_id]['addons'] ?? [];

    $addon_total = 0;
    foreach ($addons as $addon) {
        if (isset($addon['price'])) {
            $addon_total += floatval($addon['price']);
        }
    }

    $subtotal = ($base_price + $addon_total + $delivery_fee) * $new_qty;
    $_SESSION['cart'][$product_id]['total_price'] = $subtotal;
}

header('Location: cart.php');
exit;
