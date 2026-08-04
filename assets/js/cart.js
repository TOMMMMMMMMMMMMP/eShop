// ── Cart stored in localStorage ────────────────────────────

function getCart() {
  return JSON.parse(localStorage.getItem('eshop_cart') || '[]');
}

function saveCart(cart) {
  localStorage.setItem('eshop_cart', JSON.stringify(cart));
  updateCartCount();
}

function updateCartCount() {
  const cart  = getCart();
  const total = cart.reduce((sum, item) => sum + item.qty, 0);
  const badge = document.getElementById('cart-count');
  if (badge) badge.textContent = total;
}

function addToCart(item) {
  const cart  = getCart();
  const found = cart.find(i => i.id === item.id);
  if (found) {
    found.qty += item.qty || 1;
  } else {
    cart.push({ ...item, qty: item.qty || 1 });
  }
  saveCart(cart);
}

// ── Bind "Add to Cart" buttons ─────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();

  document.querySelectorAll('.add-to-cart').forEach(btn => {
    btn.addEventListener('click', function () {
      addToCart({
        id:    this.dataset.id,
        name:  this.dataset.name,
        price: parseFloat(this.dataset.price),
        image: this.dataset.image,
        qty:   1,
      });

      // Visual feedback
      const original = this.textContent;
      this.textContent = '✔ Added!';
      this.disabled = true;
      setTimeout(() => {
        this.textContent = original;
        this.disabled = false;
      }, 1500);
    });
  });
});
