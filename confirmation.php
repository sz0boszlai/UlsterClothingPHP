<?php
session_start();

$order_id = $_GET['order_id'] ?? 'Unknown';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Confirmed - Ulster Clothing</title>
  <link rel="stylesheet" href="shared.css">
  <link rel="stylesheet" href="payment.css">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">

  <div style="background:#e8ffe8; padding:35px; border-radius:12px; text-align:center; margin-top:40px;">
    <h1>Order Confirmed</h1>
    <p>Thank you for your order. Your order has been recorded successfully.</p>

    <p style="font-size:1.2rem; margin-top:20px;">
      <strong>Order ID: <?php echo htmlspecialchars($order_id); ?></strong>
    </p>

    <p>We will process your order shortly.</p>

    <a href="shop.php" class="btn" style="margin-top:20px; display:inline-block;">Back to Shop</a>
  </div>

</div>

<?php include 'footer.php'; ?>

</body>
</html>