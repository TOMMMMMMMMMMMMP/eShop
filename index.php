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

<!-- Hero -->
<div class="hero">
  <h1>Welcome to eShop 🛒</h1>
  <p>Discover amazing products from our sellers</p>
  <form method="GET" class="d-flex justify-content-center mt-3">
    <div class="input-group" style="max-width:500px;">
      <input type="text" name="search" class="form-control form-control-lg"
             placeholder="Search products..."
             value="<?= htmlspecialchars($keyword) ?>" />
      <button type="submit" class="btn btn-dark btn-lg">
        <i class="bi bi-search"></i>
      </button>
      <?php if ($keyword): ?>
        <a href="/index.php" class="btn btn-outline-dark btn-lg">✕</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<?php if ($keyword): ?>
  <p class="text-muted mb-3">
    <strong><?= count($products) ?></strong> result(s) for
    "<strong><?= htmlspecialchars($keyword) ?></strong>"
  </p>
<?php endif; ?>

<?php if (empty($products)): ?>
  <div class="alert alert-info text-center py-4">
    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
    No products found.
    <?php if ($keyword): ?>
      <a href="/index.php">See all products</a>
    <?php endif; ?>
  </div>
<?php else: ?>
  <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
    <?php foreach ($products as $p): ?>
    <div class="col">
      <div class="card h-100 product-card">
        <a href="/pages/product.php?id=<?= $p['id'] ?>">
          <?php if ($p['image']): ?>
            <img src="/images/<?= htmlspecialchars($p['image']) ?>"
                 class="card-img-top"
                 style="height:200px;object-fit:cover;" />
          <?php else: ?>
            <div class="card-img-top bg-light d-flex align-items-center
                        justify-content-center" style="height:200px;">
              <i class="bi bi-box-seam text-muted" style="font-size:3rem;"></i>
            </div>
          <?php endif; ?>
        </a>

        <div class="card-body d-flex flex-column">
          <h6 class="card-title fw-bold mb-1">
            <?= htmlspecialchars($p['name']) ?>
          </h6>
          <p class="card-text text-muted small flex-grow-1">
            <?= htmlspecialchars(mb_substr($p['description'] ?? '', 0, 80)) ?>
            <?= strlen($p['description'] ?? '') > 80 ? '…' : '' ?>
          </p>
          <div class="d-flex justify-content-between align-items-center mt-2">
            <span class="fw-bold text-success fs-5">
              $<?= number_format($p['price'], 2) ?>
            </span>
            <small class="text-muted">
              <?php if ($p['stock'] > 0): ?>
                <span class="text-success"><i class="bi bi-check-circle"></i> In stock</span>
              <?php else: ?>
                <span class="text-danger"><i class="bi bi-x-circle"></i> Out of stock</span>
              <?php endif; ?>
            </small>
          </div>
        </div>

        <div class="card-footer bg-white border-0 pb-3 pt-0">
          <a href="/pages/product.php?id=<?= $p['id'] ?>"
             class="btn btn-outline-dark btn-sm w-100 mb-2">
            <i class="bi bi-eye"></i> View Details
          </a>
          <?php if ($p['stock'] > 0 && isset($_SESSION['user_id']) && $_SESSION['role'] === 'customer'): ?>
            <button class="btn btn-warning btn-sm w-100 add-to-cart"
                    data-id="<?= $p['id'] ?>"
                    data-name="<?= htmlspecialchars($p['name']) ?>"
                    data-price="<?= $p['price'] ?>"
                    data-image="<?= htmlspecialchars($p['image']) ?>">
              <i class="bi bi-cart-plus"></i> Add to Cart
            </button>
          <?php elseif ($p['stock'] == 0): ?>
            <button class="btn btn-secondary btn-sm w-100" disabled>
              Out of Stock
            </button>
          <?php elseif (!isset($_SESSION['user_id'])): ?>
            <a href="/pages/login.php"
               class="btn btn-outline-warning btn-sm w-100">
              Login to buy
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
