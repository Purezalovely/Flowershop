<?php
session_start();

// Get cart data
$cart = $_SESSION['cart'] ?? [];

function formatPrice($amount) {
    return "&#8369;" . number_format($amount, 2);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Shopping Cart</title>
    <link rel="stylesheet" href="cart.css">
    <link rel="icon" href="images/floweshop-modified.png" type="image/x-icon">
    <link rel="stylesheet"href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

<!-- Header Section -->
<header>
    <img src="images/floweshop-modified.png" alt="FlowerShop Logo" style="width: 150px; height: auto;">
    <nav class="navbar">
        <div class="nav-right">
            <a href="cart.php" class="nav-link">🛒 Cart</a>
            <a href="account.php" class="nav-link">👤 Account</a>
        </div>
        <a href="Home.php" class="back-link">
        <i class="fas fa-arrow-left"></i> 
        </a>
    </nav>
    <h1>Your Shopping Cart</h1>
</header>

<?php if (empty($cart)): ?>
    <p>Your cart is empty. <a href="Home.php"></a>.</p>
    
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Add-Ons</th>
                <th>Base Price</th>
                <th>Quantity</th>
                <th>Delivery Fee</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $grand_total = 0; ?>
        <?php foreach ($cart as $product_id => $item): ?>
            <?php $subtotal = $item['total_price']; $grand_total += $subtotal; ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td>
                    <?php
                    if (!empty($item['addons'])) {
                        foreach ($item['addons'] as $addon) {
                            echo htmlspecialchars($addon['name']) . " (" . formatPrice($addon['price']) . ")<br>";
                        }
                    } else {
                        echo "None";
                    }
                    ?>
                </td>
                <td><?= formatPrice($item['base_price']) ?></td>
                <td>
                    <form class="quantity-form" data-product-id="<?= $product_id ?>" style="display:flex; align-items:center;">
                        <button type="button" class="qty-btn" data-change="-1">−</button>
                        <input type="number" name="quantity" value="<?= intval($item['quantity']) ?>" min="1" style="width:50px; text-align:center;" readonly>
                        <button type="button" class="qty-btn" data-change="1">+</button>
                    </form>
                </td>
                <td><?= formatPrice($item['delivery_fee']) ?></td>
                <td><?= formatPrice($subtotal) ?></td>
                <td>
                <button type="button" class="remove-btn" data-product-id="<?= $product_id ?>">Remove</button>
                </td>

            </tr>
        <?php endforeach; ?>
            <tr>
                <td colspan="5" class="total">Grand Total</td>
                <td class="total"><?= formatPrice($grand_total) ?></td>
                <td></td>
            </tr>
        </tbody>
    </table>

                <a href="Home.php" class="btn-link secondary">
                <i class="fas fa-arrow-left"></i> Continue Shopping
                </a>

                <a href="checkout.php" class="btn-link" style="margin-left: 20px;">
                Proceed to Checkout <i class="fas fa-shopping-cart"></i>
                </a>
<?php endif; ?>

<!-- JavaScript for AJAX quantity update -->
<script>
document.addEventListener('DOMContentLoaded', () => {
  // Quantity button handler
  document.querySelectorAll('.quantity-form .qty-btn').forEach(button => {
    button.addEventListener('click', function () {
      const form = this.closest('.quantity-form');
      const input = form.querySelector('input[name="quantity"]');
      const productId = form.dataset.productId;
      let qty = parseInt(input.value);
      const change = parseInt(this.dataset.change);

      qty = Math.max(1, qty + change);
      input.value = qty;

      const xhr = new XMLHttpRequest();
      xhr.open("POST", "update_cart.php", true);
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
      xhr.onload = function () {
        if (xhr.status === 200) {
          location.reload();
        }
      };
      xhr.send(`product_id=${productId}&quantity=${qty}`);
    });
  });

  // Remove button handler
  document.querySelectorAll('.remove-btn').forEach(button => {
    button.addEventListener('click', function () {
      const productId = this.dataset.productId;
      if (!confirm('Remove this item?')) return;

      const xhr = new XMLHttpRequest();
      xhr.open("POST", "remove_from_cart.php", true);
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
      xhr.onload = () => {
        if (xhr.status === 200) {
          const row = button.closest('tr');
          if (row) row.remove();

          updateGrandTotal();
        }
      };
      xhr.send(`product_id=${encodeURIComponent(productId)}`);
    });
  });

  function updateGrandTotal() {
    const tableBody = document.querySelector('table tbody');
    const rows = Array.from(tableBody.querySelectorAll('tr'));
    const productRows = rows.slice(0, -1); // Exclude last row (total)
    
    if (productRows.length === 0) {
      // Cart is now empty
      document.querySelector('table').remove(); // Remove the table

      const emptyMessage = document.createElement('p');
      emptyMessage.innerHTML = 'Your cart is empty. <a href="Home.php">Continue shopping</a>.';
      document.body.appendChild(emptyMessage);
      return;
    }

    // Recalculate total
    let grandTotal = 0;
    productRows.forEach(row => {
      const subtotalCell = row.querySelector('td:nth-child(6)');
      if (subtotalCell) {
        const subtotalText = subtotalCell.textContent.replace(/[^\d.-]/g, '');
        const subtotal = parseFloat(subtotalText);
        if (!isNaN(subtotal)) grandTotal += subtotal;
      }
    });

    const totalCell = tableBody.querySelector('tr:last-child td.total:nth-child(6)');
    if (totalCell) {
      totalCell.textContent = '₱' + grandTotal.toFixed(2);
    }
  }
});
</script>



</body>
</html>
