<?php
require 'config.php';
session_start();
if (!isset($_SESSION['username'])) { header('Location: index.html'); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php'); exit;
}

$product_id = intval($_POST['product_id']);
$qty = max(1, intval($_POST['qty']));

$stmt = $conn->prepare("SELECT id,title,price,image FROM products WHERE id=? LIMIT 1");
$stmt->bind_param("i",$product_id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
if (!$product) {
    echo "<script>alert('Product not found'); window.location='products.php';</script>";
    exit;
}

// initialize cart
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// if exists increment
if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id]['qty'] += $qty;
} else {
    $_SESSION['cart'][$product_id] = [
        'id' => $product['id'],
        'title' => $product['title'],
        'price' => $product['price'],
        'image' => $product['image'],
        'qty' => $qty
    ];
}

echo "<script>alert('Added to cart'); window.location='products.php';</script>";
