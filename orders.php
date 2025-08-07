<?php
session_start();
include('admin/db_connect.php');

// Use session values properly
$user_id = $_SESSION['id'] ?? null;
$user_fullname = $_SESSION['fullname'] ?? null;

if (!$user_fullname) {
    echo "<p style='text-align:center; margin-top: 50px;'>Please log in to view your orders.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Orders</title>
  <link rel="stylesheet" href="account.css">
  <link rel="icon" href="images/floweshop-modified.png" type="image/x-icon"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="orders-container">
    <h1>My Orders</h1>
    <div class="order-list">
      <?php
      $query = "SELECT * FROM orders WHERE fullname = ?";
      $stmt = $conn->prepare($query);
      $stmt->bind_param("s", $user_fullname);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
        while ($order = $result->fetch_assoc()) {
          echo '<div class="order-card">';
          echo '<div class="order-info">';
          echo '<h3>Order #' . $order["id"] . '</h3>';
          echo '<p><strong>Placed on:</strong> ' . $order["created_at"] . '</p>';
          echo '<p><strong>Delivery:</strong> ' . $order["delivery_method"] . ' on ' . $order["delivery_date"] . '</p>';
          echo '<p><strong>Payment:</strong> ' . $order["payment_method"] . '</p>';
          echo '<p><strong>Total:</strong> ₱' . number_format($order["grand_total"], 2) . '</p>';
          echo '</div>';
          echo '<div class="order-status ' . strtolower($order["status"]) . '">' . $order["status"] . '</div>';
          echo '</div>';
        }
      } else {
        echo "<p style='text-align:center;'>You have no orders yet.</p>";
      }
      ?>
    </div>
  </div>
</body>
</html>
