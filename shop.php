<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ulster Clothing – Shop</title>
  <link rel="stylesheet" href="shared.css" />
  <link rel="stylesheet" href="shop.css" />
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">

  <div class="page-title">
    <h1>Shop</h1>
    <p>Simple, well-made clothes for every day.</p>
  </div>

  <div class="filters">
    <button class="filter-btn active" data-filter="all">All</button>
    <button class="filter-btn" data-filter="men">Men</button>
    <button class="filter-btn" data-filter="women">Women</button>
    <button class="filter-btn" data-filter="new">New In</button>
    <button class="filter-btn" data-filter="sale">Sale</button>
  </div>

  <div class="product-grid" id="productGrid">

    <div class="product-card" data-category="men">
      <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500&q=80" alt="Classic White Tee" />
      <div class="product-info">
        <h3>Classic White Tee</h3>
        <p class="price">£22.00</p>
        <button class="btn" onclick="openPopup('tee')">View</button>
      </div>
    </div>

    <div class="product-card" data-category="men">
      <img src="https://rivetandhide.com/media/catalog/product/cache/7975480cd9de88228efb9a36cc427f71/DSC05070__10665.jpg" alt="Olive Field Jacket" />
      <div class="product-info">
        <span class="tag tag-new">New</span>
        <h3>Olive Field Jacket</h3>
        <p class="price">£89.00</p>
        <button class="btn" onclick="openPopup('jacket')">View</button>
      </div>
    </div>

    <div class="product-card" data-category="women">
      <img src="https://www.legendlondon.co/cdn/shop/files/legend-london-knitwear-sweater-knit-sweater-grey-marl-1205205680.jpg?v=1763290759&width=1500" alt="Grey Knit Sweater" />
      <div class="product-info">
        <h3>Grey Knit Sweater</h3>
        <p class="price">£47.00</p>
        <button class="btn" onclick="openPopup('sweater')">View</button>
      </div>
    </div>

    <div class="product-card" data-category="women">
      <img src="https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcRg9GHA8h5jZypymWAzyV3ls4O9E2FZgZi-1u0vmbYCgtoc-1wOfREmWRLcdR-JvJ--lmxbfV-W-yAOAsCb8YXNQAY1EqcBVyIa83wmUSZcgRZOwhXByNpRYQ&usqp=CAc" alt="Wrap Midi Dress" />
      <div class="product-info">
        <span class="tag tag-new">New</span>
        <h3>Wrap Midi Dress</h3>
        <p class="price">£59.00</p>
        <button class="btn" onclick="openPopup('dress')">View</button>
      </div>
    </div>

    <div class="product-card" data-category="sale">
      <img src="https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=500&q=80" alt="Linen Trousers" />
      <div class="product-info">
        <span class="tag tag-sale">Sale</span>
        <h3>Linen Trousers</h3>
        <p class="price">£38.00 <span class="old-price">£55.00</span></p>
        <button class="btn" onclick="openPopup('trousers')">View</button>
      </div>
    </div>

    <div class="product-card" data-category="men">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRWmQLwwSWh-tq4m7PxzRW1NLcaGbQRy82I8w&s" alt="Navy Hoodie" />
      <div class="product-info">
        <h3>Navy Hoodie</h3>
        <p class="price">£54.00</p>
        <button class="btn" onclick="openPopup('hoodie')">View</button>
      </div>
    </div>

    <div class="product-card" data-category="new">
      <img src="https://www.apricotonline.co.uk/dw/image/v2/BFZV_PRD/on/demandware.static/-/Sites-master-catalog-GB/default/dw3dcd4a0e/images/large/5051839806160.jpg?sw=580&sh=772" alt="Rust Corduroy Shirt" />
      <div class="product-info">
        <span class="tag tag-new">New</span>
        <h3>Rust Corduroy Shirt</h3>
        <p class="price">£72.00</p>
        <button class="btn" onclick="openPopup('shirt')">View</button>
      </div>
    </div>

    <div class="product-card" data-category="sale">
      <img src="https://www.robertold.co.uk/cdn/shop/files/17787-Dark-Brown_074cb265-73da-45f2-90b9-0e34bad1c215.jpg?v=1746089094" alt="Tan Leather Sneakers" />
      <div class="product-info">
        <span class="tag tag-sale">Sale</span>
        <h3>Tan Leather Sneakers</h3>
        <p class="price">£48.00 <span class="old-price">£64.00</span></p>
        <button class="btn" onclick="openPopup('sneakers')">View</button>
      </div>
    </div>

  </div>

  <p id="noResults" style="display:none; color:var(--muted); margin-top:2rem;">
    No products in this category yet.
  </p>

