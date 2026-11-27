<?php
require "auth_check.php";
include "db.php";

$user  = (int) $_SESSION['user_id'];
$today = date("Y-m-d");

/* WATER TRACKER — today's total */
$stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(glasses), 0) AS total FROM water_tracker WHERE user_id = ? AND date = ?");
mysqli_stmt_bind_param($stmt, "is", $user, $today);
mysqli_stmt_execute($stmt);
$water = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

$goal    = 8;
$percent = min(($water / $goal) * 100, 100);

/* TOTAL WORKOUTS */
$stmt2 = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM workouts WHERE user_id = ?");
mysqli_stmt_bind_param($stmt2, "i", $user);
mysqli_stmt_execute($stmt2);
$total_workouts = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2))['total'];

/* TOTAL CALORIES BURNED (from workouts) */
$stmt3 = mysqli_prepare($conn, "SELECT COALESCE(SUM(calories), 0) AS total FROM workouts WHERE user_id = ?");
mysqli_stmt_bind_param($stmt3, "i", $user);
mysqli_stmt_execute($stmt3);
$total_calories = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt3))['total'];

/* TRAINING DAYS — distinct days the user logged a workout */
$stmt4 = mysqli_prepare($conn, "SELECT COUNT(DISTINCT date) AS days FROM workouts WHERE user_id = ?");
mysqli_stmt_bind_param($stmt4, "i", $user);
mysqli_stmt_execute($stmt4);
$training_days = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt4))['days'];

/* RECENT WORKOUTS */
$stmt5 = mysqli_prepare($conn, "SELECT workout, duration, calories, date FROM workouts WHERE user_id = ? ORDER BY date DESC, id DESC LIMIT 5");
mysqli_stmt_bind_param($stmt5, "i", $user);
mysqli_stmt_execute($stmt5);
$workout_result = mysqli_stmt_get_result($stmt5);

