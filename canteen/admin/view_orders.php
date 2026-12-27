<?php
require_once '../db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin') { header('Location: admin_login.php'); exit; }

if (isset($_POST['update_status'])) {
    $oid = (int)$_POST['order_id']; $status = $_POST['status'];
    mysqli_query($conn, "UPDATE orders SET status='".mysqli_real_escape_string($conn,$status)."' WHERE id=$oid");
    header('Location: view_orders.php'); exit;
}

$res = mysqli_query($conn, "SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id=u.id ORDER BY o.order_date DESC");
$orders=[]; while($r=mysqli_fetch_assoc($res)) $orders[]=$r;
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>View Orders</title><link rel="stylesheet" href="../assets/css/orders1.css"></head>
<body>
  <div class="container">
    <h2>All Orders</h2>
    <p><a href="dashboard.php">Back</a></p>
    <table>
      <tr><th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Date</th><th>Location</th><th>PH No</th><th>Items</th><th>Action</th></tr>
      <?php foreach($orders as $o): ?>
      <tr>
        <td><?php echo $o['id']; ?></td>
        <td><?php echo htmlspecialchars($o['user_name']); ?></td>
        <td>₹ <?php echo number_format($o['total'],2); ?></td>
        <td><?php echo $o['status']; ?></td>
        <td><?php echo $o['order_date']; ?></td>
        <td><?php echo htmlspecialchars($o['delivery_location']); ?></td>
        <td><?php echo htmlspecialchars($o['mobile_number']); ?></td>
        <td>
          <?php
            $res2 = mysqli_query($conn, "SELECT oi.*, m.name FROM order_items oi JOIN menu_items m ON oi.menu_item_id=m.id WHERE order_id=".$o['id']);
            while($it=mysqli_fetch_assoc($res2)) echo htmlspecialchars($it['name'])." x".$it['qty']."<br>";
          ?>
        </td>
        <td>
          <form method="post">
            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
            <select name="status">
              <option <?php if($o['status']=='pending') echo 'selected'; ?>>pending</option>
              <option <?php if($o['status']=='confirmed') echo 'selected'; ?>>confirmed</option>
              <option <?php if($o['status']=='served') echo 'selected'; ?>>served</option>
              <option <?php if($o['status']=='cancelled') echo 'selected'; ?>>cancelled</option>
            </select>
            <button name="update_status">Update</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</body></html>