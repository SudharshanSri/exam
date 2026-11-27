<?php
require "auth_check.php";
include "db.php";

$user_id = (int) $_SESSION['user_id'];

$success = "";
$error = "";

/* SAVE PLAN */
if (isset($_POST['save'])) {

    $day = $_POST['day'];

    $valid_days = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];

    if (!in_array($day, $valid_days)) {
        $error = "Invalid day selected";
    } else {

        $plans = [
            "Monday"    => ["Oats + Banana + Milk",           "Brown Rice + Grilled Chicken + Vegetables", "Salad + Boiled Eggs"],
            "Tuesday"   => ["Boiled Eggs + Whole Milk",        "Chapathi + Paneer Curry",                   "Fruit Bowl"],
            "Wednesday" => ["Idly + Sambar + Chutney",         "Rice + Fish Curry + Salad",                 "Vegetable Soup"],
            "Thursday"  => ["Oats + Peanut Butter + Banana",   "Brown Rice + Dal + Vegetables",             "Mixed Fruit Salad"],
            "Friday"    => ["Whole Grain Bread + Boiled Eggs", "Chapathi + Grilled Chicken",                "Soup + Seasonal Fruits"],
            "Saturday"  => ["Dosa + Coconut Chutney + Sambar", "Rice + Egg Curry + Salad",                  "Vegetable Salad + Yoghurt"],
            "Sunday"    => ["Fresh Fruits + Milk + Nuts",      "Vegetable Pulao + Raita",                   "Light Green Salad"],
        ];

        $breakfast = $plans[$day][0];
        $lunch     = $plans[$day][1];
        $dinner    = $plans[$day][2];

        /* CHECK EXISTING */
        $check = mysqli_query($conn, "SELECT id FROM diet WHERE user_id='$user_id' AND day='$day'");

        if (!$check) {
            die("Check Error: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($check) > 0) {

            /* UPDATE */
            $update = mysqli_query($conn, "UPDATE diet 
                SET breakfast='$breakfast', lunch='$lunch', dinner='$dinner'
                WHERE user_id='$user_id' AND day='$day'");

            if (!$update) {
                die("Update Error: " . mysqli_error($conn));
            }

        } else {

            /* INSERT */
            $insert = mysqli_query($conn, "INSERT INTO diet (user_id, day, breakfast, lunch, dinner)
                VALUES ('$user_id', '$day', '$breakfast', '$lunch', '$dinner')");

            if (!$insert) {
                die("Insert Error: " . mysqli_error($conn));
            }
        }

        $success = "Diet plan for $day saved!";
    }
}

/* FETCH USER DATA */
$result = mysqli_query($conn, "SELECT * FROM diet WHERE user_id = $user_id");

if (!$result) {
    die("Fetch Error: " . mysqli_error($conn));
}

/* SORT */
$ordered_days = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"];
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[$row['day']] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Diet Planner</title>

<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI'; }

body {
    background: linear-gradient(135deg, #0f0f0f, #ff7a00, #ff5500);
    padding: 40px; color: #fff;
}

.main { max-width: 900px; margin: auto; }

h2 { color: #ff7a00; }

.form {
    background: #1e1e1e;
    padding: 20px;
    margin: 20px 0;
}

select, button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px,1fr));
    gap: 20px;
}

.card {
    background: #1e1e1e;
    padding: 15px;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="main">

<h2>🥗 Diet Planner</h2>

<?php if ($success): ?>
<p style="color:lightgreen;"><?php echo $success; ?></p>
<?php endif; ?>

<?php if ($error): ?>
<p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<div class="form">
<form method="post">
<select name="day" required>
<option value="">Select Day</option>
<?php foreach ($ordered_days as $d) echo "<option>$d</option>"; ?>
</select>
<button name="save">Save Plan</button>
</form>
</div>

<div class="cards">
<?php foreach ($ordered_days as $d): ?>
<?php if (isset($data[$d])): ?>
<div class="card">
<h3><?php echo $d; ?></h3>
<p><b>Breakfast:</b> <?php echo $data[$d]['breakfast']; ?></p>
<p><b>Lunch:</b> <?php echo $data[$d]['lunch']; ?></p>
<p><b>Dinner:</b> <?php echo $data[$d]['dinner']; ?></p>
</div>
<?php endif; ?>
<?php endforeach; ?>
</div>

</div>

</body>
</html>