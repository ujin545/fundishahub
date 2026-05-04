<?php
include "db.php";

$students = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc();
$tutors = $conn->query("SELECT COUNT(*) as total FROM tutors")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">
FUNDISHA HUB DASHBOARD
</div>

<div class="container">

<div class="card">
<h2>System Overview</h2>
<p>Welcome to Fundisha Hub Management System</p>
</div>

<div class="card">
<h2>Statistics</h2>
<p>Total Students: <?php echo $students['total']; ?></p>
<p>Total Tutors: <?php echo $tutors['total']; ?></p>
</div>

<div class="card">
<h2>Quick Actions</h2>

<a class="btn" href="student_register.php">Register Student</a>
<a class="btn" href="student_view.php">View Students</a>

<a class="btn" href="tutor_register.php">Register Tutor</a>
<a class="btn" href="tutor_view.php">View Tutors</a>

</div>

</div>

</body>
</html>