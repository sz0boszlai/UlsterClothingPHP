<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>

<nav class="nav">
  <a href="index.php" class="nav-logo">Ulster Clothing</a>

  <ul class="nav-links" id="navLinks">
    <li><a href="index.php">Home</a></li>
    <li><a href="shop.php">Shop</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="reviews.php">Reviews</a></li>
    <li><a href="contact.php">Contact</a></li>

    <?php if (isset($_SESSION['user_id'])): ?>
      <li><a href="admin.php">Admin</a></li>
      <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
      <li><a href="login.php">Login</a></li>
    <?php endif; ?>

    <li><a href="cart.php">🛒 Cart (<span id="cartCount"><?php echo $cartCount; ?></span>)</a></li>
  </ul>

  <button class="nav-toggle" onclick="toggleNav()">&#9776;</button>
</nav>

<script>
function toggleNav() {
  document.getElementById('navLinks').classList.toggle('open');
}

document.querySelectorAll('.nav-links a').forEach(function(link) {
  if (link.href === window.location.href) {
    link.classList.add('active');
  }
});
</script>