</div>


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


<div class="popup-backdrop" id="popup-dress">
  <div class="popup-box">
    <button class="popup-close" onclick="closePopup('dress')">&#10005;</button>
    <div class="popup-layout">
      <div class="popup-img">
        <img src="https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcRg9GHA8h5jZypymWAzyV3ls4O9E2FZgZi-1u0vmbYCgtoc-1wOfREmWRLcdR-JvJ--lmxbfV-W-yAOAsCb8YXNQAY1EqcBVyIa83wmUSZcgRZOwhXByNpRYQ&usqp=CAc" alt="Wrap Midi Dress" />
      </div>
      <div class="popup-details">
        <span class="tag tag-new">New Arrival</span>
        <h2>Wrap Midi Dress</h2>
        <p class="popup-price">£59.00</p>
        <p class="popup-desc">A classic wrap dress in a soft, flowy fabric. The adjustable tie means it fits a range of body shapes. Midi length. Works dressed up or dressed down.</p>
        <label class="size-label">Pick a size:</label>
        <div class="size-row" id="sizes-dress">
          <button class="size-btn" onclick="pickSize('dress', this)">XS</button>
          <button class="size-btn" onclick="pickSize('dress', this)">S</button>
          <button class="size-btn" onclick="pickSize('dress', this)">M</button>
          <button class="size-btn" onclick="pickSize('dress', this)">L</button>
          <button class="size-btn" onclick="pickSize('dress', this)">XL</button>
          <button class="size-btn" onclick="pickSize('dress', this)">XXL</button>
        </div>
        <button class="btn cart-btn" data-name="Wrap Midi Dress" data-price="59.00" onclick="addToCart(this)">Add to Cart</button>
        <p class="cart-msg" id="msg-dress"></p>
        <ul class="popup-facts">
          <li><strong>Material:</strong> 100% Viscose</li>
          <li><strong>Fit:</strong> Adjustable wrap</li>
          <li><strong>Care:</strong> Machine wash 30°C, hang dry</li>
        </ul>
      </div>
    </div>
  </div>
</div>


<div class="popup-backdrop" id="popup-trousers">
  <div class="popup-box">
    <button class="popup-close" onclick="closePopup('trousers')">&#10005;</button>
    <div class="popup-layout">
      <div class="popup-img">
        <img src="https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=600&q=80" alt="Linen Trousers" />
      </div>
      <div class="popup-details">
        <span class="tag tag-sale">Sale</span>
        <h2>Linen Trousers</h2>
        <p class="popup-price">£38.00 <span class="old-price">£55.00</span></p>
        <p class="popup-desc">Lightweight linen trousers with an elasticated waistband and two side pockets. Comfortable straight away. Great for warmer days.</p>
        <label class="size-label">Pick a size:</label>
        <div class="size-row" id="sizes-trousers">
          <button class="size-btn" onclick="pickSize('trousers', this)">XS</button>
          <button class="size-btn" onclick="pickSize('trousers', this)">S</button>
          <button class="size-btn" onclick="pickSize('trousers', this)">M</button>
          <button class="size-btn" onclick="pickSize('trousers', this)">L</button>
          <button class="size-btn" onclick="pickSize('trousers', this)">XL</button>
          <button class="size-btn" disabled>XXL</button>
        </div>
        <button class="btn cart-btn" data-name="Linen Trousers" data-price="38.00" onclick="addToCart(this)">Add to Cart</button>
        <p class="cart-msg" id="msg-trousers"></p>
        <ul class="popup-facts">
          <li><strong>Material:</strong> 100% Linen</li>
          <li><strong>Fit:</strong> Relaxed, elasticated waist</li>
          <li><strong>Care:</strong> Machine wash 30°C, hang dry</li>
        </ul>
      </div>
    </div>
  </div>
</div>


