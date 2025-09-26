<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html'); exit;
}

$email = trim($_POST['email']);
$new_password = $_POST['new_password'];

if (!$email || !$new_password) {
    echo "<script>alert('Please fill all fields'); window.location='reset.html';</script>"; exit;
}

$hash = password_hash($new_password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
$stmt->bind_param("ss", $hash, $email);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "<script>alert('Password reset successful. Please login.'); window.location='index.html';</script>";
} else {
    // don't leak whether email exists
    echo "<script>alert('If that email exists, the password has been reset. Please login.'); window.location='index.html';</script>";
}
$stmt->close();
$conn->close();
?>
