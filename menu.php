<?php
require_once 'db.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}
// Fetch menu
$res = mysqli_query($conn, "SELECT * FROM menu_items WHERE availability=1");
$items = [];
while ($r = mysqli_fetch_assoc($res)) $items[] = $r;

// Cart uses session: $_SESSION['cart'] = [id => qty]
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $id = (int)$_POST['item_id'];
    $qty = max(1, (int)$_POST['qty']);
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] += $qty; else $_SESSION['cart'][$id] = $qty;
    header('Location: cart.php'); exit;
}
?>

<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Menu</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <h2>Menu</h2>
    <marquee style=color:"red";>WELCOME</marquee>
    <p><?php echo htmlspecialchars($_SESSION['user_name']); ?> | <a href="orders.php">My Orders</a> | <a href="cart.php">Cart (<?php echo isset($_SESSION['cart'])?array_sum($_SESSION['cart']):0; ?>)</a> | <a href="logout.php">Logout</a> | <a href="info.php">settings</a></p>

    <div class="menu-grid">
      <?php foreach ($items as $it): ?>
        <div class="card">
          <img src="assets/images/<?php echo $it['image'];?>"
              alt="<?php echo htmlspecialchars($it['name']); ?>"
              width="150" height="150">
          <h3><?php echo htmlspecialchars($it['name']); ?></h3>
          <p><?php echo htmlspecialchars($it['description']); ?></p>
          <p>Price: ₹ <?php echo number_format($it['price'],2); ?></p>
          <form method="post">
            <input type="hidden" name="item_id" value="<?php echo $it['id']; ?>">
            <input name="qty" type="number" value="1" min="1">
            <button type="submit">Add to cart</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>