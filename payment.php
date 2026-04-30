<?php
session_start();
include 'db_connect.php';

$message = "";
$error = "";

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
$subtotal = 0;

foreach ($cart as $item) {
  $subtotal += (float)$item['price'];
}

$delivery = 3.99;
$total = $subtotal + $delivery;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  if (count($cart) === 0) {
    $error = "Your cart is empty. Please add items before placing an order.";
  } else {

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $postcode = trim($_POST['postcode'] ?? '');
    $delivery_cost = (float)($_POST['delivery'] ?? 3.99);
    $payment_method = $_POST['payment_method'] ?? 'Card';

    $shipping_address = $address . ", " . $city . ", " . $postcode;
    $total_amount = $subtotal + $delivery_cost;

    mysqli_begin_transaction($conn);

    try {

      $stmt = mysqli_prepare($conn, "
        INSERT INTO customers
        (first_name, last_name, gender, address, city, postcode, country, email, phone_number)
        VALUES (?, ?, 'Other', ?, ?, ?, 'UK', ?, '')
        ON DUPLICATE KEY UPDATE
          first_name = VALUES(first_name),
          last_name = VALUES(last_name),
          address = VALUES(address),
          city = VALUES(city),
          postcode = VALUES(postcode)
      ");

      mysqli_stmt_bind_param($stmt, "ssssss", $first_name, $last_name, $address, $city, $postcode, $email);
      mysqli_stmt_execute($stmt);

      $customer_id = mysqli_insert_id($conn);

      if ($customer_id == 0) {
        $stmt = mysqli_prepare($conn, "SELECT customer_id FROM customers WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $customer = mysqli_fetch_assoc($result);
        $customer_id = $customer['customer_id'];
      }

      $stmt = mysqli_prepare($conn, "
        INSERT INTO orders
        (customer_id, total_amount, shipping_address, order_status)
        VALUES (?, ?, ?, 'Pending')
      ");

      mysqli_stmt_bind_param($stmt, "ids", $customer_id, $total_amount, $shipping_address);
      mysqli_stmt_execute($stmt);

      $order_id = mysqli_insert_id($conn);

      foreach ($cart as $item) {

        $product_id = $item['product_id'] ?? null;
        $product_name = $item['name'];
        $quantity = $item['quantity'] ?? 1;
        $unit_price = (float)$item['price'];

        if (!$product_id) {
          $product_query = mysqli_prepare($conn, "SELECT product_id FROM products WHERE product_name = ? LIMIT 1");
          mysqli_stmt_bind_param($product_query, "s", $product_name);
          mysqli_stmt_execute($product_query);
          $product_result = mysqli_stmt_get_result($product_query);
          $product = mysqli_fetch_assoc($product_result);

          if ($product) {
            $product_id = $product['product_id'];
          }
        }

        if ($product_id) {
          $item_stmt = mysqli_prepare($conn, "
            INSERT INTO order_items
            (order_id, product_id, quantity, unit_price)
            VALUES (?, ?, ?, ?)
          ");

          mysqli_stmt_bind_param($item_stmt, "iiid", $order_id, $product_id, $quantity, $unit_price);
          mysqli_stmt_execute($item_stmt);

          $stock_stmt = mysqli_prepare($conn, "
            UPDATE products
            SET stock_quantity = stock_quantity - ?
            WHERE product_id = ? AND stock_quantity >= ?
          ");

          mysqli_stmt_bind_param($stock_stmt, "iii", $quantity, $product_id, $quantity);
          mysqli_stmt_execute($stock_stmt);
        }
      }

      $transaction_reference = "TXN" . time();

      $payment_stmt = mysqli_prepare($conn, "
        INSERT INTO payments
        (order_id, payment_method, payment_status, transaction_reference)
        VALUES (?, ?, 'Paid', ?)
      ");

      mysqli_stmt_bind_param($payment_stmt, "iss", $order_id, $payment_method, $transaction_reference);
      mysqli_stmt_execute($payment_stmt);

      mysqli_commit($conn);

      $_SESSION['cart'] = [];
      $cart = [];
      $subtotal = 0;
      $delivery = 3.99;
      $total = 0;

      header("Location: confirmation.php?order_id=" . $order_id); 
      exit();

    } catch (Exception $e) {
      mysqli_rollback($conn);
      $error = "Order could not be saved: " . $e->getMessage();
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ulster Clothing – Checkout</title>
  <link rel="stylesheet" href="shared.css" />
  <link rel="stylesheet" href="payment.css" />
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">

  <div class="page-title">
    <h1>Checkout</h1>
    <p>Almost there. Fill in your details below.</p>
  </div>

  <?php if ($message !== ""): ?>
    <p style="background:#e8ffe8; padding:15px; border-radius:8px; margin-bottom:20px;">
      <?php echo htmlspecialchars($message); ?>
    </p>
  <?php endif; ?>

  <?php if ($error !== ""): ?>
    <p style="background:#ffe8e8; padding:15px; border-radius:8px; margin-bottom:20px;">
      <?php echo htmlspecialchars($error); ?>
    </p>
  <?php endif; ?>

  <div class="checkout-layout">

    <form method="POST" class="checkout-form">

      <h2>1. Your Details</h2>

      <div class="form-row">
        <div class="form-group">
          <label for="pFirst">First Name</label>
          <input type="text" id="pFirst" name="first_name" placeholder="First name" required />
        </div>

        <div class="form-group">
          <label for="pLast">Last Name</label>
          <input type="text" id="pLast" name="last_name" placeholder="Last name" required />
        </div>
      </div>

      <div class="form-group">
        <label for="pEmail">Email</label>
        <input type="email" id="pEmail" name="email" placeholder="your@email.com" required />
      </div>

      <hr class="divider" />

      <h2>2. Shipping Address</h2>

      <div class="form-group">
        <label for="pAddress">Street Address</label>
        <input type="text" id="pAddress" name="address" placeholder="12 Example Street" required />
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="pCity">City</label>
          <input type="text" id="pCity" name="city" placeholder="Belfast" required />
        </div>

        <div class="form-group">
          <label for="pPostcode">Postcode</label>
          <input type="text" id="pPostcode" name="postcode" placeholder="BT1 1AA" required />
        </div>
      </div>

      <hr class="divider" />

      <h2>3. Delivery</h2>

      <div class="delivery-options">
        <label class="delivery-option">
          <input type="radio" name="delivery" value="3.99" checked onchange="updateTotal(this.value)" />
          <span class="option-label">
            <strong>Standard – 3 to 5 days</strong>
            <span>£3.99</span>
          </span>
        </label>

        <label class="delivery-option">
          <input type="radio" name="delivery" value="7.99" onchange="updateTotal(this.value)" />
          <span class="option-label">
            <strong>Express – 1 to 2 days</strong>
            <span>£7.99</span>
          </span>
        </label>

        <label class="delivery-option">
          <input type="radio" name="delivery" value="0" onchange="updateTotal(this.value)" />
          <span class="option-label">
            <strong>Click &amp; Collect – Belfast office</strong>
            <span>Free</span>
          </span>
        </label>
      </div>

      <hr class="divider" />

      <h2>4. Payment</h2>

      <p class="demo-note">⚠ This is a demo checkout. No real payment is taken.</p>

      <div class="form-group">
        <label for="payment_method">Payment Method</label>
        <select id="payment_method" name="payment_method" required>
          <option value="Card">Card</option>
          <option value="PayPal">PayPal</option>
          <option value="Apple Pay">Apple Pay</option>
        </select>
      </div>

      <div class="form-group">
        <label for="pCardName">Name on Card</label>
        <input type="text" id="pCardName" placeholder="As shown on card" />
      </div>

      <div class="form-group">
        <label for="pCardNum">Card Number</label>
        <input type="text" id="pCardNum" placeholder="1234 5678 9012 3456" maxlength="19" oninput="formatCard(this)" />
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="pExpiry">Expiry</label>
          <input type="text" id="pExpiry" placeholder="MM / YY" maxlength="7" oninput="formatExpiry(this)" />
        </div>

        <div class="form-group">
          <label for="pCvv">CVV</label>
          <input type="text" id="pCvv" placeholder="123" maxlength="4" />
        </div>
      </div>

      <button type="submit" class="btn" style="width:100%; padding:0.9rem;">Place Order</button>

    </form>

    <aside class="order-summary">
      <h2>Order Summary</h2>

      <div class="summary-items">

        <?php if (count($cart) === 0): ?>

          <p>Your cart is currently empty.</p>

        <?php else: ?>

          <?php foreach ($cart as $item): ?>
            <div class="summary-item">
              <div class="item-details">
                <p class="item-name"><?php echo htmlspecialchars($item['name']); ?></p>
                <p class="item-meta">Size: <?php echo htmlspecialchars($item['size']); ?> &nbsp;·&nbsp; Qty: <?php echo (int)($item['quantity'] ?? 1); ?></p>
              </div>
              <p class="item-price">£<?php echo number_format((float)$item['price'], 2); ?></p>
            </div>
          <?php endforeach; ?>

        <?php endif; ?>

      </div>

      <div class="summary-totals">
        <div class="total-row">
          <span>Subtotal</span>
          <span>£<?php echo number_format($subtotal, 2); ?></span>
        </div>

        <div class="total-row">
          <span>Delivery</span>
          <span id="deliveryDisplay">£3.99</span>
        </div>

        <div class="total-row grand">
          <span>Total</span>
          <span id="grandTotal">£<?php echo number_format($total, 2); ?></span>
        </div>
      </div>
    </aside>

  </div>

</div>

<?php include 'footer.php'; ?>

<script>
var subtotal = <?php echo json_encode($subtotal); ?>;

function updateTotal(delivery) {
  var d = parseFloat(delivery);
  var total = subtotal + d;

  document.getElementById('deliveryDisplay').textContent = d === 0 ? 'Free' : '£' + d.toFixed(2);
  document.getElementById('grandTotal').textContent = '£' + total.toFixed(2);
}

function formatCard(input) {
  var digits = input.value.replace(/\D/g, '').substring(0, 16);
  input.value = digits.replace(/(.{4})/g, '$1 ').trim();
}

function formatExpiry(input) {
  var digits = input.value.replace(/\D/g, '').substring(0, 4);

  if (digits.length >= 3) {
    digits = digits.substring(0, 2) + ' / ' + digits.substring(2);
  }

  input.value = digits;
}
</script>

</body>
</html>