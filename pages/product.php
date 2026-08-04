<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../classes/Product.php';

$productObj = new Product();
$id         = intval($_GET['id'] ?? 0);
$product    = $productObj->getById($id);

if (!$product) {
    echo "<div class='alert alert-danger'>Product not found.</div>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}
?>

<nav aria-label="breadcrumb" class="mb-4">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/index.php">Home</a></li>
    <li class="breadcrumb-item active"><?= htmlspecialchars($product['name']) ?></li>
  </ol>
</nav>

<div class="row g-4">

  <!-- Product image -->
  <div class="col-md-5">
    <?php if ($product['image']): ?>
      <img src="/images/<?= htmlspecialchars($product['image']) ?>"
           class="img-fluid rounded shadow" style="max-height:400px;width:100%;object-fit:cover;" />
    <?php else: ?>
      <div class="bg-light rounded d-flex align-items-center justify-content-center"
           style="height:400px;">
        <span class="text-muted" style="font-size:5rem;">📦</span>
      </div>
    <?php endif; ?>
  </div>

  <!-- Product details -->
  <div class="col-md-7">
    <h2 class="fw-bold"><?= htmlspecialchars($product['name']) ?></h2>
    <h3 class="text-success my-3">$<?= number_format($product['price'], 2) ?></h3>

    <p class="text-muted"><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>

    <div class="mb-3">
      <?php if ($product['stock'] > 0): ?>
        <span class="badge bg-success fs-6">✔ In Stock (<?= $product['stock'] ?> available)</span>
      <?php else: ?>
        <span class="badge bg-danger fs-6">✘ Out of Stock</span>
      <?php endif; ?>
    </div>

    <?php if ($product['stock'] > 0 && isset($_SESSION['user_id']) && $_SESSION['role'] === 'customer'): ?>
      <div class="d-flex align-items-center gap-3 mb-3">
        <label class="fw-bold">Quantity:</label>
        <input type="number" id="qty" value="1" min="1"
               max="<?= $product['stock'] ?>"
               class="form-control" style="width:80px;" />
      </div>
      <button class="btn btn-warning btn-lg add-to-cart"
              data-id="<?= $product['id'] ?>"
              data-name="<?= htmlspecialchars($product['name']) ?>"
              data-price="<?= $product['price'] ?>"
              data-image="<?= htmlspecialchars($product['image']) ?>"
              id="add-btn">
        🛒 Add to Cart
      </button>
      <div id="added-msg" class="alert alert-success mt-3 d-none">
        ✔ Added to cart! <a href="/pages/cart.php">View Cart</a>
      </div>
    <?php elseif (!isset($_SESSION['user_id'])): ?>
      <a href="/pages/login.php" class="btn btn-warning btn-lg">Login to buy</a>
    <?php endif; ?>

    <hr />
    <p class="text-muted small">
      Added on <?= date('F j, Y', strtotime($product['created_at'])) ?>
    </p>
  </div>
</div>

<script>
document.getElementById('add-btn')?.addEventListener('click', function() {
  const qty = parseInt(document.getElementById('qty').value) || 1;
  const item = {
    id:    this.dataset.id,
    name:  this.dataset.name,
    price: parseFloat(this.dataset.price),
    image: this.dataset.image,
    qty:   qty
  };
  addToCart(item);
  document.getElementById('added-msg').classList.remove('d-none');
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
