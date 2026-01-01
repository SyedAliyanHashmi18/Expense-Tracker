<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
}

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? 0;

// Check if category belongs to user
$check_query = "SELECT * FROM categories WHERE id='$id' AND user_id='$user_id'";
$result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($result)) {
    // Optional: Delete all expenses under this category
    $del_expenses = "DELETE FROM expenses WHERE category_id='$id' AND user_id='$user_id'";
    mysqli_query($conn, $del_expenses);

    // Delete category
    $del_category = "DELETE FROM categories WHERE id='$id' AND user_id='$user_id'";
    mysqli_query($conn, $del_category);
}

header("Location: list.php");
