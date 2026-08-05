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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="/assets/css/style.css" />
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 mb-0">
  <a class="navbar-brand fw-bold" href="/index.php">
    <i class="bi bi-shop"></i> eShop
  </a>

  <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
          data-bs-target="#navMenu">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navMenu">
    <ul class="navbar-nav me-auto">
      <li class="nav-item">
        <a class="nav-link" href="/index.php">
          <i class="bi bi-grid"></i> Products
        </a>
      </li>
    </ul>

    <div class="d-flex align-items-center gap-2">
      <?php if ($isLoggedIn): ?>
        <span class="text-light small">
          <i class="bi bi-person-circle"></i> <?= htmlspecialchars($userName) ?>
        </span>

        <?php if ($role === 'seller'): ?>
          <a href="/pages/seller/dashboard.php"
             class="btn btn-outline-warning btn-sm">
            <i class="bi bi-speedometer2"></i> Dashboard
          </a>
          <a href="/pages/seller/orders.php"
             class="btn btn-outline-light btn-sm">
            <i class="bi bi-list-check"></i> Orders
          </a>
        <?php else: ?>
          <a href="/pages/cart.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-cart3"></i>
            <span id="cart-count" class="badge bg-danger ms-1">0</span>
          </a>
          <a href="/pages/my_orders.php" class="btn btn-outline-light btn-sm">
            <i class="bi bi-bag-check"></i> My Orders
          </a>
        <?php endif; ?>

        <a href="/pages/logout.php" class="btn btn-outline-danger btn-sm">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>

      <?php else: ?>
        <a href="/pages/login.php" class="btn btn-outline-light btn-sm">
          <i class="bi bi-box-arrow-in-right"></i> Login
        </a>
        <a href="/pages/register.php" class="btn btn-warning btn-sm">
          <i class="bi bi-person-plus"></i> Register
        </a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container mt-4">
