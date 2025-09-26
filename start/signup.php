<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html'); exit;
}

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$username = trim($_POST['username']);
$password = $_POST['password'];

if (!$name || !$email || !$username || !$password) {
    echo "<script>alert('Please fill all fields'); window.location='index.html';</script>"; exit;
}

// Check if username/email exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=? LIMIT 1");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->close();
    echo "<script>alert('Username or email already taken'); window.location='index.html';</script>";
    exit;
}
$stmt->close();

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (name,email,username,password) VALUES (?,?,?,?)");
$stmt->bind_param("ssss", $name, $email, $username, $hash);
if ($stmt->execute()) {
    echo "<script>alert('Account created! Please login.'); window.location='index.html';</script>";
} else {
    echo "<script>alert('Error creating account'); window.location='index.html';</script>";
}
$stmt->close();
$conn->close();
?>
