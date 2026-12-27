<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (!$cart) {
    header('Location: cart.php');
    exit;
}

$ids = implode(',', array_map('intval', array_keys($cart)));
$res = mysqli_query($conn, "SELECT * FROM menu_items WHERE id IN ($ids)");

$items = [];
$total = 0;

while ($r = mysqli_fetch_assoc($res)) {
    $r['qty'] = $cart[$r['id']];
    $r['subtotal'] = $r['qty'] * $r['price'];
    $total += $r['subtotal'];
    $items[] = $r;
}

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $payment_method = $_POST['payment_method'];
    $delivery_location=$_POST['delivery_location'];
    $mobile_number=$_POST['mobile_number'];

    mysqli_begin_transaction($conn);
    try {
        $stmt = mysqli_prepare($conn, "INSERT INTO orders (user_id, total, payment_method,delivery_location,mobile_number) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'idsss', $_SESSION['user_id'], $total, $payment_method,$delivery_location,$mobile_number);
        mysqli_stmt_execute($stmt);

        $order_id = mysqli_insert_id($conn);

        $stmt2 = mysqli_prepare($conn, "INSERT INTO order_items (order_id, menu_item_id, qty, price) VALUES (?,?,?,?)");
        foreach ($items as $it) {
            mysqli_stmt_bind_param($stmt2, 'iiid', $order_id, $it['id'], $it['qty'], $it['price']);
            mysqli_stmt_execute($stmt2);
        }

        mysqli_commit($conn);
        unset($_SESSION['cart']); // clear cart

        // Redirect to orders page for both Cash and UPI
        header('Location: orders.php');
        exit;

    } catch (Exception $e) {
        mysqli_rollback($conn);
        die('Order failed: ' . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Place Order</title>
<style>
body { font-family: Arial; background: #f2f2f2; padding: 20px; }
.container { max-width: 600px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px #888; }
h2 { text-align:center; }
button { width:100%; padding:12px; background:#ff9800; color:white; border:none; border-radius:8px; font-size:18px; cursor:pointer; }
button:hover { background:#e68900; }
#qr_preview { display:none; text-align:center; margin-top:15px; }
#qr_preview img { width:200px; height:200px; }
</style>
<script>
function showQR() {
    var method = document.querySelector('input[name="payment_method"]:checked').value;
    document.getElementById("qr_preview").style.display = (method === "UPI") ? "block" : "none";
}
</script>
</head>
<body>
<div class="container">
<h2>Confirm Order</h2>
<p>Total: ₹ <?php echo number_format($total,2); ?></p>

<form method="post">
     <label><b>Mobile Number:</b></label>
        <input type="number" name="mobile_number" placeholder="enter your mobile number" min="1000000000" max="9999999999"
        required 
        style="width=100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;">
        
    <label><b>Delivery Location:</b></label>
        <input type="text" name="delivery_location" placeholder="enter your location" 
        required 
        style="width=100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;">

    <label>
        <input type="radio" name="payment_method" value="Cash" required onclick="showQR()"> Cash On Delivery
    </label><br>
    <label>
        <input type="radio" name="payment_method" value="UPI" onclick="showQR()"> UPI Payment
    </label>

    <div id="qr_preview">
        <h4>Scan & Pay</h4>
        <img src="data:image/png;base64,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" alt="UPI QR Code">
        <p> <a href="cart.php" style="color:green; font-weight:bold;"></a>After payment, click Place Order</p>
    </div>
    <br>
    <button type="submit">Place Order</button>
    <a href="cart.php">Back to Cart</a>
</form>
</div>
</body>
</html>