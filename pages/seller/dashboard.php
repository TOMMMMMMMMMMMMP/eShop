<?php
require_once __DIR__ . '/_auth_check.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Product.php';

$productObj = new Product();
$products   = $productObj->getAll($_SESSION['user_id']);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>My Products</h2>
  <a href="/pages/seller/add_product.php" class="btn btn-warning">+ Add Product</a>
</div>

<?php if (isset($_GET['success'])): ?>
  <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>

<?php if (empty($products)): ?>
  <div class="alert alert-info">No products yet. <a href="/pages/seller/add_product.php">Add your first product!</a></div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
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
                   width="60" height="60" style="object-fit:cover;border-radius:6px;" />
            <?php else: ?>
              <span class="text-muted">No image</span>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td>$<?= number_format($p['price'], 2) ?></td>
          <td>
            <span class="badge <?= $p['stock'] > 0 ? 'bg-success' : 'bg-danger' ?>">
              <?= $p['stock'] ?>
            </span>
          </td>
          <td>
            <a href="/pages/seller/edit_product.php?id=<?= $p['id'] ?>"
               class="btn btn-sm btn-outline-primary me-1">Edit</a>
            <a href="/pages/seller/delete_product.php?id=<?= $p['id'] ?>"
               class="btn btn-sm btn-outline-danger"
               onclick="return confirm('Delete this product?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
