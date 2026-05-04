<?php
include "db.php";
$data=$conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>Students</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">Students List</div>

<div class="container">

<div class="card">
<a class="btn" href="student_register.php">Add Student</a>

<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Course</th>
<th>Location</th>
<th>Action</th>
</tr>

<?php while($row=$data->fetch_assoc()){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['course'] ?></td>
<td><?= $row['location'] ?></td>
<td>
<a class="btn-edit" href="student_edit.php?id=<?= $row['id'] ?>">Edit</a>
<a class="btn-danger" href="student_delete.php?id=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</div>

</body>
</html>