$user_name = htmlspecialchars($_SESSION['user_name'] ?? 'User');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Fitness Pro</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #121212;
            display: flex;
            color: #fff;
        }

        /* SIDEBAR */
        .sidebar {
            width: 230px;
            height: 100vh;
            background: linear-gradient(180deg, #000000, #1c1c1c);
            padding: 25px;
            position: fixed;
            border-radius: 0 20px 20px 0;
        }

        .logo {
            font-size: 20px;
            color: #ff7a00;
            font-weight: bold;
            margin-bottom: 35px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ccc;
            text-decoration: none;
            margin: 8px 0;
            padding: 11px 14px;
            border-radius: 10px;
            transition: 0.3s;
            font-size: 15px;
        }

        .sidebar a:hover, .sidebar a.active {
            background: #ff7a00;
            color: white;
        }

        .sidebar .logout {
            margin-top: auto;
            color: #ff6b6b;
        }

        .sidebar .logout:hover {
            background: #3a1a1a;
            color: #ff4444;
        }

        /* MAIN */
        .main {
            margin-left: 250px;
            padding: 35px;
            width: calc(100% - 250px);
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-row h2 {
            font-size: 26px;
        }

        .greeting {
            color: #ff7a00;
            font-size: 15px;
        }

        /* TOP CARD */
        .top-card {
            background: linear-gradient(135deg, #ff7a00, #ff5500);
            padding: 30px;
            border-radius: 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .big-number {
            font-size: 60px;
            font-weight: bold;
            line-height: 1;
        }

        .top-card-label {
            font-size: 14px;
            opacity: 0.85;
            margin-top: 6px;
        }

        .top-card-icon {
            font-size: 60px;
            opacity: 0.3;
        }

        /* STAT CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }

        .card {
            background: #1e1e1e;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.7);
        }

        .card h3 {
            color: #ff7a00;
            margin-bottom: 10px;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card p {
            font-size: 28px;
            font-weight: bold;
        }

        /* PROGRESS BAR */
        .progress {
            background: #333;
            height: 10px;
            border-radius: 20px;
            margin-top: 12px;
        }

        .progress-bar {
            background: linear-gradient(90deg, #ff7a00, #ffae00);
            height: 100%;
            border-radius: 20px;
            transition: width 0.6s ease;
        }

        .water-label {
            display: flex;
            justify-content: space-between;
            margin-top: 6px;
            font-size: 12px;
            color: #888;
        }

        .water-btn {
            margin-top: 14px;
            display: inline-block;
            background: #ff7a00;
            padding: 7px 16px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }

        .water-btn:hover {
            background: #ff5500;
        }

        /* TABLE */
        .table-section h2 {
            margin-bottom: 15px;
            font-size: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1e1e1e;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.5);
        }

        table th {
            background: #ff7a00;
            color: white;
            padding: 14px;
            font-size: 14px;
        }

        table td {
            padding: 13px 14px;
            border-bottom: 1px solid #2a2a2a;
            text-align: center;
            color: #ddd;
            font-size: 14px;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        table tr:hover td {
            background: #252525;
        }

        .no-data {
            color: #666;
            font-style: italic;
        }

        .add-workout-btn {
            display: inline-block;
            margin-bottom: 15px;
            padding: 9px 20px;
            background: linear-gradient(135deg, #ff7a00, #ff5500);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .add-workout-btn:hover {
            background: linear-gradient(135deg, #ff5500, #ff2e00);
        }
    </style>

</head>
<body>

    <div class="sidebar">
        <div class="logo">🔥 FITNESS PRO</div>

        <a href="dashboard.php" class="active">📊 Dashboard</a>
        <a href="workouts.php">🏋 Workouts</a>
        <a href="diet.php">🥗 Diet Plan</a>
        <a href="calories.php">Cardio Exercise</a>
        <a href="water.php">💧 Water Tracker</a>
        <a href="profile.php">👤 Profile</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>

    <div class="main">

        <div class="header-row">
            <h2>Dashboard</h2>
            <span class="greeting">Welcome back, <?php echo $user_name; ?>! 👋</span>
        </div>

        <!-- TOP CARD — dynamic training days -->
        <div class="top-card">
            <div>
                <h3>Training Days</h3>
                <div class="big-number"><?php echo $training_days; ?></div>
                <div class="top-card-label">Total days you've worked out</div>
            </div>
            <div class="top-card-icon">🏆</div>
        </div>

        <!-- STAT CARDS -->
        <div class="cards">

            <div class="card">
                <h3>Total Workouts</h3>
                <p><?php echo $total_workouts; ?></p>
            </div>

            <div class="card">
                <h3>Calories Burned</h3>
                <p><?php echo number_format($total_calories); ?> kcal</p>
            </div>

            <div class="card">
                <h3>Water Intake Today</h3>
                <p><?php echo $water; ?> /3 Litter</p>
                <div class="progress">
                    <div class="progress-bar" style="width:<?php echo $percent; ?>%"></div>
                </div>
                <div class="water-label">
                    <span><?php echo round($percent); ?>% of daily goal</span>
                    <span><?php echo $goal - $water > 0 ? ($goal - $water) . ' more to go' : '✅ Goal reached!'; ?></span>
                </div>
                <a class="water-btn" href="water.php">+ Add Water</a>
            </div>

        </div>

        <!-- RECENT WORKOUTS -->
        <div class="table-section">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h2>Recent Workouts</h2>
                <a href="workouts.php" class="add-workout-btn">+ Add Workout</a>
            </div>

            <table>
                <tr>
                    <th>Workout</th>
                    <th>Duration</th>
                    <th>Calories</th>
                    <th>Date</th>
                </tr>

                <?php if (mysqli_num_rows($workout_result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($workout_result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['workout']); ?></td>
                            <td><?php echo (int) $row['duration']; ?> min</td>
                            <td><?php echo (int) $row['calories']; ?> kcal</td>
                            <td><?php echo htmlspecialchars($row['date']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="no-data">No workouts logged yet. Start today!</td></tr>
                <?php endif; ?>
            </table>
        </div>

    </div>

</body>
</html>
