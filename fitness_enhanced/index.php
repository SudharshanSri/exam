<!DOCTYPE html>
<html>
<head>
    <title>Fitness Pro</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            background:
                linear-gradient(rgba(0, 0, 0, 0.72), rgba(0, 0, 0, 0.82)),
                url("fitness.jpg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
        }

        .main {
            background: rgba(0, 0, 0, 0.55);
            padding: 60px 50px;
            border-radius: 25px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.8);
            width: 420px;
            backdrop-filter: blur(6px);
        }

        h1 {
            font-size: 46px;
            color: #ff7a00;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }

        p {
            color: #ddd;
            margin-bottom: 35px;
            font-size: 15px;
        }

        .btn {
            display: inline-block;
            padding: 13px 30px;
            margin: 8px;
            border-radius: 12px;
            text-decoration: none;
            background: linear-gradient(135deg, #ff7a00, #ff5500);
            color: white;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 0 12px rgba(255, 122, 0, 0.5);
        }

        .btn:hover {
            background: linear-gradient(135deg, #ff5500, #ff2e00);
            box-shadow: 0 0 22px rgba(255, 122, 0, 1);
            transform: scale(1.05);
        }

        .admin-link {
            display: block;
            margin-top: 25px;
            font-size: 12px;
            color: #888;
            text-decoration: none;
        }

        .admin-link:hover { color: #ff7a00; }
    </style>
</head>

<body>
    <div class="main">

        <h1>FITNESS PRO</h1>

        <p>Track workouts &bull; Burn calories &bull; Stay healthy</p>

        <a href="login.php"    class="btn">Login</a>
        <a href="register.php" class="btn">Register</a>

        <a href="admin_login.php" class="admin-link">Admin Panel →</a>

    </div>
</body>
</html>
