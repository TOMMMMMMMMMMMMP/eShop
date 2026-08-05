<?php
http_response_code(404);
require_once __DIR__ . '/../includes/header.php';
?>

<div class="text-center py-5">
  <div style="font-size:6rem;">🔍</div>
  <h1 class="fw-bold">404 — Page Not Found</h1>
  <p class="text-muted lead">The page you're looking for doesn't exist.</p>
  <a href="/index.php" class="btn btn-warning btn-lg mt-3">
    <i class="bi bi-house"></i> Back to Home
  </a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
