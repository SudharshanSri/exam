<?php
require "auth_check.php";
include "db.php";

$user_id = (int) $_SESSION['user_id'];

/* USER DATA */
$stmt = mysqli_prepare($conn, "SELECT name, email FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

/* TODAY DATE */
$today = date("Y-m-d");

/* WATER (convert to liters) */
$w = mysqli_prepare($conn, "SELECT COALESCE(SUM(glasses),0) AS total FROM water_tracker WHERE user_id=? AND date=?");
mysqli_stmt_bind_param($w, "is", $user_id, $today);
mysqli_stmt_execute($w);
$water_glasses = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($w))['total'];

$water_liters = round($water_glasses * 0.25, 2); // convert

/* CALORIES FIX */
$c = mysqli_prepare($conn, "SELECT COALESCE(SUM(calories),0) AS total FROM calories WHERE user_id=?");
mysqli_stmt_bind_param($c, "i", $user_id);
mysqli_stmt_execute($c);
$row_cal = mysqli_fetch_assoc(mysqli_stmt_get_result($c));

$total_cal = isset($row_cal['total']) ? (float)$row_cal['total'] : 0;

/* LAST WORKOUT */
$wk = mysqli_prepare($conn, "SELECT workout, date FROM workouts WHERE user_id=? ORDER BY id DESC LIMIT 1");
mysqli_stmt_bind_param($wk, "i", $user_id);
mysqli_stmt_execute($wk);
$last_workout = mysqli_fetch_assoc(mysqli_stmt_get_result($wk));

/* TOTAL WORKOUTS */
$twk = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM workouts WHERE user_id=?");
mysqli_stmt_bind_param($twk, "i", $user_id);
mysqli_stmt_execute($twk);
$total_workouts = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($twk))['total'];

$name  = htmlspecialchars($user['name']  ?? 'User');
$email = htmlspecialchars($user['email'] ?? 'No Email');
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile - Fitness Pro</title>

<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

body {
    background: linear-gradient(135deg, #0f0f0f, #ff7a00, #ff5500);
    color: #fff; min-height: 100vh; padding: 40px 20px;
}

.main { width: min(900px, 100%); margin: auto; }

.profile {
    background: #1e1e1e; padding: 35px;
    border-radius: 20px; text-align: center;
    margin-bottom: 40px;
}

.avatar {
    width: 90px; height: 90px;
    background: linear-gradient(135deg, #ff7a00, #ff5500);
    border-radius: 50%; display: flex;
    align-items: center; justify-content: center;
    font-size: 36px; font-weight: bold;
    margin: 0 auto 15px;
}

.profile h2 { color: #ff7a00; }
.profile p  { color: #ccc; }

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 25px;
}

.card {
    background: #1e1e1e;
    padding: 28px;
    border-radius: 18px;
    text-align: center;
}

.value { font-size: 26px; font-weight: bold; }
.sub { font-size: 12px; color: #888; margin-top: 6px; }
</style>
</head>

<body>

<div class="main">

<div class="profile">
    <div class="avatar"><?php echo strtoupper(substr($name,0,1)); ?></div>
    <h2><?php echo $name; ?></h2>
    <p><?php echo $email; ?></p>
    <a href="dashboard.php" style="color:#ff7a00;">⬅ Back</a>
</div>

<div class="stats">

<div class="card">
    <h3>💧 Water Today</h3>
    <div class="value"><?php echo $water_liters; ?> L</div>
    <div class="sub">Goal: 3 Liters</div>
</div>

<div class="card">
    <h3>🔥 Calories Burned</h3>
    <div class="value"><?php echo number_format($total_cal,2); ?> kcal</div>
    <div class="sub">Total burned</div>
</div>

<div class="card">
    <h3>🏋 Workouts</h3>
    <div class="value"><?php echo $total_workouts; ?></div>
    <div class="sub">Total sessions</div>
</div>

<div class="card">
    <h3>⚡ Last Workout</h3>
    <div class="value" style="font-size:18px">
        <?php echo $last_workout ? htmlspecialchars($last_workout['workout']) : 'None'; ?>
    </div>
    <?php if ($last_workout): ?>
        <div class="sub"><?php echo $last_workout['date']; ?></div>
    <?php endif; ?>
</div>

</div>

</div>

</body>
</html>