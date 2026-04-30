<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_GET['delete'])) {
    $customer_id = (int)$_GET['delete'];

    $stmt = mysqli_prepare($conn, "DELETE FROM customers WHERE customer_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $customer_id);
    mysqli_stmt_execute($stmt);

    $message = "Customer deleted successfully.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $postcode = trim($_POST['postcode']);
    $country = trim($_POST['country']);
    $email = trim($_POST['email']);
    $phone_number = trim($_POST['phone_number']);

    $stmt = mysqli_prepare($conn, "
        INSERT INTO customers 
        (first_name, last_name, gender, address, city, postcode, country, email, phone_number)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssss",
        $first_name,
        $last_name,
        $gender,
        $address,
        $city,
        $postcode,
        $country,
        $email,
        $phone_number
    );

    mysqli_stmt_execute($stmt);

    $message = "Customer added successfully.";
}

$search = trim($_GET['search'] ?? '');

if ($search !== "") {
    $search_param = "%" . $search . "%";

    $stmt = mysqli_prepare($conn, "
        SELECT * FROM customers
        WHERE first_name LIKE ?
        OR last_name LIKE ?
        OR email LIKE ?
        OR city LIKE ?
        ORDER BY customer_id DESC
    ");

    mysqli_stmt_bind_param($stmt, "ssss", $search_param, $search_param, $search_param, $search_param);
    mysqli_stmt_execute($stmt);
    $customers = mysqli_stmt_get_result($stmt);
} else {
    $customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY customer_id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Customers - Ulster Clothing</title>
  <link rel="stylesheet" href="shared.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">
  <h1>Manage Customers</h1>

  <p><a href="admin.php">← Back to Admin Dashboard</a></p>

  <?php if ($message): ?>
    <p style="background:#e8ffe8; padding:15px; border-radius:8px;">
      <?php echo htmlspecialchars($message); ?>
    </p>
  <?php endif; ?>

  <h2>Add Customer</h2>

  <form method="POST" style="display:grid; gap:10px; max-width:600px;">
    <input type="text" name="first_name" placeholder="First name" required>
    <input type="text" name="last_name" placeholder="Last name" required>

    <select name="gender" required>
      <option value="F">F</option>
      <option value="M">M</option>
      <option value="Other">Other</option>
    </select>

    <input type="text" name="address" placeholder="Address" required>
    <input type="text" name="city" placeholder="City" required>
    <input type="text" name="postcode" placeholder="Postcode" required>
    <input type="text" name="country" placeholder="Country" value="UK">
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone_number" placeholder="Phone number">

    <button type="submit" class="btn">Add Customer</button>
  </form>

  <h2 style="margin-top:40px;">Search Customers</h2>

  <form method="GET" style="margin-bottom:20px;">
    <input type="text" name="search" placeholder="Search by name, email or city" value="<?php echo htmlspecialchars($search); ?>" style="padding:0.8rem; width:300px;">
    <button type="submit" class="btn">Search</button>
    <a href="admin_customers.php" class="btn">Reset</a>
  </form>

  <h2>Customer List</h2>

  <table border="1" cellpadding="10" cellspacing="0" style="width:100%; background:white;">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>City</th>
      <th>Action</th>
    </tr>

    <?php while ($customer = mysqli_fetch_assoc($customers)): ?>
      <tr>
        <td><?php echo $customer['customer_id']; ?></td>
        <td><?php echo htmlspecialchars($customer['first_name'] . " " . $customer['last_name']); ?></td>
        <td><?php echo htmlspecialchars($customer['email']); ?></td>
        <td><?php echo htmlspecialchars($customer['city']); ?></td>
        <td>
          <a href="admin_customers.php?delete=<?php echo $customer['customer_id']; ?>" onclick="return confirm('Delete this customer?');">
            Delete
          </a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>

</div>

<?php include 'footer.php'; ?>

</body>
</html>