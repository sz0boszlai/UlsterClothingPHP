<?php
session_start();

$index = (int)$_POST['index'];

if (isset($_SESSION['cart'][$index])) {
  array_splice($_SESSION['cart'], $index, 1);
}

header('Location: cart.php');
exit;
?>
