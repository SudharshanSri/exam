<?php
require "auth_check.php";
include "db.php";

$user    = (int) $_SESSION['user_id'];
$today   = date("Y-m-d");
$success = "";
$error   = "";

/* ADD WATER */
if (isset($_POST['add'])) {

    $glasses = (int) $_POST['water'];

    if ($glasses <= 0 || $glasses > 20) {
        $error = "Please enter a valid number of glasses (1–20).";
    } else {
        
         
        $check = mysqli_prepare($conn, "SELECT id, glasses FROM water_tracker WHERE user_id = ? AND date = ?");
        mysqli_stmt_bind_param($check, "is", $user, $today);
        mysqli_stmt_execute($check);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($check));

        if ($existing) {
            $new_total = $existing['glasses'] + $glasses;
            $upd = mysqli_prepare($conn, "UPDATE water_tracker SET glasses = ? WHERE id = ?");
            mysqli_stmt_bind_param($upd, "ii", $new_total, $existing['id']);
            mysqli_stmt_execute($upd);
        } else {
            $ins = mysqli_prepare($conn, "INSERT INTO water_tracker (user_id, glasses, date) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($ins, "iis", $user, $glasses, $today);
            mysqli_stmt_execute($ins);
        }

        $success = "Water intake updated!";
    }
}

/* TODAY'S TOTAL */
$stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(glasses), 0) AS total FROM water_tracker WHERE user_id = ? AND date = ?");
mysqli_stmt_bind_param($stmt, "is", $user, $today);
mysqli_stmt_execute($stmt);
$water_today = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

$goal        = 8;
$percent     = min(($water_today / $goal) * 100, 100);
$liters      = round($water_today * 0.25, 2);   // 1 glass = 250 ml = 0.25 L
$goal_liters = round($goal * 0.25, 2);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Water Tracker - Fitness Pro</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body {
            background: linear-gradient(135deg, #0f0f0f, #0a3a6e, #1a6aad);
            display: flex; justify-content: center; align-items: center;
            min-height: 100vh;
        }

        .main {
            background: #1e1e1e; padding: 40px; width: 380px;
            border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.6);
            text-align: center; transition: 0.3s;
        }

        h2 { color: #4fc3f7; margin-bottom: 10px; font-size: 22px; }
        .subtitle { color: #888; font-size: 13px; margin-bottom: 24px; }

        /* GLASS DISPLAY */
        .water-count {
            font-size: 52px; font-weight: bold;
            color: #4fc3f7; margin: 10px 0;
        }
        .goal-text { color: #666; font-size: 13px; margin-bottom: 16px; }

        /* PROGRESS */
        .progress {
            background: #333; height: 12px;
            border-radius: 20px; margin-bottom: 6px;
        }
        .progress-bar {
            background: linear-gradient(90deg, #1565c0, #4fc3f7);
            height: 100%; border-radius: 20px; transition: width 0.6s ease;
        }
        .percent-label {
            color: #888; font-size: 12px; margin-bottom: 24px;
        }

        /* GLASSES VISUAL */
        .glasses-row {
            display: flex; flex-wrap: wrap; justify-content: center;
            gap: 6px; margin-bottom: 24px;
        }
        .glass {
            font-size: 22px;
            opacity: 0.2;
            transition: 0.3s;
        }
        .glass.filled { opacity: 1; }

        /* INPUT */
        input {
            width: 100%; padding: 12px;
            border: 1px solid #333; border-radius: 10px;
            background: #2a2a2a; color: #fff;
            font-size: 15px; outline: none; transition: 0.3s;
            margin-bottom: 12px;
        }
        input:focus { border-color: #4fc3f7; background: #333; }

        button {
            width: 100%; padding: 12px;
            background: linear-gradient(135deg, #1565c0, #4fc3f7);
            border: none; border-radius: 10px;
            color: white; font-size: 15px; cursor: pointer; transition: 0.3s;
        }
        button:hover { background: linear-gradient(135deg, #4fc3f7, #1565c0); }

        a {
            display: inline-block; margin-top: 15px;
            text-decoration: none; color: #4fc3f7; font-weight: bold;
        }
        a:hover { text-decoration: underline; }

        .msg-success {
            background: #1a3a1a; color: #6bff6b;
            border: 1px solid #44ff44; padding: 10px;
            border-radius: 8px; margin-bottom: 18px; font-size: 14px;
        }
        .msg-error {
            background: #3a1a1a; color: #ff6b6b;
            border: 1px solid #ff4444; padding: 10px;
            border-radius: 8px; margin-bottom: 18px; font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="main">

        <h2>💧 Water Tracker</h2>
        <p class="subtitle"><?php echo date("l, F j"); ?></p>

        <?php if ($success): ?>
            <div class="msg-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="msg-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- VISUAL GLASSES -->
        <div class="glasses-row">
            <?php for ($i = 1; $i <= $goal; $i++): ?>
                <span class="glass <?php echo $i <= $water_today ? 'filled' : ''; ?>">🥤</span>
            <?php endfor; ?>
        </div>

        <div class="water-count"><?php echo $water_today; ?></div>
        <p class="goal-text">litters today &nbsp;|&nbsp; <span style="color:#81d4fa;"><?php echo $liters; ?> L</span> &nbsp;(goal: <?php echo $goal; ?> glasses / <?php echo $goal_liters; ?> L)</p>

        <div class="progress">
            <div class="progress-bar" style="width:<?php echo $percent; ?>%"></div>
        </div>
        <p class="percent-label">
            <?php if ($water_today >= $goal): ?>
                ✅ Daily goal reached! Great job!
            <?php else: ?>
                <?php
                    $remaining       = $goal - $water_today;
                    $remaining_liters = round($remaining * 0.25, 2);
                ?>
                <?php echo $remaining; ?> more litters<?php echo ($remaining != 1) ? 'es' : ''; ?>
                (<?php echo $remaining_liters; ?> L) to reach your goal
            <?php endif; ?>
        </p>

        <!-- ADD WATER FORM -->
        <form method="post">
            <input type="number" name="water"
                   placeholder="How many litters?" min="1" max="20" required>
            <button name="add">+ Add Water</button>
        </form>

        <a href="dashboard.php">⬅ Back to Dashboard</a>

    </div>
</body>
</html>