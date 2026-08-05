<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sanitize.php';
require_once __DIR__ . '/../classes/User.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = "All fields are required.";
    } elseif (!validateEmail($email)) {
        $error = "Invalid email address.";
    } else {
        $userObj = new User();
        $result  = $userObj->login($email, $password);

        if (is_array($result)) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $result['id'];
            $_SESSION['name']    = $result['name'];
            $_SESSION['email']   = $result['email'];
            $_SESSION['role']    = $result['role'];

            if ($result['role'] === 'seller') {
                header('Location: /pages/seller/dashboard.php');
            } else {
                header('Location: /index.php');
            }
            exit;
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
          <i class="bi bi-box-arrow-in-right"></i> Login
        </h3>

        <?php if ($error): ?>
          <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
          </div>
        <?php endif; ?>

        <form method="POST" novalidate>
          <div class="mb-3">
            <label class="form-label fw-bold">Email</label>
            <input type="email" name="email" class="form-control" required />
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Password</label>
            <input type="password" name="password" class="form-control" required />
          </div>
          <button type="submit" class="btn btn-dark w-100 fw-bold">
            <i class="bi bi-box-arrow-in-right"></i> Login
          </button>
        </form>

        <p class="text-center mt-3 small">
          No account? <a href="/pages/register.php">Register here</a>
        </p>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
