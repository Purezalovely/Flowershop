<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? null;
    $product_name = $_POST['product_name'] ?? "Unknown Product";
    $base_price = floatval($_POST['base_price'] ?? 0);
    $quantity = intval($_POST['quantity'] ?? 1);
    $delivery_fee = floatval($_POST['delivery_fee'] ?? 0);
    $addons = $_POST['addons'] ?? []; // array of add-on IDs

    if (!$product_id) {
        die("Product ID missing.");
    }

    // Initialize cart if it doesn't exist
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Calculate add-ons total price (fetch from DB)
    include('admin/db_connect.php');
    $addons_total = 0;
    $addons_details = [];

    if (!empty($addons)) {
        $placeholders = implode(',', array_fill(0, count($addons), '?'));
        $stmt = $conn->prepare("SELECT id, add_on_name, add_on_price FROM product_add_ons WHERE id IN ($placeholders)");
        $stmt->bind_param(str_repeat('i', count($addons)), ...$addons);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $addons_total += $row['add_on_price'];
            $addons_details[] = [
                'id' => $row['id'],
                'name' => $row['add_on_name'],
                'price' => $row['add_on_price'],
            ];
        }
        $stmt->close();
    }

    // Total price per unit (base price + add-ons price)
    $unit_price = $base_price + $addons_total;

    // Total price including quantity and delivery fee
    $total_price = $unit_price * $quantity + $delivery_fee;

    // Prepare cart item structure
    $cart_item = [
        'product_name' => $product_name,
        'base_price' => $base_price,
        'quantity' => $quantity,
        'addons' => $addons_details,
        'addons_total' => $addons_total,
        'delivery_fee' => $delivery_fee,
        'unit_price' => $unit_price,
        'total_price' => $total_price,
    ];

    // If product already in cart, update quantity and prices
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        $_SESSION['cart'][$product_id]['total_price'] += $total_price;
        // Optionally merge addons or delivery fee as needed
    } else {
        $_SESSION['cart'][$product_id] = $cart_item;
    }

    // Redirect to cart page
    header("Location: cart.php");
    exit;

} else {
    echo "Invalid request method.";
}
?>
