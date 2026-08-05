<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sanitize.php';
require_once __DIR__ . '/../classes/User.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['name'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role     = in_array($_POST['role'] ?? '', ['customer', 'seller'])
                ? $_POST['role'] : 'customer';

    if (!$name || !$email || !$password) {
        $error = "All fields are required.";
    } elseif (!validateEmail($email)) {
        $error = "Invalid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif (strlen($name) > 100) {
        $error = "Name is too long (max 100 characters).";
    } else {
        $user   = new User();
        $result = $user->register($name, $email, $password, $role);
        if ($result === true) {
            $success = "Account created! <a href='/pages/login.php'>Login here</a>.";
        } else {
            $error = $result;
        }
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-4 text-center">
          <i class="bi bi-person-plus"></i> Create an account
        </h3>

        <?php if ($error): ?>
          <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
          </div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div class="alert alert-success">
            <i class="bi bi-check-circle"></i> <?= $success ?>
          </div>
        <?php endif; ?>

        <form method="POST" novalidate>
          <div class="mb-3">
            <label class="form-label fw-bold">Full name</label>
            <input type="text" name="name" class="form-control"
                   maxlength="100" required />
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Email</label>
            <input type="email" name="email" class="form-control" required />
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Password</label>
            <input type="password" name="password" class="form-control"
                   minlength="6" required />
            <small class="text-muted">At least 6 characters.</small>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Account type</label>
            <select name="role" class="form-select">
              <option value="customer">🛒 Customer</option>
              <option value="seller">🏪 Seller</option>
            </select>
          </div>
          <button type="submit" class="btn btn-warning w-100 fw-bold">
            <i class="bi bi-person-check"></i> Register
          </button>
        </form>

        <p class="text-center mt-3 small">
          Already have an account? <a href="/pages/login.php">Login</a>
        </p>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
