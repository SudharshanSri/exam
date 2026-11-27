<?php
session_start();

// FIX: Must check admin session before allowing any deletion
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

include "db.php";

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$id = (int) $_GET['id'];   // FIX: cast to int, no SQL injection

// FIX: Use prepared statement
$stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: admin_dashboard.php");
exit;
?>
