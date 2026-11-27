<?php
include "db.php";

$error = "";
$success = "";

if (isset($_POST['register'])) {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {

        // Check if email already exists (prepared statement)
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "Email already registered.";
        } else {
            // Hash password
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed);

            if (mysqli_stmt_execute($stmt)) {
                $success = "Registered successfully! You can now login.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - Fitness Pro</title>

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
    width: 380px;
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

.msg-success {
    background: #1a3a1a;
    color: #6bff6b;
    border: 1px solid #44ff44;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
}
</style>

</head>
<body>

<div class="form">

    <h2>Create Account</h2>

    <?php if ($error): ?>
        <div class="msg-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="msg-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text"     name="name"     placeholder="Full Name"  required>
        <input type="email"    name="email"    placeholder="Email"      required>
        <input type="password" name="password" placeholder="Password (min 6 chars)" required>
        <button class="btn" name="register">Register</button>
    </form>

    <a href="login.php">Already have an account? Login</a>

</div>

</body>
</html>
