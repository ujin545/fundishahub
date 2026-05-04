<?php
include "db.php";
$data=$conn->query("SELECT * FROM tutors");
?>

<!DOCTYPE html>
<html>
<head>
<title>Tutors</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">Tutors List</div>

<div class="container">

<div class="card">
<a class="btn" href="tutor_register.php">Add Tutor</a>

<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Subject</th>
<th>Location</th>
<th>Action</th>
</tr>

<?php while($row=$data->fetch_assoc()){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['subject'] ?></td>
<td><?= $row['location'] ?></td>
<td>
<a class="btn-edit" href="tutor_edit.php?id=<?= $row['id'] ?>">Edit</a>
<a class="btn-danger" href="tutor_delete.php?id=<?= $row['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</div>

</body>
</html>