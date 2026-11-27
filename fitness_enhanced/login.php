<?php
session_start();
include "db.php";

// Already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        // Prepared statement — no SQL injection
        $stmt = mysqli_prepare($conn, "SELECT id, name, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Verify hashed password
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Fitness Pro</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: linear-gradient(135deg, #0f0f0f, #ff7a00, #ff5500);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.form {
    background: #1e1e1e;
    padding: 40px;
    width: 360px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
    text-align: center;
    transition: 0.3s;
}

.form:hover {
    transform: translateY(-5px);
}

h2 {
    color: #ff7a00;
    margin-bottom: 25px;
}

input {
    width: 100%;
    padding: 12px;
    margin-top: 12px;
    border: 1px solid #333;
    border-radius: 10px;
    background: #2a2a2a;
    color: #fff;
    font-size: 15px;
    outline: none;
    transition: 0.3s;
}

input:focus {
    border-color: #ff7a00;
    background: #333;
}

.btn {
    width: 100%;
    padding: 12px;
    margin-top: 18px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #ff7a00, #ff5500);
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    background: linear-gradient(135deg, #ff5500, #ff2e00);
}

a {
    display: block;
    margin-top: 15px;
    text-decoration: none;
    color: #ff7a00;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

.msg-error {
    background: #3a1a1a;
    color: #ff6b6b;
    border: 1px solid #ff4444;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
}
</style>

</head>
<body>

<div class="form">

    <h2>Login</h2>

    <?php if ($error): ?>
        <div class="msg-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="email"    name="email"    placeholder="Email"    required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn" name="login">Login</button>
    </form>

    <a href="register.php">Create Account</a>

</div>

</body>
</html>
