<?php
include "db.php";

$error = "";

if(isset($_POST['save'])){

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$course = $_POST['course'];
$location = $_POST['location'];

if(empty($name) || empty($email) || empty($phone) || empty($course) || empty($location)){
$error = "All fields are required";
}
elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
$error = "Invalid email format";
}
else{
$conn->query("INSERT INTO students(name,email,phone,course,location)
VALUES('$name','$email','$phone','$course','$location')");
header("Location: student_view.php");
exit();
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register Student</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">Register Student</div>

<div class="container">

<div class="card">

<?php if($error != "") { ?>
<p style="color:red"><?php echo $error; ?></p>
<?php } ?>

<form method="POST">

<input name="name" placeholder="Full Name">
<input name="email" placeholder="Email">
<input name="phone" placeholder="Phone">
<input name="course" placeholder="Course">
<input name="location" placeholder="Location">

<button name="save">Save Student</button>

</form>

</div>

</div>

</body>
</html>