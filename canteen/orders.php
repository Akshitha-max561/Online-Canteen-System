<?php
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$uid = $_SESSION['user_id'];
$res = mysqli_query($conn, "SELECT * FROM orders WHERE user_id=$uid ORDER BY order_date DESC");

$orders = [];
while ($r = mysqli_fetch_assoc($res)) $orders[] = $r;
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>My Orders</title>
  <link rel="stylesheet" href="assets/css/orders.css">
</head>
<body>
  <div class="container">
    <h2>My Orders</h2>

    <?php if (isset($_GET['placed'])) echo '<p class="success">Order placed successfully.</p>'; ?>

    <p><a href="menu.php">Menu</a></p>

    <?php if (empty($orders)) { ?>
        <p>No orders yet.</p>
    <?php } else { ?>

      <table>
        <tr><th>ID</th><th>Total</th><th>Status</th><th>Date</th></tr>

        <?php foreach ($orders as $o) { ?>
        <tr>
          <td><?= $o['id'] ?></td>
          <td>₹ <?= number_format($o['total'],2) ?></td>
          <td><?= $o['status'] ?></td>
          <td><?= $o['order_date'] ?></td>
        </tr>
        <?php } ?>

      </table>

    <?php } ?>
  </div>
</body>
</html>