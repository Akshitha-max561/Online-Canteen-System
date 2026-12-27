<?php
require_once 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$items = [];
$total = 0.0;
if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $res = mysqli_query($conn, "SELECT * FROM menu_items WHERE id IN ($ids)");
    while ($r = mysqli_fetch_assoc($res)) {
        $r['qty'] = $cart[$r['id']];
        $r['subtotal'] = $r['qty'] * $r['price'];
        $total += $r['subtotal'];
        $items[] = $r;
    }
}

// Handle update/remove
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update'])) {
        foreach ($_POST['qty'] as $id => $q) {
            $q = max(0, (int)$q);
            if ($q == 0) unset($_SESSION['cart'][$id]); else $_SESSION['cart'][$id] = $q;
        }
        header('Location: cart.php'); exit;
    }
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Cart</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <h2>Your Cart</h2>
    <p><a href="menu.php">Continue shopping</a> | <a href="logout.php">Logout</a></p>
    <?php if (empty($items)): ?>
      <p>Your cart is empty.</p>
    <?php else: ?>
      <form method="post">
        <table>
          <tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
          <?php foreach ($items as $it): ?>
          <tr>
            <td><?php echo htmlspecialchars($it['name']); ?></td>
            <td>₹ <?php echo number_format($it['price'],2); ?></td>
            <td><input name="qty[<?php echo $it['id']; ?>]" value="<?php echo $it['qty']; ?>" type="number" min="0"></td>
            <td>₹ <?php echo number_format($it['subtotal'],2); ?></td>
          </tr>
          <?php endforeach; ?>
        </table>
        <p>Total: ₹ <?php echo number_format($total,2); ?></p>
        <button name="update" type="submit">Update Cart</button>
        <a href="place_order.php" class="button">Place Order</a>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>