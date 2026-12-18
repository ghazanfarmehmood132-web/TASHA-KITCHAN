// TASHA Kitchen - cart ka simple system (browser ke localStorage me save hota hai)
// Backend database ke saath order bhejna cart.html se hota hai.

function getCart() {
  return JSON.parse(localStorage.getItem('tasha_cart') || '[]');
}
function saveCart(cart) {
  localStorage.setItem('tasha_cart', JSON.stringify(cart));
}

// Detail page se product ka naam aur price parho
function currentProduct() {
  var nameEl = document.getElementById('product-name');
  var priceEl = document.getElementById('product-price');
  var qtyEl = document.querySelector('.qty-input');
  var name = nameEl ? nameEl.innerText.trim() : document.title;
  var price = 0;
  if (priceEl) {
    var m = priceEl.innerText.replace(/,/g, '').match(/Rs\.?\s*([0-9]+)/);
    if (m) price = parseInt(m[1], 10);
  }
  var qty = qtyEl ? parseInt(qtyEl.value, 10) || 1 : 1;
  return { name: name, price: price, qty: qty, page: location.pathname.split('/').pop() };
}

function addToCart(goToCart) {
  var p = currentProduct();
  var cart = getCart();
  var found = cart.find(function (i) { return i.name === p.name; });
  if (found) { found.qty += p.qty; } else { cart.push(p); }
  saveCart(cart);
  if (goToCart) { location.href = 'cart.html'; }
  else { alert(p.name + ' cart me add ho gaya.'); }
}

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.btn-add-cart').forEach(function (b) {
    b.addEventListener('click', function () { addToCart(false); });
  });
  document.querySelectorAll('.btn-buy-now').forEach(function (b) {
    b.addEventListener('click', function () { addToCart(true); });
  });
  // Quantity + / - buttons
  document.querySelectorAll('.qty-btn').forEach(function (b) {
    b.addEventListener('click', function () {
      var input = document.querySelector('.qty-input');
      if (!input) return;
      var v = parseInt(input.value, 10) || 1;
      v = b.innerText.trim() === '+' ? v + 1 : Math.max(1, v - 1);
      input.value = v;
    });
  });
});
