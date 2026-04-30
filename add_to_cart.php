<?php
session_start();
include 'db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

$name  = $_POST['name'] ?? '';
$size  = $_POST['size'] ?? '';
$price = $_POST['price'] ?? 0;

$product_id = null;

$stmt = mysqli_prepare($conn, "SELECT product_id FROM products WHERE product_name = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $name);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
  $product_id = $row['product_id'];
}

$_SESSION['cart'][] = [
  'product_id' => $product_id,
  'name'       => $name,
  'size'       => $size,
  'price'      => $price,
  'quantity'   => 1
];

echo json_encode([
  'success' => true,
  'count'   => count($_SESSION['cart'])
]);
?>