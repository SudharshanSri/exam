<?php
require "auth_check.php";
include "db.php";

$user = (int) $_SESSION['user_id'];
$success = "";
$error = "";

/* SAVE NEW WORKOUT */
if (isset($_POST['save'])) {

    $workout = trim($_POST['workout']);
    $duration = (int) $_POST['duration'];
    $weight = (float) $_POST['weight'];
    $speed = $_POST['speed'];
    $date = date("Y-m-d");

    $valid_workouts = ["Push-ups", "Pull-ups", "Squats", "Plank", "Jump Rope"];
    $valid_speed = ["Slow", "Normal", "Fast"];

    if (empty($workout) || !in_array($workout, $valid_workouts) || !in_array($speed, $valid_speed) || $duration <= 0 || $weight <= 0) {
        $error = "Please enter valid details.";
    } else {

        /* SPEED BASED MET */
        $met_map = [
            "Slow" => 3,
            "Normal" => 5,
            "Fast" => 8
        ];

        $MET = $met_map[$speed];

        /* CALCULATION */
        $calories = ($MET * $weight * $duration) / 60;

        $stmt = mysqli_prepare($conn, "INSERT INTO workouts (user_id, workout, duration, calories, date) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isiss", $user, $workout, $duration, $calories, $date);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Workout saved successfully!";
        } else {
            $error = "Failed to save workout.";
        }
    }
}

/* DELETE WORKOUT */
if (isset($_GET['delete'])) {
    $del_id = (int) $_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM workouts WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $del_id, $user);
    mysqli_stmt_execute($stmt);
    header("Location: workouts.php");
    exit;
}

/* FETCH ALL WORKOUTS */
$stmt2 = mysqli_prepare($conn, "SELECT * FROM workouts WHERE user_id = ? ORDER BY date DESC, id DESC");
mysqli_stmt_bind_param($stmt2, "i", $user);
mysqli_stmt_execute($stmt2);
$all_workouts = mysqli_stmt_get_result($stmt2);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Workouts - Fitness Pro</title>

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

        .sidebar {
            width: 230px;
            height: 100vh;
            background: linear-gradient(180deg, #000, #1c1c1c);
            padding: 25px;
            position: fixed;
            border-radius: 0 20px 20px 0;
        }

        .logo {
            font-size: 20px;
            color: #ff7a00;
            font-weight: bold;
            margin-bottom: 35px;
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

        .sidebar a:hover,
        .sidebar a.active {
            background: #ff7a00;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
            width: calc(100% - 250px);
        }

        h2 {
            margin-bottom: 20px;
        }

        .form-card {
            background: #1e1e1e;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            margin-bottom: 35px;
            max-width: 520px;
        }

        input,
        select {
            width: 100%;
            padding: 11px;
            border-radius: 10px;
            background: #2a2a2a;
            color: #fff;
            margin-bottom: 12px;
        }

        .btn {
            padding: 11px 24px;
            background: linear-gradient(135deg, #ff7a00, #ff5500);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1e1e1e;
            border-radius: 15px;
            overflow: hidden;
        }

        table th {
            background: #ff7a00;
            padding: 12px;
        }

        table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #2a2a2a;
        }
    </style>

    <script>
        function calculateCalories() {

            const duration = parseFloat(document.getElementById("duration").value) || 0;
            const weight = parseFloat(document.getElementById("weight").value) || 0;
            const speed = document.getElementById("speed").value;

            let MET = 5;

            if (speed === "Slow") MET = 3;
            if (speed === "Normal") MET = 5;
            if (speed === "Fast") MET = 8;

            let calories = 0;

            if (duration > 0 && weight > 0) {
                calories = (MET * weight * duration) / 60;
            }

            document.getElementById("calories").value = Math.round(calories);
        }
    </script>
</head>

<body>

    <div class="sidebar">
        <div class="logo">🔥 FITNESS PRO</div>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="workouts.php" class="active">🏋 Workouts</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="main">

        <h2>🏋 Workouts</h2>

        <?php if ($success): ?>
            <div><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error): ?>
            <div><?php echo $error; ?></div><?php endif; ?>

        <div class="form-card">
            <h3>Log Workout</h3>

            <form method="post">

                <select name="workout" required>
                    <option value="">Select Workout</option>
                    <option>Push-ups</option>
                    <option>Pull-ups</option>
                    <option>Squats</option>
                    <option>Plank</option>
                    <option>Jump Rope</option>
                </select>

                <input type="number" id="weight" name="weight" placeholder="Weight (kg)" oninput="calculateCalories()"
                    required>

                <input type="number" id="duration" name="duration" placeholder="Duration (min)"
                    oninput="calculateCalories()" required>

                <select name="speed" id="speed" onchange="calculateCalories()" required>
                    <option value="">Select Speed</option>
                    <option value="Slow">Slow</option>
                    <option value="Normal">Normal</option>
                    <option value="Fast">Fast</option>
                </select>

                <input type="number" id="calories" name="calories" placeholder="Calories">

                <button class="btn" name="save">Save Workout</button>

            </form>
        </div>

        <table>
            <tr>
                <th>#</th>
                <th>Workout</th>
                <th>Duration</th>
                <th>Calories</th>
                <th>Date</th>
                <th>Action</th>
            </tr>

            <?php if (mysqli_num_rows($all_workouts) > 0): ?>
                <?php $i = 1;
                while ($row = mysqli_fetch_assoc($all_workouts)): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= $row['workout'] ?></td>
                        <td><?= $row['duration'] ?> min</td>
                        <td><?= round($row['calories']) ?> kcal</td>
                        <td><?= $row['date'] ?></td>
                        <td>
                            <a href="workouts.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>

        </table>

    </div>
</body>

</html>