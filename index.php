<?php include 'db_connect.php'; ?>
<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ulster Clothing – Home</title>
  <link rel="stylesheet" href="shared.css" />
  <link rel="stylesheet" href="index.css" />
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="hero">
  <div class="hero-overlay"></div>
  <div class="hero-text">
    <h1>Simple clothes.<br>Made to last.</h1>
    <p>Everyday pieces from Northern Ireland.<br>No fuss, no fast fashion.</p>
    <a href="shop.php" class="btn hero-btn">Shop Now</a>
  </div>
</section>

<section class="page-wrap">

  <div class="page-title">
    <h2>Featured Pieces</h2>
    <p>A few things we think you'll like.</p>
  </div>

  <div class="product-grid">

    <div class="product-card">
      <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500&q=80" alt="Classic White Tee" />
      <div class="product-info">
        <h3>Classic White Tee</h3>
        <p class="price">£22.00</p>
        <button class="btn btn-outline" onclick="openPopup('tee')">View</button>
      </div>
    </div>

    <div class="product-card">
      <img src="https://rivetandhide.com/media/catalog/product/cache/7975480cd9de88228efb9a36cc427f71/DSC05070__10665.jpg" alt="Olive Field Jacket" />
      <div class="product-info">
        <h3>Olive Field Jacket</h3>
        <p class="price">£89.00</p>
        <button class="btn btn-outline" onclick="openPopup('jacket')">View</button>
      </div>
    </div>

    <div class="product-card">
      <img src="https://www.legendlondon.co/cdn/shop/files/legend-london-knitwear-sweater-knit-sweater-grey-marl-1205205680.jpg?v=1763290759&width=1500" alt="Grey Knit Sweater" />
      <div class="product-info">
        <h3>Grey Knit Sweater</h3>
        <p class="price">£47.00</p>
        <button class="btn btn-outline" onclick="openPopup('sweater')">View</button>
      </div>
    </div>

  </div>

  <div class="center-link">
    <a href="shop.php" class="btn">See All Products</a>
  </div>

</section>

<section class="about-strip">
  <div class="about-strip-inner">
    <div class="about-strip-text">
      <h2>Made in the North</h2>
      <p>We started Ulster Clothing because good clothes shouldn't cost the earth. Everything we make is built to last more than one season.</p>
      <a href="about.php" class="btn btn-outline">Our Story</a>
    </div>
    <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?w=600&q=80" alt="Clothing on a rail" />
  </div>
</section>

