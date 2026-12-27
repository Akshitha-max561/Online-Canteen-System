<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (!$cart) {
    echo "<h2>Your cart is empty</h2>";
    exit;
}

// Calculate total price
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            padding: 30px;
        }

        .container {
            width: 450px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #888;
        }

        h2 {
            text-align: center;
        }

        .payment-option {
            margin: 15px 0;
        }

        #upiBox {
            display: none;
            text-align: center;
            margin-top: 20px;
        }

        #upiBox img {
            width: 250px;
            height: 250px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #ff9800;
            border: none;
            color: white;
            font-size: 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #e68900;
        }

        .total {
            font-size: 20px;
            font-weight: bold;
            text-align: right;
            margin-bottom: 10px;
        }
    </style>

    <script>
        function showUPI() {
            document.getElementById("upiBox").style.display = "block";
        }

        function hideUPI() {
            document.getElementById("upiBox").style.display = "none";
        }
    </script>
</head>
<body>

<div class="container">

    <h2>Checkout</h2>

    <div class="total">
        Total Amount: ₹<?php echo number_format($total, 2); ?>
    </div>

    <form action="place_order.php" method="post">
         <label><b>Mobile Number:</b></label>
        <input type="number" name="mobile_number" placeholder="enter your mobile number" min="1000000000" max="9999999999"
        required 
        style="width=100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;">

        <label><b>Delivery Location:</b></label>
        <input type="text" name="delivery_location" placeholder="enter your location" 
        required 
        style="width=100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc;">

        <label class="payment-option">
            <input type="radio" name="payment" value="cod" required onclick="hideUPI()"> Cash on Delivery
        </label>

        <label class="payment-option">
            <input type="radio" name="payment" value="upi" onclick="showUPI()"> UPI Payment
        </label>

        <!-- QR Code box -->
        <div id="upiBox">
            <h3>Scan & Pay</h3>
            <img src="assets/images/qr.png" alt="UPI QR Code">
            <p style="color: green; font-weight: bold;">After payment, click Confirm</p>
        </div>

        <button type="submit">Confirm Payment</button>

    </form>
</div>

</body>
</html>