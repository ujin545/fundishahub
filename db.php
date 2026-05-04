<?php
$conn = new mysqli("localhost", "root", "", "fundishahub");
if ($conn->connect_error) {
die("DB Connection Failed");
}
?>