<div class="popup-backdrop" id="popup-hoodie">
  <div class="popup-box">
    <button class="popup-close" onclick="closePopup('hoodie')">&#10005;</button>
    <div class="popup-layout">
      <div class="popup-img">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRWmQLwwSWh-tq4m7PxzRW1NLcaGbQRy82I8w&s" alt="Navy Hoodie" />
      </div>
      <div class="popup-details">
        <h2>Navy Hoodie</h2>
        <p class="popup-price">£54.00</p>
        <p class="popup-desc">A proper heavyweight hoodie — 380gsm fleece so it actually keeps you warm. Kangaroo pocket, adjustable drawstring, ribbed cuffs.</p>
        <label class="size-label">Pick a size:</label>
        <div class="size-row" id="sizes-hoodie">
          <button class="size-btn" onclick="pickSize('hoodie', this)">XS</button>
          <button class="size-btn" onclick="pickSize('hoodie', this)">S</button>
          <button class="size-btn" onclick="pickSize('hoodie', this)">M</button>
          <button class="size-btn" onclick="pickSize('hoodie', this)">L</button>
          <button class="size-btn" onclick="pickSize('hoodie', this)">XL</button>
          <button class="size-btn" onclick="pickSize('hoodie', this)">XXL</button>
        </div>
        <button class="btn cart-btn" data-name="Navy Hoodie" data-price="54.00" onclick="addToCart(this)">Add to Cart</button>
        <p class="cart-msg" id="msg-hoodie"></p>
        <ul class="popup-facts">
          <li><strong>Material:</strong> 80% Cotton, 20% Polyester</li>
          <li><strong>Fit:</strong> Regular</li>
          <li><strong>Care:</strong> Machine wash 40°C</li>
        </ul>
      </div>
    </div>
  </div>
</div>


<div class="popup-backdrop" id="popup-shirt">
  <div class="popup-box">
    <button class="popup-close" onclick="closePopup('shirt')">&#10005;</button>
    <div class="popup-layout">
      <div class="popup-img">
        <img src="https://www.apricotonline.co.uk/dw/image/v2/BFZV_PRD/on/demandware.static/-/Sites-master-catalog-GB/default/dw3dcd4a0e/images/large/5051839806160.jpg?sw=580&sh=772" alt="Rust Corduroy Shirt" />
      </div>
      <div class="popup-details">
        <span class="tag tag-new">New Arrival</span>
        <h2>Rust Corduroy Shirt</h2>
        <p class="popup-price">£72.00</p>
        <p class="popup-desc">A fine-wale corduroy overshirt in a warm rust colour. Thick enough to wear as a light jacket, comfortable enough to wear indoors. Two chest pockets.</p>
        <label class="size-label">Pick a size:</label>
        <div class="size-row" id="sizes-shirt">
          <button class="size-btn" onclick="pickSize('shirt', this)">XS</button>
          <button class="size-btn" onclick="pickSize('shirt', this)">S</button>
          <button class="size-btn" onclick="pickSize('shirt', this)">M</button>
          <button class="size-btn" onclick="pickSize('shirt', this)">L</button>
          <button class="size-btn" onclick="pickSize('shirt', this)">XL</button>
          <button class="size-btn" onclick="pickSize('shirt', this)">XXL</button>
        </div>
        <button class="btn cart-btn" data-name="Rust Corduroy Shirt" data-price="72.00" onclick="addToCart(this)">Add to Cart</button>
        <p class="cart-msg" id="msg-shirt"></p>
        <ul class="popup-facts">
          <li><strong>Material:</strong> 100% Cotton Corduroy</li>
          <li><strong>Fit:</strong> Relaxed overshirt</li>
          <li><strong>Care:</strong> Machine wash 30°C, hang dry</li>
        </ul>
      </div>
    </div>
  </div>
</div>


