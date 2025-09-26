<?php
require 'config.php';
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.html'); exit;
}

$res = $conn->query("SELECT id,title,price,image FROM products ORDER BY created_at DESC");
$products = [];
while ($row = $res->fetch_assoc()) $products[] = $row;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Products - MyStore</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <nav class="navbar">
    <div class="logo">MyStore</div>
    <input class="search-bar" placeholder="Search products...">
    <div style="display:flex;align-items:center;gap:14px">
      <div>Hello, <?php echo e($_SESSION['username']); ?></div>
      <a href="cart.php" style="color:white">🛒 Cart</a>
      <a href="logout.php" style="color:white">Logout</a>
    </div>
  </nav>

  <h2 style="text-align:center;margin-top:18px">Featured Products</h2>

  <div class="product-grid">
    <?php foreach($products as $p): ?>
      <div class="product-card">
        <a href="product-details.php?id=<?php echo $p['id'] ?>">
          <img src="<?php echo e($p['image'] ? $p['image'] : 'images/placeholder.png'); ?>" alt="">
          <h3><?php echo e($p['title']); ?></h3>
        </a>
        <div class="price">₹<?php echo number_format($p['price'],2); ?></div>
        <form method="POST" action="add_to_cart.php">
          <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
          <input type="number" name="qty" value="1" min="1" class="qty" style="margin-top:8px">
          <button class="btn" type="submit">Add to cart</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="footer">
    <p>Mini e-commerce demo • Not a real store</p>
  </div>
</body>
</html>
