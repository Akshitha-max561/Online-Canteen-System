<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Canteen</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            font-family: "Poppins", sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;

            background: url('https://cdn.shopify.com/s/files/1/0624/5495/6194/files/green_tea_benefits_480x480.jpg?v=1707979420') 
                        no-repeat center center/cover;
            position: relative;
        }

        /* DARK OVERLAY FOR BEAUTY */
        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.45);
            backdrop-filter: blur(2px);
        }

        /* GLASS EFFECT BOX */
        .container {
            position: relative;
            z-index: 5;
            text-align: center;
            padding: 40px 60px;
            width: 450px;

            background: rgba(255, 255, 255, 0.14);
            border-radius: 20px;
            backdrop-filter: blur(12px);
            
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.4);
            animation: fadeIn 1.2s ease;
        }

        h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #fff;
            text-shadow: 0 0 15px rgba(0, 0, 0, 0.6);
        }

        .buttons {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        /* BEAUTIFUL MODERN BUTTONS */
        .btn {
            text-decoration: none;
            padding: 12px 25px;
            font-size: 20px;
            color: white;
            border-radius: 40px;
            width: 70%;
            margin: auto;

            background: linear-gradient(135deg, #42a5f5, #1e88e5);
            box-shadow: 0px 5px 15px rgba(30, 136, 229, 0.4);
            transition: 0.35s ease-in-out;
        }

        .btn:hover {
            transform: scale(1.07);
            background: linear-gradient(135deg, #1e88e5, #1565c0);
            box-shadow: 0px 8px 20px rgba(21, 101, 192, 0.6);
        }

        /* ANIMATION */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Welcome to Online Canteen</h1>

    <div class="buttons">
        <a href="register.php" class="btn">Register</a>
        <a href="login.php" class="btn">Login</a>
        <a href="admin/admin_login.php" class="btn">Admin</a>
    </div>
</div>

</body>
</html>