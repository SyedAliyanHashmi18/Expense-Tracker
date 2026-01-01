<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
}

$user_id = $_SESSION['user_id'];

// Fetch expenses with category name
$query = "SELECT e.id, e.title, e.amount, e.type, e.expense_date, c.name AS category_name
          FROM expenses e
          LEFT JOIN categories c ON e.category_id = c.id
          WHERE e.user_id='$user_id'
          ORDER BY e.expense_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Expense / Income List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Your Records</h3>
    <a href="add.php" class="btn btn-primary mb-2">Add Record</a>

    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Amount</th>
            <th>Type</th>
            <th>Category</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php $i=1; while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= $row['title'] ?></td>
            <td><?= $row['amount'] ?></td>
            <td><?= ucfirst($row['type']) ?></td>
            <td><?= $row['category_name'] ?></td>
            <td><?= $row['expense_date'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
            </td>

            
        </tr>
        <?php } ?>
    </table>

    <a href="../dashboard/index.php" class="btn btn-secondary">Back to Dashboard</a>
</div>

</body>
</html>
