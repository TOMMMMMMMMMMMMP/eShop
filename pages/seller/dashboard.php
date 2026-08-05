<?php
require_once __DIR__ . '/_auth_check.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Product.php';
require_once __DIR__ . '/../../config/database.php';

// ── Stats ──────────────────────────────────────────────────
$db = Database::getConnection();

$stmt = $db->prepare("SELECT COUNT(*) FROM products WHERE seller_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$total_products = $stmt->fetchColumn();

$stmt = $db->prepare("
    SELECT COUNT(DISTINCT o.id) FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    WHERE p.seller_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$total_orders = $stmt->fetchColumn();

$stmt = $db->prepare("
    SELECT COALESCE(SUM(oi.price * oi.quantity), 0)
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE p.seller_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$total_revenue = $stmt->fetchColumn();

// ── Products ───────────────────────────────────────────────
$productObj = new Product();
$products   = $productObj->getAll($_SESSION['user_id']);
?>

<!-- Stats row -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="dashboard-stat">
      <div class="stat-number"><?= $total_products ?></div>
      <div class="text-muted">
        <i class="bi bi-box-seam"></i> Products
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="dashboard-stat">
      <div class="stat-number"><?= $total_orders ?></div>
      <div class="text-muted">
        <i class="bi bi-bag-check"></i> Orders
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="dashboard-stat">
      <div class="stat-number">$<?= number_format($total_revenue, 2) ?></div>
      <div class="text-muted">
        <i class="bi bi-cash-stack"></i> Revenue
      </div>
    </div>
  </div>
</div>

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2><i class="bi bi-box-seam"></i> My Products</h2>
  <div class="d-flex gap-2">
    <a href="/pages/seller/orders.php" class="btn btn-outline-dark btn-sm">
      <i class="bi bi-list-check"></i> View Orders
    </a>
    <a href="/pages/seller/add_product.php" class="btn btn-warning">
      <i class="bi bi-plus-lg"></i> Add Product
    </a>
  </div>
</div>

<?php if (isset($_GET['success'])): ?>
  <div class="alert alert-success">
    <i class="bi bi-check-circle"></i>
    <?= htmlspecialchars($_GET['success']) ?>
  </div>
<?php endif; ?>

<?php if (empty($products)): ?>
  <div class="alert alert-info text-center py-4">
    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
    No products yet.
    <a href="/pages/seller/add_product.php">Add your first product!</a>
  </div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead class="table-dark">
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td>
            <?php if ($p['image']): ?>
              <img src="/images/<?= htmlspecialchars($p['image']) ?>"
                   width="60" height="60"
                   style="object-fit:cover;border-radius:6px;" />
            <?php else: ?>
              <div style="width:60px;height:60px;background:#f0f0f0;
                          border-radius:6px;display:flex;align-items:center;
                          justify-content:center;">
                <i class="bi bi-image text-muted"></i>
              </div>
            <?php endif; ?>
          </td>
          <td class="fw-bold"><?= htmlspecialchars($p['name']) ?></td>
          <td class="text-success fw-bold">$<?= number_format($p['price'], 2) ?></td>
          <td>
            <span class="badge <?= $p['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>">
              <?= $p['stock'] > 0 ? $p['stock'] . ' left' : 'Out of stock' ?>
            </span>
          </td>
          <td>
            <a href="/pages/seller/edit_product.php?id=<?= $p['id'] ?>"
               class="btn btn-sm btn-outline-primary me-1">
              <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="/pages/seller/delete_product.php?id=<?= $p['id'] ?>"
               class="btn btn-sm btn-outline-danger"
               onclick="return confirm('Delete this product?')">
              <i class="bi bi-trash"></i> Delete
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
