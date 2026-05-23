let cart = JSON.parse(localStorage.getItem('cart')) || [];

function addToCart(name, price) {
  const existingItem = cart.find(item => item.name === name);
  if (existingItem) {
    existingItem.qty++;
  } else {
    cart.push({ name, price, qty: 1 });
  }
  localStorage.setItem('cart', JSON.stringify(cart));
  updateCartDisplay();
}

function updateCartDisplay() {
  const cartItems = document.getElementById('cart-items');
  const cartCount = document.getElementById('cart-count');
  const cartTotal = document.getElementById('cart-total');
  const checkoutBtn = document.getElementById('checkout-btn');

  cartItems.innerHTML = '';
  let total = 0;
  cart.forEach((item, index) => {
    total += item.qty * item.price;
    cartItems.innerHTML += `
      <div class="cart-item">
        <p>${item.name} x ${item.qty} = Rp ${item.qty * item.price}</p>
        <button onclick="decreaseQty(${index})">-</button>
        <button onclick="increaseQty(${index})">+</button>
        <button onclick="removeItem(${index})">Hapus</button>
        
      </div>
    `;
  });

  cartCount.textContent = cart.reduce((sum, item) => sum + item.qty, 0);
  cartTotal.textContent = total;
}

function increaseQty(index) {
  cart[index].qty++;
  localStorage.setItem('cart', JSON.stringify(cart));
  updateCartDisplay();
}

function decreaseQty(index) {
  if (cart[index].qty > 1) {
    cart[index].qty--;
  } else {
    cart.splice(index, 1);
  }
  localStorage.setItem('cart', JSON.stringify(cart));
  updateCartDisplay();
}

function removeItem(index) {
  cart.splice(index, 1);
  localStorage.setItem('cart', JSON.stringify(cart));
  updateCartDisplay();
}

// Toggle dropdown mini cart
document.getElementById('cart-icon').addEventListener('click', (e) => {
  e.preventDefault();
  const miniCart = document.getElementById('mini-cart');
  if (miniCart.style.display === 'block') {
    miniCart.style.display = 'none';
  } else {
    updateCartDisplay();
    miniCart.style.display = 'block';
  }
});


// Tombol checkout
document.getElementById('cart-icon').addEventListener('click', (e) => {
  e.preventDefault();
  const miniCart = document.getElementById('mini-cart');
  const isOpen = miniCart.style.display === 'block';

  miniCart.style.display = isOpen ? 'none' : 'block';
  localStorage.setItem('miniCartOpen', !isOpen);
});

// Inisialisasi saat halaman load
  updateCartDisplay();

// Tampilkan mini-cart kalau sebelumnya terbuka
if (localStorage.getItem('miniCartOpen') === 'true') {
  document.getElementById('mini-cart').style.display = 'block';
}

// Di checkout button
checkoutBtn.addEventListener('click', () => {
  if (cart.length === 0) {
    alert("Keranjang masih kosong.");
    return;
  }

  const name = document.getElementById('customer-name').value.trim();
  const area = document.getElementById('customer-area').value;
  const address = document.getElementById('customer-address').value.trim();
  const deliveryMethod = document.querySelector('input[name="delivery-method"]:checked').value;

  if (!name || !area || !address) {
    alert("Nama, wilayah, dan alamat spesifik harus diisi.");
    return;
  }

  const payload = {
    name: name,
    area: area,
    address: address,
    delivery_method: deliveryMethod,
    payment: "Cash",
    cart: cart
  };

  // Kirim data ke server
 fetch('checkout.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  })
  .then(response => response.json())
  .then(data => {
    if (data.status === "success") {
      alert(data.message);
      cart = [];
      localStorage.removeItem('cart');
      updateCartDisplay();
      miniCart.style.display = 'none';
    } else {
      alert("Gagal: " + data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('Terjadi kesalahan saat memproses pesanan.');
  });
});