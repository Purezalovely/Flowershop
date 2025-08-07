<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowerShop</title>
    <link rel="stylesheet" href="style1.css">
    <link rel="icon" href="images/floweshop-modified.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<style>
    * { padding: 5px; box-sizing: border-box; }
    body { font-family: 'Poppins', sans-serif; overflow-x: hidden; min-height: 100vh; }
    .splash-screen {
      position: fixed; top: 0; left: 0; width: 100%; height: 100%;
      background-color: #fdf6f0; display: flex; justify-content: center;
      align-items: center; flex-direction: column; z-index: 1000;
    }
    .splash-screen img { width: 100px; height: 100px; animation: spin 2.5s linear infinite; }
    .splash-screen h1 { margin-top: 20px; color: #2e8b8b; font-size: 2rem; }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
</style>
<div class="splash-screen" id="splash">
    <img src="https://cdn-icons-png.flaticon.com/512/869/869869.png" alt="Loading Flower">
    <h1>Loading Flower Shop...</h1>
</div>
<nav class="navbar">
    <div class="nav-right">
        <input type="text" id="searchInput" class="nav-search" placeholder="Search">
        <a href="cart.php" class="nav-link">🛒 Cart</a>
        <a href="account.php" class="nav-link">👤 Account</a>
</div>
    </div>
</nav>
<a href="index.php" class="back-link">
    <i class="fas fa-arrow-left"></i> 
</a>
<section class="shop-now-section">
    <h2>Our Featured Bouquets</h2>
    <p>Handcrafted with care and fresh seasonal flowers</p>
    <div class="shop-now-container">
        <?php
        $products = [
            ["id" => 1,"name" => "White Anemone", "desc" => "Pure white anemones with bold dark centers and fresh greenery.", "price" => 1800, "img" => "images/Anemone.jpg", "badge" => ""],
            ["id" => 2,"name" => "Daffodils", "desc" => "A yellow daffodil bouquet is a bright and cheerful arrangement symbolizing hope and new beginnings.", "price" => 1200, "img" => "images/Daffodils.jpg",],
            ["id" => 3,"name" => "Dahlia Bouquet", "desc" => "This bouquets are bold, elegant blooms perfect for any occasion.", "price" => 1200, "img" => "images/dahlia1.jpeg", "badge" => ""],
            ["id" => 4,"name" => "Lily Bouquet", "desc" => "Are elegant and fragrant, symbolizing purity, love, and renewal perfect for heartfelt occasions.", "price" => 1600, "img" => "images/lily1.jpg", "badge" => ""],
            ["id" => 5,"name" => "Orchids Bouquet", "desc" => "Orchids are elegant, long-lasting blooms that symbolize beauty, luxury, and strength perfect for gifting or home decor.", "price" => 1500, "img" => "images/Orchid.jpg", "badge" => "Bestseller"],
            ["id" => 6,"name" => "Gerbera Bouquet", "desc" => "Bright and cheerful Gerbera bouquet wrapped in rustic kraft paper. A perfect gift to lighten someone’s day.", "price" => 600, "img" => "images/Gerbera.jpg", "badge" => ""],
            ["id" => 7,"name" => "Gladiolus Bouquet", "desc" => "Elegant Gladiolus bouquet wrapped in soft mesh tall, graceful, and full of meaning.", "price" => 1000, "img" => "images/Gladiolus.jpg", "badge" => ""],
            ["id" => 8,"name" => "Hyacinth Bouquet", "desc" => "Fragrant Hyacinth bouquet wrapped in soft fabric or mesh—sweet, delicate, and eye-catching.", "price" => 1300, "img" => "images/Hyacinth.jpg",],
            ["id" => 9,"name" => "Viburnum Bouquet", "desc" => "Fresh Viburnum bouquet—soft, textured blooms in lush green or creamy white tones, wrapped with care.", "price" => 1100, "img" => "images/Viburnum.jpg", "badge" => ""],
            ["id" => 10,"name" => "Hydrangea Bouquet", "desc" => "Full and fluffy Hydrangea bouquet—romantic, soft, and eye-catching in pastel hues.", "price" => 1300, "img" => "images/Hydrangea.jpg", "badge" => ""],
            ["id" => 11,"name" => "Lavender Bouquet", "desc" => "Soothing Lavender bouquet—fragrant, rustic, and wrapped in natural charm.", "price" => 950, "img" => "images/Lavender.jpg", "badge" => ""],
            ["id" => 12,"name" => "Spider Lily Bouquet", "desc" => "Exotic Spider Lily bouquet—unique, dramatic, and artistically arranged for bold gifting.", "price" => 1400, "img" => "images/Spider.jpg", "badge" => "Rare"]
        ];

        foreach ($products as $product) {
            echo '<div class="shop-now-card">';
            echo '<div class="shop-now-image">';
            echo '<img src="' . $product["img"] . '" alt="">';
            if (!empty($product["badge"])) {
                echo '<span class="shop-now-badge">' . $product["badge"] . '</span>';
            }
            echo '</div>';
            echo '<div class="shop-now-content">';
            echo '<h3 class="shop-now-title">' . $product["name"] . '</h3>';
            echo '<p class="shop-now-description">' . $product["desc"] . '</p>';
            echo '<div class="shop-now-price">&#8369;' . number_format($product["price"], 2) . '</div>';
            echo '<a href="view_product.php?id=' . $product["id"] . '" class="shop-now-button">View</a>';
            echo '</div></div>';
        }
        ?>
    </div>
</section>
<script>
    document.getElementById('searchInput').addEventListener('input', function () {
        const query = this.value.toLowerCase();
        const products = document.querySelectorAll('.shop-now-card');
        products.forEach(product => {
            const name = product.querySelector('.shop-now-title').textContent.toLowerCase();
            product.style.display = name.includes(query) ? 'block' : 'none';
        });
    });
</script>
<script>
  window.addEventListener('load', () => {
    setTimeout(() => {
      document.getElementById('splash').style.display = 'none';
      document.body.style.overflowY = 'auto';
    }, 2000);
  }
);
</script>

</body>
</html>
