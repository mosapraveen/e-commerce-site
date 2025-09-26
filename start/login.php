<?php
require 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html'); exit;
}

$user = trim($_POST['username']);
$pass = $_POST['password'];

$stmt = $conn->prepare("SELECT id,username,password,name FROM users WHERE username=? OR email=? LIMIT 1");
$stmt->bind_param("ss", $user, $user);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    $stmt->close();
    echo "<script>alert('Invalid credentials'); window.location='index.html';</script>";
    exit;
}

$stmt->bind_result($id,$dbuser,$dbpass,$name);
$stmt->fetch();

if (password_verify($pass, $dbpass)) {
    // regenerate session id
    session_regenerate_id(true);
    $_SESSION['user_id'] = $id;
    $_SESSION['username'] = $dbuser;
    $_SESSION['name'] = $name;
    header('Location: products.php'); exit;
} else {
    echo "<script>alert('Invalid credentials'); window.location='index.html';</script>";
}
$stmt->close();
$conn->close();
?>
