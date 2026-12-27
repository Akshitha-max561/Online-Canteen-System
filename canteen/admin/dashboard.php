<?php  
require_once '../db.php';  
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin') { 
    header('Location: admin_login.php'); 
    exit; 
}  

// Quick stats  
$userCount = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='user'"))[0];  
$menuCount = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM menu_items"))[0];  
$ordersToday = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders WHERE DATE(order_date)=CURDATE()"))[0];  
$salesToday = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) FROM orders WHERE DATE(order_date)=CURDATE()"))[0];  
?>  

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>

<style>
    body {
        margin: 0;
        font-family: Arial;

        /* Background image */
        background: url("data:image/jpeg;base64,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") no-repeat center center fixed;
        background-size: cover;
    }

    /* Dark overlay */
    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(20, 20, 20, 0.5);
        z-index: -1;
    }

    /* Sidebar */
    .sidebar {
        width: 240px;
        height: 100vh;
        background: rgba(30, 39, 46, 0.95);
        position: fixed;
        top: 0;
        left: 0;
        padding-top: 20px;
        color: white;
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 25px;
    }

    .sidebar a {
        display: block;
        padding: 14px 25px;
        color: white;
        text-decoration: none;
        font-size: 18px;
        margin: 5px 0;
        transition: 0.3s;
    }

    .sidebar a:hover {
        background: #485460;
        padding-left: 35px;
    }

    /* Main content */
    .content {
        margin-left: 260px;
        padding: 20px;
        color: white;
    }

    .stats {
        display: flex;
        gap: 20px;
        margin-top: 20px;
        flex-wrap: wrap;
    }

    .stat {
        background: rgba(255, 255, 255, 0.85);
        color: black;
        padding: 20px;
        border-radius: 10px;
        width: 230px;
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .links a {
        color: #fff;
        font-size: 20px;
        margin-right: 20px;
    }
</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="admin_dashboard.php">🏠 Dashboard</a>
    <a href="manage_items.php">🍔 Manage Items</a>
    <a href="view_orders.php">📦 View Orders</a>
    <a href="settings.php">⚙ Settings</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<!-- Main Content -->
<div class="content">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h2>

    <div class="stats">
        <div class="stat">Users: <?php echo $userCount; ?></div>
        <div class="stat">Menu Items: <?php echo $menuCount; ?></div>
        <div class="stat">Orders Today: <?php echo $ordersToday; ?></div>
        <div class="stat">Sales Today: ₹<?php echo number_format($salesToday,2); ?></div>
    </div>

    <br><br>

</div>

</body>
</html>