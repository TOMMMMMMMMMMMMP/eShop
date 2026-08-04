<?php
require_once 'includes/header.php';
require_once 'classes/Product.php';

$productObj = new Product();
$keyword    = trim($_GET['search'] ?? '');

if ($keyword) {
    $products = $productObj->search($keyword);
} else {
    $products = $productObj->getAll();
}
?>

<!-- Hero section -->
<div class="p-4 mb-4 bg-warning rounded-3 text-center">
  <h1 class="fw-bold">Welcome to eShop 🛒</h1>
  <p class="lead">Discover amazing products from our sellers</p>

  <!-- Search bar -->
  <form method="GET" class="d-flex justify-content-center mt-3">
    <div class="input-group" style="max-width: 500px;">
      <input type="text" name="search" class="form-control"
             placeholder="Search products..."
             value="<?= htmlspecialchars($keyword) ?>" />
      <button type="submit" class="btn btn-dark">Search</button>
      <?php if ($keyword): ?>
        <a href="/index.php" class="btn btn-outline-dark">Clear</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<?php if ($keyword): ?>
  <p class="text-muted mb-3">
    <?= count($products) ?> result(s) for "<strong><?= htmlspecialchars($keyword) ?></strong>"
  </p>
<?php endif; ?>

<?php if (empty($products)): ?>
  <div class="alert alert-info text-center">
    No products found. <?php if ($keyword): ?><a href="/index.php">See all products</a><?php endif; ?>
  </div>
<?php else: ?>
  <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    <?php foreach ($products as $p): ?>
    <div class="col">
      <div class="card h-100 shadow-sm product-card">

        <!-- Product image -->
        <a href="/pages/product.php?id=<?= $p['id'] ?>">
          <?php if ($p['image']): ?>
            <img src="/images/<?= htmlspecialchars($p['image']) ?>"
                 class="card-img-top"
                 style="height:200px;object-fit:cover;" />
          <?php else: ?>
            <div class="card-img-top bg-light d-flex align-items-center
                        justify-content-center" style="height:200px;">
              <span class="text-muted fs-1">📦</span>
            </div>
          <?php endif; ?>
        </a>

        <div class="card-body d-flex flex-column">
          <h6 class="card-title fw-bold"><?= htmlspecialchars($p['name']) ?></h6>
          <p class="card-text text-muted small flex-grow-1">
            <?= htmlspecialchars(mb_substr($p['description'] ?? '', 0, 80)) ?>
            <?= strlen($p['description'] ?? '') > 80 ? '...' : '' ?>
          </p>
          <div class="d-flex justify-content-between align-items-center mt-2">
            <span class="fw-bold text-success fs-5">$<?= number_format($p['price'], 2) ?></span>
            <small class="text-muted">Stock: <?= $p['stock'] ?></small>
          </div>
        </div>

        <div class="card-footer bg-white border-top-0 pb-3">
          <a href="/pages/product.php?id=<?= $p['id'] ?>"
             class="btn btn-outline-dark btn-sm w-100 mb-2">View Details</a>
          <?php if ($p['stock'] > 0 && isset($_SESSION['user_id']) && $_SESSION['role'] === 'customer'): ?>
            <button class="btn btn-warning btn-sm w-100 add-to-cart"
                    data-id="<?= $p['id'] ?>"
                    data-name="<?= htmlspecialchars($p['name']) ?>"
                    data-price="<?= $p['price'] ?>"
                    data-image="<?= htmlspecialchars($p['image']) ?>">
              🛒 Add to Cart
            </button>
          <?php elseif ($p['stock'] == 0): ?>
            <button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>
          <?php elseif (!isset($_SESSION['user_id'])): ?>
            <a href="/pages/login.php" class="btn btn-outline-warning btn-sm w-100">Login to buy</a>
          <?php endif; ?>
        </div>

      </div>
    </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
