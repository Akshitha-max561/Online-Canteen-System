<?php
require_once '../db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']); $password = $_POST['password'];
    $res = mysqli_query($conn, "SELECT id,name,password,role FROM users WHERE email='".mysqli_real_escape_string($conn,$email)."' LIMIT 1");
    if ($row = mysqli_fetch_assoc($res)) {
        if ($row['role'] === 'admin' && password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['role'] = 'admin';
            header('Location: dashboard.php'); exit;
        }
    }
    $error = 'Invalid admin credentials';
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin Login</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
  <div class="container">
    <h2>Admin Login</h2>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
      <input name="email" placeholder="Email" required>
      <input name="password" type="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body></html>