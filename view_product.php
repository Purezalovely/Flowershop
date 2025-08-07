<?php
include('admin/db_connect.php');
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $name = $row['name'];
        $description = $row['description'];
        $price = $row['price'];
        $image = $row['image'];
        $category = $row['category'];
        $reviews = $row['reviews'];
        $rating = $row['rating'];
        $freshness = $row['freshness_guarantee'];

        // Fetch Add-ons
        $addons_query = "SELECT * FROM product_add_ons WHERE product_id = $id";
        $addons_result = mysqli_query($conn, $addons_query);
        $addons = [];

        while ($addon_row = mysqli_fetch_assoc($addons_result)) {
            $addons[] = $addon_row;
        }

    } else {
        echo "Product not found.";
        exit;
    }
} else {
    echo "No product ID provided.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($name); ?> - Product Details</title>
    <link rel="stylesheet" href="view_product.css">
    <link rel="icon" href="images/floweshop-modified.png" type="image/x-icon">
    <style>
        .product-view-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 15px;
            background: #fff;
        }
        .product-view-image img {
            max-width: 100%;
            border-radius: 15px;
        }
        .product-view-content {
            margin-top: 20px;
        }
        .product-view-title {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .product-view-badge {
            background-color: #ff6b6b;
            color: #fff;
            font-size: 0.8rem;
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-block;
            margin-bottom: 10px;
        }
        .product-view-description {
            font-size: 1.1rem;
            margin-bottom: 15px;
        }
        .product-view-price {
            font-size: 24px;
            color: #2e8b8b;
            font-weight: bold;
        }
        .back-link {
            display: inline-block;
            margin: 20px 0;
            text-decoration: none;
            color: #2e8b8b;
            font-weight: bold;
        }
    </style>
</head>
<body>
     <!-- Header Section -->
     <header>
        <img src="images/floweshop-modified.png" alt="FlowerShop Logo" style="width: 150px; height: auto;">
        <a href="cart.php" class="nav-link">🛒 Cart</a>
        <a href="account.php" class="nav-link">👤 Account</a>
    </div>
    </nav>
    </header>

<a href="view_product.php?id=<?php echo $row['id']; ?>">
<a href="Home.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Shop</a>

<div class="product-view-container">
    <div class="product-info">
    <img src="images/<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($name); ?>" style="width:300px;">
      <h1><?php echo $name; ?></h1>
      <p class="description"><?php echo $description; ?></p>
      <div class="rating">
        <?php
          $stars = str_repeat("⭐", floor($rating)) . (fmod($rating, 1) >= 0.5 ? "⭐" : "");
          echo $stars . " <span>($reviews reviews)</span>";
        ?>
      </div>
      <div class="price">&#8369;<?php echo number_format($price, 2); ?></div>
    </div>

    <form class="cart-section" method="post" action="add_to_cart.php">
  <h3>Delivery Options:</h3>
  <label><input type="radio" name="delivery_fee" value="250" checked> Same Day Delivery (+250)</label><br>
  <label><input type="radio" name="delivery_fee" value="150"> Next Day Delivery (+150)</label><br>
  <label><input type="radio" name="delivery_fee" value="0"> Store Pickup (Free)</label><br><br>

  <h3>Add-Ons:</h3>
  <?php if (!empty($addons)): ?>
      <?php foreach ($addons as $addon): ?>
          <label>
              <input type="checkbox" name="addons[]" value="<?php echo htmlspecialchars($addon['id']); ?>" data-price="<?php echo $addon['add_on_price']; ?>">
              <?php echo htmlspecialchars($addon['add_on_name']); ?> (+&#8369;<?php echo number_format($addon['add_on_price'], 2); ?>)
          </label><br>
      <?php endforeach; ?>
  <?php else: ?>
      <p>No add-ons available for this product.</p>
  <?php endif; ?>
  <br>

  <h3>Quantity:</h3>
  <div class="quantity-box">
    <button type="button" onclick="updateQuantity(-1)">-</button>
    <input type="number" name="quantity" id="quantity" value="1" min="1" required>
    <button type="button" onclick="updateQuantity(1)">+</button>
  </div><br>

  <!-- Hidden product data -->
  <input type="hidden" name="product_id" value="<?php echo $id; ?>">
  <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($name); ?>">
  <input type="hidden" name="base_price" value="<?php echo $price; ?>">

  <button type="submit" class="add-btn">Add to Cart</button>
</form>

    <div class="product-meta">
      <p>🧡 <strong>Category:</strong> <?php echo $category; ?></p>
      <p>🍃 <strong>Freshness Guarantee:</strong> <?php echo $freshness; ?> </p>
      <p>🚚 <strong>Free delivery</strong> on orders over ₱1,000</p>
    </div>
  </div>

  <script>
    function updateQuantity(amount) {
      var qtyInput = document.getElementById('quantity');
      var current = parseInt(qtyInput.value);
      if (!isNaN(current) && current + amount >= 1) {
        qtyInput.value = current + amount;
      }
    }
  </script>
</body>
</html>
