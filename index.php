<?php
session_start();
require 'functions.php';

// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tugas akhir</title>

    <!-- font awesome cdn link -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- custom css file link -->
     <link rel="stylesheet" href="css/style.css">

</head>
<body>

<!-- header section starts -->

<header>

    <input type="checkbox" name="" id="toggler">
    <label for="toggler" class="fas fa-bars"></label>

    <a href="#" class="logo">Rosa Bakery<span>.</span></a>

    <nav class="navbar">
        <a href="#home">beranda</a>
        <a href="#about">tentang</a>
        <a href="#products">produk</a>
        <a href="#review">ulasan</a>
    </nav>

    <div class="icons">
        
    <!-- BUNGKUS ICON KERANJANG DAN MINI CART -->
    <div class="cart-wrapper" style="position: relative; display: inline-block;">
        <a href="#" id="cart-icon" class="fas fa-shopping-cart" 
        style="position: relative;"><span id="cart-count">0</span></a>
    <!-- MINI CART DROPDOWN -->
        <div id="mini-cart" class="mini-cart" style="display: none;">
            <div id="mini-cart-items"></div>
            <p>Total: Rp <span id="mini-cart-total">0</span></p>
             <div class="checkout-form">
    <label for="customer-name">Nama Pembeli:</label>
    <input type="text" id="customer-name" placeholder="Masukkan nama" required>

    <label for="customer-area">Wilayah:</label>
    <select id="customer-area" required>
      <option value="">-- Pilih Wilayah --</option>
      <option value="Penumangan">Penumangan</option>
      <option value="Penumangan Baru">Penumangan Baru</option>
      <option value="Panaragan Jaya Indah">Panaragan Jaya Indah</option>
      <option value="Panaragan Jaya Utama">Panaragan Jaya Utama</option>
      <option value="Tirta Kencana">Tirta Kencana</option>
      <option value="Tirta Makmur">Tirta Makmur</option>
      <option value="Pulung Kencana">Pulung Kencana</option>
      <option value="Chandra Kencana">Candra Kencana</option>
      <option value="Dayamurni">Dayamurni</option>
      <option value="Panaragan">Mulyo Asri</option>
    </select>

    <label for="customer-address">Alamat Spesifik:</label>
    <input type="text" id="customer-address" placeholder="Contoh: Jl. Merdeka No. 12">

    <label>Metode Pengambilan:</label>
    <div>
      <input type="radio" id="pickup" name="delivery-method" value="Ambil Sendiri" checked>
      <label for="pickup">Ambil Sendiri</label>
    </div>
    <div>
      <input type="radio" id="delivery" name="delivery-method" value="Antar">
      <label for="delivery">Antar</label>
    </div>

    <p style="font-size: 12px;"><strong>*Pembayaran dilakukan saat pesanan diterima</strong></p>
  </div>
           <button id="checkout-btn" class="checkout-btn">Checkout</button>
       
     </div>
      
  

    </div>

</header>

 <!-- header section ends -->

 <!-- home section starts -->

 <section class="home" id="home">

    <div class="content">
        <h3>Rosa Bakery</h3>
        <span> Roti Premium, Harga Bersahabat </span>
        <p>Selamat datang di toko roti kami, tempat di mana 
            setiap adonan dibuat dengan cinta dan kesabaran. 
            Roti kami dipanggang segar setiap hari menggunakan 
            bahan-bahan pilihan yang berkualitas. Mulai dari 
            roti klasik hingga kreasi modern, kami menghadirkan 
            cita rasa yang memanjakan lidah dan membawa kebahagiaan 
            di setiap gigitan. Karena bagi kami, roti bukan sekadar 
            makanan tapi bagian dari momen hangat keluarga.</p>
        <a href="logout.php" class="btn">logout</a>
    
    </div>

