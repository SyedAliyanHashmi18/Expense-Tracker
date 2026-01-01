<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Delete only if record belongs to user
    $query = "DELETE FROM expenses WHERE id='$id' AND user_id='$user_id'";
    mysqli_query($conn, $query);
}

header("Location: list.php");
