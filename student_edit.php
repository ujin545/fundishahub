<?php
include "db.php";

$id=$_GET['id'];
$row=$conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
$conn->query("UPDATE students SET
name='{$_POST['name']}',
email='{$_POST['email']}',
phone='{$_POST['phone']}',
course='{$_POST['course']}',
location='{$_POST['location']}'
WHERE id=$id");

header("Location: student_view.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">Edit Student</div>

<div class="container">
<div class="card">

<form method="POST">
<input name="name" value="<?= $row['name'] ?>">
<input name="email" value="<?= $row['email'] ?>">
<input name="phone" value="<?= $row['phone'] ?>">
<input name="course" value="<?= $row['course'] ?>">
<input name="location" value="<?= $row['location'] ?>">

<button name="update">Update Student</button>
</form>

</div>
</div>

</body>
</html>

</div>

</body>
</html>