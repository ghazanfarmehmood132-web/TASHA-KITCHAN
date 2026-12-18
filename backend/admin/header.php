<?php
// Admin Panel ka common hissa - har admin page pehle ye file lagata hai
session_start();

// Agar admin login nahi hai to login page par bhej do
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

require '../config.php'; // database connection ($pdo)

// HTML me safe likhne ke liye chhota helper
function e($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TASHA Kitchen - Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark navbar-expand">
  <div class="container">
    <a class="navbar-brand" href="index.php">TASHA Kitchen Admin</a>
    <div class="navbar-nav">
      <a class="nav-link" href="index.php">Dashboard</a>
      <a class="nav-link" href="products.php">Products</a>
      <a class="nav-link" href="orders.php">Orders</a>
      <a class="nav-link" href="users.php">Users</a>
      <a class="nav-link" href="messages.php">Messages</a>
      <a class="nav-link" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
