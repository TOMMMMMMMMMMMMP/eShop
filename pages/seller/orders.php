<?php
require_once __DIR__ . '/_auth_check.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';

$db = Database::getConnection();

// Get all orders containing seller's products
$stmt = $db->prepare("
    SELECT DISTINCT o.*, u.name as customer_name, u.email as customer_email
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    JOIN users u ON o.customer_id = u.id
    WHERE p.seller_id = ?
    ORDER BY o.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><i class="bi bi-list-check"></i> Customer Orders</h2>
  <a href="/pages/seller/dashboard.php" class="btn btn-outline-secondary btn-sm">
    ← Back to Dashboard
  </a>
</div>

<?php if (empty($orders)): ?>
  <div class="alert alert-info text-center py-4">
    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
    No orders yet for your products.
  </div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>Order #</th>
          <th>Customer</th>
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
          <td>
            <?= htmlspecialchars($order['customer_name']) ?><br>
            <small class="text-muted"><?= htmlspecialchars($order['customer_email']) ?></small>
          </td>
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

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
