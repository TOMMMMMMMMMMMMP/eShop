<?php
require_once __DIR__ . '/_auth_check.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Product.php';

$productObj = new Product();
$id         = intval($_GET['id'] ?? 0);
$product    = $productObj->getById($id);
$error      = '';

if (!$product || $product['seller_id'] != $_SESSION['user_id']) {
    echo "<div class='alert alert-danger'>Product not found.</div>";
    require_once __DIR__ . '/../../includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $stock       = intval($_POST['stock'] ?? 0);
    $image       = $product['image'];

    if (!$name || $price <= 0) {
        $error = "Name and a valid price are required.";
    } else {
        if (!empty($_FILES['image']['name'])) {
            $uploaded = $productObj->uploadImage($_FILES['image']);
            if ($uploaded === false) {
                $error = "Invalid image.";
            } else {
                $image = $uploaded;
            }
        }

        if (!$error) {
            $productObj->update($id, $name, $description, $price, $stock, $image);
            header('Location: /pages/seller/dashboard.php?success=Product+updated!');
            exit;
        }
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-4">Edit Product</h3>

        <?php if ($error): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Product name *</label>
            <input type="text" name="name" class="form-control"
                   value="<?= htmlspecialchars($product['name']) ?>" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
          </div>
          <div class="row">
            <div class="col mb-3">
              <label class="form-label">Price ($) *</label>
              <input type="number" name="price" step="0.01" min="0"
                     value="<?= $product['price'] ?>" class="form-control" required />
            </div>
            <div class="col mb-3">
              <label class="form-label">Stock</label>
              <input type="number" name="stock" min="0"
                     value="<?= $product['stock'] ?>" class="form-control" />
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Product image</label>
            <?php if ($product['image']): ?>
              <div class="mb-2">
                <img src="/images/<?= htmlspecialchars($product['image']) ?>"
                     height="80" style="border-radius:6px;" />
              </div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control" accept="image/*" />
            <small class="text-muted">Leave empty to keep current image.</small>
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary fw-bold">Update Product</button>
            <a href="/pages/seller/dashboard.php" class="btn btn-outline-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
