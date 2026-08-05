<?php
require_once __DIR__ . '/../includes/header.php';

// Redirect if not logged in as customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: /pages/login.php');
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>🛒 Your Cart</h2>
  <a href="/index.php" class="btn btn-outline-dark btn-sm">← Continue Shopping</a>
</div>

<!-- Empty cart message -->
<div id="empty-cart" class="alert alert-info text-center d-none">
  Your cart is empty. <a href="/index.php">Browse products</a>
</div>

<!-- Cart table -->
<div id="cart-container">
  <div class="table-responsive">
    <table class="table align-middle" id="cart-table">
      <thead class="table-dark">
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
          <th></th>
        </tr>
      </thead>
      <tbody id="cart-body"></tbody>
    </table>
  </div>

  <!-- Cart summary -->
  <div class="row justify-content-end">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="fw-bold">Order Summary</h5>
          <hr />
          <div class="d-flex justify-content-between mb-2">
            <span>Items:</span>
            <span id="summary-count">0</span>
          </div>
          <div class="d-flex justify-content-between mb-3">
            <span class="fw-bold">Total:</span>
            <span class="fw-bold text-success fs-5" id="summary-total">$0.00</span>
          </div>
          <a href="/pages/checkout.php" id="checkout-btn"
             class="btn btn-warning w-100 fw-bold btn-lg">
            Proceed to Checkout →
          </a>
          <button onclick="clearCart()"
                  class="btn btn-outline-danger w-100 mt-2 btn-sm">
            🗑 Clear Cart
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  renderCart();
});

function renderCart() {
  const cart  = getCart();
  const tbody = document.getElementById('cart-body');

  if (cart.length === 0) {
    document.getElementById('cart-container').classList.add('d-none');
    document.getElementById('empty-cart').classList.remove('d-none');
    return;
  }

  document.getElementById('cart-container').classList.remove('d-none');
  document.getElementById('empty-cart').classList.add('d-none');

  tbody.innerHTML = '';
  let total = 0;
  let count = 0;

  cart.forEach(item => {
    const subtotal = item.price * item.qty;
    total += subtotal;
    count += item.qty;

    const row = document.createElement('tr');
    row.innerHTML = `
      <td>
        <div class="d-flex align-items-center gap-3">
          ${item.image
            ? `<img src="/images/${item.image}" width="60" height="60"
                    style="object-fit:cover;border-radius:6px;" />`
            : `<div style="width:60px;height:60px;background:#f0f0f0;
                           border-radius:6px;display:flex;align-items:center;
                           justify-content:center;">📦</div>`
          }
          <span class="fw-bold">${item.name}</span>
        </div>
      </td>
      <td>$${parseFloat(item.price).toFixed(2)}</td>
      <td>
        <div class="input-group" style="width:120px;">
          <button class="btn btn-outline-secondary btn-sm"
                  onclick="changeQty('${item.id}', -1)">−</button>
          <input type="number" class="form-control form-control-sm text-center"
                 value="${item.qty}" min="1"
                 onchange="setQty('${item.id}', this.value)" />
          <button class="btn btn-outline-secondary btn-sm"
                  onclick="changeQty('${item.id}', 1)">+</button>
        </div>
      </td>
      <td class="fw-bold text-success">$${subtotal.toFixed(2)}</td>
      <td>
        <button class="btn btn-outline-danger btn-sm"
                onclick="removeFromCart('${item.id}')">✕</button>
      </td>
    `;
    tbody.appendChild(row);
  });

  document.getElementById('summary-count').textContent = count;
  document.getElementById('summary-total').textContent = '$' + total.toFixed(2);

  // Sync with PHP session
  syncCartWithServer(cart);
}

function changeQty(id, delta) {
  const cart  = getCart();
  const item  = cart.find(i => i.id === id);
  if (item) {
    item.qty = Math.max(1, item.qty + delta);
    saveCart(cart);
    renderCart();
  }
}

function setQty(id, value) {
  const cart  = getCart();
  const item  = cart.find(i => i.id === id);
  const qty   = parseInt(value);
  if (item && qty >= 1) {
    item.qty = qty;
    saveCart(cart);
    renderCart();
  }
}

function removeFromCart(id) {
  const cart = getCart().filter(i => i.id !== id);
  saveCart(cart);
  renderCart();
}

function clearCart() {
  if (!confirm('Clear your cart?')) return;
  saveCart([]);
  renderCart();
}

function syncCartWithServer(cart) {
  fetch('/pages/cart_sync.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'sync', cart: cart })
  });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
