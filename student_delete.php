<?php
include "db.php";
$conn->query("DELETE FROM students WHERE id={$_GET['id']}");
header("Location: student_view.php");
?>
