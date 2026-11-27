<?php
require "auth_check.php";
include "db.php";   // FIX: use shared db.php instead of duplicating connection

$user_id = (int) $_SESSION['user_id'];
$result_msg = "";

if (isset($_POST['calc'])) {

    $activity = $_POST['activity'];
    $km       = (float) $_POST['km'];
    $weight   = (float) ($_POST['weight'] ?? 70); // default 70kg

    // Validate inputs
    $allowed = ["Walking", "Running", "Cycling", "Swimming", "Jump Rope"];
    if (!in_array($activity, $allowed)) {
        $activity = "Walking";
    }
    if ($km <= 0 || $km > 200) {
        $km = 0;
    }
    if ($weight < 30 || $weight > 300) {
        $weight = 70;
    }

    /*
     * FIX: Use weight-adjusted MET formula instead of flat rate per km.
     * Calories = MET × weight(kg) × time(hours)
     * We derive time from km and typical speed per activity.
     */
    switch ($activity) {
        case "Walking":
            $met   = 3.8;
            $speed = 5;   // km/h
            break;
        case "Running":
            $met   = 9.8;
            $speed = 10;
            break;
        case "Cycling":
            $met   = 7.5;
            $speed = 20;
            break;
        case "Swimming":
            $met   = 8.0;
            $speed = 2;
            break;
        case "Jump Rope":
            $met   = 12.3;
            $speed = 1;   // treat km as 1km equivalent per session
            break;
        default:
            $met   = 5;
            $speed = 5;
    }

    $hours    = $km / $speed;
    $calories = round($met * $weight * $hours);

    // Save to DB with prepared statement
    $stmt = mysqli_prepare($conn,
        "INSERT INTO calories (user_id, activity, km, calories, date) VALUES (?, ?, ?, ?, NOW())");
    mysqli_stmt_bind_param($stmt, "isdi", $user_id, $activity, $km, $calories);
    mysqli_stmt_execute($stmt);

    $result_msg = "🔥 Estimated Calories Burned: <strong>{$calories} kcal</strong><br>
                   <small>Based on {$km} km of {$activity} at {$weight} kg body weight</small>";
}

/* RECENT CALORIE HISTORY */
$hist = mysqli_prepare($conn, "SELECT activity, km, calories, DATE(date) AS day FROM calories WHERE user_id = ? ORDER BY id DESC LIMIT 5");
mysqli_stmt_bind_param($hist, "i", $user_id);
mysqli_stmt_execute($hist);
$history = mysqli_stmt_get_result($hist);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Calorie Calculator - Fitness Pro</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body {
            background: linear-gradient(135deg, #0f0f0f, #ff7a00, #ff5500);
            display: flex; justify-content: center; align-items: flex-start;
            min-height: 100vh; padding: 40px 20px; color: #fff;
        }

        .main {
            background: #1e1e1e; padding: 40px; width: 420px;
            border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.6);
            text-align: center; transition: 0.3s;
        }

        h2 { color: #ff7a00; margin-bottom: 6px; }
        .subtitle { color: #888; font-size: 13px; margin-bottom: 24px; }

        select, input {
            width: 100%; padding: 12px;
            margin-top: 12px; border: 1px solid #333;
            border-radius: 10px; background: #2a2a2a;
            color: #fff; font-size: 15px; outline: none; transition: 0.3s;
        }
        select:focus, input:focus { border-color: #ff7a00; background: #333; }

        .btn {
            width: 100%; padding: 12px; margin-top: 18px;
            border: none; border-radius: 10px;
            background: linear-gradient(135deg, #ff7a00, #ff5500);
            color: white; cursor: pointer; font-size: 15px; transition: 0.3s;
        }
        .btn:hover { background: linear-gradient(135deg, #ff5500, #ff2e00); }

        .back {
            display: inline-block; margin-top: 12px;
            text-decoration: none; color: #ff7a00; font-weight: bold;
        }
        .back:hover { text-decoration: underline; }

        .result {
            margin-top: 20px; background: #2a2a2a; padding: 16px;
            border-radius: 10px; font-size: 17px;
            color: #ffae00; border: 1px solid #ff7a00; line-height: 1.6;
        }

        /* HISTORY TABLE */
        .history { margin-top: 30px; text-align: left; }
        .history h3 { color: #ff7a00; margin-bottom: 12px; font-size: 16px; }

        table {
            width: 100%; border-collapse: collapse;
            background: #2a2a2a; border-radius: 10px; overflow: hidden;
        }
        table th {
            background: #ff7a00; color: white;
            padding: 10px; font-size: 13px;
        }
        table td {
            padding: 10px; border-bottom: 1px solid #333;
            text-align: center; color: #ddd; font-size: 13px;
        }
        table tr:last-child td { border-bottom: none; }
    </style>
</head>

<body>
    <div class="main">

        <h2>🔥 Calorie Calculator</h2>
        <p class="subtitle">Estimate calories burned by distance activity</p>

        <form method="post">

            <select name="activity" required>
                <option value="">Select Activity</option>
                <option value="Walking"> Walking</option>
                <option value="Running"> Running</option>
                <option value="Cycling">Cycling</option>
                <option value="Swimming">Swimming</option>
                <option value="Jump Rope">⬆ Jump Rope</option>
            </select>

            <input type="number" step="0.1" name="km"
                   placeholder="Distance (km)" min="0.1" max="200" required>

            <input type="number" step="0.5" name="weight"
                   placeholder="Your weight (kg) — default 70"
                   min="30" max="300">

            <button class="btn" name="calc">Calculate Calories</button>
            <a class="back" href="dashboard.php">⬅ Back to Dashboard</a>
        </form>

        <?php if ($result_msg): ?>
            <div class="result"><?php echo $result_msg; ?></div>
        <?php endif; ?>

        <!-- RECENT HISTORY -->
        <?php if (mysqli_num_rows($history) > 0): ?>
            <div class="history">
                <h3>Recent Calculations</h3>
                <table>
                    <tr>
                        <th>Activity</th>
                        <th>km</th>
                        <th>Calories</th>
                        <th>Date</th>
                    </tr>
                    <?php while ($row = mysqli_fetch_assoc($history)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['activity']); ?></td>
                            <td><?php echo (float) $row['km']; ?></td>
                            <td><?php echo (int) $row['calories']; ?> kcal</td>
                            <td><?php echo htmlspecialchars($row['day']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>
