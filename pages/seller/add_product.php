<?php
require_once __DIR__ . '/_auth_check.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../classes/Product.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $stock       = intval($_POST['stock'] ?? 0);

    if (!$name || $price <= 0) {
        $error = "Name and a valid price are required.";
    } else {
        $productObj = new Product();
        $image = '';

        // Handle image upload
        if (!empty($_FILES['image']['name'])) {
            $uploaded = $productObj->uploadImage($_FILES['image']);
            if ($uploaded === false) {
                $error = "Invalid image. Only JPG/PNG/WEBP under 2MB are allowed.";
            } else {
                $image = $uploaded;
            }
        }

        if (!$error) {
            $productObj->add($_SESSION['user_id'], $name, $description, $price, $stock, $image);
            header('Location: /pages/seller/dashboard.php?success=Product+added!');
            exit;
        }
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-4">Add a Product</h3>

        <?php if ($error): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Product name *</label>
            <input type="text" name="name" class="form-control" required />
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
          </div>
          <div class="row">
            <div class="col mb-3">
              <label class="form-label">Price ($) *</label>
              <input type="number" name="price" step="0.01" min="0"
                     class="form-control" required />
            </div>
            <div class="col mb-3">
              <label class="form-label">Stock</label>
              <input type="number" name="stock" min="0" value="0"
                     class="form-control" />
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Product image (JPG/PNG/WEBP, max 2MB)</label>
            <input type="file" name="image" class="form-control" accept="image/*" />
          </div>
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-warning fw-bold">Add Product</button>
            <a href="/pages/seller/dashboard.php" class="btn btn-outline-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