</section>
  <!-- home section ends -->

  <!-- about section starts -->

  <section class="about" id="about">

    <h1 class="heading"> <span> tentang </span> kami </h1>

    <div class="row">

        <div class="video-container">
            <video src="img/Videoaboutusnew.mp4" loop autoplay muted></video>
            <h3>Fresh From Oven</h3>
        </div>

        <div class="content">
            <h3>Kenapa Rosa Bakery?</h3>
            <p>Rosa Bakery selalu menghadirkan roti yang dipanggang segar setiap hari, 
            menggunakan bahan-bahan berkualitas tanpa pengawet. Setiap produk kami dibuat 
            dengan perhatian pada rasa, tekstur, dan kebersihan, sehingga menghasilkan 
            roti yang lembut, lezat, dan aman dikonsumsi. Dengan harga yang bersahabat 
            dan pelayanan yang ramah, kami berkomitmen memberikan pengalaman terbaik 
            bagi setiap pelanggan yang datang.</p>
           
        </div>

    </div>

  </section>

   <!-- about section ends -->

   <!-- icons section starts -->

    <section class="icons-container">

        <div class="icons">
            <img src="img/ceklist.jpg" alt="">
            <div class="info">
                <h3>Freshly Baked</h3>
                <span>kue selalu fresh setiap hari</span>
            </div>
        </div>

        <div class="icons">
            <img src="img/ceklist.jpg" alt="">
            <div class="info">
                <h3>Best Quality Ingredients</h3>
                <span>bahan pilihan & higienis</span>
            </div>
        </div>

        <div class="icons">
            <img src="img/ceklist.jpg" alt="">
            <div class="info">
                <h3>Halal Certified</h3>
                <span>jaminan halal & aman</span>
            </div>
        </div>

        <div class="icons">
            <img src="img/ceklist.jpg" alt="">
            <div class="info">
                <h3>Perfect for Gifting</h3>
                <span>cocok untuk hampers & hadiah</span>
            </div>
        </div>

    </section>

    <!-- icons section ends -->

    <!-- products section starts -->

     <section class="products" id="products">

        <h1 class="heading"> katalog <span> produk </span></h1>

        <div class="box-container">
    <?php 
    $produk = query("SELECT * FROM produk");
    foreach ($produk as $row) :
        $harga_asli = $row['harga'];
        $diskon = $row['diskon'];
        $harga_diskon = $harga_asli - ($harga_asli * $diskon / 100);
    ?>
    <div class="box">
        <?php if($diskon > 0): ?>
            <span class="discount">-<?= $diskon; ?>%</span>
        <?php endif; ?>
        <div class="image">
            <img src="img/<?= $row['gambar']; ?>" alt="">

            <div class="icons">
                <?php if ($row['stok'] > 0): ?>
                <a href="#" class="cart-btn" 
                   data-name="<?= $row['nama']; ?>" 
                   data-price="<?= $harga_diskon; ?>"><i class="fas fa-shopping-cart"></i> Tambah</a>
                <?php else: ?>
                  <button class="cart-btn" 
                  disabled style="background: grey; cursor: not-allowed; color: white; 
                  padding:8px; border-radius:5px;">Stok Habis</button>
                <?php endif; ?>
            </div>

        </div>
        <div class="content">
            <h3><?= $row['nama']; ?></h3>
            <div class="price">Rp <?= number_format($harga_diskon, 0, ',', '.'); ?>
            <p>Stok: <?= $row['stok']; ?></p>
                <?php if($diskon > 0): ?>
                    <span>Rp <?= number_format($harga_asli, 0, ',', '.'); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

     </section>
     <!-- products section ends -->

     <!-- review section starts -->

     <section class="review" id="review">

        <h1 class="heading">ulasan <span>pelanggan</span></h1> 

        <div class="box-container">

            <div class="box">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p>Kue dan rotinya selalu fresh setiap kali beli. 
                  Teksturnya lembut dan rasanya pas, nggak terlalu manis. 
                  Cocok buat suguhan tamu.</p>
                <div class="user">
                    <img src="img/profile.jpg" alt="">
                    <div class="user-info">
                        <h3>Adrian</h3>
                        <span>happy customer</span>
                    </div>
                </div>
                <span class="fas fa-quote-right"></span>
            </div>

             <div class="box">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <p>Rotinya enak banget, selalu fresh dan lembut. 
                  Favorit saya roti rasa coklat. 
                  Harganya juga terjangkau, cocok buat semua kalangan.</p>
                <div class="user">
                    <img src="img/profile.jpg" alt="">
                    <div class="user-info">
                        <h3>Andini</h3>
                        <span>happy customer</span>
                    </div>
                </div>
                <span class="fas fa-quote-right"></span>
            </div>
        </div>
        
     </section>

      <!-- review section ends -->

      <!-- contact section starts -->

      <section class="contact" id="contact">

  

  <div class="contact-info">
    <p><strong>Alamat:</strong> Jln diponogoro, 
    RW/RT: 06/03 Kelurahan Panaragan Jaya,<br> 
    Kec. Tulang Bawang Tengah, Kab  Tulang Bawang,Lampung <br><br> Hubungi:</p>

    

    <div class="social-icons">
      <a href="#" target="_blank"><i class="fab fa-whatsapp"></i></a>
      <a href="https://www.instagram.com/rosabakery_tubaba?igsh=MXA1dmI4Zml3aDFsbw%3D%3D&utm_source=qr"><i class="fab fa-instagram"></i></a>
      <a href="#" target="_blank"><i class="fab fa-tiktok"></i></a>
      <a href="mailto:rosabakery.tubaba@gmail.com" target="_blank"><i class="fas fa-envelope"> </i></a>
    </div>
  </div>
   <div class="credit"> created by <span> dafa nabila rosa </span> all rights reserved </div>
    </section>
         <!-- footer section ends -->

        

