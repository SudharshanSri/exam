<?php
session_start();

if (isset($_SESSION['admin'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // NOTE: For production, store admin credentials in DB with hashed password
    if ($username === "admin" && $password === "admin123") {
        $_SESSION['admin'] = true;
        header("Location: admin_dashboard.php");
        exit;  // FIX: must exit after redirect
    } else {
        $error = "Invalid admin credentials.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Fitness Pro</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body {
            background: linear-gradient(135deg, #0f0f0f, #ff7a00, #ff5500);
            display: flex; justify-content: center; align-items: center;
            height: 100vh;
        }

        .box {
            background: #1e1e1e; padding: 40px;
            border-radius: 20px; width: 320px;
            text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.6);
            transition: 0.3s;
        }
        .box:hover { transform: translateY(-4px); }

        h2 { color: #ff7a00; margin-bottom: 25px; }

        input {
            width: 100%; padding: 11px; margin: 9px 0;
            background: #2a2a2a; border: 1px solid #333;
            color: white; border-radius: 10px; outline: none;
            font-size: 15px; transition: 0.3s;
        }
        input:focus { border-color: #ff7a00; background: #333; }

        button {
            width: 100%; padding: 11px; margin-top: 10px;
            background: linear-gradient(135deg, #ff7a00, #ff5500);
            border: none; color: white; border-radius: 10px;
            font-size: 15px; cursor: pointer; transition: 0.3s;
        }
        button:hover { background: linear-gradient(135deg, #ff5500, #ff2e00); }

        .msg-error {
            background: #3a1a1a; color: #ff6b6b;
            border: 1px solid #ff4444; padding: 10px;
            border-radius: 8px; margin-bottom: 15px; font-size: 14px;
        }

        a { color: #ff7a00; display: block; margin-top: 15px; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>

<body>
    <div class="box">
        <h2>⚙ Admin Login</h2>

        <?php if ($error): ?>
            <div class="msg-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="text"     name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button>
        </form>

        <a href="login.php">← User Login</a>
    </div>
</body>
</html>
