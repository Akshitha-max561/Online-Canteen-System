<?php  
require_once '../db.php';  
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin') { 
    header('Location: admin_login.php'); 
    exit; 
}  

// CRUD operations  
if ($_SERVER['REQUEST_METHOD'] === 'POST') {  
    if (isset($_POST['add'])) {  
        $name = $_POST['name']; 
        $desc = $_POST['description']; 
        $price = (float)$_POST['price'];  

        $stmt = mysqli_prepare($conn, "INSERT INTO menu_items (name,description,price) VALUES (?,?,?)");  
        mysqli_stmt_bind_param($stmt, 'ssd', $name, $desc, $price); 
        mysqli_stmt_execute($stmt);  
    }  

    if (isset($_POST['delete'])) {  
        $id = (int)$_POST['id']; 
        mysqli_query($conn, "DELETE FROM menu_items WHERE id=$id");  
    }  

    if (isset($_POST['edit'])) {  
        $id = (int)$_POST['id']; 
        $name = $_POST['name']; 
        $desc = $_POST['description']; 
        $price = (float)$_POST['price'];  

        $stmt = mysqli_prepare($conn, "UPDATE menu_items SET name=?,description=?,price=? WHERE id=?");  
        mysqli_stmt_bind_param($stmt,'ssdi',$name,$desc,$price,$id); 
        mysqli_stmt_execute($stmt);  
    }  

    header('Location: manage_items.php'); 
    exit;  
}  

$res = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY created_at DESC");  
$items=[]; 
while($r=mysqli_fetch_assoc($res)) $items[]=$r;  
?>  

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Manage Items</title>

<style>

/* Full background */
body {
    margin: 0;
    font-family: Arial;
    background: url('') no-repeat center center fixed;
    background-size: cover;
}

/* Sidebar */
.sidebar {
    width: 240px;
    height: 100vh;
    background: rgba(0,0,0,0.7);
    color: white;
    position: fixed;
    left: 0;
    top: 0;
    padding-top: 30px;
}

.sidebar h3 {
    text-align: center;
    color: white;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    padding: 14px 20px;
    text-decoration: none;
    color:white;
    font-size: 18px;
}

.sidebar a:hover {
    background: #008B8B;
    padding-left: 30px;
    transition: 0.3s;
}

.logout {
    background: red;
    padding: 8px 12px;
    display: inline-block;
    margin-left: 20px;
    margin-top: 20px;
    color: #DEB887;
    border-radius: 6px;
    text-decoration: none;
}
.logout:hover {
    background: darkred;
}

/* Main content */
.main {
    margin-left: 260px;
    padding: 20px;
    color: black;
}

/* Card box */
.card {
    background: rgba(255,255,255,0.15);
    padding: 20px;
    border-radius: 10px;
    backdrop-filter: blur(6px);
    box-shadow: 0 0 10px black;
    margin-bottom: 20px;
}

/* Form */
input, textarea {
    width: 100%;
    padding: 10px;
    margin: 6px 0;
    border: none;
    border-radius: 6px;
}

button {
    padding: 10px 18px;
    border: none;
    background: #0084ffff;
    border-radius: 6px;
    cursor: pointer;
    color: white;
    font-weight: bold;
}

button:hover {
    background: #0023e6ff;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(0,0,0,0.3);
    backdrop-filter: blur(4px);
    border-radius: 10px;
    overflow: hidden;
    margin-top: 15px;
}

/* Header */
th {
    background: rgba(0,0,0,0.7);
    padding: 12px;
    font-size: 16px;
}

/* Rows */
td {
    padding: 10px;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

/* FIX columns width */
th:nth-child(1), td:nth-child(1) { width: 60px; }
th:nth-child(2), td:nth-child(2) { width: 180px; }
th:nth-child(3), td:nth-child(3) { width: 120px; }
th:nth-child(4), td:nth-child(4) { width: 300px; }
th:nth-child(5), td:nth-child(5) { width: 260px; }

/* Make long text shrink */
td {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Buttons inside table */
td form input {
    width: 100px;
    padding: 6px;
    margin-bottom: 4px;
    border-radius: 6px;
    border: none;
}

td form button {
    padding: 6px 12px;
    background: #006effff;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

td form button:hover {
    background: #008ae6ff;
}

</style>

</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3>Admin Panel</h3>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_items.php">Manage Items</a>
    <a href="view_orders.php">View Orders</a>
    <a class="logout" href="../logout.php">Logout</a>
</div>

<!-- Main content -->
<div class="main">

    <h2>Manage Menu Items</h2>

    <!-- Add item -->
    <div class="card">
        <h3>Add New Item</h3>

        <form method="post">
            <input name="name" placeholder="Name" required>
            <input name="price" placeholder="Price" required>
            <textarea name="description" placeholder="Description"></textarea>
            <button name="add" type="submit">Add Item</button>
        </form>
    </div>

    <!-- Existing Items -->
    <div class="card">
        <h3>Existing Items</h3>

        <table>
            <tr>
                <th>ID</th><th>Name</th><th>Price</th><th>Description</th><th>Actions</th>
            </tr>

            <?php foreach($items as $it): ?>
            <tr>
                <td><?php echo $it['id']; ?></td>

                <td><?php echo htmlspecialchars($it['name']); ?></td>

                <td>₹<?php echo number_format($it['price'],2); ?></td>

                <td><?php echo htmlspecialchars($it['description']); ?></td>

               <td>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $it['id']; ?>">
        <input name="name" value="<?php echo htmlspecialchars($it['name']); ?>">
        <input name="price" value="<?php echo $it['price']; ?>">
        <input name="description" value="<?php echo htmlspecialchars($it['description']); ?>">
        <button name="edit">Save</button>
    </form>

    <form method="post" style="margin-left:6px;">
        <input type="hidden" name="id" value="<?php echo $it['id']; ?>">
        <button name="delete" onclick="return confirm('Delete item?')">Delete</button>
    </form>
</td>
            </tr>
            <?php endforeach; ?>

        </table>

    </div>

</div>

</body>
</html>