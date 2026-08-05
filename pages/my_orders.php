<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../classes/Order.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: /pages/login.php');
    exit;
}

$orderObj = new Order();
$orders   = $orderObj->getByCustomer($_SESSION['user_id']);
?>

<h2 class="mb-4"><i class="bi bi-bag-check"></i> My Orders</h2>

<?php if (empty($orders)): ?>
  <div class="alert alert-info text-center py-4">
    <i class="bi bi-bag fs-1 d-block mb-2"></i>
    No orders yet. <a href="/index.php">Start shopping!</a>
  </div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>Order #</th>
          <th>Date</th>
          <th>Total</th>
          <th>Status</th>
          <th>Address</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $order): ?>
        <tr>
          <td><strong>#<?= $order['id'] ?></strong></td>
          <td><?= date('M j, Y H:i', strtotime($order['created_at'])) ?></td>
          <td class="text-success fw-bold">$<?= number_format($order['total'], 2) ?></td>
          <td>
            <?php
            $badge = match($order['status']) {
              'confirmed' => 'bg-success',
              'shipped'   => 'bg-primary',
              default     => 'bg-secondary',
            };
            ?>
            <span class="badge <?= $badge ?>">
              <?= ucfirst($order['status']) ?>
            </span>
          </td>
          <td class="text-muted small"><?= htmlspecialchars($order['address']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
