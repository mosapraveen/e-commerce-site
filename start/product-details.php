<?php
require 'config.php';
session_start();
if (!isset($_SESSION['username'])) { header('Location: index.html'); exit; }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare("SELECT id,title,description,price,image FROM products WHERE id=? LIMIT 1");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
if (!$product) {
    echo "Product not found"; exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8"><title><?php echo e($product['title']); ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <nav class="navbar">
    <div class="logo">MyStore</div>
    <input class="search-bar" placeholder="Search">
    <div style="display:flex;gap:12px;align-items:center;color:#fff">
      <div><?php echo e($_SESSION['username']); ?></div>
      <a href="cart.php" style="color:white">🛒 Cart</a>
      <a href="logout.php" style="color:white">Logout</a>
    </div>
  </nav>

  <main style="max-width:980px;margin:20px auto;padding:16px;display:flex;gap:20px;flex-wrap:wrap">
    <div style="flex:1;min-width:260px">
      <img src="<?php echo e($product['image'] ? $product['image'] : 'images/placeholder.png'); ?>" style="width:100%;height:360px;object-fit:contain" alt="">
    </div>
    <div style="flex:1;min-width:260px">
      <h1><?php echo e($product['title']); ?></h1>
      <div class="price">₹<?php echo number_format($product['price'],2); ?></div>
      <p class="small"><?php echo nl2br(e($product['description'])); ?></p>

      <form method="POST" action="add_to_cart.php">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <label>Quantity</label><br>
        <input class="qty" type="number" name="qty" value="1" min="1">
        <br><br>
        <button class="btn" type="submit">Add to cart</button>
      </form>
    </div>
  </main>
</body>
</html>
