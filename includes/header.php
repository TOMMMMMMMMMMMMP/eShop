<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
$role       = $_SESSION['role'] ?? '';
$userName   = $_SESSION['name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>eShop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="/assets/css/style.css" />
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
  <a class="navbar-brand fw-bold" href="/index.php">🛒 eShop</a>
  <div class="ms-auto d-flex align-items-center gap-3">
    <?php if ($isLoggedIn): ?>
      <span class="text-light small">👤 <?= htmlspecialchars($userName) ?></span>
      <?php if ($role === 'seller'): ?>
        <a href="/pages/seller/dashboard.php" class="btn btn-outline-warning btn-sm">Dashboard</a>
      <?php else: ?>
        <a href="/pages/cart.php" class="btn btn-outline-light btn-sm">
          🛒 Cart <span id="cart-count" class="badge bg-danger ms-1">0</span>
        </a>
      <?php endif; ?>
      <a href="/pages/logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    <?php else: ?>
      <a href="/pages/login.php" class="btn btn-outline-light btn-sm">Login</a>
      <a href="/pages/register.php" class="btn btn-warning btn-sm">Register</a>
    <?php endif; ?>
  </div>
</nav>

<div class="container mt-4">
