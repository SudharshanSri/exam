<?php
session_start();
include "db.php";   // FIX: use shared db.php

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

/* COUNTS — use single query each */
$user_count    = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c'];
$workout_count = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM workouts"))['c'];

/* DATA */
$users    = mysqli_query($conn, "SELECT id, name, email FROM users ORDER BY id DESC");
$workouts = mysqli_query($conn, "SELECT w.id, u.name AS uname, w.workout, w.duration, w.calories, w.date FROM workouts w LEFT JOIN users u ON w.user_id=u.id ORDER BY w.id DESC LIMIT 50");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Fitness Pro</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI'; }

        body { display: flex; background: #121212; color: white; }

        .sidebar {
            width: 230px; height: 100vh;
            background: linear-gradient(180deg, #000, #1c1c1c);
            padding: 25px; position: fixed;
        }
        .sidebar h2 { color: #ff7a00; margin-bottom: 30px; }
        .sidebar a {
            display: block; color: #ccc; padding: 12px;
            margin: 8px 0; text-decoration: none; border-radius: 8px; cursor: pointer;
            transition: 0.3s;
        }
        .sidebar a:hover { background: #ff7a00; color: white; }
        .logout-link { color: #ff6b6b !important; }
        .logout-link:hover { background: #3a1a1a !important; color: #ff4444 !important; }

        .main { margin-left: 250px; padding: 30px; width: 100%; }

        .section { display: none; }
        .active  { display: block; }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px; margin: 20px 0;
        }
        .card {
            background: #1e1e1e; padding: 25px;
            border-radius: 15px; text-align: center;
            box-shadow: 0 6px 15px rgba(0,0,0,0.5);
        }
        .card h3 { color: #ff7a00; margin-bottom: 8px; font-size: 14px; text-transform: uppercase; }
        .big { font-size: 36px; font-weight: bold; }

        .table-box {
            background: #1e1e1e; padding: 20px;
            border-radius: 15px; margin-top: 20px;
        }
        .table-box h3 { color: #ff7a00; margin-bottom: 12px; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: center; border-bottom: 1px solid #333; }
        th { background: #ff7a00; }
        tr:hover td { background: #2a2a2a; }

        .search {
            width: 100%; padding: 10px; margin-bottom: 12px;
            border-radius: 8px; border: 1px solid #333; outline: none;
            background: #2a2a2a; color: white;
        }
        .search:focus { border-color: #ff7a00; }

        .del-btn {
            color: #ff4444; text-decoration: none; font-size: 12px;
            border: 1px solid #ff4444; padding: 3px 9px; border-radius: 5px;
            transition: 0.3s;
        }
        .del-btn:hover { background: #ff4444; color: white; }
    </style>

    <script>
        function showSection(id) {
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.getElementById(id).classList.add('active');
        }

        function searchUsers() {
            let input = document.getElementById("userSearch").value.toLowerCase();
            document.querySelectorAll("#userTable tr").forEach((row, i) => {
                if (i === 0) return;
                row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
            });
        }

        function searchWorkouts() {
            let input = document.getElementById("workoutSearch").value.toLowerCase();
            document.querySelectorAll("#workoutTable tr").forEach((row, i) => {
                if (i === 0) return;
                row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
            });
        }
    </script>
</head>

<body>

    <div class="sidebar">
        <h2>⚙ ADMIN</h2>
        <a onclick="showSection('dashboard')">📊 Dashboard</a>
        <a onclick="showSection('users')">👤 Users</a>
        <a onclick="showSection('workouts')">🏋 Workouts</a>
        <a href="logout.php" class="logout-link">🚪 Logout</a>
    </div>

    <div class="main">

        <h2>🔥 Admin Dashboard</h2>

        <!-- DASHBOARD SECTION -->
        <div id="dashboard" class="section active">
            <div class="cards">
                <div class="card">
                    <h3>Total Users</h3>
                    <div class="big"><?php echo $user_count; ?></div>
                </div>
                <div class="card">
                    <h3>Total Workouts</h3>
                    <div class="big"><?php echo $workout_count; ?></div>
                </div>
            </div>
        </div>

        <!-- USERS SECTION -->
        <div id="users" class="section">
            <div class="table-box">
                <h3>👤 All Users</h3>
                <input type="text" id="userSearch" class="search"
                       placeholder="Search users..." onkeyup="searchUsers()">
                <table id="userTable">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                    <?php while ($row = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td><?php echo (int) $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td>
                                <a class="del-btn"
                                   href="delete_user.php?id=<?php echo (int) $row['id']; ?>"
                                   onclick="return confirm('Delete user <?php echo htmlspecialchars(addslashes($row['name'])); ?>?')">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>

        <!-- WORKOUTS SECTION -->
        <div id="workouts" class="section">
            <div class="table-box">
                <h3>🏋 Recent Workouts (last 50)</h3>
                <input type="text" id="workoutSearch" class="search"
                       placeholder="Search workouts..." onkeyup="searchWorkouts()">
                <table id="workoutTable">
                    <tr>
                        <th>User</th>
                        <th>Workout</th>
                        <th>Duration</th>
                        <th>Calories</th>
                        <th>Date</th>
                    </tr>
                    <?php while ($row = mysqli_fetch_assoc($workouts)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['uname'] ?? 'Unknown'); ?></td>
                            <td><?php echo htmlspecialchars($row['workout']); ?></td>
                            <td><?php echo (int) $row['duration']; ?> min</td>
                            <td><?php echo (int) $row['calories']; ?> kcal</td>
                            <td><?php echo htmlspecialchars($row['date']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>

    </div>

</body>
</html>
