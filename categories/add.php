<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
}

if (isset($_POST['add_category'])) {
    $name = $_POST['name'];
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO categories (user_id, name) VALUES ('$user_id', '$name')";
    mysqli_query($conn, $query);

    header("Location: list.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5 col-md-6">
    <div class="card p-4 shadow">
        <h3>Add Category</h3>

        <form method="POST">
            <input type="text" name="name" class="form-control mb-2" placeholder="Category Name" required>
            <button name="add_category" class="btn btn-success">Add Category</button>
            <a href="list.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</div>

</body>
</html>
