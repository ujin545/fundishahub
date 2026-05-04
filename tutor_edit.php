<?php
include "db.php";

$id=$_GET['id'];
$row=$conn->query("SELECT * FROM tutors WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
$conn->query("UPDATE tutors SET
name='{$_POST['name']}',
email='{$_POST['email']}',
phone='{$_POST['phone']}',
subject='{$_POST['subject']}',
location='{$_POST['location']}'
WHERE id=$id");

header("Location: tutor_view.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Tutor</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">Edit Tutor</div>

<div class="container">
<div class="card">

<form method="POST">

<input name="name" value="<?= $row['name'] ?>" placeholder="Full Name">
<input name="email" value="<?= $row['email'] ?>" placeholder="Email">
<input name="phone" value="<?= $row['phone'] ?>" placeholder="Phone">
<input name="subject" value="<?= $row['subject'] ?>" placeholder="Subject">
<input name="location" value="<?= $row['location'] ?>" placeholder="Location">

<button name="update">Update Tutor</button>

</form>

</div>
</div>

</body>
</html>

</div>

</body>
</html>