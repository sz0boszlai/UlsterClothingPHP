<?php
session_start();

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
$subtotal = 0;

foreach ($cart as $item) {
  $subtotal += (float)$item['price'];
}

$total = $subtotal + 3.99;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ulster Clothing – Cart</title>
  <link rel="stylesheet" href="shared.css" />
  <link rel="stylesheet" href="cart.css" />
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">

  <div class="page-title">
    <h1>Your Cart</h1>
    <p>Review your items and continue to checkout.</p>
  </div>

  <div class="cart-layout">

    <div class="cart-items">

      <?php if (count($cart) === 0): ?>

        <p class="empty-msg">Your cart is empty. <a href="shop.php">Go shopping</a></p>

      <?php else: ?>

        <?php foreach ($cart as $index => $item): ?>
          <div class="cart-row">
            <div class="cart-row-info">
              <p class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></p>
              <p class="cart-item-meta">Size: <?php echo htmlspecialchars($item['size']); ?></p>
            </div>

            <p class="cart-item-price">£<?php echo number_format((float)$item['price'], 2); ?></p>

            <form method="POST" action="remove_from_cart.php">
              <input type="hidden" name="index" value="<?php echo $index; ?>" />
              <button type="submit" class="remove-btn">Remove</button>
            </form>
          </div>
        <?php endforeach; ?>

      <?php endif; ?>

    </div>

    <aside class="cart-sidebar">

      <div class="cart-total-box">
        <h2>Order Total</h2>

        <div class="total-row">
          <span>Subtotal</span>
          <span>£<?php echo number_format($subtotal, 2); ?></span>
        </div>

        <div class="total-row">
          <span>Delivery</span>
          <span>£3.99</span>
        </div>

        <div class="total-row grand">
          <span>Total</span>
          <span>£<?php echo number_format($total, 2); ?></span>
        </div>
      </div>

      <div class="payment-options">
        <h2>Checkout</h2>

        <?php if (count($cart) === 0): ?>
          <p class="demo-note">Add items to your cart before checking out.</p>
          <a href="shop.php" class="btn place-order-btn">Go to Shop</a>
        <?php else: ?>
          <p class="demo-note">Continue to checkout to enter your delivery and payment details.</p>
          <a href="payment.php" class="btn place-order-btn">Proceed to Checkout</a>
        <?php endif; ?>
      </div>

    </aside>

  </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>