<div class="popup-backdrop" id="popup-tee">
  <div class="popup-box">
    <button class="popup-close" onclick="closePopup('tee')">&#10005;</button>
    <div class="popup-layout">
      <div class="popup-img">
        <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80" alt="Classic White Tee" />
      </div>
      <div class="popup-details">
        <h2>Classic White Tee</h2>
        <p class="popup-price">£22.00</p>
        <p class="popup-desc">A clean, simple white tee made from 100% organic cotton. Heavyweight enough not to go see-through. Gets softer with every wash.</p>
        <label class="size-label">Pick a size:</label>
        <div class="size-row" id="sizes-tee">
          <button class="size-btn" onclick="pickSize('tee', this)">XS</button>
          <button class="size-btn" onclick="pickSize('tee', this)">S</button>
          <button class="size-btn" onclick="pickSize('tee', this)">M</button>
          <button class="size-btn" onclick="pickSize('tee', this)">L</button>
          <button class="size-btn" onclick="pickSize('tee', this)">XL</button>
          <button class="size-btn" onclick="pickSize('tee', this)">XXL</button>
        </div>
        <button class="btn cart-btn" data-name="Classic White Tee" data-price="22.00" onclick="addToCart(this)">Add to Cart</button>
        <p class="cart-msg" id="msg-tee"></p>
        <ul class="popup-facts">
          <li><strong>Material:</strong> 100% Organic Cotton</li>
          <li><strong>Fit:</strong> Regular</li>
          <li><strong>Care:</strong> Machine wash 40°C</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<div class="popup-backdrop" id="popup-jacket">
  <div class="popup-box">
    <button class="popup-close" onclick="closePopup('jacket')">&#10005;</button>
    <div class="popup-layout">
      <div class="popup-img">
        <img src="https://rivetandhide.com/media/catalog/product/cache/7975480cd9de88228efb9a36cc427f71/DSC05070__10665.jpg" alt="Olive Field Jacket" />
      </div>
      <div class="popup-details">
        <span class="tag tag-new">New Arrival</span>
        <h2>Olive Field Jacket</h2>
        <p class="popup-price">£89.00</p>
        <p class="popup-desc">A relaxed field jacket made from cotton-canvas. Warm enough for autumn, light enough for spring. Two chest pockets, one big inside pocket. Unisex fit.</p>
        <label class="size-label">Pick a size:</label>
        <div class="size-row" id="sizes-jacket">
          <button class="size-btn" onclick="pickSize('jacket', this)">XS</button>
          <button class="size-btn" onclick="pickSize('jacket', this)">S</button>
          <button class="size-btn" onclick="pickSize('jacket', this)">M</button>
          <button class="size-btn" onclick="pickSize('jacket', this)">L</button>
          <button class="size-btn" onclick="pickSize('jacket', this)">XL</button>
          <button class="size-btn" disabled>XXL</button>
        </div>
        <button class="btn cart-btn" data-name="Olive Field Jacket" data-price="89.00" onclick="addToCart(this)">Add to Cart</button>
        <p class="cart-msg" id="msg-jacket"></p>
        <ul class="popup-facts">
          <li><strong>Material:</strong> 98% Cotton, 2% Elastane</li>
          <li><strong>Fit:</strong> Relaxed, unisex</li>
          <li><strong>Care:</strong> Machine wash 30°C, hang dry</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<div class="popup-backdrop" id="popup-sweater">
  <div class="popup-box">
    <button class="popup-close" onclick="closePopup('sweater')">&#10005;</button>
    <div class="popup-layout">
      <div class="popup-img">
        <img src="https://www.legendlondon.co/cdn/shop/files/legend-london-knitwear-sweater-knit-sweater-grey-marl-1205205680.jpg?v=1763290759&width=1500" alt="Grey Knit Sweater" />
      </div>
      <div class="popup-details">
        <h2>Grey Knit Sweater</h2>
        <p class="popup-price">£47.00</p>
        <p class="popup-desc">A mid-weight knit sweater in a neutral grey. Not itchy. Holds its shape after washing. Relaxed enough to wear over a shirt, clean enough to wear on its own.</p>
        <label class="size-label">Pick a size:</label>
        <div class="size-row" id="sizes-sweater">
          <button class="size-btn" onclick="pickSize('sweater', this)">XS</button>
          <button class="size-btn" onclick="pickSize('sweater', this)">S</button>
          <button class="size-btn" onclick="pickSize('sweater', this)">M</button>
          <button class="size-btn" onclick="pickSize('sweater', this)">L</button>
          <button class="size-btn" onclick="pickSize('sweater', this)">XL</button>
          <button class="size-btn" onclick="pickSize('sweater', this)">XXL</button>
        </div>
        <button class="btn cart-btn" data-name="Grey Knit Sweater" data-price="47.00" onclick="addToCart(this)">Add to Cart</button>
        <p class="cart-msg" id="msg-sweater"></p>
        <ul class="popup-facts">
          <li><strong>Material:</strong> 80% Merino Wool, 20% Nylon</li>
          <li><strong>Fit:</strong> Regular</li>
          <li><strong>Care:</strong> Hand wash cold, lay flat to dry</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<script>
var chosenSize = '';
var currentPopup = '';

function openPopup(name) {
  currentPopup = name;
  chosenSize = '';

  document.getElementById('popup-' + name).style.display = 'flex';
  document.body.style.overflow = 'hidden';
  document.getElementById('msg-' + name).textContent = '';

  var btns = document.getElementById('sizes-' + name).getElementsByTagName('button');
  for (var i = 0; i < btns.length; i++) {
    btns[i].classList.remove('selected');
  }
}

function closePopup(name) {
  document.getElementById('popup-' + name).style.display = 'none';
  document.body.style.overflow = '';
}

function pickSize(name, btn) {
  var btns = document.getElementById('sizes-' + name).getElementsByTagName('button');
  for (var i = 0; i < btns.length; i++) {
    btns[i].classList.remove('selected');
  }
  btn.classList.add('selected');
  chosenSize = btn.textContent;
}

function addToCart(btn) {
  var msg = document.getElementById('msg-' + currentPopup);

  if (chosenSize === '') {
    msg.textContent = 'Please pick a size first.';
    msg.style.color = '#b52424';
    return;
  }

  var data = new FormData();
  data.append('name', btn.getAttribute('data-name'));
  data.append('size', chosenSize);
  data.append('price', btn.getAttribute('data-price'));

  fetch('add_to_cart.php', { method: 'POST', body: data })
    .then(function(r) { return r.json(); })
    .then(function(res) {
      msg.textContent = 'Added to cart!';
      msg.style.color = 'var(--accent)';
      var count = document.getElementById('cartCount');
      if (count) count.textContent = res.count;
    });
}

var backdrops = document.getElementsByClassName('popup-backdrop');
for (var i = 0; i < backdrops.length; i++) {
  backdrops[i].addEventListener('click', function(e) {
    if (e.target === this) {
      this.style.display = 'none';
      document.body.style.overflow = '';
    }
  });
}
</script>

</body>
</html>
