

<?php
session_start();

// OPTIONAL: Admin login check
/*
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}
*/

// File paths for content
$files = [
    "terms"   => "terms.txt",
    "privacy" => "privacy.txt",
    "about"   => "about.txt",
    "refund"  => "refund.txt",
    "contact" => "contact.txt"
];

// Save settings when form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    foreach ($files as $key => $file) {
        if (isset($_POST[$key])) {
            file_put_contents($file, $_POST[$key]);
        }
    }

    $msg = "All settings updated successfully!";
}

// Load existing values
$data = [];
foreach ($files as $key => $file) {
    $data[$key] = file_exists($file) ? file_get_contents($file) : "";
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Settings</title>
    <style>
        textarea {
            width: 100%;
            height: 180px;
            padding: 10px;
            margin-bottom: 20px;
            font-size: 15px;
        }
        body {
            font-family: Arial;
            padding: 20px;
        }
        button {
            padding: 10px 25px;
            font-size: 16px;
        }
    </style>
</head>
<body>

<h2>Admin Settings</h2>

<?php if(isset($msg)) echo "<p style='color:green;'>$msg</p>"; ?>

<form method="post">

    <h3>Terms & Conditions</h3>
    <textarea name="terms"><?php echo htmlspecialchars($data["terms"]); ?></textarea>

    <h3>Privacy Policy</h3>
    <textarea name="privacy"><?php echo htmlspecialchars($data["privacy"]); ?></textarea>

    <h3>About Us</h3>
    <textarea name="about"><?php echo htmlspecialchars($data["about"]); ?></textarea>

    <h3>Refund / Return Policy</h3>
    <textarea name="refund"><?php echo htmlspecialchars($data["refund"]); ?></textarea>

    <h3>Contact Information</h3>
    <textarea name="contact"><?php echo htmlspecialchars($data["contact"]); ?></textarea>

    <button type="submit">Save Settings</button>

</form>

</body>
</html>






