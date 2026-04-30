<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ulster Clothing – Product</title>
  <link rel="stylesheet" href="shared.css" />
  <link rel="stylesheet" href="product.css" />
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">

  <a href="shop.php" class="back-link">← Back to Shop</a>

  <div class="product-layout">

    <div class="product-img-wrap">
      <img id="mainImage" src="https://rivetandhide.com/media/catalog/product/cache/7975480cd9de88228efb9a36cc427f71/DSC05070__10665.jpg" alt="Olive Field Jacket" />
      <div class="thumbs">
        <img src="https://rivetandhide.com/media/catalog/product/cache/7975480cd9de88228efb9a36cc427f71/DSC05070__10665.jpg" alt="Front" class="thumb active" onclick="swapImage(this, 'https://rivetandhide.com/media/catalog/product/cache/7975480cd9de88228efb9a36cc427f71/DSC05070__10665.jpg')" />
      </div>
    </div>

    <div class="product-details">
      <span class="tag tag-new">New Arrival</span>
      <h1>Olive Field Jacket</h1>
      <p class="product-price">£89.00</p>
      <p class="product-desc">A relaxed field jacket made from cotton-canvas. Warm enough for autumn, light enough for spring. Two chest pockets, one big inside pocket. Unisex fit — order your normal size.</p>
      <div class="selector">
        <label>Size</label>
        <div class="size-buttons">
          <button class="size-btn" onclick="pickSize(this)">XS</button>
          <button class="size-btn" onclick="pickSize(this)">S</button>
          <button class="size-btn" onclick="pickSize(this)">M</button>
          <button class="size-btn" onclick="pickSize(this)">L</button>
          <button class="size-btn" onclick="pickSize(this)">XL</button>
          <button class="size-btn" disabled>XXL</button>
        </div>
      </div>
      <button class="btn add-cart-btn" onclick="addToCart()">Add to Cart</button>
      <p id="cartMsg" class="cart-msg"></p>
      <ul class="product-facts">
        <li><strong>Material:</strong> 98% Cotton, 2% Elastane</li>
        <li><strong>Fit:</strong> Relaxed, unisex</li>
        <li><strong>Care:</strong> Machine wash 30°C, hang dry</li>
      </ul>
    </div>

  </div>

</div>

<?php include 'footer.php'; ?>

<script>
var chosenSize = '';

function swapImage(thumb, src) {
  document.getElementById('mainImage').src = src;
  document.querySelectorAll('.thumb').forEach(function(t) { t.classList.remove('active'); });
  thumb.classList.add('active');
}

function pickSize(btn) {
  document.querySelectorAll('.size-btn').forEach(function(b) { b.classList.remove('selected'); });
  btn.classList.add('selected');
  chosenSize = btn.textContent;
}

function addToCart() {
  var msg = document.getElementById('cartMsg');
  if (!chosenSize) {
    msg.textContent = 'Please pick a size first.';
    msg.style.color = '#b52424';
    return;
  }
  msg.textContent = 'Added to cart! Size: ' + chosenSize;
  msg.style.color = 'var(--accent)';
}
</script>

</body>
</html>
