<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../classes/Order.php';

// Must be logged in as customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: /pages/login.php');
    exit;
}

$cart  = $_SESSION['cart'] ?? [];
$error = '';

if (empty($cart)) {
    header('Location: /pages/cart.php');
    exit;
}

// Calculate total
$total = array_reduce($cart, fn($sum, $item) => $sum + ($item['price'] * $item['qty']), 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname  = trim($_POST['lastname'] ?? '');
    $address   = trim($_POST['address'] ?? '');
    $city      = trim($_POST['city'] ?? '');
    $zip       = trim($_POST['zip'] ?? '');

    if (!$firstname || !$lastname || !$address || !$city || !$zip) {
        $error = "All fields are required.";
    } else {
        $fullAddress = "$firstname $lastname, $address, $city $zip";
        $orderObj    = new Order();
        $result      = $orderObj->create($_SESSION['user_id'], $cart, $fullAddress);

        if (is_int($result)) {
            // Clear cart
            $_SESSION['cart'] = [];
            header("Location: /pages/order_confirmation.php?id=$result");
            exit;
        } else {
            $error = $result;
        }
    }
}
?>

<div class="row g-4">

  <!-- Checkout form -->
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-4">📦 Shipping Information</h3>

        <?php if ($error): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">First name *</label>
              <input type="text" name="firstname" class="form-control" required />
            </div>
            <div class="col-md-6">
              <label class="form-label">Last name *</label>
              <input type="text" name="lastname" class="form-control" required />
            </div>
            <div class="col-12">
              <label class="form-label">Address *</label>
              <input type="text" name="address" class="form-control"
                     placeholder="123 Main Street" required />
            </div>
            <div class="col-md-7">
              <label class="form-label">City *</label>
              <input type="text" name="city" class="form-control" required />
            </div>
            <div class="col-md-5">
              <label class="form-label">ZIP code *</label>
              <input type="text" name="zip" class="form-control" required />
            </div>
          </div>

          <hr class="my-4" />
          <h5>💳 Payment</h5>
          <p class="text-muted small">This is a demo — no real payment is processed.</p>

          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Card number</label>
              <input type="text" class="form-control"
                     placeholder="4242 4242 4242 4242" disabled />
            </div>
            <div class="col-md-6">
              <label class="form-label">Expiry</label>
              <input type="text" class="form-control" placeholder="MM/YY" disabled />
            </div>
            <div class="col-md-6">
              <label class="form-label">CVV</label>
              <input type="text" class="form-control" placeholder="123" disabled />
            </div>
          </div>

          <button type="submit" class="btn btn-warning w-100 fw-bold btn-lg mt-4">
            ✔ Place Order — $<?= number_format($total, 2) ?>
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Order summary -->
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h5 class="fw-bold mb-3">Order Summary</h5>
        <?php foreach ($cart as $item): ?>
          <div class="d-flex justify-content-between mb-2">
            <span>
              <?= htmlspecialchars($item['name']) ?>
              <span class="badge bg-secondary ms-1">x<?= $item['qty'] ?></span>
            </span>
            <span>$<?= number_format($item['price'] * $item['qty'], 2) ?></span>
          </div>
        <?php endforeach; ?>
        <hr />
        <div class="d-flex justify-content-between fw-bold fs-5">
          <span>Total</span>
          <span class="text-success">$<?= number_format($total, 2) ?></span>
        </div>
      </div>
    </div>
  </div>

</div>

<script>
// Clear localStorage cart after successful order
<?php if (!empty($_SESSION['cart']) === false): ?>
localStorage.removeItem('eshop_cart');
<?php endif; ?>
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
