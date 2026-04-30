<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Ulster Clothing</title>
  <link rel="stylesheet" href="shared.css">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">
  <h1>Admin Dashboard</h1>

  <p>
    Logged in as:
    <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
    (<?php echo htmlspecialchars($_SESSION['role']); ?>)
  </p>

  <div style="display:grid; gap:20px; max-width:500px; margin-top:30px;">

    <a href="admin_customers.php" class="btn">Manage Customers</a>

    <a href="admin_orders.php" class="btn">View Orders</a>

    <a href="admin_orders.php" class="btn">Track Orders</a>

    <a href="logout.php" class="btn" style="background:#b52424;">Logout</a>

  </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>