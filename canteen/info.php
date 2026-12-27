<!DOCTYPE html>
<html>
<head>
    <title>Information</title>
    <style>
        body { 
            font-family: Arial; 
            padding: 20px; 
            line-height: 1.6;
        }
        h2 { 
            color: #333; 
            border-bottom: 1px solid #ccc; 
            padding-bottom: 5px;
        }
        .section { 
            margin-bottom: 30px; 
        }
    </style>
</head>
<body>

<h1>Website Information</h1>

<div class="section">
    <h2>Terms & Conditions</h2>
    <p><?php echo nl2br(file_get_contents("admin/terms.txt")); ?></p>
</div>

<div class="section">
    <h2>Privacy Policy</h2>
    <p><?php echo nl2br(file_get_contents("admin/privacy.txt")); ?></p>
</div>

<div class="section">
    <h2>About Us</h2>
    <p><?php echo nl2br(file_get_contents("admin/about.txt")); ?></p>
</div>

<div class="section">
    <h2>Refund / Return Policy</h2>
    <p><?php echo nl2br(file_get_contents("admin/refund.txt")); ?></p>
</div>

<div class="section">
    <h2>Contact Information</h2>
    <p><?php echo nl2br(file_get_contents("admin/contact.txt")); ?></p>
</div>

</body>
</html>