<?php
session_start();
include 'db_connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: admin.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login - Ulster Clothing</title>
  <link rel="stylesheet" href="shared.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">
  <h1>Admin Login</h1>

  <?php if ($error): ?>
    <p style="background:#ffe8e8; padding:15px; border-radius:8px;">
      <?php echo htmlspecialchars($error); ?>
    </p>
  <?php endif; ?>

  <form method="POST" style="max-width:400px;">
    <input type="text" name="username" placeholder="Username" required style="width:100%; padding:1rem; margin-bottom:1rem;">
    <input type="password" name="password" placeholder="Password" required style="width:100%; padding:1rem; margin-bottom:1rem;">
    <button type="submit" class="btn">Login</button>
  </form>

  <p style="margin-top:20px;">Test login: <strong>admin1</strong> / <strong>Adm!n2026</strong></p>
</div>

<?php include 'footer.php'; ?>

</body>
</html>