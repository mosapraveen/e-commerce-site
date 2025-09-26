<?php
require 'config.php';
session_start();
if (!isset($_SESSION['username'])) { header('Location: index.html'); exit; }

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (!$cart) { header('Location: cart.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $address = trim($_POST['address']);
    if (!$fullname || !$address) {
        echo "<script>alert('Please fill all fields'); window.location='checkout.php';</script>"; exit;
    }

    $user_id = $_SESSION['user_id'];
    $items = json_encode(array_values($cart));
    $total = 0;
    foreach($cart as $it) $total += $it['price'] * $it['qty'];

    $stmt = $conn->prepare("INSERT INTO orders (user_id, items, fullname, address, total) VALUES (?,?,?,?,?)");
    $stmt->bind_param("isssd", $user_id, $items, $fullname, $address, $total);
    if ($stmt->execute()) {
        // clear cart
        unset($_SESSION['cart']);
        echo "<script>alert('Order placed successfully!'); window.location='products.php';</script>"; exit;
    } else {
        echo "<script>alert('Could not place order. Try again.'); window.location='checkout.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Checkout</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <nav class="navbar">
    <div class="logo">MyStore</div>
    <input class="search-bar" placeholder="Search">
    <div style="display:flex;gap:12px;align-items:center;color:#fff">
      <div><?php echo e($_SESSION['username']); ?></div>
      <a href="cart.php" style="color:white">Cart</a>
      <a href="logout.php" style="color:white">Logout</a>
    </div>
  </nav>

  <div style="max-width:720px;margin:24px auto;padding:16px;background:#fff;border-radius:10px">
    <h2>Checkout</h2>
    <p class="small">Total: <strong>₹<?php 
        $total = 0; foreach($cart as $it) $total += $it['price']*$it['qty']; echo number_format($total,2);
    ?></strong></p>

    <form method="POST" action="checkout.php">
      <label>Full name</label><br>
      <input type="text" name="fullname" required style="width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #e6e9ee">
      <label>Shipping address</label><br>
      <textarea name="address" rows="4" required style="width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #e6e9ee"></textarea>
      <button class="btn" type="submit">Place order</button>
    </form>
  </div>
</body>
</html>
