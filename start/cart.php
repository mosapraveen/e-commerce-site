<?php
require 'config.php';
session_start();
if (!isset($_SESSION['username'])) { header('Location: index.html'); exit; }

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Handle POST (update cart or place order)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        // Update quantities
        foreach ($_POST['qty'] as $pid => $q) {
            $q = max(0, intval($q));
            if ($q <= 0) unset($_SESSION['cart'][$pid]);
            else $_SESSION['cart'][$pid]['qty'] = $q;
        }
        header("Location: cart.php"); exit;
    }

    if (isset($_POST['place_order'])) {
        if (!$cart) {
            echo "<script>alert('Your cart is empty!'); window.location='products.php';</script>"; exit;
        }
        $fullname = trim($_POST['fullname']);
        $address = trim($_POST['address']);
        if (!$fullname || !$address) {
            echo "<script>alert('Please fill all order details'); window.location='cart.php';</script>"; exit;
        }

        $user_id = $_SESSION['user_id'];
        $items = json_encode(array_values($cart));
        $total = 0;
        foreach ($cart as $it) $total += $it['price'] * $it['qty'];

        $stmt = $conn->prepare("INSERT INTO orders (user_id, items, fullname, address, total) VALUES (?,?,?,?,?)");
        $stmt->bind_param("isssd", $user_id, $items, $fullname, $address, $total);
        if ($stmt->execute()) {
            unset($_SESSION['cart']);
            echo "<script>alert('✅ Order placed successfully!'); window.location='products.php';</script>";
            exit;
        } else {
            echo "<script>alert('❌ Could not place order. Try again.'); window.location='cart.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Your Cart</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <nav class="navbar">
    <div class="logo">MyStore</div>
    <input class="search-bar" placeholder="Search">
    <div style="display:flex;gap:12px;align-items:center;color:#fff">
      <div><?php echo e($_SESSION['username']); ?></div>
      <a href="products.php" style="color:white">Products</a>
      <a href="logout.php" style="color:white">Logout</a>
    </div>
  </nav>

  <div class="cart-list">
    <h2>Your Cart</h2>

    <?php if (empty($cart)): ?>
      <p>Your cart is empty. <a href="products.php">Shop now</a></p>

    <?php else: ?>
      <!-- CART ITEMS -->
      <form method="POST" action="cart.php">
        <?php $total = 0; foreach($cart as $item): ?>
          <div class="cart-item">
            <img src="<?php echo e($item['image'] ? $item['image'] : 'images/placeholder.png'); ?>" alt="">
            <div style="flex:1">
              <strong><?php echo e($item['title']); ?></strong>
              <div class="small">Price: ₹<?php echo number_format($item['price'],2); ?></div>
            </div>
            <input class="qty" type="number" name="qty[<?php echo $item['id']; ?>]" value="<?php echo $item['qty']; ?>" min="0">
            <div style="width:120px;text-align:right">
              ₹<?php echo number_format($item['price'] * $item['qty'],2); ?>
            </div>
          </div>
        <?php $total += $item['price'] * $item['qty']; endforeach; ?>

        <div style="text-align:right;margin-top:12px">
          <strong>Total: ₹<?php echo number_format($total,2); ?></strong><br><br>
          <button type="submit" name="update" class="btn" style="width:auto;padding:8px 12px">Update Cart</button>
        </div>
      </form>

      <!-- ORDER FORM BELOW CART -->
      <div style="margin-top:24px;background:#fff;padding:16px;border-radius:10px">
        <h3>Place Your Order</h3>
        <form method="POST" action="cart.php">
          <label>Full Name</label><br>
          <input type="text" name="fullname" required style="width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #e6e9ee"><br>

          <label>Shipping Address</label><br>
          <textarea name="address" rows="4" required style="width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #e6e9ee"></textarea><br>

          <button class="btn" type="submit" name="place_order">Place Order</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
