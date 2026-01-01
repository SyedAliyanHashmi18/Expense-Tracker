<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "expense_tracker";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
