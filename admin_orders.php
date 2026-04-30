<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$orders = mysqli_query($conn, "
    SELECT 
        o.order_id,
        o.order_date,
        o.total_amount,
        o.shipping_address,
        o.order_status,
        c.first_name,
        c.last_name,
        p.payment_method,
        p.payment_status
    FROM orders o
    JOIN customers c ON o.customer_id = c.customer_id
    LEFT JOIN payments p ON o.order_id = p.order_id
    ORDER BY o.order_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Orders - Ulster Clothing</title>
  <link rel="stylesheet" href="shared.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">
  <h1>Orders</h1>

  <p><a href="admin.php">← Back to Admin Dashboard</a></p>

  <table border="1" cellpadding="10" cellspacing="0" style="width:100%; background:white;">
    <tr>
      <th>Order ID</th>
      <th>Customer</th>
      <th>Date</th>
      <th>Total</th>
      <th>Address</th>
      <th>Status</th>
      <th>Payment</th>
    </tr>

    <?php while ($order = mysqli_fetch_assoc($orders)): ?>
      <tr>
        <td><?php echo $order['order_id']; ?></td>
        <td><?php echo htmlspecialchars($order['first_name'] . " " . $order['last_name']); ?></td>
        <td><?php echo htmlspecialchars($order['order_date']); ?></td>
        <td>£<?php echo number_format($order['total_amount'], 2); ?></td>
        <td><?php echo htmlspecialchars($order['shipping_address']); ?></td>
        <td><?php echo htmlspecialchars($order['order_status']); ?></td>
        <td>
          <?php echo htmlspecialchars(($order['payment_method'] ?? 'N/A') . " - " . ($order['payment_status'] ?? 'N/A')); ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

</div>

<?php include 'footer.php'; ?>

</body>
</html>