<script>
  let cart = JSON.parse(localStorage.getItem('cart')) || [];

  const miniCart = document.getElementById('mini-cart');
  const miniCartItems = document.getElementById('mini-cart-items');
  const miniCartTotal = document.getElementById('mini-cart-total');
  const cartCountSpan = document.getElementById('cart-count');
  const addToCartButtons = document.querySelectorAll('.cart-btn');
  const checkoutBtn = document.getElementById('checkout-btn');

  function saveCart() {
    localStorage.setItem('cart', JSON.stringify(cart));
  }

  function updateCartDisplay() {
    miniCartItems.innerHTML = '';
    let total = 0;

    cart.forEach((item, index) => {
      total += item.price * item.qty;

      const itemEl = document.createElement('div');
      itemEl.classList.add('cart-item');
      itemEl.innerHTML = `
        <p><strong>${item.name}</strong> - Rp ${item.price} x ${item.qty}</p>
        <button onclick="increaseQty(${index})">+</button>
        <button onclick="decreaseQty(${index})">-</button>
        <button onclick="removeItem(${index})">Hapus</button>
      `;
      miniCartItems.appendChild(itemEl);
    });

    miniCartTotal.textContent = total;
    cartCountSpan.textContent = cart.reduce((acc, item) => acc + item.qty, 0);
    saveCart();
  }

  function addToCart(name, price) {
    const index = cart.findIndex(item => item.name === name);

    if (index !== -1) {
      cart[index].qty += 1;
    } else {
      cart.push({ name, price, qty: 1 });
    }

    updateCartDisplay();
  }

  function increaseQty(index) {
    cart[index].qty += 1;
    updateCartDisplay();
  }

  function decreaseQty(index) {
    if (cart[index].qty > 1) {
      cart[index].qty -= 1;
    } else {
      cart.splice(index, 1);
    }
    updateCartDisplay();
  }

  function removeItem(index) {
    cart.splice(index, 1);
    updateCartDisplay();
  }



  // Tambahkan event listener ke semua tombol "Add to Cart"
  addToCartButtons.forEach(button => {
    button.addEventListener('click', function (e) {
      e.preventDefault();
      const name = this.getAttribute('data-name');
      const price = parseInt(this.getAttribute('data-price'));
      addToCart(name, price);
    });
  });

  // Toggle mini cart saat ikon shopping cart diklik
  document.getElementById('cart-icon').addEventListener('click', (e) => {
    e.preventDefault();
    miniCart.style.display = (miniCart.style.display === 'none' || miniCart.style.display === '') ? 'block' : 'none';
    updateCartDisplay();
  });

  // Tombol checkout
 checkoutBtn.addEventListener('click', () => {
  if (cart.length === 0) {
    alert("Keranjang belanja kosong.");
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

  fetch('checkout.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(payload)
  })
  .then(response => response.json())
  .then(data => {
    alert(data.message); // respons dari checkout.php
    cart = [];
    updateCartDisplay();
    miniCart.style.display = 'none';
  })
  .catch(error => {
    console.error('Error saat checkout:', error);
    alert("Gagal memproses pesanan.");
  });
});


  // Inisialisasi keranjang saat halaman dimuat
  updateCartDisplay();

  // Tutup mini cart saat klik di luar area keranjang
  document.addEventListener('click', function(e) {
    if (!e.target.closest('.cart-wrapper')) {
      miniCart.style.display = 'none';
    }
  });
</script>
















</body>
</html>