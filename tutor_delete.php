<?php
include "db.php";
$conn->query("DELETE FROM tutors WHERE id={$_GET['id']}");
header("Location: tutor_view.php");
?>