<div class="popup-backdrop" id="popup-sneakers">
  <div class="popup-box">
    <button class="popup-close" onclick="closePopup('sneakers')">&#10005;</button>
    <div class="popup-layout">
      <div class="popup-img">
        <img src="https://www.robertold.co.uk/cdn/shop/files/17787-Dark-Brown_074cb265-73da-45f2-90b9-0e34bad1c215.jpg?v=1746089094" alt="Tan Leather Sneakers" />
      </div>
      <div class="popup-details">
        <span class="tag tag-sale">Sale</span>
        <h2>Tan Leather Sneakers</h2>
        <p class="popup-price">£48.00 <span class="old-price">£64.00</span></p>
        <p class="popup-desc">A clean, minimal leather sneaker in a warm tan. Rubber sole, cushioned insole. Gets better looking as it wears in.</p>
        <label class="size-label">Pick a size (UK):</label>
        <div class="size-row" id="sizes-sneakers">
          <button class="size-btn" onclick="pickSize('sneakers', this)">5</button>
          <button class="size-btn" onclick="pickSize('sneakers', this)">6</button>
          <button class="size-btn" onclick="pickSize('sneakers', this)">7</button>
          <button class="size-btn" onclick="pickSize('sneakers', this)">8</button>
          <button class="size-btn" onclick="pickSize('sneakers', this)">9</button>
          <button class="size-btn" onclick="pickSize('sneakers', this)">10</button>
          <button class="size-btn" onclick="pickSize('sneakers', this)">11</button>
          <button class="size-btn" disabled>12</button>
        </div>
        <button class="btn cart-btn" data-name="Tan Leather Sneakers" data-price="48.00" onclick="addToCart(this)">Add to Cart</button>
        <p class="cart-msg" id="msg-sneakers"></p>
        <ul class="popup-facts">
          <li><strong>Material:</strong> Full-grain leather, rubber sole</li>
          <li><strong>Fit:</strong> True to size</li>
          <li><strong>Care:</strong> Wipe with damp cloth</li>
        </ul>
      </div>
    </div>
  </div>
</div>


<?php include 'footer.php'; ?>


<script>
var chosenSize = "";
var currentPopup = "";

function openPopup(productName) {
  currentPopup = productName;
  chosenSize = "";

  var popup = document.getElementById("popup-" + productName);
  popup.style.display = "flex";
  document.body.style.overflow = "hidden";

  document.getElementById("msg-" + productName).textContent = "";

  var allSizeBtns = document.getElementById("sizes-" + productName).getElementsByTagName("button");
  for (var i = 0; i < allSizeBtns.length; i++) {
    allSizeBtns[i].classList.remove("selected");
  }
}

function closePopup(productName) {
  document.getElementById("popup-" + productName).style.display = "none";
  document.body.style.overflow = "";
}

function pickSize(productName, btn) {
  var allSizeBtns = document.getElementById("sizes-" + productName).getElementsByTagName("button");
  for (var i = 0; i < allSizeBtns.length; i++) {
    allSizeBtns[i].classList.remove("selected");
  }
  btn.classList.add("selected");
  chosenSize = btn.textContent;
}

function addToCart(btn) {
  var msg = document.getElementById("msg-" + currentPopup);

  if (chosenSize === "") {
    msg.textContent = "Please pick a size first.";
    msg.style.color = "#b52424";
    return;
  }

  var formData = new FormData();
  formData.append("name",  btn.getAttribute("data-name"));
  formData.append("size",  chosenSize);
  formData.append("price", btn.getAttribute("data-price"));

  fetch("add_to_cart.php", {
    method: "POST",
    body: formData
  })
  .then(function(response) { return response.json(); })
  .then(function(data) {
    msg.textContent = "Added to cart!";
    msg.style.color = "var(--accent)";

    var countEl = document.getElementById("cartCount");
    if (countEl) countEl.textContent = data.count;
  });
}

var backdrops = document.getElementsByClassName("popup-backdrop");
for (var i = 0; i < backdrops.length; i++) {
  backdrops[i].addEventListener("click", function(event) {
    if (event.target === this) {
      this.style.display = "none";
      document.body.style.overflow = "";
    }
  });
}

var filterBtns = document.getElementsByClassName("filter-btn");
var productCards = document.getElementsByClassName("product-card");
var noResultsMsg = document.getElementById("noResults");

for (var i = 0; i < filterBtns.length; i++) {
  filterBtns[i].addEventListener("click", function() {
    for (var j = 0; j < filterBtns.length; j++) {
      filterBtns[j].classList.remove("active");
    }
    this.classList.add("active");

    var chosen = this.getAttribute("data-filter");
    var visibleCount = 0;

    for (var k = 0; k < productCards.length; k++) {
      var cardCategory = productCards[k].getAttribute("data-category");
      if (chosen === "all" || cardCategory === chosen) {
        productCards[k].style.display = "";
        visibleCount++;
      } else {
        productCards[k].style.display = "none";
      }
    }

    if (visibleCount === 0) {
      noResultsMsg.style.display = "block";
    } else {
      noResultsMsg.style.display = "none";
    }
  });
}
</script>

</body>
</html>
