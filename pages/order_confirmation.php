<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../classes/Order.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: /pages/login.php');
    exit;
}

$order_id = intval($_GET['id'] ?? 0);
$orderObj = new Order();
$order    = $orderObj->getById($order_id);

if (!$order || $order['customer_id'] != $_SESSION['user_id']) {
    echo "<div class='alert alert-danger'>Order not found.</div>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}
?>

<div class="text-center py-4">
  <div class="display-1 mb-3">🎉</div>
  <h2 class="fw-bold text-success">Order Confirmed!</h2>
  <p class="lead text-muted">Thank you for your purchase, <?= htmlspecialchars($_SESSION['name']) ?>!</p>
  <p class="text-muted">Order #<?= $order['id'] ?> — placed on <?= date('F j, Y \a\t H:i', strtotime($order['created_at'])) ?></p>
</div>

<div class="row justify-content-center">
  <div class="col-md-7">

    <!-- Order items -->
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5 class="fw-bold mb-3">Items Ordered</h5>
        <?php foreach ($order['items'] as $item): ?>
          <div class="d-flex align-items-center gap-3 mb-3">
            <?php if ($item['image']): ?>
              <img src="/images/<?= htmlspecialchars($item['image']) ?>"
                   width="60" height="60"
                   style="object-fit:cover;border-radius:6px;" />
            <?php else: ?>
              <div style="width:60px;height:60px;background:#f0f0f0;
                          border-radius:6px;display:flex;align-items:center;
                          justify-content:center;">📦</div>
            <?php endif; ?>
            <div class="flex-grow-1">
              <div class="fw-bold"><?= htmlspecialchars($item['name']) ?></div>
              <small class="text-muted">Qty: <?= $item['quantity'] ?> × $<?= number_format($item['price'], 2) ?></small>
            </div>
            <div class="fw-bold text-success">
              $<?= number_format($item['price'] * $item['quantity'], 2) ?>
            </div>
          </div>
        <?php endforeach; ?>

        <hr />
        <div class="d-flex justify-content-between fw-bold fs-5">
          <span>Total</span>
          <span class="text-success">$<?= number_format($order['total'], 2) ?></span>
        </div>
      </div>
    </div>

    <!-- Shipping address -->
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5 class="fw-bold mb-2">📦 Shipping to</h5>
        <p class="text-muted mb-0"><?= htmlspecialchars($order['address']) ?></p>
      </div>
    </div>

    <div class="text-center">
      <a href="/index.php" class="btn btn-warning btn-lg fw-bold">
        Continue Shopping →
      </a>
    </div>

  </div>
</div>

<script>
  // Clear localStorage cart
  localStorage.removeItem('eshop_cart');
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
